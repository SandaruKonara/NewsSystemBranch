<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search News Entries</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Arial', sans-serif;
        }
        .container {
            max-width: 900px;
        }
        .card {
            border: none;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.1);
        }
        .highlight-content {
            background-color: #eef3f9;
            border-left: 4px solid #003366;
            padding: 15px;
            margin-top: 15px;
            font-size: 1rem;
            border-radius: 5px;
        }
        .footer {
            background-color: #003366;
            color: white;
            padding: 15px;
            text-align: center;
            margin-top: 40px;
        }
    </style>
</head>
<body>

    <!-- Header -->
    <header class="bg-blue-900 text-white py-5 shadow-md w-full text-center">
        <h1 class="text-3xl font-bold uppercase">📰 Search News</h1>
    </header>

    <div class="container mt-5">

        <!-- Search Form (Aligned Right) -->
        <div class="d-flex justify-end mb-4">
            <form method="GET" action="{{ route('newss.search') }}" class="d-flex bg-white p-2 rounded shadow-sm">
                <input type="date" name="date" class="form-control form-control-sm me-2" required>
                <button type="submit" class="btn btn-sm btn-primary">Search</button>
            </form>
        </div>

        <!-- Display Search Results -->
        @if(isset($newss) && $newss->isEmpty())
            <p class="text-center text-danger fw-bold">No news found for the selected date.</p>
        @endif

        @foreach($newss as $entry)
            <div class="card mb-4 p-3">
                <div class="card-header bg-white border-0 pb-2">
                    <h4 class="text-primary">{{ $entry->headline }}</h4>
                </div>
                <div class="card-body">
                    <div class="row">
                        <!-- Left Column -->
                        <div class="col-md-3">
                            <p> Newspaper: {{ $entry->newspaper_name }}</p>
                            <p> Category: {{ $entry->category }}</p>
                            <p> Classification: {{ $entry->classification }}</p>
                            <p> Date: {{ $entry->newspaper_date }}</p>
                            <p>> Page No:{{ $entry->page_no }}</p>
                            <p> Created At: {{ $entry->created_at->format('Y-m-d H:i:s') }}</p>
                        </div>

                        <!-- Right Column -->
                        <div class="col-md-9">
                            <div class="highlight-content">
                                <h5 class="fw-bold text-dark">{{ $entry->headline }}</h5>
                                <p class="text-secondary">{{ $entry->content }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach

        <!-- Pagination -->
        @if(isset($newss))
            <div class="d-flex justify-content-center mt-4">
                {!! $newss->links() !!}
            </div>
        @endif
    </div>

    <!-- Footer -->
    <div class="footer">
        <p class="mb-0">&copy; 2025 Professional News Website. All rights reserved.</p>
    </div>

    <!-- Bootstrap JavaScript -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>