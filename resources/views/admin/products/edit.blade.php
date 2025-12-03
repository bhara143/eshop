@extends('layouts.admin')
@section('container')
<div class="container">
   <div class="card input-group input-group-outline">
    <div class="card-header">
           <h2>Product</h2>
      </div>
      <div class="card body">
         <form action="/update-insert/{{$prod->id}}" method="post" enctype="multipart/form-data">
         @csrf
         <div class="col-md-6 mb-4">
                    <label for="">Category</label>
         <select class="form-select"  aria-label="Default select example">
                  <option value="">{{$prod->category->name}}</option>               
        </select>
      </div>
            <div class="row">
                <div class="col-md-6 mb-4">
                    <label for="">Name</label>
                    <input type="text" class="form-control" value="{{$prod->name}}" name="name">
               </div>

               <div class="col-md-6 mb-4">
                    <label for="">Slug</label>
                    <input type="text" class="form-control" value="{{$prod->slug}}" name="slug">
               </div>
            </div>

            <div class="row">

            <div class="col-md-6 mb-4">
                    <label for="">Small description</label>
             <textarea name="small_description" rows="3" class="form-control">{{$prod->small_description}}</textarea>

               </div>    

               <div class="col-md-6 mb-4">
                    <label for="">Description</label>
                    <textarea name="description" rows="3" class="form-control">{{$prod->description}}</textarea>
               </div>
            </div>


            <div class="row">
            <div class="col-md-6 mb-4">
                    <label for="">Original price</label>
            <input type="number" name="original_price" value="{{$prod->original_price}}" class="form-control" placeholder="Original">
               </div>

               <div class="col-md-6 mb-4">
                    <label for="">Selling Price </label>
                    <input type="number" name="selling_price" value="{{$prod->selling_price}}" class="form-control" placeholder="Selling Price">
               </div>
             </div>

            <div class="row">
                <div class="col-md-6 mb-4">
                    <label for="">Tax</label>
                    <input type="number" name="tax" value="{{$prod->tax}}" class="form-control" placeholder="Tax">
               </div>
                <div class="col-md-6 mb-4">
                    <label for="">Quantity</label>
                    <input type="number" name="qty" value="{{$prod->qty}}" class="form-control" placeholder="Quantity">
               </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-4">
                    <label for="">Status</label>
                    <input type="checkbox" value="{{$prod->status}}" name="status">
               </div>
                <div class="col-md-6 mb-4">
                    <label for="">Trending</label>
                    <input type="checkbox" name="trending" value="{{$prod->trending}}">
               </div>
            </div>
            <div class="row">
                <div class="col-md-6 mb-4">
                    <label for="">Meta Title</label>
                    <input type="text" name="meta_title" value="{{$prod->meta_title}}"  class="form-control">
               </div>
                <div class="col-md-6 mb-4">
                    <label for="">Meta keyword</label>
                    <textarea name="meta_keywords" rows="3" value="{{$prod->meta_keywords}}" class="form-control">{{$prod->meta_keywords}}</textarea>
               </div>
            </div>
            <div class="row">
                    <div class="col-md-12">
                    <label for="">Meta Description</label>  
                    <textarea name="meta_description" rows="3"  class="form-control">{{$prod->meta_description}}</textarea>

           </div>
           </div>
            

            <div class="row">
                    <div class="col-md-12">
                        <input type="file" value="{{$prod->image}}" name="image" class="form-control"> 
                    @if($prod->image)
                    <img src="{{asset('assets/uploads/product/'.$prod->image)}}" width="120px">
                    @endif
           </div>
           </div>
           <br>

            <div class="col-md-6 mb-4">
                    <input type="submit" class="btn btn-primary" value="submit">
               </div>
</form>      
</div>
</div>
</div>
      @endsection