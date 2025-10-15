@extends('admin.home') <!-- Extends home.blade.php, which includes sidebar and header -->

@section('content')
<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-12">
            <!-- Keywords Table Card -->
            <div class="card shadow-sm border-0">
                <div class="card-header text-white d-flex justify-content-between align-items-center" style="background-color: #001f3d;">
                    <h2 class="mb-0">Keywords</h2>
                    <button type="button" class="btn btn-light btn-sm" data-bs-toggle="modal" data-bs-target="#addKeywordModal">
                        <i class="fa fa-plus"></i> Add New Keyword
                    </button>
                </div>

                <div class="card-body">
                    <!-- Keywords Table -->
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Name</th>
                                    <th>Short Name</th>
                                    <th>Description</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($keywords as $item)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $item->name }}</td>
                                        <td>{{ $item->short_name }}</td>
                                        <td>{{ $item->description ? Str::limit($item->description, 50) : 'No description' }}</td>
                                        <td>
                                            <button type="button" class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#editKeywordModal{{ $item->id }}">
                                                <i class="fa fa-pencil-square-o"></i> Edit
                                            </button>

                                            <form method="POST" action="{{ url('keywords/' . $item->id) }}" style="display:inline" onsubmit="return confirm('Are you sure you want to delete this keyword?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm">
                                                    <i class="fa fa-trash-o"></i> Delete
                                                </button>
                                            </form>
                                        </td>
                                    </tr>

                                    <!-- Modal for Editing Keyword -->
                                    <div class="modal fade" id="editKeywordModal{{ $item->id }}" tabindex="-1" aria-labelledby="editKeywordModalLabel{{ $item->id }}" aria-hidden="true">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="editKeywordModalLabel{{ $item->id }}">Edit Keyword</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <form action="{{ url('keywords/' . $item->id) }}" method="POST">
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
                                                            <label for="description{{ $item->id }}" class="form-label">Description</label>
                                                            <textarea name="description" id="description{{ $item->id }}" class="form-control" rows="3">{{ $item->description }}</textarea>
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

<!-- Modal for Adding Keyword -->
<div class="modal fade" id="addKeywordModal" tabindex="-1" aria-labelledby="addKeywordModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Create New Keyword</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="{{ url('keywords') }}" method="POST">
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
                        <label for="description" class="form-label">Description</label>
                        <textarea name="description" id="description" class="form-control" rows="3"></textarea>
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
