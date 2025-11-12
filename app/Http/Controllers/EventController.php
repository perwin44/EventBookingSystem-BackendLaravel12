<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Symfony\Component\HttpFoundation\JsonResponse;

class EventController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $term = $request->query('q');
        $from = $request->query('from');
        $to   = $request->query('to');
        $location = $request->query('location');
        $page = (int) ($request->query('page', 1));
        $cacheKey = "events:{$term}:{$from}:{$to}:{$location}:{$page}";

        $events = Cache::remember($cacheKey, now()->addMinutes(5), function () use ($term,$from,$to,$location) {
            $query = Event::query()->withCount('tickets')
                ->searchByTitle($term)
                ->filterByDate($from, $to);
            if ($location) { $query->where('location', 'like', "%{$location}%"); }
            return $query->latest()->paginate(10);
        });
        return response()->json(['status'=>'success','data'=>$events]);
    }

    public function show(Event $event): JsonResponse
    {
        return response()->json(['status'=>'success','data'=>$event->load('tickets')]);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'title' => ['required','string','max:255'],
            'description' => ['nullable','string'],
            'date' => ['required','date'],
            'location' => ['required','string','max:255'],
        ]);
        $event = Event::create([...$data, 'created_by' => $request->user()->id]);
        return response()->json(['status'=>'success','data'=>$event], 201);
    }

    public function update(Request $request, Event $event): JsonResponse
    {
        // Only organizer can update 
        if ($request->user()->role !== 'organizer' && $event->created_by !== $request->user()->id) {
            return response()->json(['status'=>'error','message'=>'Forbidden'], 403);
        }
        $data = $request->validate([
            'title' => ['sometimes','string','max:255'],
            'description' => ['nullable','string'],
            'date' => ['sometimes','date'],
            'location' => ['sometimes','string','max:255'],
        ]);
        $event->update($data);
        return response()->json(['status'=>'success','data'=>$event]);
    }

    public function destroy(Request $request, Event $event): JsonResponse
    {
        if ($request->user()->role !== 'organizer' && $event->created_by !== $request->user()->id) {
            return response()->json(['status'=>'error','message'=>'Forbidden'], 403);
        }
        $event->delete();
        return response()->json(['status'=>'success','message'=>'Event deleted']);
    }
}
