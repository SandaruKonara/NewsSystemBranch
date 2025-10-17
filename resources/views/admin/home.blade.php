<x-app-layout>
    <x-slot name="header"></x-slot>

    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Media Monitoring</title>

        <!-- Bootstrap 5 & Icons -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
        <link href="https://cdn.jsdelivr.net/npm/boxicons@latest/css/boxicons.min.css" rel="stylesheet">
        <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700&display=swap" rel="stylesheet">

        <style>
            :root {
                --sidebar-width: 260px;
                --primary-color: #0d6efd;
                --bg-color: #f8f9fa;
                --text-light: #adb5bd;
                --text-dark: #212529;
            }

            body {
                margin: 0;
                padding-left: var(--sidebar-width);
                font-family: 'Nunito', sans-serif;
                background-color: var(--bg-color);
            }

            .sidebar {
                position: fixed;
                top: 0;
                left: 0;
                width: var(--sidebar-width);
                height: 100vh;
                background-color: #1e3a8a;
                color: white;
                padding-top: 1rem;
                overflow-y: auto;
                z-index: 1000;
            }

            .sidebar a {
                color: var(--text-light);
                text-decoration: none;
                padding: 10px 20px;
                display: flex;
                align-items: center;
                font-size: 0.95rem;
                transition: background 0.3s, color 0.3s;
            }

            .sidebar a:hover,
            .sidebar a.active {
                background-color: #2c4891;
                color: #fff;
            }

            .sidebar i {
                margin-right: 10px;
                font-size: 1.2rem;
            }

            .sidebar .nav-section-title {
                font-size: 0.8rem;
                text-transform: uppercase;
                padding: 15px 20px 5px;
                color: #cbd5e1;
            }

            /* Submenu transitions and animations */
            .sidebar .collapse {
                transition: all 0.4s ease;
                max-height: 0;
                overflow: hidden;
                opacity: 0;
            }

            .sidebar .collapse.show {
                max-height: 1000px;
                opacity: 1;
                display: block;
            }

            .sidebar .collapse a {
                padding-left: 2.5rem;
                transition: all 0.3s ease;
                opacity: 0.95;
            }

            .sidebar .collapse a:hover {
                opacity: 1;
                background-color: #2c4891;
            }

            /* Nested submenu specific styles */
            .sidebar .collapse .collapse {
                padding-left: 1rem;
            }

            .nav-logo img {
                width: 200px;
                display: block;
                margin: 0 auto 20px;
            }

            .content {
               
                margin-bottom: 80px; /* Space for footer */
            }

            footer {
                position: fixed;
                bottom: 0;
                left: var(--sidebar-width);
                right: 0;
                background-color:rgb(170, 182, 217);
                color: white;
                text-align: center;
                padding: 10px 20px;
                font-size: 0.9rem;
                z-index: 999;
            }
        </style>
    </head>

    <body>
        <!-- Sidebar -->
        <div class="sidebar">
            <div class="nav-logo">
                <img src="{{ asset('/logo/crdlogo.png') }}" alt="Logo">
            </div>

            <a href="{{url('/admin/dashboards')}}" class="nav_link">
                <i class='bx bx-home'></i> Dashboard
            </a>

            <a class="nav_link" data-bs-toggle="collapse" href="#masterFileSubmenu" role="button" aria-expanded="false" aria-controls="masterFileSubmenu">
                <i class='bx bx-folder'></i> Master File
            </a>
            <div class="collapse" id="masterFileSubmenu">
                <a href="{{url('/categories')}}" class="nav_link"><i class='bx bx-category'></i> Category</a>
                <a href="{{url('/classifications')}}" class="nav_link"><i class='bx bx-sort'></i> Classification</a>
                <a href="{{url('/keywords')}}" class="nav_link"><i class='bx bx-key'></i> Keyword</a>
                <a class="nav_link" data-bs-toggle="collapse" href="#mediaSubmenu" role="button" aria-expanded="false" aria-controls="mediaSubmenu">
                    <i class='bx bx-news'></i> Media
                </a>
                <div class="collapse" id="mediaSubmenu">
                    <a href="{{url('media/telechannels')}}" class="nav_link">Television Channels</a>
                    <a href="{{url('media/radiochannels')}}" class="nav_link">Radio Channels</a>
                    <a href="{{url('media/websites')}}" class="nav_link">Websites</a>
                    <a href="{{url('media/newspapers')}}" class="nav_link">Newspapers</a>
                    <a href="{{url('media/socialmedias')}}" class="nav_link">Social Media</a>
                </div>
            </div>

            



        <a class="nav_link" data-bs-toggle="collapse" href="#newsFileSubmenu" role="button" aria-expanded="false" aria-controls="masterFileSubmenu">
                <i class='bx bx-folder'></i> Upload News
        </a>
         <div class="collapse" id="newsFileSubmenu">
                <a href="{{url('/radiochannel/upload')}}" class="nav_link"><i class='bx bx-radio'></i> Radiochannel</a>
                <a href="{{url('/newss/upload')}}" class="nav_link"><i class='bx bx-news'></i> Newspaper</a>
                <a class="nav_link" data-bs-toggle="collapse" href="#teleSubmenu" role="button" aria-expanded="false" aria-controls="mediaSubmenu">
                    <i class='bx bx-tv'></i> Television Channel
                </a>
                <div class="collapse" id="teleSubmenu">
                    <a href="{{url('/telechannels/upload')}}" class="nav_link"><i class='bx bx-image-add'></i> Upload Image</a>
                    <a href="{{url('/telechannels/videos/vupload')}}" class="nav_link"><i class='bx bx-video'></i> Upload Video</a>
                    
                </div>
                <a class="nav_link" data-bs-toggle="collapse" href="#webSubmenu" role="button" aria-expanded="false" aria-controls="mediaSubmenu">
                    <i class="bx bx-globe"></i>Website
                <div class="collapse" id="webSubmenu">
                    <a href="{{url('/websites/webupload')}}" class="nav_link"><i class='bx bx-image-add'></i> Upload Image</a>
                    <a href="{{url('/websites/videos/vupload')}}" class="nav_link"><i class='bx bx-video'></i> Upload Video</a>
                    
                </div>
                <a class="nav_link" data-bs-toggle="collapse" href="#socialSubmenu" role="button" aria-expanded="false" aria-controls="mediaSubmenu">
                    <i class='bx bx-share-alt'></i>Social Media
                </a>
                <div class="collapse" id="socialSubmenu">
                    <a href="{{url('/socialmedia/upload')}}" class="nav_link"><i class='bx bx-image-add'></i> Upload Image</a>
                    <a href="{{url('/socialmedia/shortvideos/vupload')}}" class="nav_link"><i class='bx bx-movie'></i> Upload Short Video</a>
                    
                </div>
            </div>
<!-- View News -->
<a class="nav_link" data-bs-toggle="collapse" href="#viewNewsSubmenu" role="button" aria-expanded="false" aria-controls="viewNewsSubmenu">
    <i class='bx bx-folder'></i> View News
<div class="collapse" id="viewNewsSubmenu" data-bs-parent=".sidebar">
    <a href="{{url('/radiochannel/show')}}" class="nav_link"><i class='bx bx-radio'></i> FM Radio</a>
    <a href="{{url('/newss/shows')}}" class="nav_link"><i class='bx bx-news'></i> Newspaper</a>

    <!-- TV Channels -->
    <a class="nav_link" data-bs-toggle="collapse" href="#tvViewSubmenu" role="button" aria-expanded="false" aria-controls="tvViewSubmenu">
        <i class='bx bx-tv'></i> Television Channels
    </a>
    <div class="collapse" id="tvViewSubmenu" data-bs-parent="#viewNewsSubmenu">
        <a href="{{url('/telechannels/shows')}}" class="nav_link"><i class='bx bx-image'></i> View Images</a>
        <a href="{{url('/telechannels/videos/vshow')}}" class="nav_link"><i class='bx bx-video'></i> View Videos</a>
    </div>

    <!-- Websites -->
    <a class="nav_link" data-bs-toggle="collapse" href="#webViewSubmenu" role="button" aria-expanded="false" aria-controls="webViewSubmenu">
        <i class="bx bx-globe"></i> Websites
    </a>
    <div class="collapse" id="webViewSubmenu" data-bs-parent="#viewNewsSubmenu">
        <a href="{{url('/websites/webshows')}}" class="nav_link"><i class='bx bx-image'></i> View Images</a>
        <a href="{{url('/websites/videos/vshow')}}" class="nav_link"><i class='bx bx-video'></i> View Videos</a>
    </div>

    <!-- Social Media -->
    <a class="nav_link" data-bs-toggle="collapse" href="#socialViewSubmenu" role="button" aria-expanded="false" aria-controls="socialViewSubmenu">
        <i class='bx bx-share-alt'></i> Social Media
    </a>
    <div class="collapse" id="socialViewSubmenu" data-bs-parent="#viewNewsSubmenu">
        <a href="{{url('/socialmedia/shows')}}" class="nav_link"><i class='bx bx-image'></i> View Images</a>
        <a href="{{url('/socialmedia/shortvideos/vshow')}}" class="nav_link"><i class='bx bx-movie'></i> View Short Videos</a>
    </div>
</div>































            <a href="{{url('/users/index')}}" class="nav_link">
                <i class='bx bx-user'></i> Manage User
            </a>

            <a href="{{url('/admin/viewfeedback')}}" class="nav_link">
                <i class='bx bx-message'></i> User Feedback
            </a>
        </div>

        <!-- Content Area -->
        <div class="content">
            @yield('content')
        </div>

        <!-- Footer -->
        <footer>
            &copy; {{ date('Y') }} Center for Research and Development. All Rights Reserved.
        </footer>

        <!-- JS Scripts -->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
        <script>
document.addEventListener("DOMContentLoaded", () => {
    // Initialize all collapse elements with custom options
    const collapseElements = document.querySelectorAll('.collapse');
    collapseElements.forEach(collapse => {
        new bootstrap.Collapse(collapse, {
            toggle: false
        });
    });

    // Handle click events on nav links with debouncing
    const navLinks = document.querySelectorAll('.nav_link[data-bs-toggle="collapse"]');
    let isTransitioning = false;

    navLinks.forEach(link => {
        link.addEventListener('click', function (e) {
            e.preventDefault();
            
            // Prevent rapid clicking
            if (isTransitioning) return;
            isTransitioning = true;
            
            const targetId = this.getAttribute('href').replace('#', '');
            const targetCollapse = document.getElementById(targetId);
            
            // Find the parent collapse or sidebar
            const parent = this.closest('.collapse') || this.closest('.sidebar');
            
            if (parent) {
                // Close sibling menus at the same level smoothly
                const siblings = parent.querySelectorAll('.collapse.show');
                siblings.forEach(sibling => {
                    if (sibling !== targetCollapse && !sibling.contains(targetCollapse) && !targetCollapse.contains(sibling)) {
                        const bsCollapse = bootstrap.Collapse.getInstance(sibling);
                        if (bsCollapse) {
                            bsCollapse.hide();
                        }
                    }
                });
            }

            // Toggle the clicked submenu with animation
            const bsCollapse = bootstrap.Collapse.getInstance(targetCollapse);
            if (bsCollapse) {
                bsCollapse.toggle();
            }

            // Reset transition lock after animation completes
            setTimeout(() => {
                isTransitioning = false;
            }, 400); // Match this with CSS transition duration
        });
    });

    // Keep parent menus open when child is active
    const activeLinks = document.querySelectorAll('.nav_link.active');
    activeLinks.forEach(activeLink => {
        const parents = activeLink.closest('.collapse');
        if (parents) {
            const bsCollapse = bootstrap.Collapse.getInstance(parents);
            if (bsCollapse) {
                bsCollapse.show();
            }
        }
    });

    // Add transition end listener to handle nested animations
    document.querySelectorAll('.collapse').forEach(collapse => {
        collapse.addEventListener('shown.bs.collapse', () => {
            // Ensure parent heights are updated
            const parent = collapse.closest('.collapse.show');
            if (parent) {
                parent.style.maxHeight = 'none';
            }
        });
    });
});
</script>

    </body>
    </html>
</x-app-layout>