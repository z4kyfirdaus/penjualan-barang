<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Barang;
use App\Models\Member;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();

        if ($user->role === 'admin') {
            $users   = User::count();
            $members = Member::count();
            $barangs = Barang::count();

            // Tambahan pesanan
            $totalOrders    = Order::count();
            $pendingOrders  = Order::where('status', 'pending')->count();
            $completedOrders = Order::where('status', 'completed')->count();
            $latestOrders   = Order::latest()->take(5)->get();

            return view('admin.dashboard', compact(
                'users',
                'members',
                'barangs',
                'totalOrders',
                'pendingOrders',
                'completedOrders',
                'latestOrders'
            ));
        }

        if ($user->role === 'user') {
            $barangs = Barang::count();

            // Tambahan: pesanan milik user
            $myOrders = Order::where('user_id', $user->id)->latest()->take(5)->get();

            return view('users.dashboard', compact('barangs', 'myOrders'));
        }

        Auth::logout();
        return redirect()->route('login')->withErrors('Role tidak valid.');
    }
}
