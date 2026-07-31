<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $devices = $user->devices;

        $stats = [
            'total_devices' => $devices->count(),
            'online_devices' => $devices->where('status', 'connected')->count(),
            'offline_devices' => $devices->where('status', '!=', 'connected')->count(),
            'active_campaigns' => $user->campaigns()->where('status', 'running')->count(),
            'total_messages' => $user->campaigns()
                ->withCount('logs')
                ->get()
                ->sum('logs_count'),
        ];

        $recentDevices = $devices->sortByDesc('last_connected_at')->take(5);

        return view('dashboard', [
            'stats' => $stats,
            'recentDevices' => $recentDevices,
        ]);
    }
}
