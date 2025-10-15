@extends('layout')
@section('content')
 
<div class="card">
  <div class="card-header">Edit Categories</div>
  <div class="card-body">
      
      <form action="{{ url('categories/' .$categories->id) }}" method="post">
        {!! csrf_field() !!}
        @method("PATCH")
        <input type="hidden" name="id" id="id" value="{{$categories->id}}" id="id" />
        <label>Name</label></br>
        <input type="text" name="name" id="name" value="{{$categories->name}}" class="form-control"></br>
        <label>Short Name</label></br>
        <input type="text" name="short_name" id="short_name" value="{{$categories->short_name}}" class="form-control"></br>
       
       
        <input type="submit" value="Update" class="btn btn-success"></br>
    </form>
   
  </div>
</div>
 
@stop