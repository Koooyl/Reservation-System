@extends('layouts.app')

@section('content')
<div class="px-6 py-8">

    <h1 class="text-3xl font-bold text-gray-800 mb-6">
        {{ ucfirst($category) }} Reservation
    </h1>

    @if($resources->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($resources as $resource)
                <div class="bg-white border rounded-xl shadow-sm hover:shadow-md transition p-5">
                    <h3 class="text-xl font-semibold text-gray-900 mb-2">
                        {{ $resource->name }}
                    </h3>

                    @if($resource->description)
                        <p class="text-gray-600 text-sm mb-4">
                            {{ $resource->description }}
                        </p>
                    @endif

                    <a href="
                        @if($category === 'car')
                            {{ route('reservations.car.create', $resource->id) }}
                        @elseif($category === 'lrm')
                            {{ route('reservations.lrm.create', $resource->id) }}
                        @else
                            {{ route('reservations.hall.create', $resource->id) }}
                        @endif
                    "
                    class="inline-block bg-blue-600 text-white text-sm font-medium px-4 py-2 rounded-lg hover:bg-blue-700">
                        Reserve Schedule
                    </a>

                </div>
            @endforeach
        </div>
    @else
        <div class="p-6 bg-yellow-50 border-l-4 border-yellow-400 rounded">
            <p class="text-yellow-700">No resources available for this category.</p>
        </div>
    @endif
