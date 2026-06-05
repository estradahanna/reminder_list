<?php

namespace App\Http\Controllers;

use App\Models\Reminder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReminderController extends Controller
{
    public function index()
    {
        $reminders = Reminder::where('user_id', Auth::id())->latest()->paginate(10);
        return view('reminders.index', compact('reminders'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'remind_at'   => 'required|date|after:now',
            'priority'    => 'required|in:Low,Medium,High',
        ]);

        Reminder::create([
            'user_id'     => Auth::id(),
            'title'       => $request->title,
            'description' => $request->description,
            'remind_at'   => $request->remind_at,
            'priority'    => $request->priority,
            'status'      => 'Pending',
        ]);

        return redirect()->route('reminders.index')
            ->with('toast_success', 'Reminder "' . $request->title . '" added successfully!');
    }

    public function edit(Reminder $reminder)
    {
        $this->authorize_owner($reminder);
        return response()->json($reminder);
    }

    public function update(Request $request, Reminder $reminder)
    {
        $this->authorize_owner($reminder);

        $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'remind_at'   => 'required|date',
            'priority'    => 'required|in:Low,Medium,High',
            'status'      => 'required|in:Pending,Done,Overdue',
        ]);

        $reminder->update($request->only('title', 'description', 'remind_at', 'priority', 'status'));

        return redirect()->route('reminders.index')
            ->with('toast_success', 'Reminder "' . $reminder->title . '" updated successfully!');
    }

    public function destroy(Reminder $reminder)
    {
        $this->authorize_owner($reminder);
        $title = $reminder->title;
        $reminder->delete();
        return redirect()->route('reminders.index')
            ->with('toast_success', 'Reminder "' . $title . '" deleted successfully!');
    }

    private function authorize_owner(Reminder $reminder)
    {
        if ($reminder->user_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }
    }
}
