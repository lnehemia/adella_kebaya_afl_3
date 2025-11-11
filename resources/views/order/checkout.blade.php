@extends('layouts.app')

@section('title', 'Checkout Pesanan')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <h1 class="fw-bold text mb-4">Checkout Pesanan</h1>
            <div class="row">
                <div class="col-md-8">
                    <div class="card shadow-sm mb-4">
                        <div class="card-header bg-light">
                            <h5 class="card-title mb-0 fw-semibold">Detail Pesanan</h5>
                        </div>
                        <div class="card-body">
                            @foreach($cartItems as $item)
                                <div class="row align-items-center mb-3 pb-3 border-bottom">
                                    <div class="col-md-2">
                                        <img src="{{ $item['image_url'] ?? $item['image'] }}" alt="{{ $item['name'] }}" class="img-fluid rounded" style="height: 60px; object-fit: cover;">
                                    </div>
                                    <div class="col-md-4">
                                        <h6 class="mb-1">{{ $item['name'] }}</h6>
                                        <small class="text-muted">Rp {{ number_format($item['price'], 0, ',', '.') }}</small>
                                    </div>
                                    <div class="col-md-3">
                                        <small class="text-muted">Jumlah: {{ $item['quantity'] }}</small>
                                    </div>
                                    <div class="col-md-3 text-end">
                                        <strong>Rp {{ number_format($item['subtotal'], 0, ',', '.') }}</strong>
                                    </div>
                                </div>
                            @endforeach
                            
                            <div class="row mt-3">
                                <div class="col-12 text-end">
                                    <h5>Total: Rp {{ number_format($totalPrice, 0, ',', '.') }}</h5>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card shadow-sm">
                        <div class="card-header bg-light">
                            <h5 class="card-title mb-0 fw-semibold">Informasi Pengiriman</h5>
                        </div>
                        <div class="card-body">
                            <form action="{{ route('checkout') }}" method="POST">
                                @csrf
                                
                                {{-- Tambahkan hidden fields untuk direct checkout --}}
                                @if(isset($isDirectCheckout) && $isDirectCheckout)
                                    @foreach($cartItems as $item)
                                        <input type="hidden" name="direct_products[{{ $item['id'] }}]" value="{{ $item['quantity'] }}">
                                    @endforeach
                                @endif
                                
                                <div class="mb-3">
                                    <label class="form-label">Nama Lengkap</label>
                                    <input type="text" name="customer_name" class="form-control" 
                                           value="{{ $user->name }}" required>
                                </div>
                                
                                <div class="mb-3">
                                    <label class="form-label">No. Telepon</label>
                                    <input type="text" name="customer_phone" class="form-control" 
                                           value="{{ $user->phone }}" required>
                                </div>
                                
                                <div class="mb-3">
                                    <label class="form-label">Alamat Lengkap</label>
                                    <textarea name="customer_address" class="form-control" rows="3" required>{{ $user->address }}</textarea>
                                </div>

                                <div class="alert alert-info">
                                    <small>
                                        <i class="bi bi-info-circle"></i> 
                                        Silahkan melakukan pembayaran dan kirimkan bukti pembayaran ke CS kami setelah pesanan dibuat.
                                    </small>
                                </div>

                                <div class="d-grid">
                                    <button type="submit" class="btn btn-lg">
                                        <i class="bi bi-check-circle"></i> Buat Pesanan
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>

                    <div class="text-center mt-3">
                        @if(isset($isDirectCheckout) && $isDirectCheckout)
                            <a href="{{ url()->previous() }}" class="btn btn-outline-secondary">
                                <i class="bi bi-arrow-left"></i> Kembali
                            </a>
                        @else
                            <a href="{{ route('cart.index') }}" class="btn btn-outline-secondary">
                                <i class="bi bi-arrow-left"></i> Kembali ke Keranjang
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection