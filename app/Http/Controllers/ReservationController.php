<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use App\Models\Resource;
use Illuminate\Support\Collection;
use App\Http\Requests\CarReservationRequest;
use App\Http\Requests\LrmReservationRequest;
use App\Http\Requests\HallReservationRequest;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Carbon\Carbon;

class ReservationController extends Controller {
    public function dashboard()
{
    $reservations = Reservation::select('id', 'category', 'start_time', 'end_time', 'purpose')
        ->get()
        ->map(function($r){
            return [
                'title' => ucfirst($r->category) . ': ' . $r->purpose,
                'start' => $r->start_time,
                'end'   => $r->end_time,
            ];
        });

    return view('dashboard.index', [
        'events' => $reservations,
        'counts' => [
            'car' => Reservation::where('category', 'car')->count(),
            'lrm' => Reservation::where('category', 'lrm')->count(),
            'conference' => Reservation::where('category', 'conference')->count(),
        ],
    ]);
}





   public function index()
{
    // Get reservations grouped by category
    $carReservations = Reservation::where('category', 'car')
        ->orderBy('created_at', 'desc')->get();

    $lrmReservations = Reservation::where('category', 'lrm')
        ->orderBy('created_at', 'desc')->get();

    $confReservations = Reservation::where('category', 'conference')
        ->orderBy('created_at', 'desc')->get();

    // Counts for the cards
    $counts = [
        'car' => $carReservations->count(),
        'lrm' => $lrmReservations->count(),
        'conference' => $confReservations->count(),
    ];

    return view('dashboard', compact(
        'carReservations',
        'lrmReservations',
        'confReservations',
        'counts'
    ));
}


public function cancel(Reservation $reservation)
{
    if ($reservation->user_id != auth()->id() || $reservation->status != 'pending') {
        abort(403);
    }

    $reservation->update(['status' => 'cancelled']);

    return redirect()->route('dashboard')->with('success', 'Reservation cancelled.');
}





public function createCar(Resource $resource)
{
    $events = Reservation::where('resource_id', $resource->id)
        ->select('title', 'start_time as start', 'end_time as end')
        ->get();

    return view('reservations.car.create', compact('resource', 'events'));
}

public function createLrm(Resource $resource)
{
    $events = Reservation::where('resource_id', $resource->id)
        ->select('title', 'start_time as start', 'end_time as end')
        ->get();

    $timeSlots = [
        '08:00 - 10:00',
        '10:00 - 12:00',
        '13:00 - 15:00',
        '15:00 - 17:00',
    ];

    return view('reservations.lrm.create', compact('resource', 'timeSlots', 'events'));
}

public function createHall(Resource $resource)
{
    $events = Reservation::where('resource_id', $resource->id)
        ->select('title', 'start_time as start', 'end_time as end')
        ->get();

    $timeSlots = [
        '08:00 - 12:00',
        '13:00 - 17:00',
        'Whole Day (8 AM - 5 PM)',
    ];

    return view('reservations.hall.create', compact('resource', 'timeSlots', 'events'));
}






    public function store(Request $request) {
        $data = $request->validate([
            'resource_id' => 'required|exists:resources,id',
            'category' => 'required|in:car,lrm,conference',
            'start_time' => 'required|date',
            'end_time' => 'required|date|after:start_time',
            'title'=>'nullable|string|max:255',
            'notes'=>'nullable|string',
            // car fields
            'destination'=>'nullable|string',
            'purpose'=>'nullable|string',
            'driver_assigned'=>'nullable|string',
            'passenger_count'=>'nullable|integer|min:0',
        ]);

        // prevent past reservation
        if (Carbon::parse($data['start_time'])->lt(now())) {
            throw ValidationException::withMessages(['start_time'=>'Cannot reserve in the past.']);
        }

        // ensure resource category matches submitted category
        $resource = Resource::findOrFail($data['resource_id']);
        if ($resource->category !== $data['category']) {
            throw ValidationException::withMessages(['resource_id'=>'Selected resource does not belong to chosen category.']);
        }

        // conflict check: same resource overlapping
        $conflict = Reservation::where('resource_id', $data['resource_id'])
            ->where(function($q) use ($data) {
                $q->whereBetween('start_time', [$data['start_time'], $data['end_time']])
                  ->orWhereBetween('end_time', [$data['start_time'], $data['end_time']])
                  ->orWhere(function($q2) use ($data){
                      $q2->where('start_time','<=',$data['start_time'])
                         ->where('end_time','>=',$data['end_time']);
                  });
            })->whereIn('status',['pending','approved'])->exists();

        if ($conflict) {
            throw ValidationException::withMessages(['conflict'=>'Resource already booked for that time.']);
        }

        $data['user_id'] = auth()->id();
        // status 'pending' so admin approves for all categories
        $data['status'] = 'pending';

        $reservation = Reservation::create($data);

        return redirect()->route('reservations.index')->with('success','Reservation submitted and pending approval.');
    }


// -------------------------
// STORE LOGIC FOR DIFFERENT CATEGORIES
// -------------------------

    public function storeCar(CarReservationRequest $request)
{
    return $this->createReservation($request->validated(), 'car');
}

public function storeLrm(LrmReservationRequest $request)
{
    return $this->createReservation($request->validated(), 'lrm');
}

public function storeHall(HallReservationRequest $request)
{
    return $this->createReservation($request->validated(), 'conference');
}

private function createReservation(array $data, $category)
{
    $resource = Resource::findOrFail($data['resource_id']);

    // ensures user isn't booking resource outside its category
    if ($resource->category !== $category) {
        return back()->withErrors(['resource_id' => 'Invalid resource category.']);
    }

    // check conflict
    $conflict = Reservation::where('resource_id', $data['resource_id'])
        ->where(function($q) use ($data) {
            $q->whereBetween('start_time', [$data['start_time'], $data['end_time']])
              ->orWhereBetween('end_time', [$data['start_time'], $data['end_time']])
              ->orWhere(function($q2) use ($data){
                  $q2->where('start_time', '<=', $data['start_time'])
                     ->where('end_time', '>=', $data['end_time']);
              });
        })
        ->whereIn('status', ['pending','approved'])
        ->exists();

    if ($conflict) {
        return back()->withErrors(['conflict' => 'Resource is already booked for selected time.']);
    }

    $data['category'] = $category;
    $data['user_id'] = auth()->id();
    $data['status'] = 'pending';

    Reservation::create($data);

    return redirect()->route('reservations.index')
        ->with('success', 'Reservation submitted and pending admin approval.');
}

    public function show(Reservation $reservation) {
        $this->authorize('view', $reservation);
        return view('reservations.show', compact('reservation'));
    }

    public function destroy(Reservation $reservation) {
        $this->authorize('delete', $reservation);
        $reservation->update(['status'=>'cancelled']);
        return back()->with('success','Reservation cancelled.');
    }
}
