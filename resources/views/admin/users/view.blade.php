@extends('layouts.admin')
@section('container')
  
<div class="container">
    <div class="row">
        <div class="col-md-12">
            <div class="card">

             <div class="card-header bg-primary">
                    <h4 class="text-white">Users details
                    <a href="{{url('users')}}" class="btn btn-warnig text-white float-end">Back</a>
</h4>
                </div>
       <div class="card-body">
        <div class="row">
      
        <div class="col-md-4">
            <lable for="">First Name</lable>
            <div class="p-2 border">{{$users->name}}</div>
         </div>

         <div class="col-md-4">
            <lable for="">Last Name</lable>
            <div class="p-2 border">{{$users->lname}}</div>
         </div>

         <div class="col-md-4">
            <lable for="">Phone Number</lable>
            <div class="p-2 border">{{$users->phone}}</div>
         </div>

         <div class="col-md-4">
            <lable for="">Email</lable>
            <div class="p-2 border">{{$users->email}}</div>
         </div>

         <div class="col-md-4">
            <lable for="">Address1</lable>
            <div class="p-2 border">{{$users->address1}}</div>
         </div>

         <div class="col-md-4">
            <lable for="">Address2</lable>
            <div class="p-2 border">{{$users->address2}}</div>
        </div>  
         
         <div class="col-md-4">
            <lable for="">City</lable>
            <div class="p-2 border">{{$users->city}}</div>
         </div>

         <div class="col-md-4">
            <lable for="">State</lable>
            <div class="p-2 border">{{$users->state}}</div>
         </div>

         <div class="col-md-4">
            <lable for="">Pin Code</lable>
            <div class="p-2 border">{{$users->pincode}}</div>
         </div>

         <div class="col-md-4">
            <lable for="">Country</lable>
            <div class="p-2 border">{{$users->country}}</div>
         </div>        

</div>
</div>
</div>
</div>
      </div>
</div>
</div>
</div>
        
   
@endsection

   