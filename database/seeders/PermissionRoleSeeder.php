<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class PermissionRoleSeeder extends Seeder
{
    public function run(): void
    {
        $permissions = $this->createPermissions();
        $roles = $this->createRoles();
        $this->assignPermissions($roles, $permissions);
    }

    
    private function createPermissions(): array
    {
        $permissionData = [
            
            'manage-users' => 'Manage user accounts',
            'view-users' => 'View user accounts',
            'edit-profile' => 'Edit own profile',
            'ban-users' => 'Ban/suspend user accounts',
            
            
            'access-dashboard' => 'Access admin dashboard',
            'manage-settings' => 'Manage system settings',
            'manage-security-settings' => 'Manage system security settings',
            
            
            'view-audits' => 'View system audit logs',
            
            
            'manage-backups' => 'Create and manage system backups',
              
            
            'manage-personalization' => 'Manage system appearance and branding',
            
            
            'manage-roles' => 'Manage user roles',
            'manage-permissions' => 'Manage user permissions',
            'view-permissions-roles' => 'View permissions and roles',
            
            
            'view-login-history' => 'View user login history',
        ];
        
        $permissions = [];
        
        foreach ($permissionData as $name => $description) {
            $permissions[$name] = Permission::firstOrCreate(
                ['name' => $name],
                ['description' => $description]
            );
        }
        
        return $permissions;
    }

    
    private function createRoles(): array
    {
        $roleData = [
            'superuser' => 'Superuser with full system access',
            'user' => 'Standard user with limited permissions',
            'Riset User' => 'User assigned to specific riset with dashboard access'
        ];
        
        $roles = [];
        
        foreach ($roleData as $name => $description) {
            $roles[$name] = Role::updateOrCreate(
                ['name' => $name],
                ['description' => $description]
            );
        }
        
        return $roles;
    }
    
    
    private function assignPermissions(array $roles, array $permissions): void
    {
        
        $roles['superuser']->syncPermissions(array_values($permissions));
        
        
        $roles['user']->syncPermissions([
            $permissions['edit-profile'],
        ]);
        
        
        $roles['Riset User']->syncPermissions([
            $permissions['access-dashboard'],
            $permissions['edit-profile'],
        ]);
    }
}
