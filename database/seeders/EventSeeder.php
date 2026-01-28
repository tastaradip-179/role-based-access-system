<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Event;
use App\Models\Task;
use Carbon\Carbon;

class EventSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $tasks = Task::all();

        foreach ($tasks as $task) {
            Event::create([
                'name' => 'Event for ' . $task->title,
                'date' => Carbon::now()->addDay()->toDateString(),
                'start_time' => '10:00',
                'end_time' => '11:00',
                'task_id' => $task->id,
                'user_id' => $task->assigned_to,
            ]);
        }
    }
}
