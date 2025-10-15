@extends('admin.home')

@section('content')

<!-- Font Awesome for icons -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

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
        padding: 20px;
    }
    .highlight-content {
        background-color: #e7eff7;
        border-left: 4px solid #003366;
        padding: 20px;
        margin-top: 20px;
        font-size: 1.1rem;
    }
    .news-column {
        margin-bottom: 20px;
    }
    .form-label {
        font-weight: 600;
        color: #1e40af;
        margin-bottom: 5px;
    }
    .text-muted {
        color: #6c757d !important;
    }
    
    /* Video Styles */
    .video-container {
        margin-top: 20px;
        text-align: center;
    }
    .video-player {
        width: 100%;
        max-width: 900px;
        height: 500px;
        border-radius: 8px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
    }
    .video-iframe {
        width: 100%;
        max-width: 900px;
        height: 500px;
        border-radius: 8px;
        border: none;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
    }
    .video-url-link {
        color: #1e40af;
        text-decoration: none;
        font-weight: 500;
    }
    .video-url-link:hover {
        text-decoration: underline;
    }
    
    /* Modal Styles */
    .modal-header {
        background-color: #1e3a8a;
        color: #e0e7ff;
        border-top-left-radius: 12px;
        border-top-right-radius: 12px;
        border: none;
    }
    .modal-footer {
        border: none;
    }
    .modal-content {
        border-radius: 12px;
        box-shadow: 0 0 15px rgba(10, 40, 80, 0.3);
    }
    .filter-box {
        max-height: 150px;
        overflow-y: auto;
        border: 1px solid #3b82f6;
        padding: 10px;
        border-radius: 8px;
        background-color: #e0e7ff;
    }
    .btn-small-width {
        width: 200px;
        white-space: nowrap;
    }
    .form-check-input {
        margin-right: 6px;
    }
    
    @media (max-width: 768px) {
        .video-player, .video-iframe {
            height: 300px;
        }
        .card-header {
            font-size: 1.2rem;
        }
    }
</style>

<div class="d-flex justify-content-end gap-3 mb-4">
    <button type="button" class="btn btn-primary btn-small-width" data-bs-toggle="modal" data-bs-target="#filterModal">
        Filter News
    </button>
    <button type="button" class="btn btn-primary btn-small-width" data-bs-toggle="modal" data-bs-target="#addToCartModal">
        Add News to Cart
    </button>
</div>

<!-- Add to Cart Modal -->
<div class="modal fade" id="addToCartModal" tabindex="-1" aria-labelledby="addToCartModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <form action="{{ route('websites.videos.cart.add') }}" method="POST" class="modal-content">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title" id="addToCartModalLabel">Select Video News to Add to Cart</h5>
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
                        @foreach($videos as $entry)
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
        <form action="{{ route('websites.videos.filter') }}" method="GET" class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="filterModalLabel">Filter Video News</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body row">
                <!-- Category -->
                <div class="mb-3 col-md-4">
                    <label class="form-label">Categories</label>
                    <div class="filter-box">
                        @foreach($categories as $category)
                        <div class="form-check">
                            <input type="checkbox" name="categories[]" value="{{ $category->id }}" class="form-check-input" id="category{{ $category->id }}">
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
                            <input type="checkbox" name="classifications[]" value="{{ $classification->id }}" class="form-check-input" id="classification{{ $classification->id }}">
                            <label class="form-check-label" for="classification{{ $classification->id }}">{{ $classification->name }}</label>
                        </div>
                        @endforeach
                    </div>
                </div>

                <!-- Website -->
                <div class="mb-3 col-md-4">
                    <label class="form-label">Websites</label>
                    <div class="filter-box">
                        @foreach($websites as $website)
                        <div class="form-check">
                            <input type="checkbox" name="websites[]" value="{{ $website->id }}" class="form-check-input" id="website{{ $website->id }}">
                            <label class="form-check-label" for="website{{ $website->id }}">{{ $website->name }}</label>
                        </div>
                        @endforeach
                    </div>
                </div>

                <!-- Author -->
                <div class="mb-3 col-md-6">
                    <label class="form-label">Author</label>
                    <input type="text" name="author" class="form-control" placeholder="Enter author name" style="border-color: #3b82f6;">
                </div>

                <!-- Keyword -->
                <div class="mb-3 col-md-6">
                    <label class="form-label">Keyword</label>
                    <input type="text" name="keyword" class="form-control" placeholder="Enter keyword" style="border-color: #3b82f6;">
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

<!-- Video News List -->
<div class="container mt-5">
    @foreach($videos as $entry)
    <div class="card mb-4" id="news-entry-{{ $entry->id }}">
        <div class="card-header">
            <h4>{{ $entry->headline }}</h4>
        </div>
        <div class="card-body">
            <div class="row">
                <!-- Left Column - Metadata -->
                <div class="col-md-3">
                    <div class="news-column">
                        <label class="form-label"><strong>Website Name:</strong></label>
                        <p class="text-muted">{{ $entry->website?->name ?? 'N/A' }}</p>
                    </div>
                    <div class="news-column">
                        <label class="form-label"><strong>Category:</strong></label>
                        <p class="text-muted">{{ $entry->category->name ?? 'N/A' }}</p>
                    </div>
                    <div class="news-column">
                        <label class="form-label"><strong>Classification:</strong></label>
                        <p class="text-muted">{{ $entry->classification->name ?? 'N/A' }}</p>
                    </div>
                    <div class="news-column">
                        <label class="form-label"><strong>Keyword:</strong></label>
                        <p class="text-muted">{{ $entry->keyword ?? 'N/A' }}</p>
                    </div>
                    <div class="news-column">
                        <label class="form-label"><strong>Author:</strong></label>
                        <p class="text-muted">{{ $entry->author ?? 'N/A' }}</p>
                    </div>
                    <div class="news-column">
                        <label class="form-label"><strong>Date:</strong></label>
                        <p class="text-muted">{{ $entry->date ? \Carbon\Carbon::parse($entry->date)->format('Y-m-d') : 'N/A' }}</p>
                    </div>
                    <div class="news-column">
                        <label class="form-label"><strong>Created At:</strong></label>
                        <p class="text-muted">{{ $entry->created_at ? $entry->created_at->format('Y-m-d H:i:s') : 'N/A' }}</p>
                    </div>
                </div>

                <!-- Right Column - Content and Video -->
                <div class="col-md-9">
                    <div class="highlight-content">
                        <label class="form-label"><strong>Headline:</strong></label>
                        <h5>{{ $entry->headline }}</h5>
                    </div>
                    <div class="highlight-content">
                        <label class="form-label"><strong>Content:</strong></label>
                        <p>{{ $entry->content }}</p>
                    </div>
                    
                    <!-- Video Display Section -->
                    <div class="video-container">
                        @if($entry->video)
                            <label class="form-label"><strong>Video:</strong></label>
                            <video controls class="video-player">
                                <source src="{{ asset($entry->video) }}" type="video/mp4">
                                Your browser does not support the video tag.
                            </video>
                        @elseif($entry->url)
                            <label class="form-label"><strong>Video URL:</strong></label>
                            <p><a href="{{ $entry->url }}" target="_blank" class="video-url-link">{{ $entry->url }}</a></p>
                            @if(str_contains($entry->url, 'youtube.com') || str_contains($entry->url, 'youtu.be'))
                                @php
                                    $embedUrl = $entry->url;
                                    if (str_contains($embedUrl, 'watch?v=')) {
                                        $embedUrl = str_replace('watch?v=', 'embed/', $embedUrl);
                                    } elseif (str_contains($embedUrl, 'youtu.be/')) {
                                        $embedUrl = str_replace('youtu.be/', 'youtube.com/embed/', $embedUrl);
                                    }
                                @endphp
                                <iframe class="video-iframe" 
                                    src="{{ $embedUrl }}" 
                                    frameborder="0" 
                                    allowfullscreen>
                                </iframe>
                            @elseif(str_contains($entry->url, 'vimeo.com'))
                                @php
                                    $vimeoId = basename(parse_url($entry->url, PHP_URL_PATH));
                                    $embedUrl = "https://player.vimeo.com/video/{$vimeoId}";
                                @endphp
                                <iframe class="video-iframe" 
                                    src="{{ $embedUrl }}" 
                                    frameborder="0" 
                                    allowfullscreen>
                                </iframe>
                            @endif
                        @else
                            <div class="alert alert-info">
                                <i class="fas fa-info-circle"></i> No video or URL provided for this entry.
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endforeach
    
    @if($videos->isEmpty())
        <div class="alert alert-info text-center">
            <i class="fas fa-info-circle"></i> No video news found.
        </div>
    @endif
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    document.getElementById('clearFiltersBtn').addEventListener('click', function () {
        const modalForm = document.querySelector('#filterModal form');
        if (modalForm) {
            modalForm.reset();
        }
    });
</script>

@endsection
