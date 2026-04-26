@extends('layouts.app')

@section('title', 'Shopping Cart')

@section('styles')
    <style>
        .cart-container {
            background-color: white;
            padding: 20px;
            border-radius: 4px;
            margin-top: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th {
            background-color: #f9f9f9;
            padding: 10px;
            text-align: left;
            border-bottom: 2px solid #ddd;
            font-weight: bold;
        }
        td {
            padding: 10px;
            border-bottom: 1px solid #ddd;
        }
        tr:hover {
            background-color: #f9f9f9;
        }
        .empty-cart {
            text-align: center;
            padding: 40px;
            color: #666;
        }
        .cart-summary {
            margin-top: 30px;
            text-align: right;
        }
        .cart-total {
            font-size: 24px;
            font-weight: bold;
            margin: 20px 0;
        }
        .actions {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin-top: 20px;
        }
        .delete-form {
            display: inline;
        }
        .delete-form button {
            padding: 5px 10px;
        }
    </style>
@endsection

@section('content')
    <h1>Shopping Cart</h1>

    @if($cartItems->isEmpty())
        <div class="cart-container empty-cart">
            <p>Your cart is empty</p>
            <a href="{{ route('products.index') }}" class="btn">Continue Shopping</a>
        </div>
    @else
        <div class="cart-container">
            <table>
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Price</th>
                        <th>Quantity</th>
                        <th>Subtotal</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($cartItems as $item)
                        <tr>
                            <td>
                                <a href="{{ route('products.show', $item->product) }}" style="color: #007bff; text-decoration: none;">
                                    {{ $item->product->name }}
                                </a>
                            </td>
                            <td>${{ number_format($item->product->price, 2) }}</td>
                            <td>{{ $item->quantity }}</td>
                            <td>${{ number_format($item->product->price * $item->quantity, 2) }}</td>
                            <td>
                                <form action="{{ route('cart.remove', $item) }}" method="POST" class="delete-form" onsubmit="return confirm('Are you sure?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger">Remove</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="cart-summary">
                <div class="cart-total">
                    Total: ${{ number_format($total, 2) }}
                </div>
                <div class="actions">
                    <a href="{{ route('products.index') }}" class="btn" style="background-color: #6c757d;">Continue Shopping</a>
                    <a href="{{ route('checkout') }}" class="btn btn-success">Proceed to Checkout</a>
                </div>
            </div>
        </div>
    @endif
@endsection
