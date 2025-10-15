@extends('admin.home')
@section('content')

<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-12">
            <div class="card shadow-sm border-0">
                <div class="card-header text-white" style="background-color: #001f3d;">
                    <h2 class="mb-0">Edit Newspaper</h2>
                </div>
                <div class="card-body">
                    <form action="{{ url('media/newspapers/' .$newspapers->id) }}" method="post">
                        {!! csrf_field() !!}
                        @method("PATCH")
                        <input type="hidden" name="id" id="id" value="{{$newspapers->id}}" />
                        
                        <div class="mb-3">
                            <label for="name" class="form-label">Newspaper Name</label>
                            <input type="text" name="name" id="name" value="{{$newspapers->name}}" class="form-control" required>
                        </div>
                        
                        <div class="mb-3">
                            <label for="contact_number" class="form-label">Contact Number</label>
                            <input type="tel" name="contact_number" id="contact_number" value="{{$newspapers->contact_number}}" class="form-control" placeholder="+94 11 123 4567">
                        </div>
                        
                        <div class="mb-3">
                            <label for="organization" class="form-label">Organization</label>
                            <input type="text" name="organization" id="organization" value="{{$newspapers->organization}}" class="form-control" placeholder="Organization Name">
                        </div>
                        
                        <div>
                            <input type="submit" value="Update" class="btn btn-success">
                            <a href="{{ url('media/newspapers') }}" class="btn btn-secondary">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection