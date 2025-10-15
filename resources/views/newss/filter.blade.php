<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View News Entries</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Cropper.js -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.12/cropper.min.css" rel="stylesheet">
    <!-- TailwindCSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.25/jspdf.plugin.autotable.min.js"></script>


    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Arial', sans-serif;
        }

        .container {
            max-width: 1000px;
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

        .footer {
            background-color: #003366;
            color: white;
            padding: 20px;
            text-align: center;
            margin-top: 50px;
        }
    </style>
</head>

<body>

    <!-- Header -->
    <header class="bg-blue-900 text-white py-6 shadow-lg w-full text-center">
        <h1 class="text-4xl font-bold uppercase">📰 Filter News Entries</h1>
    </header>

    <div class="card-body">
                    <form action="{{ route('newss.filter') }}" method="GET">
                <div class="row">
                    <!-- Category Filter -->
                    <div class="col-md-3">
                        <select name="category" class="form-control">
                            <option value="">Select Category</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->name }}">{{ $category->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Newspaper Filter -->
                    <div class="col-md-3">
                        <select name="newspaper_id" class="form-control">
                            <option value="">Select Newspaper</option>
                            @foreach($newspapers as $newspaper)
                                <option value="{{ $newspaper->name }}">{{ $newspaper->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Newspaper Date Filter -->
                    <div class="col-md-3">
                        <input type="date" name="date" class="form-control">
                    </div>

                    <div class="col-md-3">
                        <button type="submit" class="btn btn-primary mt-3">Apply Filters</button>
                    </div>
                </div>
            </form>
            </div>

    <br>

    <div class="card-footer flex justify-end">
        <button id="printButton" class="bg-blue-950 text-white font-semibold py-2 px-6 rounded-lg shadow-lg hover:bg-blue-850 focus:outline-none focus:ring-2 focus:ring-blue-400 focus:ring-opacity-50 transition duration-300">
            <i class="fa fa-print" aria-hidden="true"></i> Print Filtered
        </button>
    </div>

    <div class="container mt-5">
        @foreach($news as $entry)
            <div class="card mb-4 visible-entry" id="news-entry-{{ $entry->id }}">
                <div class="card-header">
                    <h4 style="padding-left: 65px;">{{ $entry->headline }}</h4>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3">
                            <p><strong>Newspaper Name:</strong> {{ $entry->newspaper?->name ?? 'N/A' }}</p>
                            <p><strong>Category:</strong> {{ $entry->category->name}}</p>
                            <p><strong>Classification:</strong> {{ $entry->classification->name }}</p>
                            <p><strong>Newspaper Date:</strong> {{ $entry->newspaper_date }}</p>
                            <p><strong>Page No:</strong> {{ $entry->page_no }}</p>
                            <p><strong>Created At:</strong> {{ $entry->created_at->format('Y-m-d H:i:s') }}</p>
                        </div>
                        <div class="col-md-8">
                            <div class="highlight-content">
                                <h5><strong>Headline:</strong> {{ $entry->headline }}</h5>
                            </div>
                            <div class="highlight-content">
                                <p><strong>Content:</strong> {{ $entry->content }}</p>
                            </div><br>
                            <div class="news-column">
                            <strong>Image:</strong><br><br>
                                <img src="{{ asset($entry->photo) }}" width="700" height="400" class="img img-responsive"/>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="footer">
        <p>&copy; 2025 Professional News Website. All rights reserved.</p>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
    document.getElementById("printButton").addEventListener("click", function () {
        const { jsPDF } = window.jspdf;
        const doc = new jsPDF();

        let rows = [];

        // Select only the filtered news entries visible on the page
        document.querySelectorAll(".visible-entry").forEach((entry) => {
            const headline = entry.querySelector("h4")?.innerText || "N/A";
            const newspaperName = entry.querySelector("p:nth-child(1)")?.innerText.split(": ")[1] || "N/A";
            const category = entry.querySelector("p:nth-child(2)")?.innerText.split(": ")[1] || "N/A";
            const classification = entry.querySelector("p:nth-child(3)")?.innerText.split(": ")[1] || "N/A";
            const newspaperDate = entry.querySelector("p:nth-child(4)")?.innerText.split(": ")[1] || "N/A";
            const pageNo = entry.querySelector("p:nth-child(5)")?.innerText.split(": ")[1] || "N/A";
            const createdAt = entry.querySelector("p:nth-child(6)")?.innerText.split(": ")[1] || "N/A";
            const contentText = entry.querySelector(".highlight-content:nth-child(2) p")?.innerText || "N/A";

            rows.push([headline, newspaperName, category, classification, newspaperDate, pageNo, createdAt, contentText]);
        });

        // Add title
        doc.setFontSize(18);
        doc.text("Filtered News Entries", 15, 15);

        // Generate table using autoTable
        doc.autoTable({
            head: [["Headline", "Newspaper", "Category", "Classification", "Date", "Page No", "Created At", "Content"]],
            body: rows,
            startY: 25,
            styles: { fontSize: 10, cellWidth: 'wrap' },
            columnStyles: {
                0: { cellWidth: 30 }, // Headline
                1: { cellWidth: 25 }, // Newspaper
                2: { cellWidth: 20 }, // Category
                3: { cellWidth: 25 }, // Classification
                4: { cellWidth: 20 }, // Date
                5: { cellWidth: 15 }, // Page No
                6: { cellWidth: 25 }, // Created At
                7: { cellWidth: 50 }  // Content
            }
        });

        // Save PDF
        doc.save("filtered-news.pdf");
    });
</script>

</body>
</html>