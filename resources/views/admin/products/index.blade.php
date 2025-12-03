@extends('layouts.admin')
@section('container')

<a href="/add_product" class="btn btn-primary">Add Product</a>
<div class="container">
   <div class="card">
    <div class="card-header">
           <h2>Bharat coder</h2>
      </div>

      <div class="card body">
            <table class="table">
                  <thead>
                        <tr>
                        <th>Id</th>
                        <th>Category</th>
                        <th>Name</th>
                        <th>Description</th>
                        <th>Original Price</th>
                        <th>Selling Price</th>
                        <th>Image</th>
                        <th>Action</th>
                       </tr>
                  </thead>
                  @foreach($product as $item)
            <tbody>
            <tr>
                  <td>{{$item->id}}</td>
                  <td>{{$item->category->name}}</td>
                  <td>{{$item->name}}</td>
                 <td>{{Str::limit($item->description,10)}}</td>
                  <td>{{$item->original_price}}</td>
                  <td>{{$item->selling_price}}</td>
                  <td>
                     <img src="{{asset('upload/product/'.$item->image)}}" class="cate-image">
                  </td>
                  <td>
                  <a href="edit-product/{{$item->id}}" class="btn btn-primary">Edit</a>
                  <a href="delete-product/{{$item->id}}" class="btn btn-primary">Delete</a>
                  </td>
            </tr>
      </tbody>
      @endforeach
      </table>
      </div>
</div>
</div>
</div>
 
      @endsection