<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\EventRegistration;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class EventRegistrationsController extends Controller
{
    public function store(Request $request, string $event)
    {
        $eventModel = Event::query()
            ->where('is_published', true)
            ->where(function ($query) use ($event) {
                $query->where('id', $event)->orWhere('slug', $event);
            })
            ->firstOrFail();

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('event_registrations', 'email')->where('event_id', $eventModel->id)],
            'phone' => ['nullable', 'string', 'max:100'],
            'country' => ['nullable', 'string', 'max:120'],
            'city' => ['nullable', 'string', 'max:120'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ], [
            'email.unique' => 'هذا البريد مسجل بالفعل في هذه الفعالية.',
        ]);

        $registration = EventRegistration::create([
            'event_id' => $eventModel->id,
            'event_title' => $eventModel->title,
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'] ?? null,
            'country' => $data['country'] ?? null,
            'city' => $data['city'] ?? null,
            'notes' => $data['notes'] ?? null,
            'status' => 'new',
            'metadata' => [
                'source' => 'website',
                'event_slug' => $eventModel->slug,
                'user_agent' => $request->userAgent(),
            ],
        ]);

        return response()->json([
            'message' => 'تم تسجيلك في الفعالية بنجاح. سنرسل لك التفاصيل قريبًا.',
            'registration' => $registration,
        ], 201);
    }
}
