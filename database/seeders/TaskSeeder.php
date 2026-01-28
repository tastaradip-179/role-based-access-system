<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Task;
use App\Models\User;
use Carbon\Carbon;

class TaskSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $employees = User::where('role', 'employee')->get();

        foreach ($employees as $employee) {
            Task::create([
                'title' => 'Task for ' . $employee->name,
                'description' => 'Sample task assigned by admin',
                'assigned_to' => $employee->id,
                'status' => 'pending',
                'priority' => 'medium',
                'due_at' => Carbon::now()->addDays(5),
            ]);
        }
    }
}
