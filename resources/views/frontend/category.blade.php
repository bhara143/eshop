@extends('layouts.front')

@section('title') 
   category
 
@endsection

@section('container')

<div class="py-4">
    <div class="container">
        <div class="row">
            <h2 class="m-2">all category</h2>
            <div class="col-md-12">
            <div class="row">
            @foreach($category as $cate)
            <div class="col-md-4 mb-3">
            <a href="{{url('view-category/'.$cate->slug)}}">
            <div class="card">
            <img src="{{asset('upload/category/'.$cate->image)}}" width="300px" alt="category image">
        <div class="card-body">
       <h5> {{$cate->name}}</h5>
       <p>{{$cate->description}}</p>           
</div>
</div>    
</a>
</div>
 @endforeach
</div>
</div>
</div>
</div>
</div>
@endsection

<script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js">
</script>
  @if(session('status'))
  <script>
swal("{{session('status')}}");
</script>
@endif