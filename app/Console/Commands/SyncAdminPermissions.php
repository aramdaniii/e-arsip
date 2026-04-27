<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class SyncAdminPermissions extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:sync-admin-permissions';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Sync all permissions to admin role';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        // Cari role admin
        $adminRole = Role::where('name', 'admin')->first();

        if ($adminRole) {
            // Berikan semua permissions yang ada di database ke role admin
            $adminRole->syncPermissions(Permission::all());

            $this->info('All permissions synced to admin role successfully.');
        } else {
            $this->error('Admin role not found.');
        }
    }
}
