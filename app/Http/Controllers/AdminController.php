<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\Order;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AdminController extends Controller
{
    public function dashboard()
    {
        $stats = [
            'total_products' => Product::count(),
            'total_categories' => Category::count(),
            'total_orders' => Order::count(),
            'total_users' => User::where('role', 'user')->count(),
        ];

        return view('admin.dashboard', [
            'title' => 'Dashboard Admin',
            'stats' => $stats
        ]);
    }

    public function products()
    {
        $products = Product::with('category')->paginate(10);

        return view('admin.products.index', [
            'title' => 'Manajemen Produk',
            'products' => $products
        ]);
    }

    public function createProduct()
    {
        $categories = Category::all();

        return view('admin.products.create', [
            'title' => 'Tambah Produk',
            'categories' => $categories
        ]);
    }

    public function storeProduct(Request $request){
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'category_id' => 'required|exists:categories,id',
            'description' => 'required|string',
            'stock' => 'required|integer|min:0',
            'is_available' => 'boolean',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('products', 'public');
            $validated['image'] = $imagePath;
        }

        $validated['is_available'] = $request->has('is_available');

        Product::create($validated);

        return redirect()->route('admin.products.index')->with('success', 'Produk berhasil ditambahkan.');
    }

    public function editProduct(Product $product)
    {
        $categories = Category::all();

        return view('admin.products.edit', [
            'title' => 'Edit Produk',
            'product' => $product,
            'categories' => $categories
        ]);
    }

    public function updateProduct(Request $request, Product $product)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'category_id' => 'required|exists:categories,id',
            'description' => 'required|string',
            'stock' => 'required|integer|min:0',
            'is_available' => 'boolean',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        if ($request->hasFile('image')) {
            if ($product->image && Storage::disk('public')->exists($product->image)) {
                Storage::disk('public')->delete($product->image);
            }
            
            $imagePath = $request->file('image')->store('products', 'public');
            $validated['image'] = $imagePath;
        } else {
            $validated['image'] = $product->image;
        }

        $validated['is_available'] = $request->has('is_available');

        $product->update($validated);

        return redirect()->route('admin.products.index')->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroyProduct(Product $product)
    {
        if ($product->image && Storage::disk('public')->exists($product->image)) {
            Storage::disk('public')->delete($product->image);
        }

        $product->delete();

        return redirect()->route('admin.products.index')->with('success', 'Produk berhasil dihapus.');
    }

    public function categories()
    {
        $categories = Category::withCount('products')->paginate(10);

        return view('admin.categories.index', [
            'title' => 'Manajemen Kategori',
            'categories' => $categories
        ]);
    }

    public function createCategory()
    {
        return view('admin.categories.create', [
            'title' => 'Tambah Kategori'
        ]);
    }

    public function storeCategory(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:categories,name',
            'description' => 'nullable|string'
        ]);

        Category::create($validated);

        return redirect()->route('admin.categories.index')->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function editCategory(Category $category)
    {
        return view('admin.categories.edit', [
            'title' => 'Edit Kategori',
            'category' => $category
        ]);
    }

    public function updateCategory(Request $request, Category $category)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:categories,name,' . $category->id,
            'description' => 'nullable|string'
        ]);

        $category->update($validated);

        return redirect()->route('admin.categories.index')->with('success', 'Kategori berhasil diperbarui.');
    }

    public function destroyCategory(Category $category)
    {
        $category->delete();

        return redirect()->route('admin.categories.index')->with('success', 'Kategori berhasil dihapus.');
    }

    public function orders()
    {
        $orders = Order::with(['user', 'products'])->latest()->paginate(10);
        $statusOptions = Order::getStatusOptions();

        return view('admin.orders.index', [
            'title' => 'Manajemen Pesanan',
            'orders' => $orders,
            'statusOptions' => $statusOptions,
        ]);
    }

    public function updateOrderStatus(Request $request, Order $order)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,processing,shipping,completed,cancelled'
        ]);

        $order->update($validated);

        return redirect()->route('admin.orders.index')->with('success', 'Status pesanan berhasil diperbarui.');
    }

    public function createOrder()
    {
        $products = Product::where('is_available', true)->where('stock', '>', 0)->get();
        
        return view('admin.orders.create', [
            'title' => 'Tambah Pesanan',
            'products' => $products
        ]);
    }

    public function storeOrder(Request $request)
    {
        $request->validate([
            'customer_name' => 'required|string|max:255',
            'customer_phone' => 'required|string|max:20',
            'customer_address' => 'required|string',
            'products' => 'required|array|min:1',
            'products.*.id' => 'required|exists:products,id',
            'products.*.quantity' => 'required|integer|min:1'
        ]);

        $totalAmount = 0;
        $orderProducts = [];

        foreach ($request->products as $item) {
            $product = Product::find($item['id']);
            if ($product && $product->stock >= $item['quantity']) {
                $subtotal = $product->price * $item['quantity'];
                $totalAmount += $subtotal;
                
                $orderProducts[$product->id] = [
                    'quantity' => $item['quantity'],
                    'price' => $product->price
                ];

                $product->decrement('stock', $item['quantity']);
            }
        }

        if (empty($orderProducts)) {
            return redirect()->back()->with('error', 'Tidak ada produk yang valid.');
        }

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

        return redirect()->route('admin.orders.index')->with('success', 'Pesanan berhasil dibuat!');
    }

    public function showOrder(Order $order){
        $statusOptions = Order::getStatusOptions();

        return view('admin.orders.show', [
            'title' => 'Detail Pesanan ' . $order->order_number,
            'order' => $order,
            'statusOptions' => $statusOptions,
        ]);
    }
}