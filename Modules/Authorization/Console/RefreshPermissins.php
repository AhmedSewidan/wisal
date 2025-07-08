<?php

namespace Modules\Authorization\Console;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;
use Modules\Authorization\Database\Seeders\RoleSeederTableSeeder;
use Modules\User\Entities\Admin;
use Modules\User\Entities\User;
use Hash;

class RefreshPermissins extends Command
{
    protected $signature = 'refresh:permissions';

    /**
     * Execute the console command.
     *
     * @return mixed
     */
    public function handle()
    {
        (new RoleSeederTableSeeder)->run();
        Artisan::call('cache:clear');
        app()->make(\Spatie\Permission\PermissionRegistrar::class)->forgetCachedPermissions();
        $this->insertDeveloper();
        $this->info('permissions refreshed successfully');

    }


    private function insertDeveloper()
    {
        
        $developer = Admin::first();

        $developer->assignRole('super-admin');
    }
}
