<?php

namespace App\Exports;

use App\Models\User;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class UsersExport implements FromQuery, WithHeadings, WithMapping
{
    public function query()
    {
        $query = User::join('departments', 'departments.id', '=', 'users.department_id')
            ->select('users.*', 'departments.name as department_name')
            ->with(['roles', 'groups']);

        if (auth()->user()->user_type != "tenant_master") {
            $query = $query->where('user_type', 'tenant_user');
        }

        return $query;
    }

    public function headings(): array
    {
        return [
            'ID',
            'Employee ID',
            'Name',
            'Username',
            'Email',
            'Department',
            'Groups',
            'Roles',
            'Status',
            'Created At'
        ];
    }

    public function map($user): array
    {
        return [
            $user->id,
            $user->emp_id,
            $user->name,
            $user->username,
            $user->email,
            $user->department_name,
            $user->groups->pluck('name')->implode(', '),
            $user->roles->pluck('nice_name')->implode(', '),
            $user->status ? 'Active' : 'Inactive',
            $user->created_at->format('Y-m-d H:i:s')
        ];
    }
}