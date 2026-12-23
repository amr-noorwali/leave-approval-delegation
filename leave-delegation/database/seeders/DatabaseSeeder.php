<?php

namespace Database\Seeders;

use App\Models\Delegation;
use App\Models\LeaveRequest;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $manager = User::create(['name' => 'أحمد / Ahmed', 'email' => 'ahmed@example.test', 'password' => 'password', 'role' => 'manager']);
        $delegate = User::create(['name' => 'سارة / Sarah', 'email' => 'sarah@example.test', 'password' => 'password', 'role' => 'manager']);
        $other = User::create(['name' => 'خالد / Khalid', 'email' => 'khalid@example.test', 'password' => 'password', 'role' => 'manager']);
        LeaveRequest::create(['employee_name' => 'منى / Mona', 'manager_id' => $manager->id]);
        LeaveRequest::create(['employee_name' => 'علي / Ali', 'manager_id' => $delegate->id]);
        LeaveRequest::create(['employee_name' => 'نورة / Nora', 'manager_id' => $other->id]);
        Delegation::create(['manager_id' => $manager->id, 'delegate_id' => $delegate->id,
            'start_date' => '2027-01-10', 'return_date' => '2027-01-15']);
    }
}
