@extends('layouts.front')
@section('container')
    <div class="container mt-5">
        <form action="/placeorder" method="POST">
            {{ csrf_field() }}
            <div class="row">
                <div class="col-md-7">
                    <div class="card-body">
                        <h6>Basic Details</h6>
                        <hr>
                        <div class="row checkout-form">
                            <div class="col-md-6">
                                <label for="">First Name</label>
                                <input type="text" required class="form-control firstname"
                                    value="{{ Auth::user()->name }}" name="fname" placeholder="Enter First Name">
                                <span id="fname_error" class="text-danger"></span>
                            </div>
                            <div class="col-md-6">
                                <label for="">Last Name</label>
                                <input type="text" required class="form-control lastname" name="lname"
                                    value="{{ Auth::user()->lname }}" placeholder="Enter Last Name">
                                <span id="lname_error" class="text-danger"></span>

                            </div>
                            <div class="col-md-6 mt-3">
                                <label for="">Email</label>
                                <input type="text" required class="form-control email" name="email"
                                    value="{{ Auth::user()->email }}" placeholder="Enter Email ">
                                <span id="email_error" class="text-danger"></span>

                            </div>
                            <div class="col-md-6 mt-3">
                                <label for="">Phone Number</label>
                                <input type="text" required class="form-control phone" name="phone"
                                    value="{{ Auth::user()->phone }}" placeholder="Enter Phone Number">
                                <span id="phone_error" class="text-danger"></span>
                            </div>
                            <div class="col-md-6 mt-3">
                                <label for="">Address 1</label>
                                <input type="text" required class="form-control address1" name="address1"
                                    value="{{ Auth::user()->address1 }}" placeholder="Enter Address 1">
                                <span id="add1_error" class="text-danger"></span>
                            </div>
                            <div class="col-md-6 mt-3">
                                <label for="">Address 2</label>
                                <input type="text" required class="form-control address2" name="address2"
                                    value="{{ Auth::user()->address2 }}" placeholder=" Enter Address 2">
                                <span id="add2_error" class="text-danger"></span>
                            </div>
                            <div class="col-md-6 mt-3">
                                <label for="">City </label>
                                <input type="text" required class="form-control city" name="city"
                                    value="{{ Auth::user()->city }}" placeholder="City">
                                <span id="city_error" class="text-danger"></span>
                            </div>
                            <div class="col-md-6 mt-3">
                                <label for="">State </label>
                                <input type="text" required class="form-control state" name="state"
                                    value="{{ Auth::user()->state }}" placeholder="Enter State">
                                <span id="state_error" class="text-danger"></span>
                            </div>
                            <div class="col-md-6 mt-3">
                                <label for="">Country </label>
                                <input type="text" required class="form-control country" name="country"
                                    value="{{ Auth::check() ? Auth::user()->country : '' }}" placeholder="Enter Country">
                                <span id="country_error" class="text-danger"></span>
                            </div>
                            <div class="col-md-6 mt-3">
                                <label for="">Pin Code </label>
                                <input type="text" required class="form-control pincode" name="pincode"
                                    value="{{ Auth::user()->pincode }}" placeholder="Enter Pin Code">
                                <span id="pincode_error" class="text-danger"></span>

                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-5 mt-5">
                    <div class="card">
                        <div class="card-body">
                            <h6> Order Delails</h6>
                            <hr>
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>Name</th>
                                        <th>Qty</th>
                                        <th>Price</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php
                                        $total_price = 0;
                                    @endphp

                                    @foreach ($cartitems as $items)
                                        @php
                                            $lineTotal = $items->prod_qty * $items->products->selling_price;
                                            $total_price += $lineTotal;
                                        @endphp

                                        <tr>
                                            <td>{{ $items->products->name }}</td>
                                            <td>{{ $items->prod_qty }}</td>
                                            <td>{{ $items->products->selling_price }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                            <h3>Grand Total: <span class="float-end">₹{{ $total_price }}</span></h3>

                            <hr>
                            <button type="submit" class="btn btn-success w-100 float-end checkout">Place Order | COD
                            </button>
                            <button type="button" class="btn btn-primary w-100 mt-3 paypal_btn">Pay with Paypal</button>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
@endsection

@section('scripts')

<script>
    document.querySelector('.paypal_btn').addEventListener('click', function() {
        window.location.href = "{{ route('razorpayment') }}";
    });
</script>

@endsection
