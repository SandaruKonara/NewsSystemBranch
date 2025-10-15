@extends('admin.home')

@section('content')
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.12/cropper.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Arial', sans-serif;
        }

        .container {
            max-width: 1200px;
        }

        .card {
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            border: 1px solid #e0e0e0;
            border-radius: 8px;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.1);
        }

        .card-header {
            background-color: #1E3A8A;
            color: white;
            border-bottom: 2px solid #e0e0e0;
            padding: 15px;
            font-size: 1.5rem;
            font-weight: bold;
        }

        .card-body {
            background-color: white;
            padding: 30px;
        }

        .card-body h5 {
            color: #333;
            font-size: 1.2rem;
        }

        .card-body p {
            color: #555;
            font-size: 1rem;
        }

        .card-footer {
            background-color: #f1f3f5;
            border-top: 2px solid #e0e0e0;
            padding: 10px 15px;
        }

        .btn-view {
            background-color: #007bff;
            color: white;
            font-weight: bold;
            border-radius: 50px;
            padding: 8px 20px;
        }

        .btn-view:hover {
            background-color: #0056b3;
            text-decoration: none;
        }

        .heading-text {
            color: #333;
            font-size: 32px;
            font-weight: bold;
            margin-bottom: 20px;
        }

        .highlight-content {
            background-color: #e7eff7;
            border-left: 4px solid #003366;
            padding: 20px;
            margin-top: 20px;
            font-size: 1.1rem;
        }

        .news-column {
            margin-bottom: 30px;
        }

        @media (max-width: 768px) {
            .card-header {
                font-size: 1.2rem;
            }

            .card-body h5 {
                font-size: 1rem;
            }

            .highlight-content {
                font-size: 1rem;
            }
        }

        .footer {
            background-color: #003366;
            color: white;
            padding: 20px;
            text-align: center;
            margin-top: 50px;
        }

        .news-form {
            background-color: #f9f9f9;
            padding: 30px;
            border-radius: 10px;
            max-width: 700px;
            margin: 40px auto;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            font-family: Arial, sans-serif;
        }

        .news-form h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #2c3e50;
        }

        .news-item {
            background-color: #fff;
            padding: 15px 20px;
            margin-bottom: 10px;
            border-radius: 8px;
            border-left: 5px solid #3498db;
            transition: background-color 0.3s;
        }

        .news-item:hover {
            background-color: #eef6fc;
        }

        .news-item label {
            cursor: pointer;
            display: flex;
            align-items: center;
        }

        .news-item input[type="checkbox"] {
            margin-right: 10px;
        }

        .btn-primary {
            background-color: #3498db;
            color: #fff;
            border: none;
            padding: 12px 20px;
            border-radius: 6px;
            font-size: 16px;
            cursor: pointer;
            width: 100%;
            margin-top: 20px;
            transition: background-color 0.3s;
        }

        .btn-primary:hover {
            background-color: #2980b9;
        }

        header h2 {
            font-weight: bold;
            color: #1e3a8a;
        }

        .card-body.d-flex {
            gap: 10px;
        }

        .modal-header,
        .modal-footer {
            border: none;
        }

        .modal-header {
            background-color: #1e3a8a;
            color: #e0e7ff;
            border-top-left-radius: 12px;
            border-top-right-radius: 12px;
        }

        .modal-content {
            border-radius: 12px;
            box-shadow: 0 0 15px rgba(10, 40, 80, 0.3);
        }

        .form-label {
            font-weight: 600;
            color: #1e40af;
        }

        .form-check-input {
            margin-right: 6px;
        }

        .filter-box {
            max-height: 150px;
            overflow-y: auto;
            border: 1px solid #3b82f6;
            padding: 10px;
            border-radius: 8px;
            background-color: #e0e7ff;
        }

        .highlight-content {
            margin-bottom: 15px;
        }

        .highlight-content h5,
        .highlight-content p {
            color: #1e293b;
        }

        .news-column label,
        .news-column p {
            padding-left: 50px;
        }

        .btn-warning,
        .btn-danger,
        .btn-success,
        .btn-secondary {
            color: #fff;
        }

        .card-header h4 {
            padding-left: 65px;
        }

        .img-responsive {
            max-width: 100%;
            height: auto;
        }

        .btn-small-width {
            width: 200px;
            white-space: nowrap;
        }

        .keyword-badge {
            display: inline-block;
            background-color: #3b82f6;
            color: white;
            padding: 4px 10px;
            border-radius: 12px;
            margin: 2px;
            font-size: 0.85rem;
        }
    </style>

    <div class="container mt-4">
        <h2 class="heading-text">Social Media Short Videos</h2>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="d-flex justify-content-end gap-3 mb-4">
            <button type="button" class="btn btn-primary btn-small-width" data-bs-toggle="modal" data-bs-target="#filterModal">
                Filter Short Videos
            </button>
            <button type="button" class="btn btn-primary btn-small-width" data-bs-toggle="modal" data-bs-target="#addToCartModal">
                Add to Cart 
            </button>
        </div>

        <!-- Add to Cart Modal -->
        <div class="modal fade" id="addToCartModal" tabindex="-1" aria-labelledby="addToCartModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <form action="{{ route('socialmedia.shortvideos.cart.add') }}" method="POST" class="modal-content">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title" id="addToCartModalLabel">Select Short Videos to Add to Cart</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body" style="max-height: 400px; overflow-y: auto;">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Headline</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($news as $entry)
                                <tr>
                                    <td><input type="checkbox" name="selected_news[]" value="{{ $entry->id }}"></td>
                                    <td>{{ $entry->headline }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-warning">
                            <i class="fa fa-cart-plus"></i> Add Selected to Cart
                        </button>
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Filter Modal -->
        <div class="modal fade" id="filterModal" tabindex="-1" aria-labelledby="filterModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <form action="{{ route('socialmedia.shortvideos.filter') }}" method="GET" class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="filterModalLabel">Filter Short Videos</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body row">
                        <!-- Category -->
                        <div class="mb-3 col-md-4">
                            <label class="form-label">Categories</label>
                            <div class="filter-box">
                                @foreach($categories as $category)
                                <div class="form-check">
                                    <input type="checkbox" name="categories[]" value="{{ $category->id }}" 
                                        class="form-check-input" id="category{{ $category->id }}"
                                        {{ in_array($category->id, request('categories', [])) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="category{{ $category->id }}">{{ $category->name }}</label>
                                </div>
                                @endforeach
                            </div>
                        </div>

                        <!-- Classification -->
                        <div class="mb-3 col-md-4">
                            <label class="form-label">Classifications</label>
                            <div class="filter-box">
                                @foreach($classifications as $classification)
                                <div class="form-check">
                                    <input type="checkbox" name="classifications[]" value="{{ $classification->id }}" 
                                        class="form-check-input" id="classification{{ $classification->id }}"
                                        {{ in_array($classification->id, request('classifications', [])) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="classification{{ $classification->id }}">{{ $classification->name }}</label>
                                </div>
                                @endforeach
                            </div>
                        </div>

                        <!-- Social Media -->
                        <div class="mb-3 col-md-4">
                            <label class="form-label">Social Media</label>
                            <div class="filter-box">
                                @foreach($socialmedias as $socialmedia)
                                <div class="form-check">
                                    <input type="checkbox" name="socialmedias[]" value="{{ $socialmedia->id }}" 
                                        class="form-check-input" id="socialmedia{{ $socialmedia->id }}"
                                        {{ in_array($socialmedia->id, request('socialmedias', [])) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="socialmedia{{ $socialmedia->id }}">{{ $socialmedia->name }}</label>
                                </div>
                                @endforeach
                            </div>
                        </div>

                        <!-- Keywords -->
                        <div class="mb-3 col-md-6">
                            <label class="form-label">Keywords</label>
                            <div class="filter-box">
                                @foreach($allKeywords as $keyword)
                                <div class="form-check">
                                    <input type="checkbox" name="keywords[]" value="{{ $keyword }}" 
                                        class="form-check-input" id="keyword{{ $loop->index }}"
                                        {{ in_array($keyword, request('keywords', [])) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="keyword{{ $loop->index }}">{{ $keyword }}</label>
                                </div>
                                @endforeach
                            </div>
                        </div>

                        <!-- Author -->
                        <div class="mb-3 col-md-6">
                            <label class="form-label">Author</label>
                            <input type="text" name="author" class="form-control" placeholder="Enter author name" 
                                value="{{ request('author') }}" style="border-color: #3b82f6;">
                        </div>

                        <!-- Date Range -->
                        <div class="mb-3 col-md-12">
                            <label class="form-label">Date Range</label>
                            <div class="d-flex gap-2">
                                <input type="date" name="date_from" class="form-control" 
                                    value="{{ request('date_from') }}" style="border-color: #3b82f6;">
                                <input type="date" name="date_to" class="form-control" 
                                    value="{{ request('date_to') }}" style="border-color: #3b82f6;">
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer justify-content-start">
                        <button type="button" class="btn btn-danger me-auto" id="clearFiltersBtn">
                            Clear Filters
                        </button>
                        <button type="submit" class="btn btn-success">
                            Apply Filters
                        </button>
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                            Cancel
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Short Videos List -->
        @foreach($news as $entry)
            <div class="card mb-4" id="news-entry-{{ $entry->id }}">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 style="padding-left: 65px;">{{ $entry->headline }}</h4>
                    <!-- <div>
                        <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#editModal-{{ $entry->id }}">
                            ✏️
                        </button>
                        <button class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#deleteModal-{{ $entry->id }}">
                            🗑️
                        </button>
                    </div> -->
                </div>
                <div class="card-body">
                    <div class="row">
                        <!-- Left Column -->
                        <div class="col-md-3">
                            <div class="news-column">
                                <label class="form-label" style="padding-left: 50px;"><strong>Social Media:</strong></label>
                                <p class="text-muted" style="padding-left: 50px;">{{ $entry->socialmedia->name ?? 'N/A' }}</p>
                            </div>
                            
                            <div class="news-column">
                                <label class="form-label" style="padding-left: 50px;"><strong>Category:</strong></label>
                                <p class="text-muted" style="padding-left: 50px;">{{ $entry->category->name ?? 'N/A' }}</p>
                            </div>

                            <div class="news-column">
                                <label class="form-label" style="padding-left: 50px;"><strong>Classification:</strong></label>
                                <p class="text-muted" style="padding-left: 50px;">{{ $entry->classification->name ?? 'N/A' }}</p>
                            </div>
                            
                            <div class="news-column">
                                <label class="form-label" style="padding-left: 50px;"><strong>Keywords:</strong></label>
                                <p class="text-muted" style="padding-left: 50px;">
                                    @if($entry->keyword)
                                        @foreach(explode(',', $entry->keyword) as $kw)
                                            <span class="keyword-badge">{{ trim($kw) }}</span>
                                        @endforeach
                                    @else
                                        N/A
                                    @endif
                                </p>
                            </div>

                            <div class="news-column">
                                <label class="form-label" style="padding-left: 50px;"><strong>Author:</strong></label>
                                <p class="text-muted" style="padding-left: 50px;">{{ $entry->author ?? 'N/A' }}</p>
                            </div>

                            <div class="news-column">
                                <label class="form-label" style="padding-left: 50px;"><strong>URL:</strong></label>
                                <p class="text-muted" style="padding-left: 50px;">{{ $entry->url ?? 'N/A' }}</p>
                            </div>

                            <div class="news-column">
                                <label class="form-label" style="padding-left: 50px;"><strong>Created At:</strong></label>
                                <p class="text-muted" style="padding-left: 50px;">{{ $entry->created_at->format('Y-m-d H:i:s') }}</p>
                            </div>
                        </div>

                        <!-- Right Column -->
                        <div class="col-md-9">
                            <!-- Headline -->
                            <div class="highlight-content">
                                <label class="form-label"><strong>Headline:</strong></label>
                                <h5>{{ $entry->headline }}</h5>
                            </div>

                            <!-- Content -->
                            <div class="highlight-content">
                                <label class="form-label"><strong>Content:</strong></label>
                                <p>{{ $entry->content }}</p>
                            </div>

                            <!-- Video Display -->
                            @if($entry->video)
                                @php
                                    $videoPath = str_starts_with($entry->video, '/storage/') 
                                        ? $entry->video 
                                        : '/storage/' . $entry->video;
                                @endphp
                                <video controls class="w-full max-w-2xl mt-4 rounded-lg shadow-md" style="max-width: 100%; height: auto;">
                                    <source src="{{ asset($videoPath) }}" type="video/mp4">
                                    <source src="{{ asset($videoPath) }}" type="video/avi">
                                    <source src="{{ asset($videoPath) }}" type="video/mov">
                                    <source src="{{ asset($videoPath) }}" type="video/mkv">
                                    Your browser does not support the video tag.
                                </video>
                                <small class="text-muted">Video path: {{ $videoPath }}</small>
                            @elseif($entry->url)
                                <div class="embed-responsive embed-responsive-16by9">
                                    <iframe class="embed-responsive-item" src="{{ $entry->url }}" allowfullscreen></iframe>
                                </div>
                            @else
                                <p class="text-muted">No video available</p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Edit Modal -->
            <div class="modal fade" id="editModal-{{ $entry->id }}" tabindex="-1" aria-labelledby="editModalLabel-{{ $entry->id }}" aria-hidden="true">
                <div class="modal-dialog modal-lg">
                    <form action="{{ route('socialmedia.shortvideos.update', $entry->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">Edit Short Video - {{ $entry->headline }}</h5>
                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <div class="mb-3">
                                    <label class="form-label">Headline</label>
                                    <input type="text" name="headline" class="form-control" value="{{ $entry->headline }}" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Content</label>
                                    <textarea name="content" class="form-control" rows="4" required>{{ $entry->content }}</textarea>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Social Media</label>
                                    <select name="socialmedia_id" class="form-control" required>
                                        @foreach($socialmedias as $sm)
                                            <option value="{{ $sm->id }}" {{ $entry->socialmedia_id == $sm->id ? 'selected' : '' }}>{{ $sm->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Category</label>
                                    <select name="category_id" class="form-control" required>
                                        @foreach($categories as $cat)
                                            <option value="{{ $cat->id }}" {{ $entry->category_id == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Classification</label>
                                    <select name="classification_id" class="form-control" required>
                                        @foreach($classifications as $cls)
                                            <option value="{{ $cls->id }}" {{ $entry->classification_id == $cls->id ? 'selected' : '' }}>{{ $cls->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Keyword</label>
                                    <input type="text" name="keyword" class="form-control" value="{{ $entry->keyword }}">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Author</label>
                                    <input type="text" name="author" class="form-control" value="{{ $entry->author }}">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">URL</label>
                                    <input type="text" name="url" class="form-control" value="{{ $entry->url }}">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Upload New Video (Optional)</label>
                                    <input type="file" name="video" class="form-control" accept="video/*">
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="submit" class="btn btn-success">Update</button>
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Delete Modal -->
            <div class="modal fade" id="deleteModal-{{ $entry->id }}" tabindex="-1" aria-labelledby="deleteModalLabel-{{ $entry->id }}" aria-hidden="true">
                <div class="modal-dialog">
                    <form action="{{ route('socialmedia.shortvideos.destroy', $entry->id) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <div class="modal-content">
                            <div class="modal-header bg-danger text-white">
                                <h5 class="modal-title">Confirm Delete</h5>
                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                Are you sure you want to delete this short video: <strong>{{ $entry->headline }}</strong>?
                            </div>
                            <div class="modal-footer">
                                <button type="submit" class="btn btn-danger">Delete</button>
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        @endforeach
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Clear Filters functionality
        document.getElementById('clearFiltersBtn').addEventListener('click', function() {
            window.location.href = "{{ route('socialmedia.shortvideos.vshow') }}";
        });
    </script>
@endsection
