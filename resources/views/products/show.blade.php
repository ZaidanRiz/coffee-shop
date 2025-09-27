@extends('layouts.app')

@section('title', $product->name . ' - Coffee Shop')

@section('content')
<section style="padding: 2rem 0;">
    <div class="container">
        <nav style="margin-bottom: 2rem;">
            <a href="{{ route('home') }}" style="color: #666; text-decoration: none;">Home</a>
            <span style="margin: 0 0.5rem; color: #999;">></span>
            <a href="{{ route('products.index') }}" style="color: #666; text-decoration: none;">Menu</a>
            <span style="margin: 0 0.5rem; color: #999;">></span>
            <span style="color: #f4a261;">{{ $product->name }}</span>
        </nav>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 3rem; align-items: start;">
            <!-- Product Image -->
            <div>
                <div style="background: #f8f9fa; border-radius: 15px; padding: 3rem; text-align: center; margin-bottom: 2rem;">
                    <div style="font-size: 8rem; color: #8b4513;">
                        <i class="fas fa-coffee"></i>
                    </div>
                </div>
                
                <!-- Image Gallery (Placeholder) -->
                <div style="display: flex; gap: 1rem;">
                    <div style="width: 80px; height: 80px; background: #f0f0f0; border-radius: 10px; display: flex; align-items: center; justify-content: center; cursor: pointer; border: 2px solid #f4a261;">
                        <i class="fas fa-coffee" style="color: #8b4513;"></i>
                    </div>
                    <div style="width: 80px; height: 80px; background: #f0f0f0; border-radius: 10px; display: flex; align-items: center; justify-content: center; cursor: pointer;">
                        <i class="fas fa-coffee" style="color: #ccc;"></i>
                    </div>
                    <div style="width: 80px; height: 80px; background: #f0f0f0; border-radius: 10px; display: flex; align-items: center; justify-content: center; cursor: pointer;">
                        <i class="fas fa-coffee" style="color: #ccc;"></i>
                    </div>
                </div>
            </div>

            <!-- Product Info -->
            <div>
                <div style="background: #fff; border-radius: 15px; padding: 2rem; box-shadow: 0 5px 15px rgba(0,0,0,0.1);">
                    <div style="display: flex; align-items: center; gap: 1rem; margin-bottom: 1rem;">
                        <span style="background: #f4a261; color: #fff; padding: 0.3rem 1rem; border-radius: 20px; font-size: 0.9rem;">{{ $product->category }}</span>
                        @if($product->is_featured)
                        <span style="background: #e76f51; color: #fff; padding: 0.3rem 1rem; border-radius: 20px; font-size: 0.9rem;">
                            <i class="fas fa-star"></i> Featured
                        </span>
                        @endif
                    </div>
                    
                    <h1 style="font-size: 2.5rem; color: #333; margin-bottom: 1rem;">{{ $product->name }}</h1>
                    
                    <div style="font-size: 2rem; color: #f4a261; font-weight: bold; margin-bottom: 2rem;">
                        Rp {{ number_format($product->price, 0, ',', '.') }}
                    </div>
                    
                    <div style="margin-bottom: 2rem;">
                        <h3 style="color: #333; margin-bottom: 1rem;">Deskripsi</h3>
                        <p style="color: #666; line-height: 1.6; font-size: 1.1rem;">{{ $product->description }}</p>
                    </div>
                    
                    <!-- Order Options -->
                    <div style="border-top: 1px solid #eee; padding-top: 2rem;">
                        <h3 style="color: #333; margin-bottom: 1.5rem;">Pilihan Pemesanan</h3>
                        
                        <div style="margin-bottom: 1.5rem;">
                            <label style="display: block; margin-bottom: 0.5rem; color: #333; font-weight: 500;">Ukuran:</label>
                            <div style="display: flex; gap: 1rem;">
                                <label style="display: flex; align-items: center; cursor: pointer;">
                                    <input type="radio" name="size" value="small" style="margin-right: 0.5rem;" checked>
                                    <span>Small (+Rp 0)</span>
                                </label>
                                <label style="display: flex; align-items: center; cursor: pointer;">
                                    <input type="radio" name="size" value="medium" style="margin-right: 0.5rem;">
                                    <span>Medium (+Rp 5.000)</span>
                                </label>
                                <label style="display: flex; align-items: center; cursor: pointer;">
                                    <input type="radio" name="size" value="large" style="margin-right: 0.5rem;">
                                    <span>Large (+Rp 10.000)</span>
                                </label>
                            </div>
                        </div>
                        
                        <div style="margin-bottom: 2rem;">
                            <label style="display: block; margin-bottom: 0.5rem; color: #333; font-weight: 500;">Jumlah:</label>
                            <div style="display: flex; align-items: center; gap: 1rem;">
                                <button type="button" onclick="decreaseQuantity()" style="width: 40px; height: 40px; border: 1px solid #ddd; background: #fff; border-radius: 5px; cursor: pointer; display: flex; align-items: center; justify-content: center;">
                                    <i class="fas fa-minus"></i>
                                </button>
                                <input type="number" id="quantity" value="1" min="1" style="width: 60px; text-align: center; padding: 0.5rem; border: 1px solid #ddd; border-radius: 5px;">
                                <button type="button" onclick="increaseQuantity()" style="width: 40px; height: 40px; border: 1px solid #ddd; background: #fff; border-radius: 5px; cursor: pointer; display: flex; align-items: center; justify-content: center;">
                                    <i class="fas fa-plus"></i>
                                </button>
                            </div>
                        </div>
                        
                        <div style="display: flex; gap: 1rem;">
                            <button class="btn" style="flex: 1; padding: 1rem; font-size: 1.1rem;" onclick="addToCart()">
                                <i class="fas fa-shopping-cart"></i> Tambah ke Keranjang
                            </button>
                            <button style="flex: 1; padding: 1rem; background: #e76f51; color: #fff; border: none; border-radius: 25px; font-size: 1.1rem; cursor: pointer; transition: all 0.3s ease;" onclick="buyNow()">
                                <i class="fas fa-bolt"></i> Beli Sekarang
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Product Details -->
        <div style="margin-top: 4rem;">
            <div style="background: #fff; border-radius: 15px; padding: 2rem; box-shadow: 0 5px 15px rgba(0,0,0,0.1);">
                <h3 style="color: #333; margin-bottom: 2rem; font-size: 1.5rem;">Detail Produk</h3>
                
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 2rem;">
                    <div>
                        <h4 style="color: #8b4513; margin-bottom: 0.5rem;">Kategori</h4>
                        <p style="color: #666;">{{ $product->category }}</p>
                    </div>
                    <div>
                        <h4 style="color: #8b4513; margin-bottom: 0.5rem;">Harga Dasar</h4>
                        <p style="color: #666;">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                    </div>
                    <div>
                        <h4 style="color: #8b4513; margin-bottom: 0.5rem;">Status</h4>
                        <p style="color: #28a745;">
                            <i class="fas fa-check-circle"></i> Tersedia
                        </p>
                    </div>
                    <div>
                        <h4 style="color: #8b4513; margin-bottom: 0.5rem;">Estimasi</h4>
                        <p style="color: #666;">5-10 menit</p>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Related Products -->
        <div style="margin-top: 4rem;">
            <h3 style="color: #333; margin-bottom: 2rem; font-size: 1.8rem;">Produk Terkait</h3>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 2rem;">
                <!-- Placeholder for related products -->
                <div class="product-card">
                    <div class="product-image">
                        <i class="fas fa-coffee"></i>
                    </div>
                    <div class="product-info">
                        <h4 class="product-name">Cappuccino</h4>
                        <div class="product-price">Rp 35.000</div>
                        <p class="product-description">Perpaduan sempurna espresso dan foam</p>
                        <a href="#" class="btn">Lihat Detail</a>
                    </div>
                </div>
                
                <div class="product-card">
                    <div class="product-image">
                        <i class="fas fa-coffee"></i>
                    </div>
                    <div class="product-info">
                        <h4 class="product-name">Latte</h4>
                        <div class="product-price">Rp 40.000</div>
                        <p class="product-description">Smooth dan creamy coffee</p>
                        <a href="#" class="btn">Lihat Detail</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
function increaseQuantity() {
    const quantityInput = document.getElementById('quantity');
    quantityInput.value = parseInt(quantityInput.value) + 1;
}

function decreaseQuantity() {
    const quantityInput = document.getElementById('quantity');
    if (parseInt(quantityInput.value) > 1) {
        quantityInput.value = parseInt(quantityInput.value) - 1;
    }
}

function addToCart() {
    const quantity = document.getElementById('quantity').value;
    const size = document.querySelector('input[name="size"]:checked').value;
    
    alert(`Ditambahkan ke keranjang:\n{{ $product->name }}\nUkuran: ${size}\nJumlah: ${quantity}`);
}

function buyNow() {
    const quantity = document.getElementById('quantity').value;
    const size = document.querySelector('input[name="size"]:checked').value;
    
    alert(`Beli sekarang:\n{{ $product->name }}\nUkuran: ${size}\nJumlah: ${quantity}\n\nFitur checkout akan segera hadir!`);
}
</script>

<style>
@media (max-width: 768px) {
    div[style*="grid-template-columns: 1fr 1fr"] {
        grid-template-columns: 1fr !important;
    }
    
    div[style*="display: flex; gap: 1rem;"] {
        flex-direction: column !important;
    }
}
</style>
@endsection