@extends('layouts.app')

@section('title', 'Products')

@section('styles')
    <style>
        .products-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 20px;
            margin-top: 20px;
        }
        .product-card {
            background-color: white;
            border: 1px solid #ddd;
            border-radius: 4px;
            padding: 15px;
            text-align: center;
        }
        .product-card h3 {
            margin: 10px 0;
        }
        .product-card p {
            color: #666;
            margin: 10px 0;
            min-height: 40px;
        }
        .product-price {
            font-size: 20px;
            font-weight: bold;
            color: #007bff;
            margin: 10px 0;
        }
        .product-stock {
            font-size: 12px;
            color: #999;
            margin: 10px 0;
        }
        .product-actions {
            display: flex;
            gap: 10px;
            margin-top: 10px;
        }
        .product-actions a,
        .product-actions form {
            flex: 1;
        }
        .product-actions .btn {
            width: 100%;
        }
    </style>
@endsection

@section('content')
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <h1>Products</h1>
        @auth
            <a href="{{ route('products.create') }}" class="btn btn-success">Add Product</a>
        @endauth
    </div>

    <div class="products-grid">
        @forelse($products as $product)
            <div class="product-card">
                <h3>{{ $product->name }}</h3>
                <p>{{ Str::limit($product->description, 100) }}</p>
                <div class="product-price">${{ number_format($product->price, 2) }}</div>
                <div class="product-stock">Stock: {{ $product->stock }}</div>
                <div class="product-actions">
                    <a href="{{ route('products.show', $product) }}" class="btn">View</a>
                    @auth
                        <form action="{{ route('cart.add', $product) }}" method="POST" style="display: inline;">
                            @csrf
                            <button type="submit" class="btn btn-success" style="width: 100%;">Add to Cart</button>
                        </form>
                    @endauth
                </div>
            </div>
        @empty
            <p>No products found.</p>
        @endforelse
    </div>
@endsection
