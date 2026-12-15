<?php

namespace App\Services;

use App\Models\Role;
use Illuminate\Support\Str;
use RuntimeException;


class RoleService
{

    public function store(array $data): Role
    {
        $slug = Str::slug($data['name']);

        if (Role::where('slug', $slug)->exists()) {
            throw new RuntimeException('This role already exists.');
        }

        return Role::create([
            'name' => $data['name'],
            'slug' => $slug,
            'permissions' => $data['permissions'],
        ]);
    }

    // GET ALL ROLES
    public function index()
    {
        return Role::latest()->get();
    }

    // GET PARTICULAR ROLE BY ID
    public function show(int $id): Role
    {
        return Role::findOrFail($id);
    }

    public function update(int $id, array $data): Role
    {
        $role = Role::findOrFail($id);

        $role->update($data);

        return $role->refresh();
    }

    public function delete(int $id): bool
    {
        $role = Role::findOrfail($id);

        if ($role->slug === 'super_admin') {
            throw new RuntimeException(
                'Super Admin role cannot be deleted.'
            );
        }

        return (bool) $role->delete();
    }
}
