@extends('layouts.admin')
@section('container')
<div class="container">
    <div class="row justify-content-center">
     <div class="col-md-12">
      <div class="card input-group input-group-outline">
        <div class="header">

        <h2>Upadete Form</h2>
     </div>
     <div class="card-body">
    <form action="/update/{{$cate->id}}" method="post" enctype="multipart/form-data">
        @csrf
    <div class="form-group">
    <lable for="name">Name</lable>
    <input type="text" name="name" class="form-control" value="{{$cate->name}}">
    </div>
    <div class="form-group">
    <lable for="name">Slug</lable>
    <input type="text" name="slug" class="form-control" value="{{$cate->slug}}">
    </div>
    <div class="form-group">
    <lable for="popular">Popular</lable>
    <input type="checkbox" name="popular" {{$cate->popular=='1' ?'checked':''}}>
    </div>
    <div class="form-group">
    <lable for="Status">Status</lable>
    <input type="checkbox"  name="status" {{$cate->status=='1' ?'checked':''}}>
    </div>

    <div class="form-group">
    <lable for="Status">Description</lable>
    <textarea name="description" rows="3" class="form-control">{{$cate->description}}</textarea>

    </div>

    <div class="form-group">
    <lable for="Status">Meta title</lable>
    <input type="text" name="meta_title" class="form-control" value="{{$cate->meta_title}}">
    </div>


    <div class="form-group">
    <lable for="Status">Meta keywords</lable>
    <textarea name="meta_keywords" rows="3"   class="form-control">{{$cate->meta_keywords}}</textarea>
    </div>

    <div class="form-group">
    <lable for="Meta Description">Meta Description</lable>
    <textarea name="meta_descrip" rows="3"  class="form-control">{{$cate->meta_descrip}}</textarea>
    </div>

    <div class="form-group">
    <lable for="file">Image</lable>
    <input type="file" name="image" class="form-control">
    @if($cate->image)
   <img src="{{asset('assets/uploads/category/'.$cate->image)}}" width="140px" alt="category image">
     @endif
    </div>

    <div class="form-group">
    <input type="submit" class="btn btn-primary" value="submit">
    </div>

</div>
</div>
</div>
</div>
</div>
@endsection
