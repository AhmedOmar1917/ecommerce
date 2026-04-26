@extends('layouts.app')

@section('title', 'My Orders')

@section('styles')
    <style>
        .orders-container {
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
        .status-pending {
            background-color: #fff3cd;
            color: #856404;
            padding: 5px 10px;
            border-radius: 3px;
            font-weight: bold;
        }
        .status-completed {
            background-color: #d4edda;
            color: #155724;
            padding: 5px 10px;
            border-radius: 3px;
            font-weight: bold;
        }
        .status-cancelled {
            background-color: #f8d7da;
            color: #721c24;
            padding: 5px 10px;
            border-radius: 3px;
            font-weight: bold;
        }
        .empty-orders {
            text-align: center;
            padding: 40px;
            color: #666;
        }
    </style>
@endsection

@section('content')
    <h1>My Orders</h1>

    @if($orders->isEmpty())
        <div class="orders-container empty-orders">
            <p>You haven't placed any orders yet</p>
            <a href="{{ route('products.index') }}" class="btn">Start Shopping</a>
        </div>
    @else
        <div class="orders-container">
            <table>
                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Items</th>
                        <th>Date</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($orders as $order)
                        <tr>
                            <td>#{{ $order->id }}</td>
                            <td>${{ number_format($order->total, 2) }}</td>
                            <td>
                                <span class="status-{{ $order->status }}">{{ ucfirst($order->status) }}</span>
                            </td>
                            <td>{{ $order->items->count() }}</td>
                            <td>{{ $order->created_at->format('M d, Y') }}</td>
                            <td>
                                <a href="{{ route('orders.show', $order) }}" class="btn" style="padding: 5px 10px; font-size: 12px;">View</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
@endsection
