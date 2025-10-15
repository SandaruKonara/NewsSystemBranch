@extends('layout')
@section('content')
 
 
<div class="card">
  <div class="card-header">Categories</div>
  <div class="card-body">
   
 
        <div class="card-body">
        <h5 class="card-title">Name : {{ $categories->name }}</h5>
        <p class="card-text">Short Name : {{ $categories->short_name }}</p>
        
  </div>
       
    </hr>
  
  </div>
</div>
@endsection