<?php

namespace App\Http\Controllers\Backend;

use App\Models\activity_log;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ProfileController
{
    public function edit(Request $request)
    {
        return view('backend.profile');
    }

    public function photo(Request $request): StreamedResponse
    {
        $path = $request->user()->managedProfilePhoto();
        $disk = Storage::disk(config('filesystems.profile_photo_disk'));
        abort_unless($path && $disk->fileExists($path), 404);

        return $disk->response($path, null, [
            'Cache-Control' => 'private, no-store',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    public function updateProfile(Request $request)
    {
        $user = $request->user();
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $user->id,
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'new_password' => 'nullable|min:6|confirmed',
        ]);

        $diskName = config('filesystems.profile_photo_disk');
        $newPhoto = null;
        if ($request->hasFile('image')) {
            $newPhoto = rescue(fn () => $request->file('image')->store($user->profilePhotoDirectory(), [
                'disk' => $diskName,
                'visibility' => 'private',
            ]), false);
            if (! $newPhoto) {
                throw ValidationException::withMessages(['image' => 'The profile photo could not be saved. Please try again.']);
            }
        }

        try {
            $oldPhoto = DB::transaction(function () use ($user, $data, $newPhoto, $request) {
                $profile = User::query()->lockForUpdate()->findOrFail($user->getKey());
                $oldPhoto = $profile->managedProfilePhoto();
                $oldName = $profile->name;
                $profile->name = $data['name'];
                $profile->email = $data['email'];
                if ($newPhoto) {
                    $profile->image = $newPhoto;
                }
                $passwordChanged = $request->filled('new_password');
                if ($passwordChanged) {
                    $profile->password = Hash::make($data['new_password']);
                }
                $profile->save();

                activity_log::create([
                    'user_id' => $profile->id,
                    'action' => 'updated',
                    'model_id' => (string) $profile->id,
                    'model_name' => 'profile',
                    'old_values' => json_encode(['name' => $oldName]),
                    'new_values' => json_encode(['name' => $profile->name, 'password_changed' => $passwordChanged]),
                    'ip_address' => $request->ip(),
                ]);

                return $oldPhoto;
            });
        } catch (\Throwable $exception) {
            if ($newPhoto) {
                rescue(fn () => Storage::disk($diskName)->delete($newPhoto));
            }
            throw $exception;
        }

        if ($newPhoto && $oldPhoto && $oldPhoto !== $newPhoto) {
            rescue(fn () => Storage::disk($diskName)->delete($oldPhoto));
        }

        return back()->with('success', 'Profile updated successfully!');
    }
}
