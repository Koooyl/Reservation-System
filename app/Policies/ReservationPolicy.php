<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Reservation;

class ReservationPolicy {
    public function view(User $user, Reservation $reservation) {
        return $user->hasRole('super_admin') || $user->id === $reservation->user_id || $user->role === $reservation->category . '_admin';
    }

    public function delete(User $user, Reservation $reservation) {
        if ($user->hasRole('super_admin')) return true;
        if ($user->role === $reservation->category . '_admin') return true;
        return $user->id === $reservation->user_id;
    }

    public function approve(User $user, Reservation $reservation) {
        if ($user->hasRole('super_admin')) return true;
        return $user->role === $reservation->category . '_admin';
    }
}
