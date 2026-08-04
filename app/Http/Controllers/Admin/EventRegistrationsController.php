<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\EventRegistration;
use Illuminate\Http\Request;

class EventRegistrationsController extends Controller
{
    public function index(Request $request)
    {
        $query = EventRegistration::with('event')->orderByDesc('id');

        if ($request->filled('event_id')) {
            $query->where('event_id', $request->integer('event_id'));
        }

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        $items = $query->paginate(20)->withQueryString();
        $events = Event::orderByDesc('id')->get(['id', 'title']);
        $statuses = [
            'new' => 'جديد',
            'confirmed' => 'مؤكد',
            'cancelled' => 'ملغي',
            'attended' => 'حضر',
        ];

        return view('admin.event-registrations.index', compact('items', 'events', 'statuses'));
    }

    public function update(Request $request, $id)
    {
        $data = $request->validate([
            'status' => ['required', 'in:new,confirmed,cancelled,attended'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);

        EventRegistration::findOrFail($id)->update($data);

        return back()->with('ok', 'تم تحديث التسجيل');
    }

    public function destroy($id)
    {
        EventRegistration::findOrFail($id)->delete();

        return back()->with('ok', 'تم حذف التسجيل');
    }
}
