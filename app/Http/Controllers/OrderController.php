<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index()
    {
        // Ambil semua order (latest) beserta user
        $orders = Order::with('user')->latest()->paginate(20);
        return view('admin.orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        $order->load('items.barang','user');
        return view('admin.orders.show', compact('order'));
    }

    /**
     * Saat user upload bukti pembayaran, admin bisa konfirmasi
     */
    public function confirmPayment(Request $request, Order $order)
    {
        // optional: cek dulu status
        if (!$order) abort(404);

        $order->status = 'paid';           // atau 'processing' sesuai flow
        $order->payment_confirmed_at = now();
        $order->save();

        // (opsional) notify user via email / notification

        return redirect()->route('admin.orders.show', $order)
                         ->with('success','Pembayaran dikonfirmasi.');
    }

    /**
     * Update status (admin)
     * body: status => string
     */
    public function updateStatus(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|in:pending,paid,processing,shipped,completed,cancelled'
        ]);

        $order->status = $request->status;
        $order->save();

        return redirect()->route('admin.orders.show', $order)
                         ->with('success','Status pesanan diupdate.');
    }

    public function destroy(Order $order)
    {
        $order->delete();
        return redirect()->route('admin.orders.index')->with('success','Pesanan dihapus.');
    }
}
