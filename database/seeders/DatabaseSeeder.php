<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Artisan;
use Modules\Area\Database\Seeders\CountriesSeeder;
use Modules\Area\Entities\Country;
use Modules\User\Database\Seeders\UserDatabaseSeeder;
use Modules\User\Database\Seeders\ClientDatabaseSeeder;

class DatabaseSeeder extends Seeder
{

    public $seederAvlilables = [
        // 'countries',
        // 'cities',
        'admin',
        'services',
        'branches',
        'reservation_statuses',
    ];
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->runAreaSeeder();
        $this->runAdminSeeder();
    }
    
    private function runAreaSeeder(): void
    {
        if(in_array('countries',$this->seederAvlilables))
            $this->call(CountriesSeeder::class);

        if(in_array('cities',$this->seederAvlilables))
            Artisan::call('install:country ' . Country::where('iso2','SA')->first()->id);
    }
    
    private function runAdminSeeder(): void
    {
        if(in_array('admin',$this->seederAvlilables))
            $this->call([
                UserDatabaseSeeder::class,
                ClientDatabaseSeeder::class,
            ]);
    }
}
