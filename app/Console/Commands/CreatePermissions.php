<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Spatie\Permission\Models\Permission;

class CreatePermissions extends Command
{
    /**
     * The name and signature of the console command.
     *
     * Example usage: php artisan permissions:create users posts orders
     */
    protected $signature = 'permissions:create {modules*}';

    /**
     * The console command description.
     */
    protected $description = 'Create CRUD permissions for given modules';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $modules = $this->argument('modules');
        $actions = ['view', 'create', 'edit', 'delete'];

        foreach ($modules as $module) {
            foreach ($actions as $action) {
                $permissionName = "{$module}.{$action}";

                Permission::firstOrCreate([
                    'name' => $permissionName,
                    'parent' => ucfirst($module),
                    'guard_name' => 'web'
                ]);

                $this->info("Permission created: {$permissionName}");
            }
        }

        $this->info('✅ Permissions creation completed!');
        return 0;
    }
}
