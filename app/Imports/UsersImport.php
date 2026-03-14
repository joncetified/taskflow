<?php

namespace App\Imports;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithStartRow;

class UsersImport implements ToModel, WithStartRow
{
    public function startRow(): int
    {
        // Skip header row
        return 2;
    }

    public function model(array $row)
    {
        if (!isset($row[0])) {
            return null;
        }

        $role = strtolower(trim($row[3] ?? 'user'));
        $allowedRoles = ['user', 'admin', 'manager', 'superadmin'];

        if (!in_array($role, $allowedRoles, true)) {
            $role = 'user';
        }

        return new User([
            'name'     => $row[0],
            'email'    => $row[1],
            'password' => Hash::make($row[2] ?? 'password123'),
            'role'     => $role,
        ]);
    }
}
