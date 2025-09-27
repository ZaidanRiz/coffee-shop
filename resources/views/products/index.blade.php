@extends('layouts.app')

@section('title', 'Menu - Coffee Shop')

@section('content')
<div style="padding: 2rem 0; background: linear-gradient(135deg, #8b4513, #f4a261); color: #fff; text-align: center;">
    <div class="container">
        <h1 style="font-size: 3rem; margin-bottom: 1rem;">Menu Kami</h1>
        <p style="font-size: 1.2rem;">Pilihan kopi terbaik untuk setiap momen</p>
    </div>
</div>

<section class="products-section">
    <div class="container">
        <div class="products-grid">
            @forelse($products as $product)
            <div class="product-card">
                <div class="product-image">
                    <i class="fas fa-coffee"></i>
                </div>
                <div class="product-info">
                    <h3 class="product-name">{{ $product->name }}</h3>
                    <div class="product-price">Rp {{ number_format($product->price, 0, ',', '.') }}</div>
                    <p class="product-description">{{ $product->description }}</p>
                    <div style="display: flex; gap: 1rem;">
                        <a href="{{ route('products.show', $product) }}" class="btn" style="flex: 1; text-align: center;">Detail</a>
                        <button class="btn" style="flex: 1; border: none; cursor: pointer;" onclick="alert('Fitur pemesanan akan segera hadir!')">Pesan</button>
                    </div>
                </div>
            </div>
            @empty
            <div style="grid-column: 1/-1; text-align: center; padding: 3rem;">
                <div style="font-size: 4rem; color: #ddd; margin-bottom: 1rem;">
                    <i class="fas fa-coffee"></i>
                </div>
                <h3 style="color: #666;">Belum ada produk tersedia</h3>
                <p style="color: #999;">Silakan cek kembali nanti</p>
            </div>
            @endforelse
        </div>

        @if($products->hasPages())
        <div style="margin-top: 3rem; text-align: center;">
            {{ $products->links() }}
        </div>
        @endif
    </div>
</section>

<style>
.pagination {
    display: flex;
    justify-content: center;
    gap: 0.5rem;
    margin: 2rem 0;
}

.pagination a, 
.pagination span {
    display: inline-block;
    padding: 0.5rem 1rem;
    border: 1px solid #ddd;
    color: #333;
    text-decoration: none;
    border-radius: 5px;
    transition: all 0.3s ease;
}

.pagination a:hover {
    background: #f4a261;
    color: #fff;
    border-color: #f4a261;
}

.pagination .active span {
    background: #8b4513;
    color: #fff;
    border-color: #8b4513;
}
</style>
@endsection