@extends('layouts.front')
@section('container')

<div class="py-3 mb-4 shadow-sm bg-warning border-top">
    <div class="container">
        <h6 class="mb-0">
            <a href="{{url('/')}}">
                Home
</a>/
<a href="{{url('wishlist')}}">
    Wishlist
</a>/
</div>
</div>
<div class="container my-5">
    <div class="card shodow">
      <div class="card-body">
      @if($wishlist->count()>0)
        @foreach($wishlist as $items)

        <div class="row product_data">
            <div class="col-md-2">
                <img src="{{asset('upload/product/'.$items->products->image)}}" width="70" height="70px" alt="Image here">
</div>
<div class="col-md-2 my-auto">
    <h6>{{$items->products->name}} </h6>
</div>
<div class="col-md-2 my-auto">
<h6> Rs{{$items->products->selling_price}}</h6>
</div>
<div class="col-md-2 my-auto">
    <input type="hidden" class="prod_id" value="{{$items->prod_id}}">
    @if($items->products->qty>=$items->prod_qty)
    <lable for="quantity">Quantity</lable>
    <div class="input-group text-center mb-3" style="width:130px">
    <button class="input-group-text  decrement-btn">-</button>
    <input type="text" name="quantity" class="form-control qty-input text-center" value="1">
    <button class="input-group-text  increment-btn">+</button>
</div>
@else
<h6> Out of Stock</h6>
@endif
</div>
<div class="col-md-2 my-auto">
    <button class="btn btn-success addToCartBtn"><i class="fa fa-shopping"></i>Add to cart</button>
</div>
<div class="col-md-2 my-auto">
    <button class="btn btn-danger wishlistremove"><i class="fa fa-trash"></i>Remove</button>
</div>
</div>
@endforeach
</div>
</div>
      
      @else
      <h3>there is no products in your wishlist</h3> 
      @endif

</div>
 <div>
</div>
@endsection
@section('scripts')

<script>
   $(document).ready(function(){

$('.addToCartBtn').click(function(e){
          e.preventDefault();
    var  product_id=$(this).closest('.product_data').find('.prod_id').val();
    var  product_qty=$(this).closest('.product_data').find('.qty-input').val();

    //alert(product_id);
    //alert(product_qty);
    $.ajaxSetup({
    headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
});
   
$.ajax({

       method:"POST",
       url:"/add-to-cart",
       data:{
           
            'product_id':product_id,
            'product_qty':product_qty,

       },
       success:function(response)
       {
              swal(response.status);
       }
    });



    });
});

</script>

@endsection

      
