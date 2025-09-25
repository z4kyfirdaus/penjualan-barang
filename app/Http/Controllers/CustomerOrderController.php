<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Barang;

class CustomerOrderController extends Controller
{
    // tampilkan riwayat pesanan user
    public function index()
    {
        $orders = Order::where('user_id', Auth::id())->with('items.barang')->latest()->paginate(10);
        return view('users.orders.index', compact('orders'));
    }

    // form pilih / custom produk
    public function create(Request $request)
    {
        // optional: kalau ingin langsung ke product specific: ?barang_id=1
        $barangs = Barang::all();
        return view('users.orders.create', compact('barangs'));
    }

    // simpan pesanan (checkout)
    public function store(Request $request)
    {
        $request->validate([
            'barang_id' => 'required|exists:barangs,id',
            'quantity'  => 'required|integer|min:1',
            'shipping_address' => 'nullable|string|max:1000',
            'notes' => 'nullable|string|max:1000',
            'custom_text' => 'nullable|string|max:500',
        ]);

        $barang = Barang::findOrFail($request->barang_id);
        $quantity = (int)$request->quantity;
        $price = $barang->harga; // atau harga dasar
        $total = $price * $quantity;

        DB::beginTransaction();
        try {
            $order = Order::create([
                'user_id' => Auth::id(),
                'total' => $total,
                'status' => 'pending', // initial
                'shipping_address' => $request->shipping_address,
                'notes' => $request->notes,
            ]);

            OrderItem::create([
                'order_id' => $order->id,
                'barang_id' => $barang->id,
                'quantity' => $quantity,
                'price' => $price,
            ]);

            // save custom info in order->notes or add separate column if mau
            if ($request->filled('custom_text')) {
                $order->notes = ($order->notes ? $order->notes."\n" : '')."Custom: ".$request->custom_text;
                $order->save();
            }

            DB::commit();
            return redirect()->route('users.orders.show', $order->id)
                             ->with('success','Pesanan berhasil dibuat. Silakan lakukan pembayaran.');
        } catch (\Throwable $e) {
            DB::rollBack();
            return back()->withErrors('Gagal membuat pesanan: '.$e->getMessage())->withInput();
        }
    }

    // tampil detail pesanan (user)
    public function show(Order $order)
    {
        // pastikan user owner
        if ($order->user_id !== Auth::id()) abort(403);
        $order->load('items.barang');
        return view('users.orders.show', compact('order'));
    }

    // upload file desain (opsional)
    public function uploadDesign(Request $request, Order $order)
    {
        if ($order->user_id !== Auth::id()) abort(403);

        $request->validate([
            'design' => 'required|file|mimes:jpg,jpeg,png,pdf|max:5120'
        ]);

        $path = $request->file('design')->store('designs', 'public'); // storage/app/public/designs
        $order->design = $path; // pastikan kolom `design` ada di migration
        $order->save();

        return redirect()->route('users.orders.show', $order->id)->with('success','Desain berhasil diunggah.');
    }

    // upload bukti pembayaran (pembayaran manual)
    public function uploadPaymentProof(Request $request, Order $order)
    {
        if ($order->user_id !== Auth::id()) abort(403);

        $request->validate([
            'payment_proof' => 'required|file|mimes:jpg,jpeg,png,pdf|max:5120'
        ]);

        $path = $request->file('payment_proof')->store('payments', 'public');
        $order->payment_proof = $path;
        $order->status = 'pending_confirmation'; // admin will confirm
        $order->save();

        return redirect()->route('users.orders.show', $order->id)->with('success','Bukti pembayaran berhasil diunggah. Menunggu konfirmasi admin.');
    }
}
