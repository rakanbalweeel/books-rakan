<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $cart = Cart::where('user_id', Auth::id())->with('items.book')->first();

        if (!$cart || $cart->items->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Keranjang Anda kosong.');
        }

        return view('checkout.index', compact('cart'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'shipping_address' => 'required|string|max:500',
            'phone' => 'required|string|max:20',
            'notes' => 'nullable|string|max:500',
        ]);

        // Check if phone is already used by another user
        $phoneUsedByOther = Order::where('phone', $validated['phone'])
            ->where('user_id', '!=', Auth::id())
            ->exists();

        if ($phoneUsedByOther) {
            return back()->withErrors(['phone' => 'Nomor telepon ini sudah digunakan oleh pengguna lain.'])->withInput();
        }

        $cart = Cart::where('user_id', Auth::id())->with('items.book')->first();

        if (!$cart || $cart->items->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Keranjang Anda kosong.');
        }

        // Check stock availability
        foreach ($cart->items as $item) {
            if ($item->book->stock < $item->quantity) {
                return back()->with('error', "Stok buku \"{$item->book->title}\" tidak mencukupi. Tersedia: {$item->book->stock}");
            }
        }

        $order = null;

        DB::transaction(function () use ($validated, $cart, &$order) {
            $totalAmount = $cart->items->sum(function ($item) {
                return $item->book->price * $item->quantity;
            });

            $order = Order::create([
                'order_number' => Order::generateOrderNumber(),
                'user_id' => Auth::id(),
                'total_amount' => $totalAmount,
                'status' => 'pending',
                'shipping_address' => $validated['shipping_address'],
                'phone' => $validated['phone'],
                'payment_method' => 'cod',
                'notes' => $validated['notes'] ?? null,
            ]);

            foreach ($cart->items as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'book_id' => $item->book_id,
                    'quantity' => $item->quantity,
                    'price' => $item->book->price,
                    'subtotal' => $item->book->price * $item->quantity,
                ]);

                // Reduce stock
                $item->book->decrement('stock', $item->quantity);
            }

            // Clear cart
            $cart->items()->delete();
        });

        return redirect()->route('checkout.success', $order)->with('success', 'Pesanan berhasil dibuat!');
    }

    public function success(Order $order)
    {
        if ($order->user_id !== Auth::id()) {
            abort(403);
        }

        $order->load('items.book');

        return view('checkout.success', compact('order'));
    }

    public function directCheckout(Request $request, Book $book)
    {
        $validated = $request->validate([
            'quantity' => 'required|integer|min:1|max:' . $book->stock,
        ]);

        if (!$book->is_active || $book->stock < 1) {
            return back()->with('error', 'Buku tidak tersedia.');
        }

        $quantity = $validated['quantity'];

        return view('checkout.direct', compact('book', 'quantity'));
    }

    public function storeDirect(Request $request, Book $book)
    {
        $validated = $request->validate([
            'quantity' => 'required|integer|min:1',
            'shipping_address' => 'required|string|max:500',
            'phone' => 'required|string|max:20',
            'notes' => 'nullable|string|max:500',
        ]);

        // Check if phone is already used by another user
        $phoneUsedByOther = Order::where('phone', $validated['phone'])
            ->where('user_id', '!=', Auth::id())
            ->exists();

        if ($phoneUsedByOther) {
            return back()->withErrors(['phone' => 'Nomor telepon ini sudah digunakan oleh pengguna lain.'])->withInput();
        }

        if ($book->stock < $validated['quantity']) {
            return back()->with('error', "Stok buku \"{$book->title}\" tidak mencukupi. Tersedia: {$book->stock}");
        }

        $order = null;

        DB::transaction(function () use ($validated, $book, &$order) {
            $quantity = $validated['quantity'];
            $subtotal = $book->price * $quantity;

            $order = Order::create([
                'order_number' => Order::generateOrderNumber(),
                'user_id' => Auth::id(),
                'total_amount' => $subtotal,
                'status' => 'pending',
                'shipping_address' => $validated['shipping_address'],
                'phone' => $validated['phone'],
                'payment_method' => 'cod',
                'notes' => $validated['notes'] ?? null,
            ]);

            OrderItem::create([
                'order_id' => $order->id,
                'book_id' => $book->id,
                'quantity' => $quantity,
                'price' => $book->price,
                'subtotal' => $subtotal,
            ]);

            $book->decrement('stock', $quantity);
        });

        return redirect()->route('checkout.success', $order)->with('success', 'Pesanan berhasil dibuat!');
    }
}
