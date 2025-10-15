@extends('admin.home') <!-- Extends home.blade.php, which includes sidebar and header -->

@section('content')
<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-12">
            <!-- Radio Channels Table Card -->
            <div class="card shadow-sm border-0">
                <div class="card-header text-white d-flex justify-content-between align-items-center" style="background-color: #001f3d;">
                    <h2 class="mb-0">Radio Channels</h2>
                    <button type="button" class="btn btn-light btn-sm" data-bs-toggle="modal" data-bs-target="#addRadiochannelModal">
                        <i class="fa fa-plus"></i> Add New 
                    </button>
                </div>

                <div class="card-body">
                    <!-- Radio Channels Table -->
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead>
                                <tr>
                                    <th style="width: 15%;">ID</th>
                                    <th style="width: 65%;">Channel Name</th>
                                    <th style="width: 20%;">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($radiochannels as $item)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $item->name }}</td>
                                        <td>
                                            <!-- Edit Button -->
                                            <button type="button" class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#editRadiochannelModal{{ $item->id }}">
                                                <i class="fa fa-pencil-square-o"></i> Edit
                                            </button>

                                            <!-- Delete Form -->
                                            <form method="POST" action="{{ url('/radiochannels/' . $item->id) }}" style="display:inline" onsubmit="return confirm('Are you sure you want to delete this channel?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm">
                                                    <i class="fa fa-trash-o"></i> Delete
                                                </button>
                                            </form>
                                        </td>
                                    </tr>

                                    <!-- Edit Radio Channel Modal -->
                                    <div class="modal fade" id="editRadiochannelModal{{ $item->id }}" tabindex="-1" aria-labelledby="editRadiochannelModalLabel{{ $item->id }}" aria-hidden="true">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="editRadiochannelModalLabel{{ $item->id }}">Edit Radio Channel</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <form action="{{ url('media/radiochannels/' . $item->id) }}" method="POST">
                                                        @csrf
                                                        @method('PATCH')
                                                        <div class="mb-3">
                                                            <label for="name" class="form-label">Channel Name</label>
                                                            <input type="text" name="name" id="name" value="{{ $item->name }}" class="form-control" required>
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

<!-- Modal for Adding New Radio Channel -->
<div class="modal fade" id="addRadiochannelModal" tabindex="-1" aria-labelledby="addRadiochannelModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Create New Radio Channel</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="{{ url('media/radiochannels') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="name" class="form-label">Channel Name</label>
                        <input type="text" name="name" id="name" class="form-control" required>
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