@extends('admin.home')

@section('content')

<!-- PDF.js CDN -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.min.js"></script>
<!-- Font Awesome for icons -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

<!-- Internal Styles -->

<!-- Style -->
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

    /* PDF Viewer Styles */
    .pdf-viewer-container {
        border: 1px solid #ddd;
        border-radius: 8px;
        padding: 15px;
        background-color: #f8f9fa;
    }
    
    .pdf-controls {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
    }
    
    .pdf-preview-info {
        margin-top: 10px;
        padding: 10px;
        background-color: #e9ecef;
        border-radius: 5px;
        border-left: 4px solid #dc3545;
    }
    
    /* PDF Modal Styles */
    .pdf-modal .modal-dialog {
        max-width: 90vw;
        width: 90vw;
        height: 90vh;
        margin: 2vh auto;
    }
    
    .pdf-modal .modal-content {
        height: 100%;
        display: flex;
        flex-direction: column;
    }
    
    .pdf-modal .modal-body {
        flex: 1;
        padding: 0;
        overflow: hidden;
    }
    
    .pdf-viewer-frame {
        width: 100%;
        height: 100%;
        border: none;
        background: #f5f5f5;
    }
    
    .pdf-loading {
        display: flex;
        justify-content: center;
        align-items: center;
        height: 400px;
        flex-direction: column;
    }
    
    .pdf-loading .spinner-border {
        width: 3rem;
        height: 3rem;
        margin-bottom: 1rem;
    }

</style>

<div class="d-flex justify-content-end gap-3">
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
        <form action="{{ route('newss.cart.add') }}" method="POST" class="modal-content">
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
        <form action="{{ route('newss.filter') }}" method="GET" class="modal-content">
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
                <!-- Newspaper -->
                <div class="mb-3 col-md-4">
                    <label class="form-label">Newspapers</label>
                    <div class="filter-box">
                        @foreach($newspapers as $newspaper)
                        <div class="form-check">
                            <input type="checkbox" name="newspapers[]" value="{{ $newspaper->id }}" class="form-check-input" id="newspaper{{ $newspaper->id }}">
                            <label class="form-check-label" for="newspaper{{ $newspaper->id }}">{{ $newspaper->name }}</label>
                        </div>
                        @endforeach
                    </div>
                </div>
                <!-- Author -->
                <div class="mb-3 col-md-6">
                    <label class="form-label">Author</label>
                    <input type="text" name="auther" class="form-control" placeholder="Enter author name" style="border-color: #3b82f6;">
                </div>
                <!-- Keywords (Checkbox List) -->
                <div class="mb-3 col-md-6">
                    <label class="form-label">Keywords</label>
                    @php($selectedKws = (array) request('keywords', request('keyword') ? [request('keyword')] : []))
                    <div class="filter-box">
                        @foreach(($keywords ?? []) as $idx => $kw)
                        <div class="form-check">
                            <input type="checkbox" name="keywords[]" value="{{ $kw }}" class="form-check-input" id="kw{{ $idx }}" {{ in_array((string)$kw, array_map('strval', $selectedKws), true) ? 'checked' : '' }}>
                            <label class="form-check-label" for="kw{{ $idx }}">{{ $kw }}</label>
                        </div>
                        @endforeach
                    </div>
                </div>
                <!-- Date Range -->
                <div class="mb-3 col-md-12">
                    <label class="form-label">Date Range</label>
                    <div class="d-flex gap-2">
                        <input type="date" name="date_from" class="form-control" style="border-color: #3b82f6;">
                        <input type="date" name="date_to" class="form-control" style="border-color: #3b82f6;">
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

<!-- PDF Viewer Modal -->
<div class="modal fade pdf-modal" id="pdfViewerModal" tabindex="-1" aria-labelledby="pdfViewerModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="pdfViewerModalLabel">PDF Document Viewer</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="pdf-loading" id="pdfLoading">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                    <p>Loading PDF document...</p>
                </div>
                <iframe id="pdfViewerFrame" class="pdf-viewer-frame" style="display: none;"></iframe>
            </div>
            <div class="modal-footer">
                <a id="pdfDownloadBtn" href="#" download class="btn btn-info">
                    <i class="fas fa-download"></i> Download PDF
                </a>
                <a id="pdfOpenNewTabBtn" href="#" target="_blank" class="btn btn-success">
                    <i class="fas fa-external-link-alt"></i> Open in New Tab
                </a>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- News List -->
<div class="container mt-5">
    @foreach($news as $entry)
    <div class="card mb-4" id="news-entry-{{ $entry->id }}">
        <div class="card-header">
            <h4>{{ $entry->headline }}</h4>
        </div>
        <div class="card-body">
            <div class="row">
                <!-- Left Column -->
                <div class="col-md-3">
                    <div class="news-column">
                        <label class="form-label"><strong>Newspaper Name:</strong></label>
                        <p class="text-muted">{{ $entry->newspaper?->name ?? 'N/A' }}</p>
                    </div>
                    <div class="news-column">
                        <label class="form-label"><strong>Contact Number:</strong></label>
                        <p class="text-muted">
                            @if($entry->newspaper?->contact_number)
                                <a href="tel:{{ $entry->newspaper->contact_number }}" class="text-primary">{{ $entry->newspaper->contact_number }}</a>
                            @else
                                N/A
                            @endif
                        </p>
                    </div>
                    <div class="news-column">
                        <label class="form-label"><strong>Organization:</strong></label>
                        <p class="text-muted">{{ $entry->newspaper?->organization ?? 'N/A' }}</p>
                    </div>
                    <div class="news-column">
                        <label class="form-label"><strong>Category:</strong></label>
                        <p class="text-muted">{{ $entry->category->name }}</p>
                    </div>
                    <div class="news-column">
                        <label class="form-label"><strong>Classification:</strong></label>
                        <p class="text-muted">{{ $entry->classification->name }}</p>
                    </div>
                    <div class="news-column">
                        <label class="form-label"><strong>Newspaper Date:</strong></label>
                        <p class="text-muted">{{ $entry->newspaper_date }}</p>
                    </div>
                    <div class="news-column">
                        <label class="form-label"><strong>Page No:</strong></label>
                        <p class="text-muted">{{ $entry->page_no }}</p>
                    </div>
                    <div class="news-column">
                        <label class="form-label"><strong>Created At:</strong></label>
                        <p class="text-muted">{{ $entry->created_at->format('Y-m-d H:i:s') }}</p>
                    </div>
                </div>
                <!-- Right Column -->
                <div class="col-md-8">
                    <div class="highlight-content">
                        <label class="form-label"><strong>Headline:</strong></label>
                        <h5>{{ $entry->headline }}</h5>
                    </div>
                    <div class="highlight-content">
                        <label class="form-label"><strong>Content:</strong></label>
                        <p>{{ $entry->content }}</p>
                    </div>
                    <div class="highlight-content">
                        <label class="form-label"><strong>Keyword:</strong></label>
                        <p>
                            @php($kwText = trim((string) $entry->keyword))
                            @if($kwText !== '')
                                @foreach(explode(',', $kwText) as $kw)
                                    @php($kw = trim($kw))
                                    @if($kw !== '')
                                        <span class="badge bg-primary me-1">{{ $kw }}</span>
                                    @endif
                                @endforeach
                            @else
                                <span class="text-muted">N/A</span>
                            @endif
                        </p>
                    </div>
                    <br>
                    <div class="highlight-content">
                        <label class="form-label"><strong>Main Image:</strong></label><br><br>
                        <img src="{{ asset($entry->photo) }}" width="750" height="400" class="img img-responsive" />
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
                    
                    @if($entry->pdf_document)
                    <div class="highlight-content">
                        <label class="form-label"><strong>PDF Document:</strong></label><br><br>
                        <div class="pdf-viewer-container">
                            <div class="pdf-controls mb-3">
                                <!-- <button type="button" class="btn btn-primary btn-sm" onclick="viewPdfInModal('{{ asset($entry->pdf_document) }}', '{{ $entry->headline }}')">
                                    <i class="fas fa-eye"></i> View PDF
                                </button> -->
                                <a href="{{ asset($entry->pdf_document) }}" target="_blank" class="btn btn-success btn-sm">
                                    <i class="fas fa-external-link-alt"></i> Open in New Tab
                                </a>
                                <a href="{{ asset($entry->pdf_document) }}" download class="btn btn-info btn-sm">
                                    <i class="fas fa-download"></i> Download PDF
                                </a>
                            </div>
                            <div class="pdf-preview-info">
                                <small class="text-muted">
                                    <i class="fas fa-file-pdf text-danger"></i> 
                                    PDF Document Available - Click "View PDF" to preview
                                </small>
                            </div>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
    @endforeach
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    document.getElementById('clearFiltersBtn').addEventListener('click', function () {
        const modalForm = document.querySelector('#filterModal form');
        if (modalForm) {
            modalForm.reset();
        }
    });

    // PDF Viewer Function
    function viewPdfInModal(pdfUrl, title) {
        const modal = new bootstrap.Modal(document.getElementById('pdfViewerModal'));
        const modalTitle = document.getElementById('pdfViewerModalLabel');
        const pdfFrame = document.getElementById('pdfViewerFrame');
        const pdfLoading = document.getElementById('pdfLoading');
        const downloadBtn = document.getElementById('pdfDownloadBtn');
        const openNewTabBtn = document.getElementById('pdfOpenNewTabBtn');
        
        // Set modal title
        modalTitle.textContent = `PDF Document: ${title}`;
        
        // Show loading and hide iframe
        pdfLoading.style.display = 'flex';
        pdfFrame.style.display = 'none';
        
        // Set download and open new tab links
        downloadBtn.href = pdfUrl;
        openNewTabBtn.href = pdfUrl;
        
        // Show modal
        modal.show();
        
        // Load PDF in iframe
        pdfFrame.onload = function() {
            pdfLoading.style.display = 'none';
            pdfFrame.style.display = 'block';
        };
        
        pdfFrame.onerror = function() {
            pdfLoading.innerHTML = `
                <div class="alert alert-danger" role="alert">
                    <i class="fas fa-exclamation-triangle"></i>
                    Failed to load PDF. Please try downloading the file or opening in a new tab.
                </div>
            `;
        };
        
        // Use PDF.js viewer for better compatibility
        const pdfViewerUrl = `https://mozilla.github.io/pdf.js/web/viewer.html?file=${encodeURIComponent(pdfUrl)}`;
        pdfFrame.src = pdfViewerUrl;
    }

    // Reset modal when closed
    document.getElementById('pdfViewerModal').addEventListener('hidden.bs.modal', function () {
        const pdfFrame = document.getElementById('pdfViewerFrame');
        const pdfLoading = document.getElementById('pdfLoading');
        
        pdfFrame.src = '';
        pdfFrame.style.display = 'none';
        pdfLoading.style.display = 'flex';
        pdfLoading.innerHTML = `
            <div class="spinner-border text-primary" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
            <p>Loading PDF document...</p>
        `;
    });
</script>

@endsection