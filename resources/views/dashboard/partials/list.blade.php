@if($list->count() == 0)
    <p class="text-gray-500">No reservations found.</p>
@else
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($list as $res)
            <div class="p-5 rounded-xl border shadow-sm bg-white hover:shadow-md transition">
                
                <p class="text-sm text-gray-500 mb-1">
                    {{ ucfirst($res->category) }} Reservation
                </p>

                <h2 class="text-lg font-semibold">{{ $res->resource->name ?? 'Resource' }}</h2>

                <p class="text-gray-700 mt-2 text-sm">
                    {{ date('M d, Y h:i A', strtotime($res->start_time)) }} → 
                    {{ date('M d, Y h:i A', strtotime($res->end_time)) }}
                </p>

                <p class="text-xs mt-2">
                    Status:
                    <span class="font-semibold 
                        @if($res->status=='pending') text-yellow-600 
                        @elseif($res->status=='approved') text-green-600 
                        @elseif($res->status=='rejected') text-red-600 
                        @else text-gray-600 @endif">
                        {{ ucfirst($res->status) }}
                    </span>
                </p>
            </div>
        @endforeach
    </div>
@endif
