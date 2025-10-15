@extends('admin.home')

@section('content')
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Cropper.js -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.12/cropper.min.css" rel="stylesheet">
    <!-- TailwindCSS -->
    <!-- <script src="https://cdn.tailwindcss.com"></script> -->

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>

    <style>
    body {
        background-color: #f8f9fa;
        font-family: 'Arial', sans-serif;
    }
    .container {
        max-width: 2000px;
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
        padding: 10px;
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
    width: 200px; /* or your desired width */
    white-space: nowrap; /* keeps text in one line */
}

</style>

<!-- Add to Cart Modal -->
<div class="modal fade" id="addToCartModal" tabindex="-1" aria-labelledby="addToCartModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <form action="{{ route('socialmedia.cart.add') }}" method="POST" class="modal-content">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title" id="addToCartModalLabel">Select News Articles to Add to Cart</h5>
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
        <form action="{{ route('socialmedia.filter') }}" method="GET" class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="filterModalLabel">Filter News Entries</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body row">
                <!-- Category -->
                <div class="mb-3 col-md-4">
                    <label class="form-label">Categories</label>
                    <div class="filter-box">
                        @foreach($categories as $category)
                        <div class="form-check">
                            <input type="checkbox" name="categories[]" value="{{ $category->id }}" class="form-check-input" id="category{{ $category->id }}" {{ in_array($category->id, (array) request('categories', [])) ? 'checked' : '' }}>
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
                            <input type="checkbox" name="classifications[]" value="{{ $classification->id }}" class="form-check-input" id="classification{{ $classification->id }}" {{ in_array($classification->id, (array) request('classifications', [])) ? 'checked' : '' }}>
                            <label class="form-check-label" for="classification{{ $classification->id }}">{{ $classification->name }}</label>
                        </div>
                        @endforeach
                    </div>
                </div>
                <!-- telechannels -->
                <div class="mb-3 col-md-4">
                    <label class="form-label">Media</label>
                    <div class="filter-box">
                        @foreach($socialmedias as $socialmedia)
                        <div class="form-check">
                            <input type="checkbox" name="socialmedias[]" value="{{ $socialmedia->id }}" class="form-check-input" id="socialmedia{{ $socialmedia->id }}" {{ in_array($socialmedia->id, (array) request('socialmedias', [])) ? 'checked' : '' }}>
                            <label class="form-check-label" for="socialmedia{{ $socialmedia->id }}">{{ $socialmedia->name }}</label>
                        </div>
                        @endforeach
                    </div>
                </div>
              
                <!-- Keywords (Checkbox List) -->
                <div class="mb-3 col-md-6">
                    <label class="form-label">Keywords</label>
                    @php($selectedKws = (array) request('keywords', []))
                    @if(empty($selectedKws) && request('keyword'))
                        @php($selectedKws = [request('keyword')])
                    @endif
                    <div class="filter-box">
                        @foreach(($keywords ?? []) as $idx => $kw)
                        <div class="form-check">
                            <input type="checkbox" name="keywords[]" value="{{ $kw }}" class="form-check-input" id="sm-kw{{ $idx }}" {{ in_array((string)$kw, array_map('strval', $selectedKws), true) ? 'checked' : '' }}>
                            <label class="form-check-label" for="sm-kw{{ $idx }}">{{ $kw }}</label>
                        </div>
                        @endforeach
                    </div>
                </div>

                      <!-- Author -->
                <div class="mb-3 col-md-6">
                    <label class="form-label">Author</label>
                    <input type="text" name="auther" class="form-control" placeholder="Enter author name" style="border-color: #3b82f6;" value="{{ request('auther', request('author', '')) }}">
                </div>

                <!-- Date Range -->
                <div class="mb-3 col-md-12">
                    <label class="form-label">Date Range</label>
                    <div class="d-flex gap-2">
                        <input type="date" name="date_from" class="form-control" style="border-color: #3b82f6;" value="{{ request('date_from') }}">
                        <input type="date" name="date_to" class="form-control" style="border-color: #3b82f6;" value="{{ request('date_to') }}">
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

<!-- news list -->
<div class="d-flex justify-content-end gap-3">
    <button type="button" class="btn btn-primary btn-small-width" data-bs-toggle="modal" data-bs-target="#filterModal">
        Filter News
    </button>
    <button type="button" class="btn btn-primary btn-small-width" data-bs-toggle="modal" data-bs-target="#addToCartModal">
     Add News to Cart
    </button>
</div>


    <div class="container mt-5">
        @foreach($news as $entry)
            <div class="card mb-4" id="news-entry-{{ $entry->id }}">
               <div class="card-header d-flex justify-content-between align-items-center">
    <h4 style="padding-left: 65px;">{{ $entry->headline }}</h4>
    
    <div>
        <!-- Edit Icon -->
        <!-- <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#editModal-{{ $entry->id }}">
            ✏️
        </button> -->
        <!-- Delete Icon -->
        <!-- <button class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#deleteModal-{{ $entry->id }}">
            🗑️
        </button> -->
    </div>
</div>

                
                <div class="card-body">
                    <div class="row">
                        <!-- Left Column -->
                        <div class="col-md-3">
                            <div class="news-column">
                                <label for="socialmedia_id" class="form-label" style="padding-left: 50px;"><strong>Socialmedia Name:</strong></label>
                                <p id="socialmedia_id" class="text-muted" style="padding-left: 50px;">{{ $entry->socialmedia->name }}</p>
                            </div>
                            <div class="news-column">
                                <label for="category" class="form-label" style="padding-left: 50px;"><strong>Category:</strong></label>
                                <p id="category" class="text-muted" style="padding-left: 50px;">{{ $entry->category->name }}</p>
                            </div>
                            <div class="news-column">
                                <label for="classification" class="form-label" style="padding-left: 50px;"><strong>Classification:</strong></label>
                                <p id="classification" class="text-muted" style="padding-left: 50px;">{{ $entry->classification->name }}</p>
                            </div>

                            <div class="news-column">
                                <label for="keyword" class="form-label" style="padding-left: 50px;"><strong>Keyword:</strong></label>
                                <p id="keyword" class="text-muted" style="padding-left: 50px;">
                                    @php($kwText = trim((string)$entry->keyword))
                                    @if($kwText !== '')
                                        @foreach(explode(',', $kwText) as $kw)
                                            @php($kw = trim($kw))
                                            @if($kw !== '')
                                                <span class="badge bg-primary me-1">{{ $kw }}</span>
                                            @endif
                                        @endforeach
                                    @elseif(!empty($entry->primaryKeyword?->name))
                                        <span class="badge bg-primary me-1">{{ $entry->primaryKeyword->name }}</span>
                                    @else
                                        N/A
                                    @endif
                                </p>
                            </div>

                            <div class="news-column">
                                <label for="author" class="form-label" style="padding-left: 50px;"><strong>Author:</strong></label>
                                <p id="author" class="text-muted" style="padding-left: 50px;">{{ $entry->author }}</p>
                            </div>
        
        
                            <div class="news-column">
                                <label for="url" class="form-label" style="padding-left: 50px;"><strong>URL:</strong></label>
                                <p id="url" class="text-muted" style="padding-left: 50px;">
                                    @if($entry->url)
                                        <a href="{{ $entry->url }}" target="_blank" class="text-blue-600 hover:text-blue-800">
                                            {{ $entry->url }}
                                        </a>
                                    @else
                                        N/A
                                    @endif
                                </p>
                            </div>
                            <div class="news-column">
                                <label for="created_at" class="form-label" style="padding-left: 50px;"><strong>Created At:</strong></label>
                                <p id="created_at" class="text-muted" style="padding-left: 50px;">{{ $entry->created_at->format('Y-m-d H:i:s') }}</p>
                            </div>
                        </div>

                        <!-- Right Column -->
                        <div class="col-md-8">
                            <!-- Headline -->
                            <div class="highlight-content">
                                <label for="headline" class="form-label"><strong>Headline:</strong></label>
                                <h5 id="headline">{{ $entry->headline }}</h5>
                            </div>

                            <!-- Content -->
                            <div class="highlight-content">
                                <label for="content" class="form-label"><strong>Content:</strong></label>
                                <p id="content">{{ $entry->content }}</p>
                            </div><br>


                            <div class="highlight-content">
                            <label for="photo" class="form-label" ><strong>Main Image:</strong></label><br><br>
                                <img src="{{ asset($entry->photo) }}" width="750" height="400" class="img img-responsive"/>
                            </div>
                            
                            @if($entry->images && $entry->images->count() > 0)
                            <div class="highlight-content">
                                <label class="form-label"><strong>Additional Images:</strong></label><br><br>
                                <div class="row">
                                    @foreach($entry->images as $image)
                                    <div class="col-md-4 mb-3">
                                        <div class="card">
                                            <img src="{{ asset($image->image_path) }}" class="card-img-top" style="height: 200px; object-fit: cover;" alt="{{ $image->original_name }}">
                                            <div class="card-body p-2">
                                                <small class="text-muted">{{ $image->original_name }}</small>
                                            </div>
                                        </div>
                                    </div>
                                    @endforeach
                                </div>
                            </div>
                            @endif
                        </div>
                    </div>

                    
                </div>

            </div>

            

            
          <!-- edit model -->
   <div class="modal fade" id="editModal-{{ $entry->id }}" tabindex="-1" aria-labelledby="editModalLabel-{{ $entry->id }}" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <form action="{{ route('socialmedia.update', $entry->id) }}" method="POST" enctype="multipart/form-data">
      @csrf
      @method('PUT')
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Edit News - {{ $entry->headline }}</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>

        <div class="modal-body">
          <!-- Headline -->
          <div class="mb-3">
            <label>Headline</label>
            <input type="text" name="headline" class="form-control" value="{{ $entry->headline }}">
          </div>

          <!-- Content -->
          <div class="mb-3">
            <label>Content</label>
            <textarea name="content" class="form-control" rows="4">{{ $entry->content }}</textarea>
          </div>

          <!-- Social Media -->
          <div class="mb-3">
            <label>Social Media</label>
            <select name="socialmedia_id" class="form-select">
              @foreach($socialmedias as $media)
                <option value="{{ $media->id }}" {{ $media->id == $entry->socialmedia_id ? 'selected' : '' }}>
                  {{ $media->name }}
                </option>
              @endforeach
            </select>
          </div>

          <!-- Category -->
          <div class="mb-3">
            <label>Category</label>
            <select name="category_id" class="form-select">
              @foreach($categories as $cat)
                <option value="{{ $cat->id }}" {{ $cat->id == $entry->category_id ? 'selected' : '' }}>
                  {{ $cat->name }}
                </option>
              @endforeach
            </select>
          </div>

          <!-- Classification -->
          <div class="mb-3">
            <label>Classification</label>
            <select name="classification_id" class="form-select">
              @foreach($classifications as $class)
                <option value="{{ $class->id }}" {{ $class->id == $entry->classification_id ? 'selected' : '' }}>
                  {{ $class->name }}
                </option>
              @endforeach
            </select>
          </div>

          <!-- Other Fields -->
          <div class="mb-3">
            <label>Keyword</label>
            <input type="text" name="keyword" class="form-control" value="{{ $entry->keyword }}">
          </div>
          <div class="mb-3">
            <label>Author</label>
            <input type="text" name="author" class="form-control" value="{{ $entry->author }}">
          </div>
          <div class="mb-3">
            <label>URL</label>
            <input type="text" name="url" class="form-control" value="{{ $entry->url }}">
          </div>

          <!-- Image Upload -->
          <div class="mb-3">
            <label>Change Image</label>
            <input type="file" name="photo" class="form-control">
            <img src="{{ asset($entry->photo) }}" width="120" class="mt-2">
          </div>
        </div>

        <div class="modal-footer">
          <button type="submit" class="btn btn-success">Update News</button>
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        </div>
      </div>
    </form>
  </div>
</div>


<!-- delete modal -->
<div class="modal fade" id="deleteModal-{{ $entry->id }}" tabindex="-1" aria-labelledby="deleteModalLabel-{{ $entry->id }}" aria-hidden="true">
    <div class="modal-dialog">
        <form action="{{ route('socialmedia.destroy', $entry->id) }}" method="POST">
            @csrf
            @method('DELETE')
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Confirm Deletion</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    Are you sure you want to delete <strong>{{ $entry->headline }}</strong>?
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-danger">Yes, Delete</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                </div>
            </div>
        </form>
    </div>
</div>
        @endforeach


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
    document.getElementById('clearFiltersBtn').addEventListener('click', function () {
        // Clear the form
        const modalForm = document.querySelector('#filterModal form');
        if (modalForm) {
            modalForm.reset();
        }
        
        // Redirect to the base shows page without any filters
        window.location.href = '{{ route("socialmedia.shows") }}';
    });
</script>
@endsection