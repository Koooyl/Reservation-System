@extends('layouts.app')
@section('content')
<div class="max-w-5xl mx-auto p-4">
  <h2 class="text-xl font-semibold mb-4">Pending Reservations ({{ ucfirst($category) }})</h2>

  <div class="bg-white rounded shadow p-4">
    <table class="w-full">
      <thead>
        <tr class="text-left text-sm text-gray-600">
          <th>Title</th><th>User</th><th>Resource</th><th>Time</th><th>Details</th><th>Actions</th>
        </tr>
      </thead>
      <tbody>
        @foreach($reservations as $r)
        <tr class="border-t">
          <td>{{ $r->title ?? '—' }}</td>
          <td>{{ $r->user->name }}</td>
          <td>{{ $r->resource->name }}</td>
          <td>{{ $r->start_time->format('M d H:i') }} — {{ $r->end_time->format('H:i') }}</td>
          <td class="text-sm text-gray-600">
            @if($r->category === 'car')
              <div>Dest: {{ $r->destination }}</div>
              <div>Purpose: {{ $r->purpose }}</div>
              <div>Driver: {{ $r->driver_assigned }}</div>
            @endif
          </td>
          <td>
            <form action="{{ route('reservations.approve', $r) }}" method="POST" class="inline">@csrf<button class="px-3 py-1 bg-green-600 text-white rounded">Approve</button></form>
            <form action="{{ route('reservations.reject', $r) }}" method="POST" class="inline">@csrf<button class="px-3 py-1 bg-red-600 text-white rounded">Reject</button></form>
          </td>
        </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</div>
@endsection
