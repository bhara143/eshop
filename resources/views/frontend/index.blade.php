@extends('layouts.front')

@section('title')
 
welcome to e-shop
@endsection

@section('container')
@include('layouts.slide')
<div class="py-5">
<div class="container">
    <div class="row">
        <h2>Featured Products Home</h2>
    <div class="owl-carousel product owl-theme">
    @foreach($product as $item)
        <div class="item">
      <a href="{{url('view-category/'.$item->slug)}}">

        <div class="card">
            <img src="{{asset('upload/product/'.$item->image)}}" width="200px" alt="product ka image">
        <div class="card-body">
       <h5> {{$item->name}}</h5>
       <span class="float-start">{{$item->selling_price}}</span>
       <span class="float-end"><s>{{$item->original_price}}</s></span>
            
</div>
</div>
</a>
</div>
@endforeach 
</div>
</div>
</div>
</div>
<div class="py-5">
<div class="container">
    <div class="row">
        <h2>Trending Category</h2>
    <div class="owl-carousel product owl-theme">
    @foreach($category as $item)
        <div class="item">
        <div class="card">
            <img src="{{asset('upload/category/'.$item->image)}}" width="200px" alt="product image">
        <div class="card-body">
       <h5> {{$item->name}}</h5>
       <span class="float-start">{{$item->selling_price}}</span>
       <span class="float-end"><s>{{$item->original_price}}</s></span>
            
</div>
</div>
</div>
@endforeach 
</div>
</div>
</div>
</div>
@endsection

@section('scripts')
<script>
$('.product').owlCarousel({
    loop:true,
    margin:10,
    nav:true,
    responsive:{
        0:{
            items:1
        },
        600:{
            items:3
        },
        1000:{
            items:5
        }
    }
})
</script>
@endsection