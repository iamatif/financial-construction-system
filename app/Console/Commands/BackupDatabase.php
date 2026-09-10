<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class BackupDatabase extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'backup:run';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create a database backup file in storage/app/backups';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $default = config('database.default');
        $dbName = config("database.connections.{$default}.database");

        $tables = DB::select('SHOW TABLES');
        $rowsProperty = 'Tables_in_' . $dbName;

        $output = "-- Financial Management Database Backup\n";
        $output .= "-- Generated: " . now()->toDateTimeString() . "\n";
        $output .= "-- Engine: MySQL\n\n";
        $output .= "SET FOREIGN_KEY_CHECKS = 0;\n\n";

        foreach ($tables as $table) {
            $tableName = $table->{$rowsProperty};

            if (in_array($tableName, ['migrations', 'password_reset_tokens', 'sessions'])) {
                continue;
            }

            $output .= "DROP TABLE IF EXISTS `{$tableName}`;\n\n";

            $createTable = DB::select("SHOW CREATE TABLE `{$tableName}`");
            $output .= $createTable[0]->{'Create Table'} . ";\n\n";

            $rows = DB::table($tableName)->get();
            foreach ($rows as $row) {
                $columns = '`' . implode('`, `', array_keys((array) $row)) . '`';
                $values = implode(', ', array_map(function ($value) {
                    if ($value === null) {
                        return 'NULL';
                    }
                    return "'" . addslashes($value) . "'";
                }, array_values((array) $row)));
                $output .= "INSERT INTO `{$tableName}` ({$columns}) VALUES ({$values});\n";
            }
            $output .= "\n";
        }

        $output .= "SET FOREIGN_KEY_CHECKS = 1;\n";

        $filename = 'auto_backup_' . now()->format('Y-m-d_His') . '.sql';
        Storage::disk('local')->put('backups/' . $filename, $output);

        $this->info("Backup created: " . $filename);

        return Command::SUCCESS;
    }
}
