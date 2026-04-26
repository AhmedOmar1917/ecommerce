@extends('layouts.app')

@section('title', 'Checkout')

@section('styles')
    <style>
        .checkout-container {
            background-color: white;
            padding: 20px;
            border-radius: 4px;
            margin-top: 20px;
            max-width: 800px;
            margin-left: auto;
            margin-right: auto;
        }
        .checkout-section {
            margin-bottom: 30px;
        }
        .checkout-section h2 {
            border-bottom: 2px solid #007bff;
            padding-bottom: 10px;
            margin-bottom: 20px;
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
        .summary-row {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            font-size: 16px;
        }
        .summary-total {
            display: flex;
            justify-content: space-between;
            padding: 15px 0;
            font-size: 24px;
            font-weight: bold;
            border-top: 2px solid #ddd;
            border-bottom: 2px solid #ddd;
        }
    </style>
@endsection

@section('content')
    <div class="checkout-container">
        <h1>Checkout</h1>

        <div class="checkout-section">
            <h2>Order Summary</h2>
            <table>
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Price</th>
                        <th>Quantity</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($cartItems as $item)
                        <tr>
                            <td>{{ $item->product->name }}</td>
                            <td>${{ number_format($item->product->price, 2) }}</td>
                            <td>{{ $item->quantity }}</td>
                            <td>${{ number_format($item->product->price * $item->quantity, 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div style="margin-top: 20px;">
                <div class="summary-total">
                    <span>Total:</span>
                    <span>${{ number_format($total, 2) }}</span>
                </div>
            </div>
        </div>

        <div class="checkout-section">
            <h2>Place Order</h2>
            <form action="{{ route('orders.store') }}" method="POST">
                @csrf
                <p style="margin-bottom: 20px; color: #666;">
                    Please review your order. This is a demo ecommerce store, so no payment processing is done.
                </p>
                <div style="display: flex; gap: 10px;">
                    <button type="submit" class="btn btn-success">Place Order</button>
                    <a href="{{ route('cart.index') }}" class="btn" style="background-color: #6c757d;">Back to Cart</a>
                </div>
            </form>
        </div>
    </div>
@endsection
