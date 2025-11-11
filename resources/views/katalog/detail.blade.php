@extends('layouts.app')

@section('title', 'Detail Kebaya')

@section('content')
    <div class="row">
        <div class="col-md-6">
            <img src="{{ $product->image_url }}" class="img-fluid rounded shadow" alt="{{ $product->name }}">
        </div>
        <div class="col-md-6">
            <h2 class="fw-bold text mb-3">{{ $product->name }}</h2>
            <span class="badge bg mb-3">{{ $category->name }}</span>
            <p class="text-muted mb-4">{{ $product->description }}</p>

            <div class="mb-4">
                <h3 class="text fw-bold">Rp {{ number_format($product->price, 0, ',', '.') }}</h3>
                <small class="text-muted">Stok: {{ $product->stock }} pcs</small>
            </div>

            @auth
                @if (auth()->user()->role === 'user')
                    @if ($product->stock > 0)
                        <form action="{{ route('cart.add', $product) }}" method="POST" class="d-inline">
                            @csrf
                            <input type="hidden" name="quantity" value="1">
                            <button type="submit" class="btn px-4">+ Keranjang</button>
                        </form>
                        <a href="{{ route('checkout.form') }}?product={{ $product->id }}&quantity=1"
                            class="btn btn-outline-primary px-4">
                            Checkout
                        </a>
                    @else
                        <button class="btn btn-secondary px-4" disabled>Stok Habis</button>
                    @endif
                @endif
            @endauth
            @guest
                <a href="{{ route('login') }}" class="btn px-4">+ Keranjang</a>
                <a href="{{ route('login') }}" class="btn btn-outline-primary px-4">Checkout</a>
            @endguest
        </div>
    </div>

    <div class="mt-5 pt-4 border-top">
        <a href="{{ url('/katalog') }}" class="btn btn-outline-secondary">Kembali</a>
    </div>
@endsection
