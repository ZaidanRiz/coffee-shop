@extends('layouts.app')

@section('title', 'Home - Coffee Shop')

@section('content')
<!-- Hero Slider -->
<section class="hero-slider">
    <div class="slide active" style="background-image: linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.4)), url('https://images.unsplash.com/photo-1501339847302-ac426a4a7cbb?ixlib=rb-4.0.3');">
        <div class="slide-content">
            <h1>Welcome to Coffee Shop</h1>
            <p>Nikmati kopi terbaik dengan cita rasa yang tak terlupakan</p>
            <a href="{{ route('products.index') }}" class="btn">Lihat Menu</a>
        </div>
    </div>
    
    <div class="slide" style="background-image: linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.4)), url('https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?ixlib=rb-4.0.3');">
        <div class="slide-content">
            <h1>Fresh Coffee Every Day</h1>
            <p>Dibuat dengan biji kopi pilihan dan barista berpengalaman</p>
            <a href="{{ route('products.index') }}" class="btn">Pesan Sekarang</a>
        </div>
    </div>
    
    <div class="slide" style="background-image: linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.4)), url('https://images.unsplash.com/photo-1559056199-641a0ac8b55e?ixlib=rb-4.0.3');">
        <div class="slide-content">
            <h1>Cozy Atmosphere</h1>
            <p>Tempat yang nyaman untuk bersantai dan menikmati kopi favorit Anda</p>
            <a href="#about" class="btn">Tentang Kami</a>
        </div>
    </div>
    
    <div class="slider-nav">
        <div class="nav-dot active"></div>
        <div class="nav-dot"></div>
        <div class="nav-dot"></div>
    </div>
</section>

<!-- Featured Products -->
<section class="products-section">
    <div class="container">
        <h2 class="section-title">Menu Unggulan</h2>
        <div class="products-grid">
            @forelse($featuredProducts as $product)
            <div class="product-card">
                <div class="product-image">
                    <i class="fas fa-coffee"></i>
                </div>
                <div class="product-info">
                    <h3 class="product-name">{{ $product->name }}</h3>
                    <div class="product-price">Rp {{ number_format($product->price, 0, ',', '.') }}</div>
                    <p class="product-description">{{ $product->description }}</p>
                    <a href="{{ route('products.show', $product) }}" class="btn">Lihat Detail</a>
                </div>
            </div>
            @empty
            <div class="col-12">
                <p class="text-center">Belum ada produk unggulan.</p>
            </div>
            @endforelse
        </div>
    </div>
</section>

<!-- About Section -->
<section id="about" style="padding: 4rem 0; background: #fff;">
    <div class="container">
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 3rem; align-items: center;">
            <div>
                <h2 style="font-size: 2.5rem; margin-bottom: 1.5rem; color: #8b4513;">Tentang Coffee Shop</h2>
                <p style="font-size: 1.1rem; line-height: 1.8; color: #666; margin-bottom: 1.5rem;">
                    Kami adalah kedai kopi yang berkomitmen untuk menyajikan kopi berkualitas tinggi dengan pelayanan terbaik. 
                    Setiap cangkir kopi yang kami sajikan dibuat dengan penuh perhatian dan cinta.
                </p>
                <p style="font-size: 1.1rem; line-height: 1.8; color: #666; margin-bottom: 2rem;">
                    Dengan menggunakan biji kopi pilihan dan teknik brewing yang tepat, kami menciptakan pengalaman minum kopi 
                    yang tak terlupakan untuk setiap pelanggan.
                </p>
                <a href="{{ route('products.index') }}" class="btn">Jelajahi Menu</a>
            </div>
            <div style="text-align: center; font-size: 8rem; color: #f4a261;">
                <i class="fas fa-coffee"></i>
            </div>
        </div>
    </div>
</section>

<!-- Contact Section -->
<section id="contact" style="padding: 4rem 0; background: #f8f9fa;">
    <div class="container">
        <h2 class="section-title">Hubungi Kami</h2>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 2rem; text-align: center;">
            <div style="background: #fff; padding: 2rem; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.1);">
                <div style="font-size: 3rem; color: #f4a261; margin-bottom: 1rem;">
                    <i class="fas fa-map-marker-alt"></i>
                </div>
                <h3 style="margin-bottom: 1rem; color: #333;">Alamat</h3>
                <p style="color: #666;">Jl. Coffee Street No. 123<br>Malang, Jawa Timur</p>
            </div>
            
            <div style="background: #fff; padding: 2rem; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.1);">
                <div style="font-size: 3rem; color: #f4a261; margin-bottom: 1rem;">
                    <i class="fas fa-phone"></i>
                </div>
                <h3 style="margin-bottom: 1rem; color: #333;">Telepon</h3>
                <p style="color: #666;">+62 123 4567 890</p>
            </div>
            
            <div style="background: #fff; padding: 2rem; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.1);">
                <div style="font-size: 3rem; color: #f4a261; margin-bottom: 1rem;">
                    <i class="fas fa-clock"></i>
                </div>
                <h3 style="margin-bottom: 1rem; color: #333;">Jam Buka</h3>
                <p style="color: #666;">Senin - Minggu<br>07:00 - 22:00</p>
            </div>
        </div>
    </div>
</section>
@endsection