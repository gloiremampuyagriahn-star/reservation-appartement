<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use App\Models\Reservation;
use Illuminate\Http\Request;

class NotificationController extends Controller {
    public function index() {
        $notifications = Notification::orderBy('created_at', 'desc')->get();
        $unread_reservations = Reservation::with('apartment')->where('is_read', false)->get();
        return view('admin.notifications.index', compact('notifications', 'unread_reservations'));
    }
}
