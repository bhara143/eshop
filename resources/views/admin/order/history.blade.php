@extends('layouts.admin')
@section('container')

 <div class="container py-5">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="card">
                            <div class="card-header">
                <div class="card-header bg-primary">
                    <h4 class="text-white">Orders history
                    <a href="{{url('orders')}}" class="btn btn-warnig text-white float-end">New Orders</a>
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
                            @foreach($orders as $item)
                         <tr>
                               <td>{{date('d-m-y',strtotime($item->created_at))}}</td>
                                <td>{{$item->tracking_no}}</td>
                                <td>{{$item->total_price}}</td>
                                <td>{{$item->status=='0'?'pending':'completed' }}</td>
                                <td> 
                                    <a href="{{url('admin/view-order/'.$item->id)}}" class="btn btn-primary">view</a>
                              
                        </tr>
                        @endforeach
                        </tbody>
                        
                </table>
                </div>
                </div>
                </div>

@endsection