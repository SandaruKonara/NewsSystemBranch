
@extends('admin.home')

@section('title', 'News Scanner')

@section('content')

<link href="https://fonts.googleapis.com/css2?family=Noto+Sans&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Noto+Serif+Tamil&family=Noto+Serif+Sinhala&display=swap" rel="stylesheet">

<link href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.12/cropper.min.css" rel="stylesheet">
<script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.12/cropper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/tesseract.js@latest"></script>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/tesseract.js@latest"></script>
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
</style>


    <!-- Image Upload Section (Appears First) -->
    <div class="w-full bg-white shadow-md py-10 px-4 md:px-16 lg:px-32">
        <h2 class="text-2xl font-semibold text-gray-700 text-center">Upload an Image</h2>

        <form action="{{ route('socialmedia.sstore') }}" method="POST" enctype="multipart/form-data" class="max-w-5xl mx-auto mt-6">
            @csrf
        <label class="block text-lg font-medium text-gray-700 mt-4">Upload Image:</label>
        <input type="file" name="photo" id="imageInput" accept="image/*" required class="w-full p-3 border rounded-lg bg-gray-100">


        <!-- Image Preview -->
        <div class="mt-6 text-center">
            <div id="imagePreviewContainer">
                <img id="imagePreview" src="" alt="Image Preview">
            </div>
        </div>

        <!-- Buttons -->
        <div class="text-center mt-6">
            <button id="cropButton" class="custom-button green-button hidden">
                 Select Area
            </button>
            <button id="scanButton" class="custom-button blue-button hidden">
                 Scan Selected
            </button>
        </div>
    </div>

    <!-- OCR Output Section -->
<div class="w-full bg-gray-200 py-10 px-4 md:px-16 lg:px-32 mt-10">
    <h3 class="text-2xl font-semibold text-gray-800 text-center">Extracted Text:</h3>
    <pre id="outputText" class="bg-white p-6 mt-4 mx-auto w-full max-w-5xl rounded-lg text-gray-700 text-lg shadow-md overflow-x-auto"></pre> <!-- Reduced width here -->
</div>

    <!-- Form Section (Appears after Image Upload) -->
    <div class="w-full bg-white shadow-md py-10 px-4 md:px-16 lg:px-32 mt-10">
        <h2 class="text-2xl font-semibold text-gray-700 text-center">Enter Social Media Details</h2>
        <form action="{{ route('socialmedia.sstore') }}" class="max-w-5xl mx-auto mt-6" method="POST" enctype="multipart/form-data">
    @csrf
    <label class="block text-lg font-medium text-gray-700 mt-4">Headline:</label>
    <textarea name="headline" required class="w-full p-3 border rounded-lg bg-gray-100" rows="2"></textarea>

    <label class="block text-lg font-medium text-gray-700 mt-4">Content:</label>
    <textarea name="content" required class="w-full p-3 border rounded-lg bg-gray-100" rows="5"></textarea>
<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    <!-- Left Column -->
    <div>
        <label class="block text-lg font-medium text-gray-700 mt-4 text-left">Socialmedia Name:</label>
        <select name="socialmedia_id" id="socialmedia" required class="w-full p-3 border rounded-lg bg-gray-100">
            @foreach ($socialmedias as $socialmedia)
                <option value="{{ $socialmedia->id }}">{{ $socialmedia->name }}</option>
            @endforeach
        </select>

        <label class="block text-lg font-medium text-gray-700 mt-4 text-left">Classification:</label>
        <select name="classification_id" id="classification" required class="w-full p-3 border rounded-lg bg-gray-100">
            @foreach ($classifications as $classification)
                <option value="{{ $classification->id }}">{{ $classification->name }}</option>
            @endforeach
        </select>

        <label class="block text-lg font-medium text-gray-700 mt-4 text-left">Keywords:</label>
        <select name="keyword_ids[]" id="keyword" multiple required class="w-full p-3 border rounded-lg bg-gray-100">
            @foreach ($keywords as $keyword)
                <option value="{{ $keyword->id }}">{{ $keyword->name }}</option>
            @endforeach
        </select>
        <p class="text-sm text-gray-500 mt-1">Use the dropdown to pick multiple keywords.</p>

        <label class="block text-lg font-medium text-gray-700 mt-4 text-left">Author:</label>
        <input type="text" name="author" required class="w-full p-3 border rounded-lg bg-gray-100">
    </div>

    <!-- Right Column -->
    <div>
        <label class="block text-lg font-medium text-gray-700 mt-4 text-left">Category:</label>
        <select name="category_id" id="category" required class="w-full p-3 border rounded-lg bg-gray-100">
            @foreach ($categories as $category)
                <option value="{{ $category->id }}">{{ $category->name }}</option>
            @endforeach
        </select>

        <label class="block text-lg font-medium text-gray-700 mt-4 text-left">Published Date:</label>
        <input type="date" name="date" required class="w-full p-3 border rounded-lg bg-gray-100">

        <label class="block text-lg font-medium text-gray-700 mt-4 text-left">URL:</label>
        <input type="text" name="url"  class="w-full p-3 border rounded-lg bg-gray-100">
    </div>
</div>

<br>

<!-- Multiple Image Upload Section -->
<div class="mb-6">
    <label class="block text-lg font-medium text-gray-700 mb-2">Add Supporting Images (optional):</label>
    <div class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center hover:border-gray-400 transition-colors">
        <input type="file" id="extraImagesInput" name="images[]" accept="image/*" multiple class="hidden">
        <div class="cursor-pointer" onclick="document.getElementById('extraImagesInput').click()">
            <svg class="mx-auto h-12 w-12 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48">
                <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
            </svg>
            <p class="mt-2 text-sm text-gray-600">Click to select multiple images</p>
            <p class="text-xs text-gray-500">PNG, JPG, GIF up to 2MB each</p>
        </div>
    </div>
    <div id="extraImagesPreview" class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4 mt-4"></div>
    <div id="imageCount" class="text-sm text-gray-500 mt-2"></div>
</div>

<button type="submit" class="custom-button green-button">
    Submit News
</button>

<!-- View All News button -->
<div class="text-center mt-4">
    <button onclick="window.location='{{ route('socialmedia.shows') }}'" class="custom-button blue-button">
        View All News
    </button>
</div>
</div>



    <script>
        let cropper;
        let croppedImage;
        let newsData = {};

        $(document).ready(function () {
            // Enhance keywords dropdown
            if (window.jQuery && $('#keyword').length) {
                $('#keyword').select2({
                    placeholder: 'Select keywords',
                    width: '100%',
                    allowClear: true
                });
            }
            $.ajaxSetup({
                headers: { "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content") }
            });

            // Save News Form Data
            $("#newsForm").submit(function (e) {
                e.preventDefault();
                newsData = {
                    newspaperName: $("#newspaperName").val(),
                    category: $("#category").val(),
                    classification: $("#classification").val(),
                    pageNo: $("#pageNo").val(),
                    newspaperDate: $("#newspaperDate").val(),
                    headline: $("#headline").val(),
                    content: $("#content").val(),
                    photo: $("#photo").val(),
                    url: $("#url").val(),
                    keyword: $("#keyword").val(),
                    date: $("#date").val(),
                    author: $("#author").val(),
                };

                alert(" News details saved!");
            });

            // Handle Image Upload
            $("#imageInput").change(function () {
                const file = this.files[0];
                if (file) {
                    let reader = new FileReader();
                    reader.onload = function (event) {
                        $("#imagePreview").attr("src", event.target.result);
                        $("#imagePreviewContainer").show();
                        $("#cropButton").removeClass("hidden");

                        if (cropper) {
                            cropper.destroy();
                        }
                        cropper = new Cropper(document.getElementById("imagePreview"), {
                            viewMode: 2,
                            dragMode: "crop",
                            autoCropArea: 0.8,
                        });
                    };
                    reader.readAsDataURL(file);
                }
            });

            // Crop Image
            $("#cropButton").click(function () {
                croppedImage = cropper.getCroppedCanvas().toDataURL("image/png");
                $("#scanButton").removeClass("hidden");
            });

            // Scan Selected Image
            $("#scanButton").click(function () {
            if (!croppedImage) {
                alert("Please select an area first!");
                return;
            }

            Tesseract.recognize(
                croppedImage,
                'eng+sin+tam', // Languages: English (eng), Sinhala (sin), Tamil (tam)
                {
                    logger: m => console.log(m) // Logs OCR progress in the console
                }
            ).then(({ data: { text } }) => {
                document.getElementById("outputText").innerText = text.normalize("NFC");
            }).catch(error => {
                console.error("OCR Error:", error);
                alert("Failed to process the image.");
            });
        });
            
            // Multiple Image Preview
            $("#extraImagesInput").on("change", function () {
                const container = $("#extraImagesPreview");
                const countElement = $("#imageCount");
                container.empty();
                const files = this.files || [];
                
                // Update count
                countElement.text(`${files.length} image(s) selected`);
                
                if (files.length === 0) {
                    countElement.text('');
                    return;
                }
                
                Array.from(files).forEach(function (file, index) {
                    if (!file.type.startsWith('image/')) return;
                    
                    const reader = new FileReader();
                    reader.onload = function (e) {
                        const imageContainer = $('<div/>', {
                            class: 'relative group'
                        });
                        
                        const img = $('<img/>', {
                            src: e.target.result,
                            class: 'w-full h-40 object-cover rounded shadow hover:shadow-lg transition-shadow'
                        });
                        
                        const removeBtn = $('<button/>', {
                            type: 'button',
                            class: 'absolute top-2 right-2 bg-red-500 text-white rounded-full w-6 h-6 flex items-center justify-center text-xs hover:bg-red-600 opacity-0 group-hover:opacity-100 transition-opacity',
                            html: '×'
                        });
                        
                        const fileName = $('<div/>', {
                            class: 'absolute bottom-0 left-0 right-0 bg-black bg-opacity-50 text-white text-xs p-1 rounded-b',
                            text: file.name.length > 20 ? file.name.substring(0, 20) + '...' : file.name
                        });
                        
                        imageContainer.append(img);
                        imageContainer.append(removeBtn);
                        imageContainer.append(fileName);
                        container.append(imageContainer);
                        
                        // Add remove functionality
                        removeBtn.on('click', function() {
                            imageContainer.remove();
                            updateImageCount();
                        });
                    };
                    reader.readAsDataURL(file);
                });
                
                function updateImageCount() {
                    const remainingImages = container.children().length;
                    countElement.text(`${remainingImages} image(s) selected`);
                    if (remainingImages === 0) {
                        countElement.text('');
                    }
                }
            });
        });
    </script>
@endsection