@extends('layouts.app')
@section('content')
<div class="max-w-3xl mx-auto p-4">
  <div class="bg-white p-4 rounded shadow">
    <h2 class="text-xl font-semibold">{{ $resource->name }}</h2>
    <p class="text-sm text-gray-600">{{ $resource->meta['plate'] ?? '' }} • Driver: {{ $resource->meta['driver'] ?? 'Unassigned' }}</p>

    <form action="{{ route('reservations.store') }}" method="POST" class="mt-4 space-y-3">
      @csrf
      <input type="hidden" name="resource_id" value="{{ $resource->id }}">
      <input type="hidden" name="category" value="{{ $resource->category }}">

      <div>
        <label class="block text-sm">Start</label>
        <input type="datetime-local" name="start_time" required class="w-full border rounded px-3 py-2" />
      </div>

      <div>
        <label class="block text-sm">End</label>
        <input type="datetime-local" name="end_time" required class="w-full border rounded px-3 py-2" />
      </div>

      <div>
        <label class="block text-sm">Destination</label>
        <input name="destination" class="w-full border rounded px-3 py-2" />
      </div>

      <div>
        <label class="block text-sm">Purpose</label>
        <input name="purpose" class="w-full border rounded px-3 py-2" />
      </div>

      <div>
        <label class="block text-sm">Driver (optional)</label>
        <input name="driver_assigned" value="{{ $resource->meta['driver'] ?? '' }}" class="w-full border rounded px-3 py-2" />
      </div>

      <div>
        <label class="block text-sm">Passengers</label>
        <input type="number" name="passenger_count" min="0" class="w-full border rounded px-3 py-2" />
      </div>

      <div class="flex gap-2">
        <button class="px-4 py-2 bg-[#4A90E2] text-white rounded">Request Reservation</button>
        <a href="{{ route('resources.index', $resource->category) }}" class="px-4 py-2 border rounded">Back</a>
      </div>
    </form>
  </div>
</div>
@endsection
