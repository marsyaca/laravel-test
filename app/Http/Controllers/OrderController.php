<?php

namespace App\Http\Controllers;

use App\Models\Member;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index()
    {
        $products = Product::where('stock', '>', 0)->orderBy('name', 'asc')->get();
        $members  = Member::orderBy('name', 'asc')->get();

        return view('orders.index', compact('products', 'members'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'member_id'          => 'nullable|exists:members,id',
            'paid_amount'        => 'required|numeric|min:0',
            'items'              => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.qty'        => 'required|integer|min:1',
        ]);

        DB::beginTransaction();
        try {
            $totalPrice = 0;
            $preparedItems = [];

            foreach ($request->items as $item) {
                $product = Product::lockForUpdate()->findOrFail($item['product_id']);

                if ($product->stock < $item['qty']) {
                    DB::rollBack();
                    return back()->withErrors(['stock' => "Stok produk {$product->name} tidak mencukupi (sisa: {$product->stock})."]);
                }

                $subtotal = $product->price * $item['qty'];
                $totalPrice += $subtotal;

                $preparedItems[] = [
                    'product'  => $product,
                    'qty'      => $item['qty'],
                    'subtotal' => $subtotal,
                ];
            }

            if ($request->paid_amount < $totalPrice) {
                DB::rollBack();
                return back()->withErrors(['paid_amount' => 'Jumlah bayar kurang dari total belanja!']);
            }

            $invoice = 'INV-' . date('YmdHis') . '-' . rand(100, 999);

            $order = Order::create([
                'invoice'       => $invoice,
                'member_id'     => $request->member_id,
                'user_id'       => Auth::id(),
                'total_price'   => $totalPrice,
                'paid_amount'   => $request->paid_amount,
                'change_amount' => $request->paid_amount - $totalPrice,
            ]);

            foreach ($preparedItems as $row) {
                OrderItem::create([
                    'order_id'     => $order->id,
                    'product_id'   => $row['product']->id,
                    'product_name' => $row['product']->name,
                    'price'        => $row['product']->price,
                    'qty'          => $row['qty'],
                    'subtotal'     => $row['subtotal'],
                ]);

                $row['product']->decrement('stock', $row['qty']);
            }

            DB::commit();

            return redirect()->route('orders.show', $order->id)
                ->with(['success' => "Transaksi {$invoice} berhasil disimpan!"]);
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Terjadi kesalahan: ' . $e->getMessage()]);
        }
    }

    public function history()
    {
        return view('orders.history');
    }

    public function apiHistory()
    {
        $orders = Order::with(['member', 'user'])->latest()->get()->map(function ($order) {
            return [
                'id'            => $order->id,
                'invoice'       => $order->invoice,
                'member_name'   => $order->member->name ?? 'Umum',
                'cashier_name'  => $order->user->name ?? 'Admin',
                'total_price'   => $order->total_price,
                'paid_amount'   => $order->paid_amount,
                'change_amount' => $order->change_amount,
                'created_at'    => $order->created_at->format('Y-m-d H:i'),
            ];
        });

        return response()->json($orders);
    }

    public function show(string $id)
    {
        $order = Order::with(['member', 'user', 'items'])->findOrFail($id);
        return view('orders.show', compact('order'));
    }

    public function destroy(string $id)
    {
        $order = Order::findOrFail($id);
        $order->delete();

        return response()->json([
            'success' => true,
            'message' => 'Riwayat transaksi berhasil dihapus!'
        ]);
    }
}