<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Traits\HasRoles;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Trip;
use App\Models\Destination;
use App\Models\Activity;
use App\Models\Accommodation;
use App\Models\Transport;

class AuthorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Role::firstOrCreate(['name' => 'author']);
        Role::firstOrCreate(['name' => 'editeur']);
        Role::firstOrCreate(['name' => 'admin']);
        // tous user authors
        User::factory(5)->create()->each(function ($user) {
            $user->assignRole('author');
            $user->trips()->saveMany(Trip::factory(2)->make())->each(function ($trip) {
                $trip->transports()->saveMany(Transport::factory(1)->make());
                $trip->destinations()->saveMany(Destination::factory(1)->make())->each(function ($dest) {
                    $dest->activities()->saveMany(Activity::factory(2)->make());
                    $dest->accommodations()->saveMany(Accommodation::factory(1)->make());
                });
            });
        });


        // creer un admin
        $password = env('ADMIN_PASSWORD');

        if (empty($password)) {
            $password = 'password123';
        }

        
        $admin = User::firstOrCreate(
            ['email' => 'admin@gmail.com'],
            [
                'name' => 'Admin',
                'password' => Hash::make($password),
            ]
        );

        $admin->assignRole('admin');

    }
}