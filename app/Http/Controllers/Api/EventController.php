<?php

namespace App\Http\Controllers\Api;

use App\Models\Event;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class EventController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $events = $user->isAdmin()
            ? Event::with('task')->get()
            : Event::where('user_id', $user->id)->get();

        return response()->json($events);
    }

    public function store(Request $request)
    {
        $this->authorize('create', Event::class);

        $data = $request->validate([
            'name' => 'required|string',
            'date' => 'required|date',
            'start_time' => 'required',
            'end_time' => 'required',
            'task_id' => 'nullable|exists:tasks,id'
        ]);

        $data['user_id'] = auth()->id();

        $event = Event::create($data);

        return response()->json($event, 201);
    }

    public function show(Event $event)
    {
        $this->authorize('view', $event);
        return response()->json($event);
    }

    public function update(Request $request, Event $event)
    {
        $this->authorize('update', $event);

        $event->update($request->only(
            'name',
            'date',
            'start_time',
            'end_time',
            'task_id'
        ));

        return response()->json($event);
    }

    public function destroy(Event $event)
    {
        $this->authorize('delete', $event);

        $event->delete();
        return response()->json(['message' => 'Event deleted']);
    }

    /**
     * FullCalendar formatted events
     */
    public function calendar()
    {
        $user = auth()->user();

        $events = $user->isAdmin()
            ? Event::all()
            : Event::where('user_id', $user->id)->get();

        return response()->json(
            $events->map(fn ($event) => [
                'id' => $event->id,
                'title' => $event->name,
                'start' => "{$event->date}T{$event->start_time}",
                'end'   => "{$event->date}T{$event->end_time}",
            ])
        );
    }
}
