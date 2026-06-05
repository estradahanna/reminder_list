<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Reminder;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create admin user
        $admin = User::create([
            'name'     => 'Admin User',
            'email'    => 'admin@reminder.com',
            'password' => Hash::make('password'),
            'role'     => 'admin',
            'gender'   => 'Male',
            'address'  => 'Manila, Philippines',
        ]);

        // Create sample user
        $user = User::create([
            'name'     => 'Juan Dela Cruz',
            'email'    => 'juan@reminder.com',
            'password' => Hash::make('password'),
            'role'     => 'user',
            'gender'   => 'Male',
        ]);

        // Sample reminders for admin
        $reminders = [
            ['title' => 'Team Meeting', 'description' => 'Weekly sync with the team', 'priority' => 'High', 'status' => 'Pending', 'remind_at' => now()->addDay()],
            ['title' => 'Submit Report', 'description' => 'Monthly report submission', 'priority' => 'High', 'status' => 'Pending', 'remind_at' => now()->addDays(2)],
            ['title' => 'Doctor Appointment', 'description' => 'Annual check-up', 'priority' => 'Medium', 'status' => 'Pending', 'remind_at' => now()->addDays(5)],
            ['title' => 'Pay Bills', 'description' => 'Electric and water bills', 'priority' => 'High', 'status' => 'Done', 'remind_at' => now()->subDay()],
            ['title' => 'Buy Groceries', 'description' => 'Weekly grocery shopping', 'priority' => 'Low', 'status' => 'Done', 'remind_at' => now()->subDays(2)],
            ['title' => 'Call Parents', 'description' => 'Sunday call', 'priority' => 'Medium', 'status' => 'Pending', 'remind_at' => now()->addDays(3)],
        ];

        foreach ($reminders as $r) {
            Reminder::create(array_merge($r, ['user_id' => $admin->id]));
        }

        // Sample reminders for user
        Reminder::create([
            'user_id' => $user->id, 'title' => 'Project Deadline', 'priority' => 'High',
            'status' => 'Pending', 'remind_at' => now()->addDays(7),
        ]);
        Reminder::create([
            'user_id' => $user->id, 'title' => 'Study Laravel', 'priority' => 'Medium',
            'status' => 'Pending', 'remind_at' => now()->addDays(1),
        ]);
    }
}
