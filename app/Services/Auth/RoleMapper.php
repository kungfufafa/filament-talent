<?php

namespace App\Services\Auth;

class RoleMapper
{
    public function map(string $coreRole): ?string
    {
        return [
            'manager' => 'shelf_manager',
            'staff' => 'shelf_staff',
            'viewer' => 'shelf_viewer',
        ][$coreRole] ?? null;
    }
}
