<?php

namespace App\Http\Controllers;

use App\Models\Chambre;
use App\Models\Payment;
use App\Models\Reservation;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        return view('admin.dashboard', [
            'totalRooms' => Chambre::count(),
            'availableRooms' => Chambre::where('status', 'disponible')->count(),
            'totalReservations' => Reservation::count(),
            'confirmedReservations' => Reservation::where('status', 'confirmed')->count(),
            'cancelledReservations' => Reservation::where('status', 'cancelled')->count(),
            'totalRevenue' => Payment::where('status', 'paid')->sum('montant'),
        ]);
    }
}
