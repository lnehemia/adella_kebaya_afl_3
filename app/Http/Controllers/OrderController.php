<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::where('user_id', Auth::id())->latest()->get();
        $statusOptions = Order::getStatusOptions();

        return view('order.index', [
            'title' => 'Riwayat Pesanan',
            'orders' => $orders,
            'statusOptions' => $statusOptions,
        ]);
    }

    public function show($orderNumber)
    {
        $order = Order::where('order_number', $orderNumber)
        ->where('user_id', Auth::id())
        ->firstOrFail();

        $statusOptions = Order::getStatusOptions();

        return view('order.show', [
            'title' => 'Detail Pesanan ' . $orderNumber,
            'order' => $order,
            'statusOptions' => $statusOptions,
        ]);
    }

    public function checkoutForm(Request $request){
        $cart = session()->get('cart', []);
        $cartItems = [];
        $totalPrice = 0;

        if ($request->has('product') && $request->has('quantity')) {
            $productId = $request->product;
            $quantity = $request->quantity;
            
            $product = Product::find($productId);
            if ($product && $product->stock >= $quantity) {
                $cartItems[] = [
                    'id' => $product->id,
                    'name' => $product->name,
                    'price' => $product->price,
                    'image' => $product->image,
                    'image_url' => $product->image_url,
                    'quantity' => $quantity,
                    'subtotal' => $product->price * $quantity,
                    'max_stock' => $product->stock,
                    'is_direct_checkout' => true
                ];
                $totalPrice = $product->price * $quantity;
            }
        } else {
            foreach ($cart as $productId => $item) {
                $product = Product::find($productId);
                if ($product && $product->stock >= $item['quantity']) {
                    $cartItems[] = [
                        'id' => $product->id,
                        'name' => $product->name,
                        'price' => $product->price,
                        'image' => $product->image,
                        'image_url' => $product->image_url,
                        'quantity' => $item['quantity'],
                        'subtotal' => $product->price * $item['quantity'],
                        'max_stock' => $product->stock,
                        'is_direct_checkout' => false
                    ];
                    $totalPrice += $product->price * $item['quantity'];
                }
            }
        }

        if (empty($cartItems)) {
            return redirect()->route('cart.index')->with('error', 'Tidak ada produk yang valid untuk checkout.');
        }

        return view('order.checkout', [
            'title' => 'Checkout Pesanan',
            'cartItems' => $cartItems,
            'totalPrice' => $totalPrice,
            'user' => Auth::user(),
            'isDirectCheckout' => $request->has('product')
        ]);
    }

    public function checkout(Request $request){
        $cart = session()->get('cart', []);
        $totalAmount = 0;
        $orderProducts = [];

        if ($request->has('direct_products')) {
            foreach ($request->direct_products as $productId => $quantity) {
                $product = Product::find($productId);
                if ($product && $product->stock >= $quantity) {
                    $subtotal = $product->price * $quantity;
                    $totalAmount += $subtotal;
                    
                    $orderProducts[$productId] = [
                        'quantity' => $quantity,
                        'price' => $product->price
                    ];

                    $product->decrement('stock', $quantity);
                }
            }
        } else {
            foreach ($cart as $productId => $item) {
                $product = Product::find($productId);
                if ($product && $product->stock >= $item['quantity']) {
                    $subtotal = $product->price * $item['quantity'];
                    $totalAmount += $subtotal;
                    
                    $orderProducts[$productId] = [
                        'quantity' => $item['quantity'],
                        'price' => $product->price
                    ];

                    $product->decrement('stock', $item['quantity']);
                }
            }
        }

        if (empty($orderProducts)) {
            return redirect()->route('cart.index')->with('error', 'Tidak ada produk yang valid untuk checkout.');
        }

        $request->validate([
            'customer_name' => 'required|string|max:255',
            'customer_phone' => 'required|string|max:20',
            'customer_address' => 'required|string',
        ]);

        $order = Order::create([
            'order_number' => 'KBY-' . strtoupper(Str::random(3)) . '-' . time(),
            'user_id' => Auth::id(),
            'customer_name' => $request->customer_name,
            'customer_phone' => $request->customer_phone,
            'customer_address' => $request->customer_address,
            'status' => 'pending',
            'order_date' => now(),
            'total_amount' => $totalAmount,
        ]);

        $order->products()->sync($orderProducts);

        if (!$request->has('direct_products')) {
            session()->forget('cart');
        }

        return redirect()->route('pesanan.show', $order->order_number)
                        ->with('success', 'Pesanan berhasil dibuat! Silakan lakukan pembayaran.');
    }

    public function checkoutProduct(Product $product, Request $request)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1|max:' . $product->stock,
            'customer_name' => 'required|string|max:255',
            'customer_phone' => 'required|string|max:20',
            'customer_address' => 'required|string',
        ]);

        $quantity = $request->quantity;
        $totalAmount = $product->price * $quantity;

        $order = Order::create([
            'order_number' => 'KBY-' . strtoupper(Str::random(3)) . '-' . time(),
            'user_id' => Auth::id(),
            'customer_name' => $request->customer_name,
            'customer_phone' => $request->customer_phone,
            'customer_address' => $request->customer_address,
            'status' => 'pending',
            'order_date' => now(),
            'total_amount' => $totalAmount,
        ]);

        $order->products()->attach($product->id, [
            'quantity' => $quantity,
            'price' => $product->price
        ]);

        $product->decrement('stock', $quantity);

        return redirect()->route('pesanan.show', $order->order_number)
                        ->with('success', 'Pesanan berhasil dibuat!');
    }

    public function cancel(Order $order)
    {
        if ($order->user_id !== Auth::id()) {
            abort(403);
        }

        if (!$order->canBeCancelled()) {
            return redirect()->back()->with('error', 'Pesanan tidak dapat dibatalkan.');
        }

        foreach ($order->products as $product) {
            $product->increment('stock', $product->pivot->quantity);
        }

        $order->update(['status' => 'cancelled']);

        return redirect()->back()->with('success', 'Pesanan berhasil dibatalkan.');
    }
}