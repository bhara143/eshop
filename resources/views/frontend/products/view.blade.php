@extends('layouts.front')
@section('container')
<div class="py-3 mb-4 shadow-sm bg-warning border-top">
    <div class="container">
    <h6 class="mb-0">collection/{{$product->category->name}}/{{$product->name}}</h6>
</div>
</div>

  <div class="container">
    <div class="card shadow product_data">
     <div class="card-body">
        <div class="row">
            <div class="col-md-4 border-right">
                <img src="{{asset('upload/product/'.$product->image)}}"  class="w-100">
                </div>

        <div class="col-md-8">
            <h2 class="mb-0">
                {{$product->name}}
            <label style="font-size:10px" class="float-end badge bg-danger trending_tag">trending</label>
      </h2>

    <hr>
    <label class="me-3">original price:<s>Rs{{$product->original_price}}</s></label>
    <label class="fw-bold">Selling Price:Rs{{$product->selling_price}}</label>
    <p class="mt-3">
        {!!$product->small_description!!}   
    </p>
    <hr>
    @if($product->qty>0)
    <label class="badge bg-success">In stock</label>
    @else
    <label class="badge bg-danger">Out Of stock</label>
    @endif
    <div class="row">
        <div class="col-md-2">
            <input type="hidden" value="{{$product->id}}" class="prod_id">
            <label for="Quantity">Quantity</label>
            <div class="input-group text-center mb-3">
             <button class="input-group-text decrement-btn">-</button>
            <input type="text" name="quantity"  value="1" class="qty-input form-control">
            <button class="input-group-text increment-btn">+</button>
      </div>
          
</div>
<div class="col-md-10 mt-3">
@if($product->qty>0)
    <!-- <label class="badge bg-success">In stock</label> -->
    <button type="button" class="btn btn-primary me-3 addToCartBtn fload-start">Add to Cart</button>
    <button type="button" class="btn btn-success me-3 addToWishlist float-start">Add to Wishlist</button>


    @else
    <!-- <label class="badge bg-danger">Out Of stock</label> -->
    <button type="button" class="btn btn-success me-3 addToWishlist float-start">Add to Wishlist</button>
    @endif
<div>
</div>
</div>
</div>
<div class="col-md-12">
    <hr>
    <h3>Description</h3>
    <p class="mt-3">
   
    {!!$product->description!!}
</p>
</div>
</div>
</div>

@endsection
@section('scripts')

//<script>
   //$(document).ready(function(){

// $('.addToCartBtn').click(function(e){
//           e.preventDefault();
//     var  product_id=$(this).closest('.product_data').find('.prod_id').val();
//     var  product_qty=$(this).closest('.product_data').find('.qty-input').val();

//     //alert(product_id);
//     //alert(product_qty);
//     $.ajaxSetup({
//     headers: {
//         'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
//     }
// });
   
//     $.ajax({

//        method:"POST",
//        url:"/add-to-cart",
//        data:{
           
//             'product_id':product_id,
//             'product_qty':product_qty,

//        },
//        success:function(response)
//        {
//               swal(response.status);
//        }
//     });



//     });
// });

</script>



<script>
 
  
</script>
@endsection
