<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with(['user', 'category'])->where('status', 'available');
        
        // Search by category
        if ($request->has('category') && $request->category) {
            $query->where('category_id', $request->category);
        }
        
        // Search by keyword
        if ($request->has('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }
        
        $products = $query->latest()->paginate(12);
        $categories = Category::all();
        
        return view('v_products.index', compact('products', 'categories'));
    }

    public function create()
{
    $user = Auth::user();

    if (empty($user->city) || empty($user->address)) {
        return redirect()->route('seller.setup');
    }

    $categories = Category::all();

    return view('v_products.create', compact('categories'));
}

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'brand' => 'required|string|max:100',
            'product_type' => 'required|string|max:100',
            'description' => 'required',
            'price' => 'required|numeric|min:1000',
            'original_price' => 'nullable|numeric',
            'category_id' => 'required|exists:categories,id',
            'condition' => 'required|in:like_new,good,fair',
            'images.*' => 'image|mimes:jpeg,png,jpg|max:2048'
        ]);

        $imagePaths = [];
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $path = $image->store('products', 'public');
                $imagePaths[] = $path;
            }
        } else {
            // Default image if no image uploaded
            $imagePaths[] = 'https://via.placeholder.com/400x400?text=' . urlencode($request->name);
        }

        Product::create([
            'user_id' => Auth::id(),
            'name' => $request->name,
            'brand' => $request->brand,
            'product_type' => $request->product_type,
            'description' => $request->description,
            'price' => $request->price,
            'original_price' => $request->original_price,
            'category_id' => $request->category_id,
            'condition' => $request->condition,
            'images' => json_encode($imagePaths),
            'status' => 'available'
        ]);

        return redirect()->route('products.index')->with('success', 'Produk berhasil ditambahkan!');
    }

    // TAMBAHKAN METHOD SHOW INI
    public function show(Product $product)
    {
        // Tambah jumlah views
        $product->increment('views');
        
        // Ambil produk lain dari penjual yang sama
        $sellerProducts = Product::where('user_id', $product->user_id)
                                 ->where('id', '!=', $product->id)
                                 ->where('status', 'available')
                                 ->limit(4)
                                 ->get();
        
        // Ambil produk terkait dari kategori yang sama
        $relatedProducts = Product::where('category_id', $product->category_id)
                                  ->where('id', '!=', $product->id)
                                  ->where('status', 'available')
                                  ->limit(4)
                                  ->get();
        
        return view('v_products.show', compact('product', 'sellerProducts', 'relatedProducts'));
    }

    // TAMBAHKAN METHOD EDIT (Opsional)
    public function edit(Product $product)
    {
        // Hanya penjual yang bisa edit
        if ($product->user_id != Auth::id()) {
            abort(403, 'Anda tidak memiliki akses ke produk ini');
        }
        
        $categories = Category::all();
        return view('v_products.edit', compact('product', 'categories'));
    }

    // TAMBAHKAN METHOD UPDATE (Opsional)
    public function update(Request $request, Product $product)
    {
        if ($product->user_id != Auth::id()) {
            abort(403, 'Anda tidak memiliki akses ke produk ini');
        }
        
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required',
            'price' => 'required|numeric|min:1000',
            'condition' => 'required|in:like_new,good,fair',
        ]);

        $product->update($request->only(['name', 'description', 'price', 'condition']));
        
        return redirect()->route('products.show', $product)->with('success', 'Produk berhasil diupdate!');
    }

    // TAMBAHKAN METHOD DESTROY (Opsional)
    public function destroy(Product $product)
    {
        if ($product->user_id != Auth::id()) {
            abort(403, 'Anda tidak memiliki akses ke produk ini');
        }
        
        $product->delete();
        return redirect()->route('dashboard')->with('success', 'Produk berhasil dihapus!');
    }
}