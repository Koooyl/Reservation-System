<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use Illuminate\Http\Request;

class ApprovalController extends Controller {
    // authorize via policy (can:approve)
    public function approve(Reservation $reservation) {
        // policy ensures admin can approve this reservation
        $reservation->update(['status'=>'approved']);
        return back()->with('success','Reservation approved.');
    }

    public function reject(Reservation $reservation) {
        $reservation->update(['status'=>'rejected']);
        return back()->with('success','Reservation rejected.');
    }
}
