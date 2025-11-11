@extends('layouts.app')

@section('title', 'Tambah Pesanan')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <h1 class="fw-bold text mb-4">Tambah Pesanan Baru</h1>

            <div class="card shadow-sm">
                <div class="card-body">
                    <form action="{{ route('admin.orders.create') }}" method="GET" class="mb-4">
                        <div class="row align-items-end">
                            <div class="col-md-4">
                                <label for="product_count" class="form-label">Jumlah Produk</label>
                                <input type="number" name="product_count" id="product_count" 
                                    class="form-control" min="1" max="10"
                                    value="{{ request('product_count', 1) }}">
                            </div>
                            <div class="col-md-2">
                                <button type="submit" class="btn btn-primary w-100">Tampilkan</button>
                            </div>
                        </div>
                    </form>

                    <form action="{{ route('admin.orders.store') }}" method="POST">
                        @csrf

                        <div class="row">
                            <div class="col-md-6">
                                <h5 class="text mb-3">Informasi Pelanggan</h5>
                                <div class="mb-3">
                                    <label for="customer_name" class="form-label">Nama Lengkap</label>
                                    <input type="text" class="form-control" id="customer_name"
                                        name="customer_name" value="{{ old('customer_name') }}" required>
                                </div>
                                <div class="mb-3">
                                    <label for="customer_phone" class="form-label">No. Telepon</label>
                                    <input type="text" class="form-control" id="customer_phone"
                                        name="customer_phone" value="{{ old('customer_phone') }}" required>
                                </div>
                                <div class="mb-3">
                                    <label for="customer_address" class="form-label">Alamat Lengkap</label>
                                    <textarea class="form-control" id="customer_address" name="customer_address"
                                            rows="3" required>{{ old('customer_address') }}</textarea>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <h5 class="text mb-3">Pilih Produk</h5>
                                @php
                                    $count = request('product_count', 1);
                                @endphp

                                @for ($i = 0; $i < $count; $i++)
                                    <div class="border rounded p-3 mb-3">
                                        <div class="mb-2">
                                            <label class="form-label">Produk {{ $i+1 }}</label>
                                            <select name="products[{{ $i }}][id]" class="form-select" required>
                                                <option value="">Pilih Produk</option>
                                                @foreach($products as $product)
                                                    <option value="{{ $product->id }}"
                                                        @if(old("products.$i.id") == $product->id) selected @endif>
                                                        {{ $product->name }} - Rp {{ number_format($product->price, 0, ',', '.') }} (Stok: {{ $product->stock }})
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div>
                                            <label class="form-label">Jumlah</label>
                                            <input type="number" name="products[{{ $i }}][quantity]" class="form-control"
                                                value="{{ old("products.$i.quantity", 1) }}" min="1" required>
                                        </div>
                                    </div>
                                @endfor
                            </div>
                        </div>

                        <div class="d-flex gap-2 mt-4">
                            <button type="submit" class="btn btn-success btn-lg">
                                <i class="bi bi-check-circle"></i> Buat Pesanan
                            </button>
                            <a href="{{ route('admin.orders.index') }}" class="btn btn-outline-secondary btn-lg">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection