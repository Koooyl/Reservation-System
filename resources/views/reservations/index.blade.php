@extends('layouts.app')

@section('content')
<div class="p-6">
    <h1 class="text-xl font-semibold mb-3">My Reservations</h1>

    @foreach($reservations as $r)
        <div class="p-4 border rounded mb-2">
            <strong>{{ $r->resource->name ?? 'Resource' }}</strong><br>
            {{ $r->start_time }} → {{ $r->end_time }}<br>
            Status: <span class="font-semibold">{{ ucfirst($r->status) }}</span>
        </div>
    @endforeach
</div>
@endsection
