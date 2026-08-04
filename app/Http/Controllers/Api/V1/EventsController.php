<?php

namespace App\Http\Controllers\Api\V1;

use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class EventsController extends ContentApiController
{
    protected $model = Event::class;

    public function latest(Request $request)
    {
        $query = $this->baseQuery($request)->orderByDesc('event_date')->orderByDesc('id');

        return $query->paginate((int) $request->input('per_page', 6));
    }

    public function show(Request $request, $id)
    {
        return $this->findEvent($request, $id);
    }

    public function details(Request $request, $id)
    {
        return response()->json($this->serializeEvent($this->findEvent($request, $id)));
    }

    protected function baseQuery(Request $request)
    {
        $query = Event::query();
        if (! $request->user()) {
            $query->where('is_published', true);
        }

        return $query;
    }

    protected function findEvent(Request $request, $id): Event
    {
        $query = $this->baseQuery($request);

        return $query->where(function ($builder) use ($id) {
            $builder->where('id', $id)->orWhere('slug', $id);
        })->firstOrFail();
    }

    protected function serializeEvent(Event $event): array
    {
        $data = $event->toArray();
        $metadata = is_array($event->metadata) ? $event->metadata : [];
        $tracks = $this->listValue($metadata['tracks'] ?? $metadata['points'] ?? $metadata['agenda'] ?? []);
        $image = $event->image ?: ($event->image_path ?? null);

        $data['image_url'] = $this->imageUrl($image);
        $data['details'] = [
            'date' => $event->event_date,
            'venue' => $metadata['venue'] ?? $metadata['location'] ?? $event->venue ?? $event->venue_ar ?? $event->city ?? null,
            'time' => $metadata['time'] ?? $metadata['event_time'] ?? $event->event_start ?? null,
            'attendees' => $metadata['attendees'] ?? $metadata['capacity'] ?? $event->attendees ?? null,
            'phone' => $metadata['phone'] ?? $metadata['contact_phone'] ?? $event->phone ?? null,
            'email' => $metadata['email'] ?? $metadata['contact_email'] ?? $event->email ?? null,
            'tracks' => $tracks,
            'additional_info' => $metadata['additional_info'] ?? null,
            'cta_label' => $metadata['cta_label'] ?? 'احجز مقعدك الآن',
        ];

        return $data;
    }

    protected function imageUrl(?string $image): ?string
    {
        if (! $image) {
            return null;
        }

        if (Str::startsWith($image, ['http://', 'https://'])) {
            return $image;
        }

        return url(Str::startsWith($image, '/') ? $image : '/'.$image);
    }

    protected function listValue($value): array
    {
        if (is_array($value)) {
            return array_values(array_filter(array_map('trim', $value)));
        }

        if (is_string($value)) {
            return collect(preg_split('/[,،\n]+/u', $value) ?: [])
                ->map(fn ($item) => trim($item))
                ->filter()
                ->values()
                ->all();
        }

        return [];
    }
}
