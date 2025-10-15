@extends('admin.home') <!-- Extends home.blade.php, which includes sidebar and header -->

@section('content')
<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-12">
            <!-- Newspapers Table Card -->
            <div class="card shadow-sm border-0">
                <div class="card-header text-white d-flex justify-content-between align-items-center" style="background-color: #001f3d;">
                    <h2 class="mb-0">Newspapers</h2>
                    <button type="button" class="btn btn-light btn-sm" data-bs-toggle="modal" data-bs-target="#addNewspaperModal">
                        <i class="fa fa-plus"></i> Add New 
                    </button>
                </div>

                <div class="card-body">
                    <!-- Newspapers Table -->
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead>
                                <tr>
                                    <th style="width: 8%;">ID</th>
                                    <th style="width: 20%;">Newspaper Name</th>
                                    <th style="width: 18%;">Contact Number</th>
                                    <th style="width: 18%;">Contact Person Name</th>
                                    <th style="width: 21%;">Organization</th>
                                    <th style="width: 15%;">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($newspapers as $item)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $item->name }}</td>
                                        <td>
                                            @if($item->contact_number)
                                                <a href="tel:{{ $item->contact_number }}" class="text-primary">{{ $item->contact_number }}</a>
                                            @else
                                                <span class="text-muted">No Contact</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($item->contact_person)
                                                {{ $item->contact_person }}
                                            @else
                                                <span class="text-muted">No Contact Person</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($item->organization)
                                                {{ $item->organization }}
                                            @else
                                                <span class="text-muted">No Organization</span>
                                            @endif
                                        </td>
                                        <td>
                                            <!-- Edit Button with Professional Color -->
                                            <button type="button" class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#editNewspaperModal{{ $item->id }}">
                                                <i class="fa fa-pencil-square-o"></i> Edit
                                            </button>

                                            <!-- Delete Form -->
                                            <form method="POST" action="{{ url('media/newspapers/' . $item->id) }}" style="display:inline" onsubmit="return confirm('Are you sure you want to delete this newspaper?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm">
                                                    <i class="fa fa-trash-o"></i> Delete
                                                </button>
                                            </form>
                                        </td>
                                    </tr>

                                    <!-- Edit Newspaper Modal -->
                                    <div class="modal fade" id="editNewspaperModal{{ $item->id }}" tabindex="-1" aria-labelledby="editNewspaperModalLabel{{ $item->id }}" aria-hidden="true">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="editNewspaperModalLabel{{ $item->id }}">Edit Newspaper</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <form action="{{ url('media/newspapers/' . $item->id) }}" method="POST">
                                                        @csrf
                                                        @method('PATCH')
                                                        <div class="mb-3">
                                                            <label for="name" class="form-label">Newspaper Name</label>
                                                            <input type="text" name="name" id="name" value="{{ $item->name }}" class="form-control" required>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label for="contact_number" class="form-label">Contact Number</label>
                                                            <input type="tel" name="contact_number" id="contact_number" value="{{ $item->contact_number }}" class="form-control" placeholder="+94 11 123 4567">
                                                        </div>
                                                        <div class="mb-3">
                                                            <label for="contact_person" class="form-label">Contact Person Name</label>
                                                            <input type="text" name="contact_person" id="contact_person" value="{{ $item->contact_person }}" class="form-control" placeholder="Contact Person Name">
                                                        </div>
                                                        <div class="mb-3">
                                                            <label for="organization" class="form-label">Organization</label>
                                                            <input type="text" name="organization" id="organization" value="{{ $item->organization }}" class="form-control" placeholder="Organization Name">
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

<!-- Modal for Adding New Newspaper -->
<div class="modal fade" id="addNewspaperModal" tabindex="-1" aria-labelledby="addNewspaperModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Create New Newspaper</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="{{ url('media/newspapers') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="name" class="form-label">Newspaper Name</label>
                        <input type="text" name="name" id="name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label for="contact_number" class="form-label">Contact Number</label>
                        <input type="tel" name="contact_number" id="contact_number" class="form-control" placeholder="+94 11 123 4567">
                    </div>
                    <div class="mb-3">
                        <label for="contact_person" class="form-label">Contact Person Name</label>
                        <input type="text" name="contact_person" id="contact_person" class="form-control" placeholder="Contact Person Name">
                    </div>
                    <div class="mb-3">
                        <label for="organization" class="form-label">Organization</label>
                        <input type="text" name="organization" id="organization" class="form-control" placeholder="Organization Name">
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