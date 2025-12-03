@extends('layouts.admin')
@section('container')
<div class="container">
   <div class="card input-group input-group-outline">
    <div class="card-header">
           <h2>Bharat coder</h2>
      </div>
      <div class="card body">
         <form action="/stores" method="post" enctype="multipart/form-data">
         @csrf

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
                    <label for="">Popular</label>
                    <input type="checkbox" name="popular">
               </div>    

               <div class="col-md-6 mb-4">
                    <label for="">Status</label>
                    <input type="checkbox"  name="status">
               </div>
            </div>


            <div class="row">
            <div class="col-md-6 mb-4">
                    <label for="">Description</label>
                    <textarea name="description" rows="3" class="form-control"></textarea>
               </div>

               <div class="col-md-6 mb-4">
                    <label for="">Meta Title </label>
                    <input type="text" class="form-control" name="meta_title">
               </div>
             </div>

            <div class="row">
                <div class="col-md-6 mb-4">
                    <label for="">Meta keyword</label>
                    <textarea name="meta_keywords" rows="3" class="form-control"></textarea>
               </div>

               <div class="col-md-6 mb-4">
                    <label for="">Meta Description</label>
                    <textarea name="meta_descrip" rows="3" class="form-control"></textarea>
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