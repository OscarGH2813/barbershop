<?php

namespace App\Http\Controllers\Api\Admin;

use App\Enums\AppointmentStatus;
use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Barber;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(): JsonResponse
    {
        $today     = today();
        $thisMonth = now()->startOfMonth();

        return response()->json([
            'stats' => [
                'total_clients' => User::role('client')->count(),
                'total_barbers' => Barber::count(),

                'appointments_today'    => Appointment::whereDate('starts_at', $today)->count(),
                'appointments_month'    => Appointment::where('starts_at', '>=', $thisMonth)->count(),
                'appointments_pending'  => Appointment::where('status', AppointmentStatus::Pending->value)->count(),

                'revenue_today' => Appointment::whereDate('starts_at', $today)
                    ->where('status', AppointmentStatus::Completed->value)
                    ->sum('final_price'),

                'revenue_month' => Appointment::where('starts_at', '>=', $thisMonth)
                    ->where('status', AppointmentStatus::Completed->value)
                    ->sum('final_price'),
            ],

            // Últimas 5 citas del día
            'today_appointments' => Appointment::with(['client', 'barber.user', 'service'])
                ->whereDate('starts_at', $today)
                ->orderBy('starts_at')
                ->limit(10)
                ->get()
                ->map(fn($a) => [
                    'id'         => $a->id,
                    'client'     => $a->client->name,
                    'barber'     => $a->barber->user->name,
                    'service'    => $a->service->name,
                    'starts_at'  => $a->starts_at->format('H:i'),
                    'status'     => $a->status->value,
                    'final_price'=> (float) $a->final_price,
                ]),
        ]);
    }
}
