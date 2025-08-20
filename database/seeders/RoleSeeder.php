<?php

namespace Database\Seeders;

use App\Enums\FixedRole;
use App\Models\Role;
use App\Models\Permission;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run()
    {
        foreach (FixedRole::cases() as $case) {
            $role                   = new Role();
            $role->name             = ucfirst(str_replace(['-', '_'], ' ', $case->value));
            $role->slug             = $case->value;

            $role->permissions = match ($case) {
                FixedRole::SuperAdmin   => $this->SuperAdminPermissions(),
                FixedRole::Customer     => $this->customerPermissions(),
                FixedRole::Reseller     => $this->customerPermissions(),
                default                 => [],
            };

            $role->save();
        }
    }

    private function SuperAdminPermissions(): array
    {
        $permissions = Permission::pluck('keywords')->flatten();

        return $permissions->toArray();
    }

    private function customerPermissions(): array
    {
        $attributes     = ['profile_read', 'profile_update', 'password_update', 'order_invoice_print'];
        return $attributes;
    }
}
