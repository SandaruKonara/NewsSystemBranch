@extends('admin.home') <!-- Extends home.blade.php, which includes sidebar and header -->

@section('content')
<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-12">
            <!-- Categories Table Card -->
            <div class="card shadow-sm border-0">
                <div class="card-header text-white d-flex justify-content-between align-items-center" style="background-color: #001f3d;">
                    <h2 class="mb-0">Classification</h2>
                    <button type="button" class="btn btn-light btn-sm" data-bs-toggle="modal" data-bs-target="#addClassificationModal">
                        <i class="fa fa-plus"></i> Add New 
                    </button>
                </div>

                <div class="card-body">
                    <!-- Categories Table -->
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Name</th>
                                    <th>Short Name</th>
                                    <th>Color</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($classification as $item)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $item->name }}</td>
                                        <td>{{ $item->short_name }}</td>
                                        <td>
                                            <span class="badge text-white px-3" style="background-color: {{ $item->Color }};">
                                                {{ $item->Color }}
                                            </span>
                                        </td>
                                        <td>

                                        <!-- Edit Button with Professional Color -->
                                        <button type="button" class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#editClassificationModal{{ $item->id }}">
                                                <i class="fa fa-pencil-square-o"></i> Edit
                                            </button>

                                            <!-- Delete Form -->
                                            <form method="POST" action="{{ url('/classifications/' . $item->id) }}" style="display:inline" onsubmit="return confirm('Are you sure you want to delete this classification?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm">
                                                    <i class="fa fa-trash-o"></i> Delete
                                                </button>
                                            </form>
                                        </td>
                                    </tr>

                                    <!-- Modal for Editing Classification -->
                                    <div class="modal fade" id="editClassificationModal{{ $item->id }}" tabindex="-1" aria-labelledby="editClassificationModalLabel{{ $item->id }}" aria-hidden="true">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                <h5 class="modal-title" id="editClassificationModalLabel{{ $item->id }}">Edit Classification</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <form action="{{ url('classifications/' . $item->id) }}" method="POST">
                                                        @csrf
                                                        @method('PATCH')
                                                        <div class="mb-3">
                                                            <label for="name{{ $item->id }}" class="form-label">Name</label>
                                                            <input type="text" name="name" id="name{{ $item->id }}" value="{{ $item->name }}" class="form-control" required>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label for="short_name{{ $item->id }}" class="form-label">Short Name</label>
                                                            <input type="text" name="short_name" id="short_name{{ $item->id }}" value="{{ $item->short_name }}" class="form-control" required>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label for="Color{{ $item->id }}" class="form-label">Color</label>
                                                            <input type="color" name="Color" id="Color{{ $item->id }}" value="{{ $item->Color }}" class="form-control" required>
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

<!-- Modal for Adding Classification -->
<div class="modal fade" id="addClassificationModal" tabindex="-1" aria-labelledby="addClassificationModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Create New Classification</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
            <form action="{{ route('classifications.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label for="name" class="form-label">Name</label>
                    <input type="text" name="name" id="name" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label for="short_name" class="form-label">Short Name</label>
                    <input type="text" name="short_name" id="short_name" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label for="Color" class="form-label">Color</label>
                    <input type="color" name="Color" id="Color" class="form-control" required>
                </div>
                <div>
                    <input type="submit" value="Save" class="btn btn-success">
                </div>
            </form>
            </div>
        </div>
    </div>
</div>

@endsection