@extends('layouts.admin')
@section('container')

<a href="/add" class="btn btn-primary">Add Category</a>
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
                        <th>Name</th>
                        <th>Image</th>
                        <th>Description</th>
                        <th>Action</th>
                       </tr>
                  </thead>
                  @foreach($categories as $item)
            <tbody>
                  <tr>
                  <td>{{$item->id}}</td>
                  <td>{{$item->name}}</td>
                  <td>
                   <img src="{{asset('upload/category/'.$item->image)}}" class="cate-image">

                  </td>
                  <td>{{$item->description}}</td>
                  <td><a href="edit/{{$item->id}}" class="btn btn-primary">Edit</a>
                  <a href="delete/{{$item->id}}" class="btn btn-primary">Delete</a></td>
                  </tr>
      </tbody>
      @endforeach
      </table>
      </div>
</div>
</div>
</div>
 
      @endsection