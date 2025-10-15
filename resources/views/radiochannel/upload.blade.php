@extends('admin.home')

@section('title', 'News Scanner')

@section('content')
<!-- TailwindCSS and Font Links Only If Needed -->
<link href="https://fonts.googleapis.com/css2?family=Noto+Sans&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Noto+Serif+Tamil&family=Noto+Serif+Sinhala&display=swap" rel="stylesheet">

<link href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.12/cropper.min.css" rel="stylesheet">
<script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.12/cropper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/tesseract.js@latest"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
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
        margin: 1rem auto 0 auto;  
        display: none;
        max-width: 800px; 
        width: 100%;
    }

    #video-iframe, #video-player {
        width: 100%;
        height: 450px; 
        border-radius: 0.5rem;
        background: black;
    }

    /* Make Select2 look like tags */
    .select2-selection--multiple {
        border: 1px solid #d1d5db !important; /* Tailwind gray-300 */
        border-radius: 0.5rem !important;
        padding: 6px !important;
        min-height: 48px;
    }
    .select2-selection__choice {
        background-color: #e5e7eb !important; /* Tailwind gray-200 */
        border: none !important;
        border-radius: 0.5rem !important;
        padding: 4px 10px !important;
        font-size: 0.95rem;
        color: #111827; /* Tailwind gray-900 */
    }
    .select2-selection__choice__remove {
        color: #374151 !important; /* Tailwind gray-700 */
        margin-right: 5px;
    }
</style>


<div class="w-full bg-white shadow-md py-10 px-4 md:px-16 lg:px-32 mt-10">
    <form action="{{ route('radiochannel.rstore') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <!-- Two-column layout -->
        <label for="audio" class="font-medium">Upload Audio File or Enter Streaming URL:</label>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <input type="file" id="audio" name="audio" accept="audio/*"
                onchange="previewAudio(event)"
                class="p-3 border rounded-lg bg-gray-100 w-full">

            <div class="flex gap-2">
                <input type="url" id="audio-url" name="url"
                    class="flex-1 p-3 border rounded-lg bg-gray-100"
                    placeholder="Enter streaming URL">
                <button type="button" onclick="previewAudioURL()"
                    class="custom-button blue-button">
                    Go
                </button>
            </div>
        </div><br>

        <div id="audio-preview-container">
            <h4>Audio Preview:</h4>
            <audio id="audio-player" controls></audio>
        </div>

        <!-- Keywords -->
       

        <label class="block text-lg font-medium text-gray-700 mt-4">Headline:</label>
        <input type="text" name="headline" required class="w-full p-3 border rounded-lg bg-gray-100">

        <label class="block text-lg font-medium text-gray-700 mt-4">Content:</label>
        <textarea name="content" required class="w-full p-3 border rounded-lg bg-gray-100" rows="5"></textarea>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-lg font-medium text-gray-700 mt-4">Radiochannel Name:</label>
                <select name="radiochannel_id" id="radiochannel" required class="w-full p-3 border rounded-lg bg-gray-100">
                    @foreach ($radiochannels as $radiochannel)
                        <option value="{{ $radiochannel->id }}">{{ $radiochannel->name }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-lg font-medium text-gray-700 mt-4">Category:</label>
                <select name="category_id" id="category" required class="w-full p-3 border rounded-lg bg-gray-100">
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-lg font-medium text-gray-700 mt-4">Classification:</label>
                <select name="classification_id" id="classification" required class="w-full p-3 border rounded-lg bg-gray-100">
                    @foreach ($classifications as $classification)
                        <option value="{{ $classification->id }}">{{ $classification->name }}</option>
                    @endforeach
                </select>
            </div>

            <div>
            <label class="block text-lg font-medium text-gray-700 mt-4">Keywords:</label>
            <select name="keyword_ids[]" id="keyword" multiple required class="w-full">
                @foreach ($keywords as $keyword)
                    <option value="{{ $keyword->id }}">{{ $keyword->name }}</option>
                @endforeach
            </select>
            <p class="text-sm text-gray-500 mt-1">Use the dropdown to pick multiple keywords.</p>
        </div>

            <div>
                <label class="block text-lg font-medium text-gray-700 mt-4">Author:</label>
                <input type="text" name="auther" required class="w-full p-3 border rounded-lg bg-gray-100">
            </div>

            <div>
                <label class="block text-lg font-medium text-gray-700 mt-4">Date:</label>
                <input type="date" name="date" required class="w-full p-3 border rounded-lg bg-gray-100">
            </div>
        </div><br>

        <button type="submit" class="custom-button green-button">
            Save
        </button>
    </form>

    <div class="text-center mt-4">
        <button onclick="window.location='{{ route('radiochannel.rshow') }}'" class="custom-button blue-button">
            View All Channels
        </button>
    </div>
</div>

<script>
    function previewAudio(event) {
        const audioFile = event.target.files[0];
        const audioPreviewContainer = document.getElementById('audio-preview-container');
        const audioPlayer = document.getElementById('audio-player');

        if (audioFile) {
            const audioURL = URL.createObjectURL(audioFile);
            audioPlayer.src = audioURL;
            audioPreviewContainer.style.display = 'block';
        } else {
            audioPreviewContainer.style.display = 'none';
        }
    }

    function previewAudioURL() {
        const audioURL = document.getElementById('audio-url').value;
        const audioPreviewContainer = document.getElementById('audio-preview-container');
        const audioPlayer = document.getElementById('audio-player');

        if (audioURL.startsWith("http")) {
            audioPlayer.src = audioURL;
            audioPreviewContainer.style.display = 'block';
        } else {
            alert("Please enter a valid streaming URL.");
        }
    }

    // Initialize keywords Select2 as tags with close buttons
    if (window.jQuery && $('#keyword').length) {
        $('#keyword').select2({
            placeholder: 'Select or type keywords',
            width: '100%',
            allowClear: true,
            closeOnSelect: false,
            tags: true // makes it like your screenshot
        });
    }
</script>
@endsection
