
@extends('admin.home')

@section('title', 'News Scanner')

@section('content')
<!-- TailwindCSS and Font Links Only If Needed -->
<link href="https://fonts.googleapis.com/css2?family=Noto+Sans&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Noto+Serif+Tamil&family=Noto+Serif+Sinhala&display=swap" rel="stylesheet">

<link href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.12/cropper.min.css" rel="stylesheet">
<script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.12/cropper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/tesseract.js@latest"></script>
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/tesseract.js@latest"></script>
    <!-- Select2 (enhanced dropdown) -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

      

<style>
    body {
        font-family: 'Noto Sans', Arial, sans-serif;
    }
    [lang="sin"] {
        font-family: 'Noto Serif Sinhala', sans-serif;
    }
    [lang="tam"] {
        font-family: 'Noto Serif Tamil', sans-serif;
        direction: rtl;
        text-align: right;
    }
    #imagePreviewContainer {
        max-width: 100%;
        display: none;
        position: relative;
        overflow: hidden;
    }
    #imagePreview {
        max-width: 400px;
        height: auto;
        display: block;
        margin: auto;
    }


    .custom-button {
    font-weight: bold;
    padding: 12px 24px;
    font-size: 1.125rem; /* equivalent to text-lg */
    border: none;
    border-radius: 0.5rem;
    color: white;
    cursor: pointer;
    transition: background-color 0.2s ease-in-out;
}

.green-button {
    background-color: #1a3e1a; /* Tailwind's green-900 */
}

.green-button:hover {
    background-color: #225d22; /* Tailwind's green-800 */
}

.blue-button {
    background-color: #1e3a8a; /* Tailwind's blue-900 */
}

.blue-button:hover {
    background-color: #1e40af; /* Tailwind's blue-800 */
}



.custom-button {
    font-weight: 600;
    padding: 8px 24px;
    font-size: 1rem;
    border: none;
    border-radius: 0.5rem;
    color: white;
    cursor: pointer;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    transition: background-color 0.3s ease, box-shadow 0.3s ease;
    outline: none;
}

.custom-button:focus {
    box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.5); /* blue-500 ring */
}

.green-button {
    background-color: #1a3e1a; /* Tailwind green-900 */
}

.green-button:hover {
    background-color: #225d22; /* Tailwind green-800 */
}

.blue-button {
    background-color: #1e3a8a; /* Tailwind blue-900 */
}

.blue-button:hover {
    background-color: #1e40af; /* Tailwind blue-800 */
}

.mt-6 {
    margin-top: 1.5rem;
}

 #video-preview-container {
    margin: 1rem auto 0 auto;  /* top margin 1rem, auto left/right */
    display: none;
    max-width: 800px; /* max width for preview */
    width: 100%;
}

  #video-iframe, #video-player {
    width: 100%;
    height: 450px; /* decent default height */
    border-radius: 0.5rem;
    background: black;
  }

</style>


<div class="w-full bg-white shadow-md py-10 px-4 md:px-16 lg:px-32 mt-10">
    <form action="{{ route('websites.videos.vstore') }}" method="POST" enctype="multipart/form-data">
        @csrf
        
        <div class="flex flex-col gap-4">
    <label for="video" class="font-medium">Upload Video/File or Enter URL:</label>

    <!-- Two-column layout -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <!-- Column 1: File input -->
        <input type="file" id="video" name="video" accept="video/*"
            onchange="previewVideo(event)"
            class="p-3 border rounded-lg bg-gray-100 w-full">

        <!-- Column 2: URL input + Go button -->
        <div class="flex gap-2">
            <input type="url" id="video-url" name="url"
                class="flex-1 p-3 border rounded-lg bg-gray-100"
                placeholder="Enter video URL">
            <button type="button" onclick="previewVideoURL()"
                class="custom-button blue-button">
                Go
            </button>
        </div>
    </div>
</div>

        <div id="video-preview-container">
        <h3 class="mb-2 font-semibold">Video Preview:</h3>
        <!-- We'll toggle between these two -->
        <video id="video-player" controls style="display:none;"></video>
        <iframe id="video-iframe" frameborder="0" allowfullscreen style="display:none;"></iframe>
        </div>
      
     <div>
        <label class="block text-lg font-medium text-gray-700">Headline:</label>
        <input type="text" name="headline" required class="w-full p-3 border rounded-lg bg-gray-100">
    </div>

    <div class="md:col-span-2">
        <label class="block text-lg font-medium text-gray-700">Content:</label>
        <textarea name="content" required class="w-full p-3 border rounded-lg bg-gray-100" rows="5"></textarea>
    </div>
     <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-6">
    <!-- Left Column -->
     <div>
        <label class="block text-lg font-medium text-gray-700">Website Name:</label>
        <select name="website_id" id="website" required class="w-full p-3 border rounded-lg bg-gray-100">
            @foreach ($websites as $website)
                <option value="{{ $website->id }}">{{ $website->name }}</option>
            @endforeach
        </select>
    </div>

    <div>
        <label class="block text-lg font-medium text-gray-700">Category:</label>
        <select name="category_id" id="category" required class="w-full p-3 border rounded-lg bg-gray-100">
            @foreach ($categories as $category)
                <option value="{{ $category->id }}">{{ $category->name }}</option>
            @endforeach
        </select>
    </div>

    <div>
        <label class="block text-lg font-medium text-gray-700">Classification:</label>
        <select name="classification_id" id="classification" required class="w-full p-3 border rounded-lg bg-gray-100">
            @foreach ($classifications as $classification)
                <option value="{{ $classification->id }}">{{ $classification->name }}</option>
            @endforeach
        </select>
    </div>

    <div>
        <label class="block text-lg font-medium text-gray-700">Author:</label>
        <input type="text" name="author" required class="w-full p-3 border rounded-lg bg-gray-100">
    </div>

    <div>
        <label class="block text-lg font-medium text-gray-700">Keywords:</label>
        <select name="keyword_ids[]" id="keyword" multiple required class="w-full p-3 border rounded-lg bg-gray-100">
            @foreach ($keywords as $keyword)
                <option value="{{ $keyword->id }}">{{ $keyword->name }}</option>
            @endforeach
        </select>
        <p class="text-sm text-gray-500 mt-1">Use the dropdown to pick multiple keywords.</p>
        <div id="selectedKeywords" class="flex flex-wrap gap-2 mt-2"></div>
    </div>

    <div>
        <label class="block text-lg font-medium text-gray-700">Published date:</label>
        <input type="date" name="date" required class="w-full p-3 border rounded-lg bg-gray-100">
    </div>
</div><br>


        <button type="submit" class="custom-button green-button">
            Save
        </button>
    </form>

    <div class="text-center mt-4">
    <button onclick="window.location='{{ route('websites.videos.vshow') }}'" class="custom-button blue-button">
        View All News
    </button>
</div>
</div>

<script>
  function previewVideo(event) {
    const videoFile = event.target.files[0];
    const previewContainer = document.getElementById('video-preview-container');
    const iframe = document.getElementById('video-iframe');
    const videoPlayer = document.getElementById('video-player');

    if (videoFile) {
      const videoURL = URL.createObjectURL(videoFile);
      // Show video element, hide iframe
      videoPlayer.src = videoURL;
      videoPlayer.style.display = 'block';
      iframe.style.display = 'none';

      previewContainer.style.display = 'block';
    } else {
      previewContainer.style.display = 'none';
    }
  }

  function previewVideoURL() {
    const videoURL = document.getElementById('video-url').value;
    const previewContainer = document.getElementById('video-preview-container');
    const iframe = document.getElementById('video-iframe');
    const videoPlayer = document.getElementById('video-player');

    if (videoURL.includes("youtube.com") || videoURL.includes("vimeo.com")) {
      const embedURL = videoURL.replace("watch?v=", "embed/");
      iframe.src = embedURL;

      // Show iframe, hide video element
      iframe.style.display = 'block';
      videoPlayer.style.display = 'none';

      previewContainer.style.display = 'block';
    } else {
      alert("Please enter a valid YouTube or Vimeo URL.");
    }
  }

  // Enhance keywords dropdown and show chips
  $(function() {
    if (window.jQuery && $('#keyword').length) {
      $('#keyword').select2({ placeholder: 'Select keywords', width: '100%', allowClear: true });
      $('#keyword').on('change', function() {
        const container = document.getElementById('selectedKeywords');
        if (!container) return;
        container.innerHTML = '';
        const selected = $(this).find('option:selected').toArray().map(o => o.text);
        selected.forEach(name => {
          const chip = document.createElement('span');
          chip.className = 'px-2 py-1 bg-gray-200 rounded text-sm';
          chip.textContent = name;
          container.appendChild(chip);
        });
      });
    }
  });
</script>
@endsection