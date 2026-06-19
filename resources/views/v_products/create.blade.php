@extends('v_layouts.app')

@section('title', 'Jual Produk')

@section('content')
<div class="max-w-4xl mx-auto">
    <h1 class="text-3xl font-bold mb-8 text-gray-800">Jual Produk Baru</h1>
    
    <div class="bg-white rounded-lg shadow p-6">
        <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            
            <div class="space-y-6">
                <!-- Nama Produk -->
                <div>
                    <label class="block text-gray-700 mb-2 font-semibold">Nama Produk <span class="text-red-500">*</span></label>
                    <input type="text" name="name" required placeholder="Contoh: Kemeja Flanel Pria"
                           class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:border-pink-500">
                </div>
                
                <!-- Merk/Brand -->
                <div>
                    <label class="block text-gray-700 mb-2 font-semibold">
                        Merk / Brand <span class="text-red-500">*</span>
                    </label>
                    <select name="brand" required class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:border-pink-500">
                        <option value="">Pilih Merk</option>
                        <optgroup label="Merk Fashion Wanita">
                            <option value="Zara">Zara</option>
                            <option value="H&M">H&M</option>
                            <option value="Mango">Mango</option>
                            <option value="Uniqlo">Uniqlo</option>
                            <option value="Forever 21">Forever 21</option>
                            <option value="Colorbox">Colorbox</option>
                            <option value="Bershka">Bershka</option>
                            <option value="Pull & Bear">Pull & Bear</option>
                        </optgroup>
                        <optgroup label="Merk Fashion Pria">
                            <option value="Uniqlo">Uniqlo</option>
                            <option value="H&M">H&M</option>
                            <option value="Supreme">Supreme</option>
                            <option value="The North Face">The North Face</option>
                            <option value="Giordano">Giordano</option>
                            <option value="Baleno">Baleno</option>
                        </optgroup>
                        <optgroup label="Merk Lokal Populer">
                            <option value="Erigo">Erigo</option>
                            <option value="Bloods">Bloods</option>
                            <option value="Scream">Scream</option>
                            <option value="3Second">3Second</option>
                            <option value="Vans">Vans</option>
                            <option value="Converse">Converse</option>
                            <option value="Adidas">Adidas</option>
                            <option value="Nike">Nike</option>
                            <option value="Puma">Puma</option>
                        </optgroup>
                        <optgroup label="Aksesoris">
                            <option value="Pandora">Pandora</option>
                            <option value="Chrome Hearts">Chrome Hearts</option>
                            <option value="Casio">Catalyst</option>
                            <option value="Polo">Polo</option>
                        </optgroup>
                    </select>
                    <p class="text-sm text-gray-500 mt-1">Pilih merk produk Anda dari daftar di atas</p>
                </div>

                <div>
    <label class="block text-gray-700 mb-2 font-semibold">
        Jenis Produk <span class="text-red-500">*</span>
    </label>
    <select name="product_type" required class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:border-pink-500">
        <option value="">Pilih Jenis Produk</option>
        
        <optgroup label="👕 Atasan (Pria)">
            <option value="kemeja_pria">Kemeja Pria</option>
            <option value="kaos_pria">Kaos Pria</option>
            <option value="polo_pria">Polo Shirt Pria</option>
            <option value="kaus_pria">Kaus / Hoodie Pria</option>
            <option value="jaket_pria">Jaket Pria</option>
        </optgroup>
        
        <optgroup label="👗 Atasan (Wanita)">
            <option value="kemeja_wanita">Kemeja Wanita</option>
            <option value="kaos_wanita">Kaos Wanita</option>
            <option value="blouse">Blouse</option>
            <option value="dress">Dress / Gaun</option>
            <option value="kebaya">Kebaya</option>
            <option value="kaus_wanita">Kaus / Hoodie Wanita</option>
            <option value="jaket_wanita">Jaket Wanita</option>
        </optgroup>
        
        <optgroup label="👖 Bawahan">
            <option value="celana_panjang">Celana Panjang</option>
            <option value="celana_pendek">Celana Pendek</option>
            <option value="jeans">Jeans</option>
            <option value="rok">Rok</option>
            <option value="legging">Legging</option>
        </optgroup>
        
        <optgroup label="👟 Alas Kaki">
            <option value="sepatu_olahraga">Sepatu Olahraga</option>
            <option value="sepatu_casual">Sepatu Casual</option>
            <option value="sepatu_formal">Sepatu Formal</option>
            <option value="sneakers">Sneakers</option>
            <option value="sandal">Sandal</option>
            <option value="heels">Heels</option>
            <option value="flat_shoes">Flat Shoes</option>
        </optgroup>
        
        <optgroup label="👜 Aksesoris & Lainnya">
            <option value="tas">Tas</option>
            <option value="dompet">Dompet</option>
            <option value="topi">Topi</option>
            <option value="ikat_pinggang">Ikat Pinggang</option>
            <option value="jam_tangan">Jam Tangan</option>
            <option value="kacamata">Kacamata</option>
            <option value="perhiasan">Perhiasan</option>
        </optgroup>
    </select>
    <p class="text-sm text-gray-500 mt-1">Pilih jenis produk yang sesuai</p>
</div>
                
                <!-- Kategori -->
                <div>
                    <label class="block text-gray-700 mb-2 font-semibold">Kategori <span class="text-red-500">*</span></label>
                    <select name="category_id" required class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:border-pink-500">
                        <option value="">Pilih Kategori</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>
                
                <!-- Deskripsi -->
                <div>
                    <label class="block text-gray-700 mb-2 font-semibold">Deskripsi Produk <span class="text-red-500">*</span></label>
                    <textarea name="description" rows="5" required placeholder="Jelaskan kondisi, ukuran, warna, dan detail produk lainnya..."
                              class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:border-pink-500"></textarea>
                </div>
                
                <!-- Harga -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-gray-700 mb-2 font-semibold">Harga Jual <span class="text-red-500">*</span></label>
                        <div class="relative">
                            <span class="absolute left-3 top-2 text-gray-500">Rp</span>
                            <input type="number" name="price" required min="1000" placeholder="Minimal Rp 1.000"
                                   class="w-full pl-10 pr-4 py-2 border rounded-lg focus:outline-none focus:border-pink-500">
                        </div>
                    </div>
                    
                    <div>
                        <label class="block text-gray-700 mb-2 font-semibold">Harga Original (Opsional)</label>
                        <div class="relative">
                            <span class="absolute left-3 top-2 text-gray-500">Rp</span>
                            <input type="number" name="original_price" min="0" placeholder="Harga saat beli baru"
                                   class="w-full pl-10 pr-4 py-2 border rounded-lg focus:outline-none focus:border-pink-500">
                        </div>
                    </div>
                </div>
                
                <!-- Kondisi -->
                <div>
                    <label class="block text-gray-700 mb-2 font-semibold">Kondisi Barang <span class="text-red-500">*</span></label>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <label class="flex items-center space-x-2 p-3 border rounded-lg cursor-pointer hover:bg-pink-50">
                            <input type="radio" name="condition" value="like_new" required>
                            <div>
                                <span class="font-semibold">✨ Seperti Baru</span>
                                <p class="text-xs text-gray-500">Dipakai 1-2x, 99% mulus</p>
                            </div>
                        </label>
                        <label class="flex items-center space-x-2 p-3 border rounded-lg cursor-pointer hover:bg-pink-50">
                            <input type="radio" name="condition" value="good" required>
                            <div>
                                <span class="font-semibold">👍 Bagus</span>
                                <p class="text-xs text-gray-500">Masih layak pakai, ada sedikit bekas</p>
                            </div>
                        </label>
                        <label class="flex items-center space-x-2 p-3 border rounded-lg cursor-pointer hover:bg-pink-50">
                            <input type="radio" name="condition" value="fair" required>
                            <div>
                                <span class="font-semibold">📦 Cukup Baik</span>
                                <p class="text-xs text-gray-500">Masih berfungsi, ada kekurangan</p>
                            </div>
                        </label>
                    </div>
                </div>
                
                <!-- Foto Produk -->
                <div>
                    <label class="block text-gray-700 mb-2 font-semibold">Foto Produk <span class="text-red-500">*</span></label>
                    <div class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center">
                        <input type="file" name="images[]" multiple accept="image/*" required id="productImages" class="hidden">
                        <label for="productImages" class="cursor-pointer">
                            <i class="fas fa-cloud-upload-alt text-4xl text-gray-400 mb-2"></i>
                            <p class="text-gray-600">Klik atau drag foto ke sini</p>
                            <p class="text-sm text-gray-500">Bisa pilih lebih dari 1 foto (Max 2MB per file)</p>
                        </label>
                    </div>
                    <div id="imagePreview" class="grid grid-cols-4 gap-2 mt-2"></div>
                </div>
                
                <!-- Tombol -->
                <div class="flex justify-end gap-4 pt-4 border-t">
                    <a href="{{ route('dashboard') }}" class="bg-gray-500 text-white px-6 py-2 rounded-lg hover:bg-gray-600">
                        Batal
                    </a>
                    <button type="submit" class="btn-primary text-white px-6 py-2 rounded-lg">
                        <i class="fas fa-plus"></i> Tambah Produk
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    // Preview image sebelum upload
    document.getElementById('productImages').addEventListener('change', function(e) {
        const preview = document.getElementById('imagePreview');
        preview.innerHTML = '';
        const files = e.target.files;
        
        for(let i = 0; i < files.length; i++) {
            const reader = new FileReader();
            reader.onload = function(event) {
                const img = document.createElement('img');
                img.src = event.target.result;
                img.className = 'w-full h-24 object-cover rounded';
                preview.appendChild(img);
            }
            reader.readAsDataURL(files[i]);
        }
    });
</script>
@endpush
@endsection