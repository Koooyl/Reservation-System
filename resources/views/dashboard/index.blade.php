@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto p-4">
  <h1 class="text-2xl font-semibold mb-6">Dashboard Schedule</h1>

  <!-- Calendar Container -->
  <div id="calendar"></div>

  <!-- Quick Stats -->
  <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-8">
    <div class="p-4 bg-white rounded shadow">
      <h2 class="font-bold">Car Service</h2>
      <p class="text-gray-500 text-sm">Total Reservations</p>
      <div class="mt-2 text-lg font-medium">{{ $counts['car'] }}</div>
    </div>

    <div class="p-4 bg-white rounded shadow">
      <h2 class="font-bold">LRMDS Rooms</h2>
      <p class="text-gray-500 text-sm">Total Reservations</p>
      <div class="mt-2 text-lg font-medium">{{ $counts['lrm'] }}</div>
    </div>

    <div class="p-4 bg-white rounded shadow">
      <h2 class="font-bold">Conference Hall</h2>
      <p class="text-gray-500 text-sm">Total Reservations</p>
      <div class="mt-2 text-lg font-medium">{{ $counts['conference'] }}</div>
    </div>
  </div>
</div>

<!-- FullCalendar Script -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.4/index.global.min.css">
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.4/index.global.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var calendar = new FullCalendar.Calendar(document.getElementById('calendar'), {
        initialView: 'dayGridMonth',
        height: "auto",
        events: @json($events),
    });
    calendar.render();
});
</script>
@endsection
