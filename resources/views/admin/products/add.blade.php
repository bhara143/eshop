@extends('layouts.admin')
@section('container')
<div class="container">
   <div class="card input-group input-group-outline">
    <div class="card-header">
           <h2>Product</h2>
      </div>
      <div class="card body">
         <form action="/product-insert" method="post" enctype="multipart/form-data">
         @csrf

         <select class="form-select" name="cate_id" aria-label="Default select example">
                  <option value="">Select a Category</option>
                  @foreach($category as $item)
                  <option value="{{$item->id}}">{{$item->name}}</option>
            
                  @endforeach;
               
        </select>
            <div class="row">
                <div class="col-md-6 mb-4">
                    <label for="">Name</label>
                    <input type="text" class="form-control" name="name">
               </div>

               <div class="col-md-6 mb-4">
                    <label for="">Slug</label>
                    <input type="text" class="form-control" name="slug">
               </div>
            </div>

            <div class="row">

            <div class="col-md-6 mb-4">
                    <label for="">Small description</label>
             <textarea name="small_description" rows="3" class="form-control"></textarea>

               </div>    

               <div class="col-md-6 mb-4">
                    <label for="">Description</label>
                    <textarea name="description" rows="3" class="form-control"></textarea>
               </div>
            </div>


            <div class="row">
            <div class="col-md-6 mb-4">
                    <label for="">Original price</label>
            <input type="number" name="original_price" class="form-control" placeholder="Original">
               </div>

               <div class="col-md-6 mb-4">
                    <label for="">Selling Price </label>
                    <input type="number" name="selling_price" class="form-control" placeholder="Selling Price">
               </div>
             </div>

            <div class="row">
                <div class="col-md-6 mb-4">
                    <label for="">Tax</label>
                    <input type="number" name="tax" class="form-control" placeholder="Tax">
               </div>
                <div class="col-md-6 mb-4">
                    <label for="">Quantity</label>
                    <input type="number" name="qty" class="form-control" placeholder="Quantity">
               </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-4">
                    <label for="">Status</label>
                    <input type="checkbox" name="status">
               </div>
                <div class="col-md-6 mb-4">
                    <label for="">Trending</label>
                    <input type="checkbox" name="trending">
               </div>
            </div>
            <div class="row">
                <div class="col-md-6 mb-4">
                    <label for="">Meta Title</label>
                    <input type="text" name="meta_title"  class="form-control">
               </div>
                <div class="col-md-6 mb-4">
                    <label for="">Meta keyword</label>
                    <textarea name="meta_keywords" rows="3" class="form-control"></textarea>
               </div>
            </div>
            <div class="row">
                    <div class="col-md-12">
                    <label for="">Meta Description</label>  
                    <textarea name="meta_description" rows="3" class="form-control"></textarea>

           </div>
           </div>
            

            <div class="row">
                    <div class="col-md-12">
                        <input type="file" name="image" class="form-control"> 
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

      <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
  @if(session('status'))
  <script>
swal("{{session('status')}}");
</script>
@endif