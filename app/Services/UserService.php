<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Storage;
use App\Models\Role;
use Illuminate\Support\Str;
use RuntimeException;

class UserService
{
    // STORE NEW USER
    public function store(array $data): User
    {
        $profilePicture = $data['profile_picture'] ?? null;

        unset($data['profile_picture']);

        if ($profilePicture) {
            $data['profile_picture'] = $profilePicture->store(
                'profile_pictures',
                'public'
            );
        }

        try {

            $user = User::create($data);

            return $user->load('role');

        } catch (\Throwable $e) {

            if (!empty($data['profile_picture'])) {
                Storage::disk('public')->delete($data['profile_picture']);
            }

            throw $e;
        }
    }

    // LIST ALL USERS
    public function index()
    {
        return User::with('role')->latest()->get();
    }

    // SHOW USER BY ID
    public function show(int $id): User
    {
        return User::with('role')->findOrFail($id);
    }

    // PARTIAL UPDATE USER
    public function update(int $id, array $data): User
    {
        $user = User::findOrFail($id);

        $oldPicture = $user->profile_picture;
        $newPicture = $data['profile_picture'] ?? null;

        unset($data['profile_picture']);

        if ($newPicture) {
            $data['profile_picture'] = $newPicture->store(
                'profile_pictures',
                'public'
            );
        }

        try {
            $user->update($data);

            // Delete old image after successful update
            if ($newPicture && $oldPicture) {
                Storage::disk('public')->delete($oldPicture);
            }

            return $user->refresh()->load('role');

        } catch (\Throwable $e) {

            if (!empty($data['profile_picture'])) {
                Storage::disk('public')->delete($data['profile_picture']);
            }

            throw $e;
        }
    }

    // DELETE USER
    public function delete(int $id): bool
    {
        $user = User::findOrFail($id);

        if ($user->role?->slug === 'super_admin') {
            throw new \RuntimeException(
                'Super Admin user cannot be deleted.'
            );
        }

        $profilePicture = $user->profile_picture;

        $deleted = (bool) $user->delete();

        if ($deleted && $profilePicture) {
            Storage::disk('public')->delete($profilePicture);
        }

        return $deleted;
    }
}
