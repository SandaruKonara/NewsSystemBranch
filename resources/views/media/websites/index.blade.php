@extends('admin.home') <!-- Extends home.blade.php, which includes sidebar and header -->

@section('content')
<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-12">
            @if(session('flash_message'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('flash_message') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
            <!-- Websites Table Card -->
            <div class="card shadow-sm border-0">
                <div class="card-header text-white d-flex justify-content-between align-items-center" style="background-color: #001f3d;">
                    <h2 class="mb-0">Websites</h2>
                    <button type="button" class="btn btn-light btn-sm" data-bs-toggle="modal" data-bs-target="#addWebsiteModal">
                        <i class="fa fa-plus"></i> Add New Website
                    </button>
                </div>

                <div class="card-body">
                    <!-- Websites Table -->
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead>
                                <tr>
                                    <th style="width: 10%;">ID</th>
                                    <th style="width: 35%;">Website Name</th>
                                    <th style="width: 35%;">URL</th>
                                    <th style="width: 20%;">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($websites as $item)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $item->name }}</td>
                                        <td>
                                            @if($item->url)
                                                <a href="{{ $item->url }}" target="_blank" class="text-primary">{{ $item->url }}</a>
                                            @else
                                                <span class="text-muted">No URL</span>
                                            @endif
                                        </td>
                                        <td>
                                            <!-- Edit Button -->
                                            <button type="button" class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#editWebsiteModal{{ $item->id }}">
                                                <i class="fa fa-pencil-square-o"></i> Edit
                                            </button>

                                            <!-- Delete Form -->
                                            <form method="POST" action="{{ url('media/websites/' . $item->id) }}" style="display:inline" onsubmit="return confirm('Are you sure you want to delete this website?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm">
                                                    <i class="fa fa-trash-o"></i> Delete
                                                </button>
                                            </form>
                                        </td>
                                    </tr>

                                    <!-- Edit Website Modal -->
                                    <div class="modal fade" id="editWebsiteModal{{ $item->id }}" tabindex="-1" aria-labelledby="editWebsiteModalLabel{{ $item->id }}" aria-hidden="true">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="editWebsiteModalLabel{{ $item->id }}">Edit Website</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <form action="{{ url('media/websites/' . $item->id) }}" method="post">
                                                        {!! csrf_field() !!}
                                                        @method("PATCH")
                                                        <div class="mb-3">
                                                            <label for="name" class="form-label">Website Name</label>
                                                            <input type="text" name="name" id="name" value="{{ old('name', $item->name) }}" class="form-control @error('name') is-invalid @enderror" required>
                                                            @error('name')
                                                                <div class="invalid-feedback">{{ $message }}</div>
                                                            @enderror
                                                        </div>
                                                        <div class="mb-3">
                                                            <label for="url" class="form-label">Website URL</label>
                                                            <input type="url" name="url" id="url" value="{{ old('url', $item->url) }}" class="form-control @error('url') is-invalid @enderror" placeholder="https://example.com">
                                                            @error('url')
                                                                <div class="invalid-feedback">{{ $message }}</div>
                                                            @enderror
                                                        </div>
                                                        <div>
                                                            <input type="submit" value="Update" class="btn btn-success">
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal for Adding Website -->
<!-- Modal for Adding Website -->
<div class="modal fade" id="addWebsiteModal" tabindex="-1" aria-labelledby="addWebsiteModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addWebsiteModalLabel">Create New Website</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="{{ url('media/websites') }}" method="POST">
                    {!! csrf_field() !!}

                    <!-- Website Name -->
                    <div class="mb-3">
                        <label for="name" class="form-label">Website Name</label>
                        <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Website URL -->
                    <div class="mb-3">
                        <label for="url" class="form-label">Website URL</label>
                        <input type="url" name="url" id="url" class="form-control @error('url') is-invalid @enderror" value="{{ old('url') }}" placeholder="https://example.com">
                        @error('url')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Save button -->
                    <div>
                        <input type="submit" value="Save" class="btn btn-success">
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection