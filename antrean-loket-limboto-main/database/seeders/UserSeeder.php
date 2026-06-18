<?php

namespace Database\Seeders;

use App\Models\Loket;
use App\Models\Role;
use App\Models\RoleUser;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $superAdminRole = Role::where('nama_role', 'Super Admin')->first();
        $adminRole = Role::where('nama_role', 'Admin Loket')->first();

        //superadmin
        User::updateOrInsert(
            [
                'username' => 'superadmin',
            ],
            [
                'name' => 'super admin',
                'password' => Hash::make('password'),
                'alamat' => 'Karanganyar',
                'no_telpon' => 123456789,
            ]
        );
        $superAdmin = User::where('username', 'superadmin')->first();

        RoleUser::updateOrInsert(
            [
                'users_id' => $superAdmin->id,
                'roles_id' => $superAdminRole->id,
            ],
            []
        );

        //admin loket
        User::updateOrInsert(
            [
                'username' => 'admin1',
            ],
            [
                'name' => 'admin1',
                'password' => Hash::make('password'),
                'alamat' => 'Karanganyar',
                'no_telpon' => 123456789,
            ]
        );
        $admin1 = User::where('username', 'admin1')->first();
        $loket = Loket::find(1);

        RoleUser::updateOrInsert(
            [
                'users_id' => $admin1->id,
                'roles_id' => $adminRole->id,
                'lokets_id' => $loket->id,
            ],
            []
        );

        //admin loket
        User::updateOrInsert(
            [
                'username' => 'admin2',
            ],
            [
                'name' => 'admin2',
                'password' => Hash::make('password'),
                'alamat' => 'Karanganyar',
                'no_telpon' => 123456789,
            ]
        );
        $admin2 = User::where('username', 'admin2')->first();
        $loket = Loket::find(2);

        RoleUser::updateOrInsert(
            [
                'users_id' => $admin2->id,
                'roles_id' => $adminRole->id,
                'lokets_id' => $loket->id,
            ],
            []
        );

        //admin loket
        User::updateOrInsert(
            [
                'username' => 'admin3',
            ],
            [
                'name' => 'admin3',
                'password' => Hash::make('password'),
                'alamat' => 'Karanganyar',
                'no_telpon' => 123456789,
            ]
        );
        $admin3 = User::where('username', 'admin3')->first();
        $loket = Loket::find(3);

        RoleUser::updateOrInsert(
            [
                'users_id' => $admin3->id,
                'roles_id' => $adminRole->id,
                'lokets_id' => $loket->id,
            ],
            []
        );
    }
}
