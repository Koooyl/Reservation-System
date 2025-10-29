@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto bg-white rounded-xl shadow p-6">
    <h1 class="text-2xl font-bold mb-4 text-gray-800">
        LRMDS Meeting Room — {{ $resource->name }}
    </h1>

    <form action="{{ route('reservations.lrm.store') }}" method="POST" class="space-y-5">
        @csrf

        <input type="hidden" name="resource_id" value="{{ $resource->id }}">
        <input type="hidden" name="category" value="lrm">

        <div>
            <label class="block text-sm font-medium mb-1">Meeting Title</label>
            <input type="text" name="title" class="w-full border rounded-lg px-3 py-2" required>
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium mb-1">Start Date & Time</label>
                <input type="datetime-local" name="start_time" class="w-full border rounded-lg px-3 py-2" required>
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">End Date & Time</label>
                <input type="datetime-local" name="end_time" class="w-full border rounded-lg px-3 py-2" required>
            </div>
        </div>

        <div>
            <label class="block text-sm font-medium mb-1">Additional Notes (Optional)</label>
            <textarea name="notes" class="w-full border rounded-lg px-3 py-2"></textarea>
        </div>

        <button class="w-full bg-green-600 text-white py-2 rounded-lg hover:bg-green-700 font-medium">
            Submit Reservation (Pending Approval)
        </button>
    </form>
</div>
@endsection
