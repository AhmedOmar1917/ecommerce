@extends('layouts.app')

@section('title', $product->name)

@section('styles')
    <style>
        .product-detail {
            background-color: white;
            padding: 20px;
            border-radius: 4px;
            max-width: 600px;
            margin: 20px auto;
        }
        .product-detail h1 {
            margin-bottom: 20px;
        }
        .detail-row {
            margin: 15px 0;
            font-size: 16px;
        }
        .product-price {
            font-size: 28px;
            font-weight: bold;
            color: #007bff;
            margin: 20px 0;
        }
        .quantity-input {
            margin: 20px 0;
        }
        .quantity-input input {
            width: 60px;
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }
    </style>
@endsection

@section('content')
    <div class="product-detail">
        <h1>{{ $product->name }}</h1>
        
        <div class="detail-row">
            <strong>Description:</strong><br>
            {{ $product->description ?? 'No description available' }}
        </div>

        <div class="product-price">${{ number_format($product->price, 2) }}</div>

        <div class="detail-row">
            <strong>Stock:</strong> {{ $product->stock }} units available
        </div>

        @auth
            @if($product->stock > 0)
                <form action="{{ route('cart.add', $product) }}" method="POST">
                    @csrf
                    <div class="quantity-input">
                        <label for="quantity">Quantity:</label>
                        <input type="number" id="quantity" name="quantity" value="1" min="1" max="{{ $product->stock }}" required>
                    </div>
                    <button type="submit" class="btn btn-success">Add to Cart</button>
                </form>
            @else
                <p style="color: #dc3545;">Out of stock</p>
            @endif
        @else
            <p><a href="{{ route('login') }}" class="btn">Login to Buy</a></p>
        @endauth

        <div style="margin-top: 20px;">
            <a href="{{ route('products.index') }}" class="btn">Back to Products</a>
        </div>
    </div>
@endsection
