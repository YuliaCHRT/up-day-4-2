<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Room;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminAndRoomsSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'login'     => 'Admin26',
            'password'  => Hash::make('Demo20'),
            'full_name' => 'Администратор Системы',
            'phone'     => '88005553535',
            'email'     => 'admin@conference.rf',
            'role'      => 'admin',
        ]);

        Room::create(['name' => 'Большая аудитория №101', 'type' => 'auditorium', 'capacity' => 200]);
        Room::create(['name' => 'Коворкинг «Открытое пространство»', 'type' => 'coworking', 'capacity' => 30]);
        Room::create(['name' => 'Кинозал «Премьер»', 'type' => 'cinema', 'capacity' => 150]);
        Room::create(['name' => 'Малая аудитория №205', 'type' => 'auditorium', 'capacity' => 50]);
    }
}
