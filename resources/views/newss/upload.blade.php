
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
    <!-- PDF.js for PDF thumbnail generation -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.min.js"></script>

      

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

.pdf-thumbnail {
    max-width: 150px;
    max-height: 200px;
    border: 2px solid #e5e7eb;
    border-radius: 8px;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
}

.pdf-preview-container {
    display: flex;
    align-items: flex-start;
    gap: 1rem;
}

.pdf-info {
    flex: 1;
    min-width: 0;
}
</style>

   
    <!-- Image Upload Section (Appears First) -->
    <div class="w-full bg-white shadow-md py-10 px-4 md:px-16 lg:px-32">
        <h2 class="text-2xl font-semibold text-gray-700 text-center">Upload an Image</h2>

        <form action="{{ route('newss.store') }}" method="POST" enctype="multipart/form-data" class="max-w-5xl mx-auto mt-6">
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
        <h2 class="text-2xl font-semibold text-gray-700 text-center">Enter Newspaper Details</h2>
        <div class="max-w-5xl mx-auto mt-6">
    <label class="block text-lg font-medium text-gray-700 mt-4">Headline:</label>
    <textarea name="headline" required class="w-full p-3 border rounded-lg bg-gray-100" rows="2"></textarea>

    <label class="block text-lg font-medium text-gray-700 mt-4">Content:</label>
    <textarea name="content" required class="w-full p-3 border rounded-lg bg-gray-100" rows="5"></textarea>

   <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    <!-- Left Column -->
    <div>
        <label class="block text-lg font-medium text-gray-700 mt-4">Newspaper Name:</label>
        <select name="newspaper_id" id="newspaper" required class="w-full p-3 border rounded-lg bg-gray-100">
            <option value="">Select a Newspaper</option>
            @foreach ($newspapers as $newspaper)
                <option value="{{ $newspaper->id }}" 
                        data-contact="{{ $newspaper->contact_number }}" 
                        data-organization="{{ $newspaper->organization }}">
                    {{ $newspaper->name }}
                </option>
            @endforeach
        </select>

        <!-- Auto-filled Newspaper Details -->
        <div id="newspaperDetails" class="mt-4 p-4 bg-blue-50 border border-blue-200 rounded-lg" style="display: none;">
            <h4 class="text-lg font-semibold text-blue-800 mb-2">Newspaper Details:</h4>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Contact Number:</label>
                    <input type="text" id="displayContact" readonly class="w-full p-2 border rounded bg-gray-100 text-gray-600">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Organization:</label>
                    <input type="text" id="displayOrganization" readonly class="w-full p-2 border rounded bg-gray-100 text-gray-600">
                </div>
            </div>
        </div>

        <label class="block text-lg font-medium text-gray-700 mt-4">Classification:</label>
        <select name="classification_id" id="classification" required class="w-full p-3 border rounded-lg bg-gray-100">
            @foreach ($classifications as $classification)
                <option value="{{ $classification->id }}">{{ $classification->name }}</option>
            @endforeach
        </select>

        <label class="block text-lg font-medium text-gray-700 mt-4">Page No:</label>
        <div class="flex items-center space-x-2">
            <input type="number" id="pageInput" class="w-100 p-3 border rounded-lg bg-gray-100" />
            <button type="button" id="addPageBtn" class="custom-button green-button">Add Page</button>
        </div>
        <input type="hidden" name="page_no" id="page_no">

        <div class="mt-4">
            <label class="block text-lg font-medium text-gray-700">Added Pages:</label>
            <div class="bg-white border border-gray-300 rounded-lg p-4 h-[112px] overflow-y-auto shadow-sm">
                <span id="pageList" class="text-sm text-gray-800 space-x-2"></span>
            </div>
        </div>
    </div>

    <!-- Right Column -->
    <div>
        <label class="block text-lg font-medium text-gray-700 mt-4">Category:</label>
        <select name="category_id" id="category" required class="w-full p-3 border rounded-lg bg-gray-100">
            @foreach ($categories as $category)
                <option value="{{ $category->id }}">{{ $category->name }}</option>
            @endforeach
        </select>

        <label class="block text-lg font-medium text-gray-700 mt-4">Newspaper Date:</label>
        <input type="date" name="newspaper_date" required class="w-full p-3 border rounded-lg bg-gray-100">

        <label class="block text-lg font-medium text-gray-700 mt-4">Author:</label>
        <input type="text" name="author" required class="w-full p-3 border rounded-lg bg-gray-100">

        <label class="block text-lg font-medium text-gray-700 mt-4">Keywords:</label>
        <select name="keyword_ids[]" id="keyword" multiple required class="w-full p-3 border rounded-lg bg-gray-100">
            @foreach ($keywords as $keyword)
                <option value="{{ $keyword->id }}">{{ $keyword->name }}</option>
            @endforeach
        </select>
        <p class="text-sm text-gray-500 mt-1">Use the dropdown to pick multiple keywords.</p>
    </div>
</div>

<!-- Submit Button -->
<div class="mt-6">
    <!-- Extra: Upload additional images (multiple) to submit with news -->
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

    <!-- PDF Upload Section -->
    <div class="mb-6">
        <label class="block text-lg font-medium text-gray-700 mb-2">Upload PDF Document (optional):</label>
        <input type="file" id="pdfInput" name="pdf_document" accept=".pdf" class="w-full p-3 border rounded-lg bg-gray-100">
        <div id="pdfPreview" class="mt-4 p-4 bg-gray-50 border border-gray-200 rounded-lg" style="display: none;">
            <div class="pdf-preview-container">
                <!-- PDF Thumbnail -->
                <div class="flex-shrink-0">
                    <canvas id="pdfThumbnail" class="pdf-thumbnail" style="display: none;"></canvas>
                    <div id="pdfLoadingIndicator" class="flex items-center justify-center w-32 h-40 bg-gray-200 border-2 border-dashed border-gray-300 rounded-lg" style="display: none;">
                        <div class="text-center">
                            <svg class="animate-spin h-8 w-8 text-gray-500 mx-auto mb-2" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                            <p class="text-xs text-gray-500">Loading...</p>
                        </div>
                    </div>
                    <div id="pdfErrorIndicator" class="flex items-center justify-center w-32 h-40 bg-red-50 border-2 border-dashed border-red-300 rounded-lg" style="display: none;">
                        <div class="text-center">
                            <svg class="w-8 h-8 text-red-500 mx-auto mb-2" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4zm2 6a1 1 0 011-1h6a1 1 0 110 2H7a1 1 0 01-1-1zm1 3a1 1 0 100 2h6a1 1 0 100-2H7z" clip-rule="evenodd"></path>
                            </svg>
                            <p class="text-xs text-red-500">PDF uploaded successfully ✅</p>
                        </div>
                    </div>
                </div>
                
                <!-- PDF Info -->
                <div class="pdf-info">
                    <div class="flex items-start justify-between">
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-medium text-gray-900 truncate" id="pdfFileName"></p>
                            <p class="text-sm text-gray-500" id="pdfFileSize"></p>
                            <p class="text-xs text-gray-400 mt-1" id="pdfPageCount"></p>
                        </div>
                        <div class="flex-shrink-0 ml-3">
                            <button type="button" id="removePdfBtn" class="text-red-600 hover:text-red-800 p-1">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <p class="text-sm text-gray-500 mt-1">Supported format: PDF (Maximum file size: 10MB)</p>
    </div>
    <button type="submit" class="custom-button green-button">
        Submit News
    </button>
</div>

<!-- View All News button -->
<div class="text-center mt-4">
    <button onclick="window.location='{{ route('newss.shows') }}'" class="custom-button blue-button">
        View All News
    </button>
        </div>
    </form>

    </div>

    <div class="footer">
    <p>&copy; 2025 Professional News Website. All rights reserved.</p>
</div>



  <script>
    let cropper;
    let croppedImage;
    let newsData = {};
    let pageNumbers = [];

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
            headers: {
                "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content")
            }
        });

        // Add Page Number
        $("#addPageBtn").click(function () {
            const pageInput = $("#pageInput").val().trim();
            if (pageInput === "" || isNaN(pageInput)) return;

            pageNumbers.push(pageInput);
            $("#pageList").text(pageNumbers.join(", "));
            $("#page_no").val(pageNumbers.join(",")); // ✅ Correct
            $("#pageInput").val(""); // Clear input
        });

        // Auto-fill Newspaper Details
        $("#newspaper").change(function () {
            const selectedOption = $(this).find("option:selected");
            const contactNumber = selectedOption.data("contact");
            const organization = selectedOption.data("organization");
            
            if ($(this).val() !== "") {
                // Show the newspaper details section
                $("#newspaperDetails").show();
                
                // Fill in the details
                $("#displayContact").val(contactNumber || "No contact number available");
                $("#displayOrganization").val(organization || "No organization specified");
            } else {
                // Hide the newspaper details section
                $("#newspaperDetails").hide();
            }
        });

        // Save News Form Data
        $("#newsForm").submit(function (e) {
            e.preventDefault();

            newsData = {
                newspaperName: $("#newspaperName").val(),
                category: $("#category").val(),
                classification: $("#classification").val(),
                pageNo: $("#pageNo").val(), // already updated by JS
                newspaperDate: $("#newspaperDate").val(),
                headline: $("#headline").val(),
                content: $("#content").val(),
                keyword: $("#keyword").val(),
                author: $("#author").val(),
                photo: $("#photo").val() // fixed key duplication
            };

            alert("News details saved!");
            console.log(newsData); // Optional: for debugging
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
                'eng+sin+tam',
                {
                    logger: m => console.log(m)
                }
            ).then(({ data: { text } }) => {
                document.getElementById("outputText").innerText = text.normalize("NFC");
            }).catch(error => {
                console.error("OCR Error:", error);
                alert("Failed to process the image.");
            });
        });

        // Extra: preview multiple supporting images selected in the form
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

        // PDF Upload functionality
        $("#pdfInput").on("change", function () {
            const file = this.files[0];
            const preview = $("#pdfPreview");
            const fileName = $("#pdfFileName");
            const fileSize = $("#pdfFileSize");
            const pageCount = $("#pdfPageCount");
            
            if (file) {
                // Validate file type
                if (file.type !== 'application/pdf') {
                    alert('Please select a valid PDF file.');
                    this.value = '';
                    preview.hide();
                    return;
                }
                
                // Validate file size (10MB = 10 * 1024 * 1024 bytes)
                const maxSize = 10 * 1024 * 1024;
                if (file.size > maxSize) {
                    alert('File size must be less than 10MB.');
                    this.value = '';
                    preview.hide();
                    return;
                }
                
                // Display file information
                fileName.text(file.name);
                fileSize.text(formatFileSize(file.size));
                preview.show();
                
                // Generate PDF thumbnail
                generatePdfThumbnail(file);
            } else {
                preview.hide();
                resetPdfPreview();
            }
        });

        // Remove PDF functionality
        $("#removePdfBtn").on("click", function () {
            $("#pdfInput").val('');
            $("#pdfPreview").hide();
            resetPdfPreview();
        });

        // Helper function to format file size
        function formatFileSize(bytes) {
            if (bytes === 0) return '0 Bytes';
            const k = 1024;
            const sizes = ['Bytes', 'KB', 'MB', 'GB'];
            const i = Math.floor(Math.log(bytes) / Math.log(k));
            return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
        }
        
        // Function to generate PDF thumbnail
        function generatePdfThumbnail(file) {
            const canvas = document.getElementById('pdfThumbnail');
            const loadingIndicator = document.getElementById('pdfLoadingIndicator');
            const errorIndicator = document.getElementById('pdfErrorIndicator');
            const pageCountElement = document.getElementById('pdfPageCount');
            
            // Show loading indicator
            canvas.style.display = 'none';
            errorIndicator.style.display = 'none';
            loadingIndicator.style.display = 'flex';
            
            const fileReader = new FileReader();
            fileReader.onload = function() {
                const typedarray = new Uint8Array(this.result);
                
                // Configure PDF.js worker
                pdfjsLib.GlobalWorkerOptions.workerSrc = 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.worker.min.js';
                
                pdfjsLib.getDocument(typedarray).promise.then(function(pdf) {
                    // Update page count
                    pageCountElement.text(`${pdf.numPages} page(s)`);
                    
                    // Get first page for thumbnail
                    pdf.getPage(1).then(function(page) {
                        const viewport = page.getViewport({ scale: 0.5 });
                        const context = canvas.getContext('2d');
                        
                        canvas.height = viewport.height;
                        canvas.width = viewport.width;
                        
                        const renderContext = {
                            canvasContext: context,
                            viewport: viewport
                        };
                        
                        page.render(renderContext).promise.then(function() {
                            // Hide loading indicator and show canvas
                            loadingIndicator.style.display = 'none';
                            canvas.style.display = 'block';
                        }).catch(function(error) {
                            console.error('Error rendering PDF page:', error);
                            showPdfError();
                        });
                    }).catch(function(error) {
                        console.error('Error getting PDF page:', error);
                        showPdfError();
                    });
                }).catch(function(error) {
                    console.error('Error loading PDF:', error);
                    showPdfError();
                });
            };
            
            fileReader.onerror = function() {
                console.error('Error reading PDF file');
                showPdfError();
            };
            
            fileReader.readAsArrayBuffer(file);
        }
        
        // Function to show PDF error state
        function showPdfError() {
            const canvas = document.getElementById('pdfThumbnail');
            const loadingIndicator = document.getElementById('pdfLoadingIndicator');
            const errorIndicator = document.getElementById('pdfErrorIndicator');
            
            canvas.style.display = 'none';
            loadingIndicator.style.display = 'none';
            errorIndicator.style.display = 'flex';
        }
        
        // Function to reset PDF preview elements
        function resetPdfPreview() {
            const canvas = document.getElementById('pdfThumbnail');
            const loadingIndicator = document.getElementById('pdfLoadingIndicator');
            const errorIndicator = document.getElementById('pdfErrorIndicator');
            const pageCountElement = document.getElementById('pdfPageCount');
            
            canvas.style.display = 'none';
            loadingIndicator.style.display = 'none';
            errorIndicator.style.display = 'none';
            pageCountElement.text('');
            
            // Clear canvas
            const context = canvas.getContext('2d');
            context.clearRect(0, 0, canvas.width, canvas.height);
        }
    });
</script>


@endsection