<?php

namespace Database\Seeders;

use App\Models\Booking;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Position;
use App\Models\ComfortCategory;
use App\Models\Car;
use App\Models\Driver;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // 1. Категории комфорта
        $categories = [
            'Первая',
            'Вторая',
            'Третья',
            'Четвёртая',
            'Пятая',
            'Шестая',
        ];

        $comfortCategories = [];
        foreach ($categories as $name) {
            $comfortCategories[] = ComfortCategory::create(['name' => $name]);
        }

        // 2. Позиции
        $positions = [
            'Базовый',
            'Младший',
            'Средний',
            'Старший',
            'Ведущий',
            'Директор',
        ];

        $positionModels = [];
        foreach ($positions as $index => $name) {
            $position = Position::create(['name' => $name]);
            // Каждая следующая позиция получает доступ к 1..N категориям
            $allowedCategories = array_slice($comfortCategories, 0, $index + 1);
            $position->comfortCategories()->attach(
                collect($allowedCategories)->pluck('id')->toArray()
            );
            $positionModels[] = $position;
        }

        // 3. Водители
        $driverNames = [
            'Иванов Иван',
            'Петров Пётр',
            'Сидоров Сидор',
            'Кузнецов Кирилл',
            'Алексеев Алексей',
            'Смирнов Сергей',
        ];

        $drivers = [];
        foreach ($driverNames as $name) {
            $drivers[] = Driver::create(['name' => $name]);
        }

        // 4. Машины (по одной на каждую категорию)
        $carModels = [
            'Lada Granta',
            'Kia Rio',
            'Toyota Camry',
            'BMW X5',
            'Mercedes E-Class',
            'Audi A8',
        ];

        foreach ($carModels as $i => $model) {
            Car::create([
                'model' => $model,
                'comfort_category_id' => $comfortCategories[$i]->id,
                'driver_id' => $drivers[$i]->id,
            ]);
        }

        // 5. Пользователь с максимальной позицией (Директор)
        User::create([
            'name' => 'Иван Иванов',
            'email' => 'ivan@example.com',
            'password' => Hash::make('password'),
            'position_id' => $positionModels[5]->id, // Директор
        ]);

        User::create([
            'name' => 'Петров Пётр',
            'email' => 'petr@example.com',
            'password' => Hash::make('password'),
            'position_id' => $positionModels[1]->id, // Младший
        ]);
        // бронирование машин директором на разные даты
        Booking::create([
            'user_id' => 1,
            'car_id' => 5,
            'start_time' => Carbon::parse('2025-11-02 10:00:00'),
            'end_time' => Carbon::parse('2025-11-02 14:00:00'),
        ]);
        Booking::create([
            'user_id' => 1,
            'car_id' => 5,
            'start_time' => Carbon::parse('2025-11-03 10:00:00'),
            'end_time' => Carbon::parse('2025-11-03 14:00:00'),
        ]);
        // бронирование машины младшим 
        Booking::create([
            'user_id' => 2,
            'car_id' => 2,
            'start_time' => Carbon::parse('2025-11-02 10:00:00'),
            'end_time' => Carbon::parse('2025-11-02 14:00:00'),
        ]);
    }
}
