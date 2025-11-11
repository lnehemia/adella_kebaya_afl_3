@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
<div class="container">
    <h1 class="fw-bold text mb-4">Dashboard Admin</h1>

    <div class="row g-4 mb-5">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm dashboard-stat-card">
                <div class="card-body text-center">
                    <i class="bi bi-box-seam display-4 text"></i>
                    <h3 class="mt-3">{{ $stats['total_products'] }}</h3>
                    <p class="text-muted mb-0">Total Produk</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm dashboard-stat-card">
                <div class="card-body text-center">
                    <i class="bi bi-tags display-4 text"></i>
                    <h3 class="mt-3">{{ $stats['total_categories'] }}</h3>
                    <p class="text-muted mb-0">Total Kategori</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm dashboard-stat-card">
                <div class="card-body text-center">
                    <i class="bi bi-receipt display-4 text"></i>
                    <h3 class="mt-3">{{ $stats['total_orders'] }}</h3>
                    <p class="text-muted mb-0">Total Pesanan</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm dashboard-stat-card">
                <div class="card-body text-center">
                    <i class="bi bi-people display-4 text"></i>
                    <h3 class="mt-3">{{ $stats['total_users'] }}</h3>
                    <p class="text-muted mb-0">Total User</p>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-4 mb-4">
            <div class="card border-0 shadow-sm dashboard-action-card">
                <div class="card-header bg-light">
                    <h5 class="card-title mb-0 fw-semibold">Manajemen Produk</h5>
                </div>
                <div class="card-body d-flex flex-column">
                    <p class="text-muted mb-3">Kelola produk, kategori, dan stok.</p>
                    <div class="d-grid gap-2 mt-auto">
                        <a href="{{ route('admin.products.index') }}" class="btn">Kelola Produk</a>
                        <a href="{{ route('admin.products.create') }}" class="btn btn-outline-primary">Tambah Produk</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <div class="card border-0 shadow-sm dashboard-action-card">
                <div class="card-header bg-light">
                    <h5 class="card-title mb-0 fw-semibold">Manajemen Pesanan</h5>
                </div>
                <div class="card-body d-flex flex-column">
                    <p class="text-muted mb-3">Kelola pesanan dan status pengiriman.</p>
                    <div class="d-grid gap-2 mt-auto">
                        <a href="{{ route('admin.orders.index') }}" class="btn">Kelola Pesanan</a>
                        <a href="{{ route('admin.orders.create') }}" class="btn btn-success">Tambah Pesanan</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <div class="card border-0 shadow-sm dashboard-action-card">
                <div class="card-header bg-light">
                    <h5 class="card-title mb-0 fw-semibold">Manajemen Kategori</h5>
                </div>
                <div class="card-body d-flex flex-column">
                    <p class="text-muted mb-3">Tambah produk atau kategori baru.</p>
                    <div class="d-grid gap-2 mt-auto">
                        <a href="{{ route('admin.categories.index') }}" class="btn btn-outline-secondary">Kelola Kategori</a>
                        <a href="{{ route('admin.categories.create') }}" class="btn btn-outline-secondary">Tambah Kategori</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection