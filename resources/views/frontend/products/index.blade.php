@extends('layouts.front')

@section('title')
 
welcome to e-shop
@endsection

@section('container')
<div class="py-3 mb-4 shadow-sm bg-warning border-top">
    <div class="container">
    <h6 class="mb-0">collection/{{$category->name}}</h6>
</div>
</div>
<div class="py-5">
<div class="container">
    <div class="row">
        <h2>Trending Category View</h2>
    @foreach($product as $prod)
        <div class="col-md-3 mb-3">
        <div class="card">
            <a href="{{url('category/'.$category->slug.'/'.$prod->slug)}}">
            <img src="{{asset('upload/product/'.$prod->image)}}" class="w-100" alt="product image">
        <div class="card-body">
       <h5> {{$prod->name}}</h5>
       <span class="float-start">{{$prod->selling_price}}</span>
       <span class="float-end"><s>{{$prod->original_price}}</s></span>
            
</div>
</a>
</div>
</div>
@endforeach 
</div>
</div>
</div>
@endsection
<script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
  @if(session('status'))
  <script>
swal("{{session('status')}}");
</script>
@endif