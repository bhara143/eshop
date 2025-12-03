@extends('layouts.admin')
@section('container')
    <div class="container py-5">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <div class="card-header bg-primary">
                            <h4 class="text-white">New Orders
                                <a href="{{ url('order-history') }}" class="btn btn-warnig text-white float-end">Order
                                    History</a>
                            </h4>
                        </div>
                    </div>
                    <div class="card-body">
                        <table class="table table-bordered table">
                            <thead>
                                <tr>
                                    <th>Order</th>
                                    <th>Tracking Number</th>
                                    <th>Total Price</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($orders as $item)
                                    @php
                                        $totalQty = 0;
                                        $totalAmount = 0;

                                        foreach ($item->orderItem as $orderItem) {
                                            $totalQty += $orderItem->qty;
                                            $totalAmount += $orderItem->qty * $orderItem->price;
                                        }
                                    @endphp

                                    <tr>
                                        <td>{{ date('d-m-y', strtotime($item->created_at)) }}</td>
                                        <td>{{ $item->tracking_no }}</td>

                                        {{-- Total Amount (optional replace of $item->total_price) --}}
                                        <td>{{ $totalAmount }}</td>

                                        {{-- Show Total Quantity --}}
                                        <td>{{ $totalQty }}</td>

                                        <td>{{ $item->status == '0' ? 'pending' : 'completed' }}</td>

                                        <td>
                                            <a href="{{ url('admin/view-order/' . $item->id) }}"
                                                class="btn btn-primary">view</a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        @endsection
