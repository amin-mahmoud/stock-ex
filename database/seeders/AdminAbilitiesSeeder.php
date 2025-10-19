<?php

namespace Database\Seeders;

use App\Classes\Abilities;
use App\Models\Role;
use Silber\Bouncer\BouncerFacade as Bouncer;
use Illuminate\Database\Seeder;

class AdminAbilitiesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {

        $abilities = collect(Abilities::PERMISSIONS)->pluck('key.value')->toArray();
        $role = Role::query()->updateOrCreate(
            [
                'name' => 'admin',
            ],
            [ 'title' => 'admin',]
        );

        Bouncer::sync($role->name)->abilities($abilities);
    }
}
