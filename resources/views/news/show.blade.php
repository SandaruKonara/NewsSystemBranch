<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View News Entries</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Arial', sans-serif;
        }
        .container {
            max-width: 1200px;
        }
        .card {
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            border: 1px solid #e0e0e0;
            border-radius: 8px;
        }
        .card-header {
            background-color: #343a40;
            color: white;
            border-bottom: 2px solid #e0e0e0;
        }
        .card-body {
            background-color: white;
            padding: 30px;
        }
        .card-body h5 {
            color: #333;
        }
        .card-body p {
            color: #555;
        }
        .card-footer {
            background-color: #f1f3f5;
            border-top: 2px solid #e0e0e0;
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
    </style>
</head>

<body>
<div class="container mt-5">
    <h2 class="heading-text">News Entries</h2>

    @foreach($news as $entry)
        <div class="card mb-4">
            <div class="card-header">
                <h4>{{ $entry->headline }}</h4>
            </div>
            <div class="card-body">
                <div class="row">
                    <!-- Left Column -->
                    <div class="col-md-6">
                        <!-- URL -->
                        <div class="mb-3">
                            <label for="url" class="form-label"><strong>URL:</strong></label>
                            <p id="url" class="text-muted">{{ $entry->url }}</p>
                        </div>

                        <!-- Newspaper Name -->
                        <div class="mb-3">
                            <label for="newspaper_name" class="form-label"><strong>Newspaper Name:</strong></label>
                            <p id="newspaper_name" class="text-muted">{{ $entry->newspaper_name }}</p>
                        </div>

                        <!-- Category -->
                        <div class="mb-3">
                            <label for="category" class="form-label"><strong>Category:</strong></label>
                            <p id="category" class="text-muted">{{ $entry->category }}</p>
                        </div>

                        <!-- Classification -->
                        <div class="mb-3">
                            <label for="classification" class="form-label"><strong>Classification:</strong></label>
                            <p id="classification" class="text-muted">{{ $entry->classification }}</p>
                        </div>

                        <div class="mb-3">
                            <label for="newspaper_date" class="form-label"><strong>Newspaper date:</strong></label>
                            <p id="newspaper_date" class="text-muted">{{ $entry->newspaper_date }}</p>
                        </div>
                    </div>

                    
                    

                    

                    <!-- Right Column -->
                    <div class="col-md-6">
                        <!-- Headline -->
                        <div class="mb-3">
                            <label for="headline" class="form-label"><strong>Headline:</strong></label>
                            <h5 id="headline" class="text-primary">{{ $entry->headline }}</h5>
                        </div>

                        <!-- Content -->
                        <div class="mb-3">
                            <label for="content" class="form-label"><strong>Content:</strong></label>
                            <p id="content">{{ $entry->content }}</p>
                        </div>

                        <!-- Page No -->
                        <div class="mb-3">
                            <label for="page_no" class="form-label"><strong>Page No:</strong></label>
                            <p id="page_no" class="text-muted">{{ $entry->page_no }}</p>
                        </div>

                        <!-- Created At -->
                        <div class="mb-3">
                            <label for="created_at" class="form-label"><strong>Created At:</strong></label>
                            <p id="created_at" class="text-muted">{{ $entry->created_at->format('Y-m-d H:i:s') }}</p>
                        </div>
                    </div>
                </div>

                <div class="card-footer d-flex justify-content-end">
                    <a href="{{ $entry->url }}" class="btn-view" target="_blank">View Page</a>
                </div>
            </div>
        </div>
    @endforeach
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>