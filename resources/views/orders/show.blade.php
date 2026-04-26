@extends('layouts.app')

@section('title', 'Order #' . $order->id)

@section('styles')
    <style>
        .order-detail {
            background-color: white;
            padding: 20px;
            border-radius: 4px;
            margin-top: 20px;
            max-width: 800px;
            margin-left: auto;
            margin-right: auto;
        }
        .order-header {
            border-bottom: 2px solid #ddd;
            padding-bottom: 20px;
            margin-bottom: 20px;
        }
        .order-header h1 {
            margin: 0 0 10px 0;
        }
        .order-info {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 20px;
        }
        .info-item {
            margin-bottom: 10px;
        }
        .info-item strong {
            display: block;
            color: #666;
            font-size: 12px;
        }
        .status-pending {
            background-color: #fff3cd;
            color: #856404;
            padding: 5px 10px;
            border-radius: 3px;
            font-weight: bold;
            display: inline-block;
        }
        .status-completed {
            background-color: #d4edda;
            color: #155724;
            padding: 5px 10px;
            border-radius: 3px;
            font-weight: bold;
            display: inline-block;
        }
        .items-section {
            margin-top: 30px;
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
        .order-total {
            text-align: right;
            margin-top: 20px;
            padding-top: 20px;
            border-top: 2px solid #ddd;
            font-size: 20px;
            font-weight: bold;
        }
    </style>
@endsection

@section('content')
    <div class="order-detail">
        <div class="order-header">
            <h1>Order #{{ $order->id }}</h1>
            <span class="status-{{ $order->status }}">{{ ucfirst($order->status) }}</span>
        </div>

        <div class="order-info">
            <div>
                <div class="info-item">
                    <strong>Order Date</strong>
                    {{ $order->created_at->format('M d, Y H:i A') }}
                </div>
                <div class="info-item">
                    <strong>Customer</strong>
                    {{ $order->user->name }}
                </div>
            </div>
            <div>
                <div class="info-item">
                    <strong>Order Total</strong>
                    ${{ number_format($order->total, 2) }}
                </div>
            </div>
        </div>

        <div class="items-section">
            <h2>Order Items</h2>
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
                    @foreach($order->items as $item)
                        <tr>
                            <td>
                                <a href="{{ route('products.show', $item->product) }}" style="color: #007bff; text-decoration: none;">
                                    {{ $item->product->name }}
                                </a>
                            </td>
                            <td>${{ number_format($item->price, 2) }}</td>
                            <td>{{ $item->quantity }}</td>
                            <td>${{ number_format($item->price * $item->quantity, 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="order-total">
                Total: ${{ number_format($order->total, 2) }}
            </div>
        </div>

        <div style="margin-top: 30px;">
            <a href="{{ route('orders.index') }}" class="btn" style="background-color: #6c757d;">Back to Orders</a>
        </div>
    </div>
@endsection
