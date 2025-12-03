@extends('layouts.admin')
@section('container')
<div class="container">
   <div class="card">
    <div class="card-header">

     <h2>Dashboard Admin </h2>
      <div class="card-body">
      <table class="table bordered-table">
            <thead>
                  <tr>
                  <th>Name</th>
                  <th>Email</th>
                  <th>Phone</th>
                  <th>Action</th>
                  </tr>
            </thead>
            <tbody>
            @foreach($users as $user)
            <tr>
                  <td>{{$user->name}}</td>
                  <td>{{$user->email}}</td>
                  <td>{{$user->phone}}</td>
                <td>
                <a href="{{('users-view/'.$user->id)}}" class="btn btn-primary">view</a>
                </td>
            </tr>
            @endforeach
            </tbody>
</table>
</div>           
</div>
</div>
</div>
 
      @endsection