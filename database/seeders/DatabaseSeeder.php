<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
{
    $this->call([
        RoleSeeder::class,
        SettingSeeder::class,
        PermissionRoleSeeder::class,
        VisualizationTypeSeeder::class,
        RisetVisualizationSeeder::class,
        UserSeeder::class,
    ]);
}

}