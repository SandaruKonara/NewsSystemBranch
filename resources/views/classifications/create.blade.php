@extends('layout')
@section('content')

<div class="card">
    <div class="card-header">Categories</div>
    <div class="card-body">
        <form action="{{url('categories')}}" method="post">
            {!! csrf_field() !!}
            <label>Name</label><br>
            <input type="text" name="name" id="name" class="form-control"><br>
            <label>Short Name</label><br>
            <input type="text" name="short_name" id="short_name"  class="form-control"><br>
            
            <input type="submit" value="Save"  class="btn btn-success"><br>
        </form>

    </div>

</div>
@stop