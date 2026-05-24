<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Customer;
use App\Models\Service;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::with(['customer', 'service'])->latest()->get();
        return view('orders.index', compact('orders'));
    }

    public function create()
    {
        $customers = Customer::all();
        $services = Service::all();
        return view('orders.create', compact('customers', 'services'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'customer_id' => 'required',
            'service_id'  => 'required',
            'berat_kg'    => 'required|numeric',
            'tanggal_masuk' => 'required|date',
        ]);

        $service = Service::find($request->service_id);
        $total = $service->harga_per_kg * $request->berat_kg;

        Order::create([
            'customer_id'   => $request->customer_id,
            'service_id'    => $request->service_id,
            'berat_kg'      => $request->berat_kg,
            'total_harga'   => $total,
            'status'        => 'antrian',
            'tanggal_masuk' => $request->tanggal_masuk,
            'catatan'       => $request->catatan,
        ]);

        return redirect()->route('orders.index')->with('success', 'Order berhasil ditambahkan!');
    }

    public function updateStatus(Request $request, Order $order)
    {
        $order->update(['status' => $request->status]);
        return back()->with('success', 'Status berhasil diupdate!');
    }

    public function destroy(Order $order)
    {
        $order->delete();
        return redirect()->route('orders.index')->with('success', 'Order berhasil dihapus!');
    }
}