<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Apartment;
use App\Models\User;
use App\Models\Reservation;
use App\Models\Notification;

class DashboardController extends Controller {
    public function index() {
        $stats = [
            'total_apartments' => Apartment::count(),
            'total_users' => User::count(),
            'total_reservations' => Reservation::count(),
            'total_notifications' => Notification::count(),
        ];

        // Data for Histograms (Reservations by Month)
        $reservationsData = Reservation::selectRaw('strftime("%m", created_at) as month, count(*) as count')
            ->groupBy('month')
            ->orderBy('month')
            ->get()
            ->pluck('count', 'month')
            ->toArray();
        
        $months = ['01','02','03','04','05','06','07','08','09','10','11','12'];
        $chartData = [];
        foreach($months as $m) {
            $chartData[] = $reservationsData[$m] ?? 0;
        }

        // Data for Pie Chart (Apartment Status)
        $statusData = [
            Apartment::where('status', 'Libre')->count(),
            Apartment::where('status', 'Occupé')->count(),
        ];

        return view('admin.dashboard', compact('stats', 'chartData', 'statusData'));
    }
}
