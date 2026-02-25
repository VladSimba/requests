<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\RepairRequest;

class RepairRequestsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        RepairRequest::insert([
            [
                'client_name' => 'Иван Иванов',
                'phone' => '+79991234567',
                'address' => 'ул. Ленина, д.1',
                'problem_text' => 'Не работает кран',
                'status' => 'new',
                'assigned_to' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'client_name' => 'Петр Петров',
                'phone' => '+79997654321',
                'address' => 'ул. Пушкина, д.2',
                'problem_text' => 'Сломан кондиционер',
                'status' => 'new',
                'assigned_to' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
