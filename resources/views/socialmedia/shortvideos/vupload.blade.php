@extends('admin.home')

@section('title', 'Upload Short Video')

@section('content')
    <!-- <script src="https://cdn.tailwindcss.com"></script> -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<style>
        body {
            font-family: 'Noto Sans', Arial, sans-serif;
        }
        #video-preview-container {
            display: none;
            margin-top: 20px;
            text-align: center;
        }
        iframe {
            width: 560px;
            height: 315px;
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
</style>


<div class="w-full bg-white shadow-md py-10 px-4 md:px-16 lg:px-32 mt-10">
    <h2 class="text-2xl font-bold mb-6">Upload Social Media Short Video</h2>
    
    @if(session('flash_message'))
        <div class="alert alert-success mb-4">
            {{ session('flash_message') }}
        </div>
    @endif

    <form action="{{ route('socialmedia.shortvideos.vstore') }}" method="POST" enctype="multipart/form-data">
        @csrf
        
        <div class="flex flex-col md:flex-row md:items-center gap-4">
            <label for="video" class="font-medium">Upload Short Video/File or Enter URL:</label>
            <input type="file" id="video" name="video" accept="video/*" onchange="previewVideo(event)" class="flex-1 p-3 border rounded-lg bg-gray-100">
            <input type="url" id="video-url" class="flex-1 p-3 border rounded-lg bg-gray-100" placeholder="Enter video URL">
            <button type="button" onclick="previewVideoURL()" class="bg-blue-900 text-white py-2 px-6 rounded-lg hover:bg-blue-700">Go</button>
        </div>

        <div id="video-preview-container" >
            <h3>Video Preview:</h3>
            <iframe id="video-iframe" src="" frameborder="0" allowfullscreen ></iframe>
        </div>      

        <label class="block text-lg font-medium text-gray-700 mt-4">Headline:</label>
        <input type="text" name="headline" required class="w-full p-3 border rounded-lg bg-gray-100">

        <label class="block text-lg font-medium text-gray-700 mt-4">Content:</label>
        <textarea name="content" required class="w-full p-3 border rounded-lg bg-gray-100" rows="5"></textarea>

     <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    <!-- Left Column -->
    <div>
        

    <label class="block text-lg font-medium text-gray-700 mt-4">Social Media Name:</label>
    <select name="socialmedia_id" id="socialmedia" required class="w-full p-3 border rounded-lg bg-gray-100">
        @foreach ($socialmedias as $socialmedia)
            <option value="{{ $socialmedia->id }}">{{ $socialmedia->name }}</option>
        @endforeach
    </select>


        <label class="block text-lg font-medium text-gray-700 mt-4 text-left">Category:</label>
        <select name="category_id" id="category" required class="w-full p-3 border rounded-lg bg-gray-100">
            @foreach ($categories as $category)
                <option value="{{ $category->id }}">{{ $category->name }}</option>
            @endforeach
        </select>

        <label class="block text-lg font-medium text-gray-700 mt-4 text-left">Keywords:</label>
        <select name="keyword_ids[]" id="keyword" multiple required class="w-full p-3 border rounded-lg bg-gray-100">
            @foreach ($keywords as $keyword)
                <option value="{{ $keyword->id }}">{{ $keyword->name }}</option>
            @endforeach
        </select>
        <p class="text-sm text-gray-500 mt-1 text-left">Use the dropdown to pick multiple keywords.</p>

         <label class="block text-lg font-medium text-gray-700 mt-4 text-left">Author:</label>
        <input type="text" name="author" class="w-full p-3 border rounded-lg bg-gray-100">

       
    </div>

    <!-- Right Column -->
    <div>
        <label class="block text-lg font-medium text-gray-700 mt-4 text-left">Classification:</label>
        <select name="classification_id" id="classification" required class="w-full p-3 border rounded-lg bg-gray-100">
            @foreach ($classifications as $classification)
                <option value="{{ $classification->id }}">{{ $classification->name }}</option>
            @endforeach
        </select>

        <label class="block text-lg font-medium text-gray-700 mt-4 text-left">Published Date:</label>
        <input type="date" name="date" required class="w-full p-3 border rounded-lg bg-gray-100">

         <label class="block text-lg font-medium text-gray-700 mt-4 text-left">URL (Optional):</label>
        <input type="text" name="url" class="w-full p-3 border rounded-lg bg-gray-100">
    </div>
</div>

<br>

        <button type="submit" class="custom-button green-button">
            Submit
        </button>
    </form>

    <div class="text-center mt-4">
    <button onclick="window.location='{{ route('socialmedia.shortvideos.vshow') }}'" class="custom-button blue-button" >
        View All Short Videos
    </button>
</div>
</div>

<script>
    function previewVideo(event) {
        const videoFile = event.target.files[0];
        const videoPreviewContainer = document.getElementById('video-preview-container');
        const videoIframe = document.getElementById('video-iframe');

        if (videoFile) {
            const videoURL = URL.createObjectURL(videoFile);
            videoIframe.src = videoURL;
            videoPreviewContainer.style.display = 'block';
        } else {
            videoPreviewContainer.style.display = 'none';
        }
    }

    function previewVideoURL() {
        const videoURL = document.getElementById('video-url').value;
        const videoPreviewContainer = document.getElementById('video-preview-container');
        const videoIframe = document.getElementById('video-iframe');

        if (videoURL.includes("youtube.com") || videoURL.includes("vimeo.com")) {
            const embedURL = videoURL.replace("watch?v=", "embed/");
            videoIframe.src = embedURL;
            videoPreviewContainer.style.display = 'block';
        } else {
            alert("Please enter a valid YouTube or Vimeo URL.");
        }
    }
    // Enhance keywords dropdown
    if (window.jQuery && $('#keyword').length) {
        $('#keyword').select2({
            placeholder: 'Select keywords',
            width: '100%',
            allowClear: true
        });
    }
</script>
@endsection
