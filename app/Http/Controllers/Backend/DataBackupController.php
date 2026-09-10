<?php

namespace App\Http\Controllers\Backend;

use App\Models\activity_log;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class DataBackupController
{
    public function index()
    {
        $backups = collect(Storage::disk('local')->files('backups'))
            ->map(function ($path) {
                try {
                    $modified = Storage::disk('local')->lastModified($path);
                } catch (\Exception $e) {
                    $modified = null;
                }

                return (object) [
                    'name' => basename($path),
                    'path' => $path,
                    'size' => Storage::disk('local')->size($path),
                    'modified' => $modified,
                ];
            })
            ->sortByDesc('modified')
            ->values();

        return view('backend.settings.backup', compact('backups'));
    }

    public function export(Request $request)
    {
        $output = "-- Financial Management Database Backup\n";
        $output .= '-- Generated: '.now()->toDateTimeString()."\n";
        $output .= "-- Engine: MySQL\n\n";
        $output .= "SET FOREIGN_KEY_CHECKS = 0;\n\n";

        try {
            $tables = $this->getTables();

            foreach ($tables as $tableName) {
                if (in_array($tableName, ['migrations', 'password_reset_tokens', 'sessions'])) {
                    continue;
                }

                $output .= "DROP TABLE IF EXISTS `{$tableName}`;\n\n";

                $createTable = DB::select("SHOW CREATE TABLE `{$tableName}`");
                $output .= $createTable[0]->{'Create Table'}.";\n\n";

                $rows = DB::table($tableName)->get();
                foreach ($rows as $row) {
                    $columns = '`'.implode('`, `', array_keys((array) $row)).'`';
                    $values = implode(', ', array_map(function ($value) {
                        if ($value === null) {
                            return 'NULL';
                        }

                        return "'".addslashes($value)."'";
                    }, array_values((array) $row)));
                    $output .= "INSERT INTO `{$tableName}` ({$columns}) VALUES ({$values});\n";
                }
                $output .= "\n";
            }
        } catch (\Throwable $e) {
            return back()->with('error', 'Export failed: '.$e->getMessage());
        }

        $output .= "SET FOREIGN_KEY_CHECKS = 1;\n";

        $filename = 'auto_backup_'.now()->format('Y-m-d_His').'.sql';
        $path = 'backups/'.$filename;
        Storage::disk('local')->put($path, $output);

        activity_log::create([
            'user_id' => Auth::id(),
            'action' => 'created',
            'model_id' => 'auto',
            'model_name' => 'database_backup',
            'new_values' => json_encode(['exported_at' => now()->toDateTimeString(), 'file' => $filename]),
            'ip_address' => $request->ip(),
            'is_read' => false,
        ]);

        return Storage::disk('local')->download($path, $filename);
    }

    /**
     * Manual backup using the real mysqldump binary for a faithful, byte-for-byte
     * .sql dump. Falls back to the PHP-based export when mysqldump is unavailable.
     */
    public function mysqldump(Request $request)
    {
        $default = config('database.default');
        $conn = config("database.connections.{$default}");
        $db = $conn['database'];
        $user = $conn['username'];
        $password = $conn['password'] ?? '';
        $host = $conn['host'] ?? '127.0.0.1';
        $port = $conn['port'] ?? '3306';

        $binary = $this->findMysqldump();
        $filename = 'manual_backup_'.now()->format('Y-m-d_His').'.sql';
        $path = 'backups/'.$filename;

        if ($binary) {
            // Spawn mysqldump directly (avoids shell interpretation of args).
            $cmd = [
                $binary,
                '--host='.$host,
                '--port='.(string) $port,
                '--user='.$user,
                '--password='.$password,
                '--single-transaction',
                '--routines',
                '--triggers',
                $db,
            ];

            $proc = proc_open($cmd, [1 => ['pipe', 'w'], 2 => ['pipe', 'w']], $pipes);
            if (is_resource($proc)) {
                $stdout = stream_get_contents($pipes[1]);
                $stderr = stream_get_contents($pipes[2]);
                fclose($pipes[1]);
                fclose($pipes[2]);

                if (proc_close($proc) === 0) {
                    Storage::disk('local')->put($path, $stdout);

                    activity_log::create([
                        'user_id' => Auth::id(),
                        'action' => 'created',
                        'model_id' => 'manual',
                        'model_name' => 'database_backup',
                        'new_values' => json_encode(['exported_at' => now()->toDateTimeString(), 'file' => $filename]),
                        'ip_address' => $request->ip(),
                        'is_read' => false,
                    ]);

                    return Storage::disk('local')->download($path, $filename);
                }
            }
        }

        // Fallback to the portable PHP export.
        return $this->export($request);
    }

    private function findMysqldump(): ?string
    {
        $candidates = [];

        // Laragon ships mysqldump under C:\laragon\bin\mysql\mysql-*\bin\ .
        $laragonRoot = getenv('LARAGON_ROOT') ?: 'C:/laragon';
        $mysqlRoot = rtrim($laragonRoot, '/\\').'/bin/mysql';
        if (is_dir($mysqlRoot)) {
            foreach (glob($mysqlRoot.'/mysql-*/bin/mysqldump.exe') ?: [] as $exe) {
                $candidates[] = $exe;
            }
            foreach (glob($mysqlRoot.'/mysqldump.exe') ?: [] as $exe) {
                $candidates[] = $exe;
            }
        }

        // Also check PATH.
        $onPath = trim((string) shell_exec('where mysqldump 2>NUL') ?: '');
        if ($onPath !== '') {
            $candidates[] = explode("\n", $onPath)[0];
        }

        foreach ($candidates as $candidate) {
            if (is_file($candidate)) {
                return $candidate;
            }
        }

        return null;
    }

    public function download($file)
    {
        $file = basename($file);
        $path = 'backups/'.$file;

        if (! Storage::disk('local')->exists($path)) {
            return back()->with('error', 'Backup file not found.');
        }

        return Storage::disk('local')->download($path, $file);
    }

    public function import(Request $request)
    {
        $request->validate([
            'sql_file' => 'required|file|extensions:sql|max:20000',
        ]);

        $file = $request->file('sql_file');
        $content = file_get_contents($file->getRealPath());

        try {
            $statements = $this->splitSqlStatements($content);
            DB::statement('SET FOREIGN_KEY_CHECKS = 0');
            foreach ($statements as $statement) {
                if (trim($statement) === '') {
                    continue;
                }
                DB::unprepared($statement);
            }
            DB::statement('SET FOREIGN_KEY_CHECKS = 1');
        } catch (\Throwable $e) {
            return back()->with('error', 'Import failed: '.$e->getMessage());
        }

        activity_log::create([
            'user_id' => Auth::id(),
            'action' => 'imported',
            'model_id' => 'auto',
            'model_name' => 'database_backup',
            'new_values' => json_encode(['imported_at' => now()->toDateTimeString(), 'file' => $file->getClientOriginalName()]),
            'ip_address' => $request->ip(),
            'is_read' => false,
        ]);

        return back()->with('success', 'Database restored successfully from SQL file.');
    }

    public function destroy($file)
    {
        $file = basename($file);
        $path = 'backups/'.$file;

        if (Storage::disk('local')->exists($path)) {
            Storage::disk('local')->delete($path);
        }

        return back()->with('success', 'Backup file deleted.');
    }

    private function getTables()
    {
        $default = config('database.default');
        $dbName = config("database.connections.{$default}.database");

        $tables = DB::select('SHOW TABLES');
        $property = 'Tables_in_'.$dbName;

        return array_map(function ($t) use ($property) {
            return $t->{$property};
        }, $tables);
    }

    private function splitSqlStatements($sql)
    {
        $statements = [];
        $length = strlen($sql);
        $current = '';
        $inSingle = false;
        $inDouble = false;

        for ($i = 0; $i < $length; $i++) {
            $char = $sql[$i];

            if ($inSingle) {
                $current .= $char;
                if ($char === '\\' && $i + 1 < $length) {
                    $current .= $sql[++$i];
                } elseif ($char === "'") {
                    $inSingle = false;
                }

                continue;
            }

            if ($inDouble) {
                $current .= $char;
                if ($char === '"') {
                    $inDouble = false;
                }

                continue;
            }

            if ($char === "'") {
                $inSingle = true;
            } elseif ($char === '"') {
                $inDouble = true;
            }

            $current .= $char;

            if ($char === ';') {
                $statements[] = trim($current);
                $current = '';
            }
        }

        if (trim($current) !== '') {
            $statements[] = trim($current);
        }

        return $statements;
    }
}
