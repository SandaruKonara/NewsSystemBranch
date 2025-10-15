@extends('admin.home')

@section('content')
<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm border-0">
                <div class="card-header text-white" style="background-color: #001f3d;">
                    <h2 class="mb-0">Keyword Details</h2>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h5>Name:</h5>
                            <p class="text-muted">{{ $keyword->name }}</p>
                        </div>
                        <div class="col-md-6">
                            <h5>Short Name:</h5>
                            <p class="text-muted">{{ $keyword->short_name }}</p>
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-12">
                            <h5>Description:</h5>
                            <p class="text-muted">{{ $keyword->description ?: 'No description provided' }}</p>
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-12">
                            <h5>Created:</h5>
                            <p class="text-muted">{{ $keyword->created_at->format('M d, Y H:i') }}</p>
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-12">
                            <h5>Last Updated:</h5>
                            <p class="text-muted">{{ $keyword->updated_at->format('M d, Y H:i') }}</p>
                        </div>
                    </div>
                    <div class="d-flex gap-2 mt-4">
                        <a href="{{ url('keywords/' . $keyword->id . '/edit') }}" class="btn btn-warning">Edit Keyword</a>
                        <a href="{{ url('keywords') }}" class="btn btn-secondary">Back to Keywords</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
