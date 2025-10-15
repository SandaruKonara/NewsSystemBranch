<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Enter News Details</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>

        .header {
            background-color: navy;
            color: white;
            text-align: center;
            padding: 15px;
            font-size: 24px;
        }
        body {
            background-color: #f4f6f9; /* Light gray background */
            font-family: 'Arial', sans-serif;
            color: #333; /* Dark text color for readability */
        }
        .container {
            margin-top: 50px;
            background-color: #fff;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        h2, h4 {
            color: #003366; /* Deep Blue for titles */
        }
        .form-label {
            font-weight: bold;
            color: #003366; /* Deep Blue for form labels */
        }
        .btn-primary {
            background-color: #003366; /* Deep blue primary button */
            border-color: #003366;
        }
        .btn-primary:hover {
            background-color: #002d55; /* Darker deep blue on hover */
            border-color: #002d55;
        }
        .btn-secondary {
            background-color: #5a6268; /* Gray secondary button */
            border-color: #5a6268;
        }
        .btn-secondary:hover {
            background-color: #545b62; /* Darker gray on hover */
            border-color: #545b62;
        }
        .btn-danger {
            background-color: #dc3545; /* Red button for alerts or important actions */
            border-color: #dc3545;
        }
        .btn-danger:hover {
            background-color: #c82333;
            border-color: #bd2130;
        }
        .screenshot-preview {
            margin-top: 20px;
            text-align: center;
        }
        #screenshotImg {
            max-width: 100%;
            border-radius: 8px;
        }
        .form-group {
            margin-bottom: 20px;
        }
        .form-control, .form-select {
            height: 45px;
            font-size: 1rem;
        }
        .btn-block {
            width: 100%;
        }
        .footer {
            background-color: #003366; /* Deep Blue footer */
            color: white;
            padding: 20px;
            text-align: center;
            margin-top: 50px;
        }
    </style>
</head>
<body>

<div class="header">
<h1 class="text-4xl font-bold uppercase">📰 News Portal</h1>
    </div>

<div class="container">
    
    <h2 class="text-center mb-4">Enter News Details</h2>

    <!-- URL Form to Open Website in New Tab -->
    <form action="/go" method="POST" target="_blank" class="mb-5">
        @csrf
        <div class="mb-3">
            <input type="text" name="url" class="form-control" placeholder="Enter website URL" required>
        </div>
        <div class="d-grid">
            <button type="submit" class="btn btn-primary btn-block  bg-blue-900">Go</button>
        </div>
    </form>

    <!-- Screenshot Capture Section -->
    <h4 class="text-center mb-4">Capture Screenshot </h4>
    <button id="captureBtn" class="btn btn-secondary btn-block">Capture Screenshot</button>

    <div class="screenshot-preview">
        <canvas id="screenshotCanvas" style="display:none;"></canvas>
        <h4>Screenshot Preview</h4>
        <img id="screenshotImg" width="400px" alt="Screenshot Preview">
    </div>

    <!-- News Details Submission Form -->
    <form action="{{ route('news.store') }}" method="POST">
        @csrf
        <div class="form-group">
            <label for="url" class="form-label">URL</label>
            <input type="text" id="url" name="url" class="form-control" placeholder="Enter website URL" required>
        </div>
        <div class="form-group">
            <label for="headline" class="form-label">Headline</label>
            <input type="text" name="headline" id="headline" class="form-control" required>
        </div>
        <div class="form-group">
            <label for="content" class="form-label">Content</label>
            <textarea name="content" id="content" class="form-control" rows="5" required></textarea>
        </div>
        <div class="form-group">
            <label for="newspaper_name" class="form-label">Newspaper Name</label>
            <input type="text" name="newspaper_name" id="newspaper_name" class="form-control" required>
        </div>
        <div class="form-group">
            <label for="page_no" class="form-label">Page No</label>
            <input type="number" name="page_no" id="page_no" class="form-control" required>
        </div>

            <div class="form-group">
            <label for="newspaper_date" class="form-label">Newspaper Date</label>
            <input type="date" name="newspaper_date" id="newspaper_date" class="form-control" required>
            </div>
        <div class="form-group">
            <label for="category" class="form-label">Category</label>
            <select name="category" id="category" class="form-select" required>
                <option value="Politics">Politics</option>
                <option value="Sports">Sports</option>
                <option value="Business">Business</option>
                <option value="Entertainment">Entertainment</option>
                <option value="Technology">Technology</option>
                <option value="Health">Health</option>
            </select>
        </div>
        <div class="form-group">
            <label for="classification" class="form-label">Classification</label>
            <select name="classification" id="classification" class="form-select" required>
                <option value="Adverse">Adverse</option>
                <option value="Positive">Positive</option>
                <option value="Neutral">Neutral</option>
            </select>
        </div>
        <div class="d-grid gap-2">
            <button type="submit" class="btn btn-primary btn-block">Submit News</button>
        </div>
    </form>

    <!-- View All News button -->
    <div class="text-center mt-4">
        <button onclick="window.location='{{ route('news.show') }}'"  class="btn btn-secondary btn-navy">View All News</button>
    </div>
</div>

<div class="footer">
    <p>&copy; 2025 Professional News Website. All rights reserved.</p>
</div>

<script>
    async function captureScreenshot() {
    const stream = await navigator.mediaDevices.getDisplayMedia({ video: true });
    const video = document.createElement('video');
    video.srcObject = stream;
    video.play();

    setTimeout(() => {
        const canvas = document.getElementById('screenshotCanvas');
        canvas.width = video.videoWidth;
        canvas.height = video.videoHeight;
        canvas.getContext('2d').drawImage(video, 0, 0, canvas.width, canvas.height);
        
        const imageData = canvas.toDataURL('image/png');  // Base64-encoded image

        document.getElementById('screenshotImg').src = imageData; // Display screenshot preview

        // Send screenshot data to server (via AJAX)
        sendScreenshot(imageData);

        // Stop video stream
        stream.getTracks().forEach(track => track.stop());
    }, 1000);
}

// Function to send the screenshot to the server
function sendScreenshot(imageData) {
    // Send data to server (AJAX)
    const formData = new FormData();
    formData.append('screenshot', imageData);  // append base64 image data

    // Make an AJAX request to store the screenshot in the database
    fetch('/save-screenshot', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content // Include CSRF token for security
        },
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        console.log('Screenshot saved:', data);
        // Optionally, you can show a success message here.
    })
    .catch(error => {
        console.error('Error saving screenshot:', error);
    });
}

document.getElementById('captureBtn').addEventListener('click', captureScreenshot);
</script>

</body>
</html>