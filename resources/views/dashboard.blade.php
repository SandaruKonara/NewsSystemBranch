<x-app-layout>
    <x-slot name="header">
    </x-slot>
    
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Media Monitoring</title>
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/boxicons@latest/css/boxicons.min.css">
        <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700&display=swap" rel="stylesheet">
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.0/dist/js/bootstrap.bundle.min.js"></script>
        
        <style>
            :root {
                --header-height: 0rem;
                --nav-width: 275px;
                --first-color: #1e3a8a;
                --first-color-light: #AFA5D9;
                --white-color: #F7F6FB;
                --body-font: 'Nunito', sans-serif;
                --normal-font-size: 1rem;
                --z-fixed: 100;
            }

            *, ::before, ::after {
                box-sizing: border-box;
            }

            body {
                position: relative;
                margin: var(--header-height) 0 0 0;
                padding: 0 1rem;
                font-family: var(--body-font);
                font-size: var(--normal-font-size);
                transition: .5s;
            }

            a {
                text-decoration: none;
            }

            /* Sidebar */
            .l-navbar {
                position: fixed;
                top: 0;
                left: 0;
                width: var(--nav-width);
                height: 100vh;
                background-color: var(--first-color);
                padding: 1rem;
                z-index: var(--z-fixed);
                overflow-y: auto;
            }

            .nav {
                height: 100%;
                display: flex;
                flex-direction: column;
                justify-content: space-between;
                overflow: hidden;
            }

            .nav_logo, .nav_link {
                display: grid;
                grid-template-columns: max-content max-content;
                align-items: center;
                column-gap: 1rem;
                padding: .5rem 0 .5rem 1.5rem;
            }

            .nav_logo {
                display: flex;
                justify-content: center;
                align-items: center;
                padding: 20px 0;
            }

            .nav_logo-img {
                max-width: 100%;
                height: auto;
            }

            .nav_link {
                position: relative;
                color: var(--first-color-light);
                margin-bottom: .5rem;  /* Reduced space between items */
                transition: .3s;
                font-size: 0.9rem;
                padding: .2rem 0;  /* Reduced padding to minimize space */
                padding-left: 1.5rem;  /* Add padding-left for tab space */
            }

            .nav_link:hover {
                color: var(--white-color);
            }

            .nav_icon {
                font-size: 1.25rem;
            }

            .collapse {
                margin-top: 0.2rem; /* Reduce space between collapsed menu items */
            }

            .nav_link .nav_name {
                padding-left: .5rem; /* Add slight indentation for better clarity */
            }

            /* Responsive Design */
            @media screen and (min-width: 100px) {
                body {
                    margin: calc(var(--header-height) + 1rem) 0 0 0;
                    padding-left: calc(var(--nav-width) + 2rem);
                }

                .l-navbar {
                    left: 0;
                    padding: 0rem 0rem 0 0;
                }
            }

             /* Feedback Section Styling */
.feedback-section {
    background: #fff;
    padding: 2rem;
    border-radius: 1rem;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    max-width: 100%; /* Allow it to take full width */
    width: 100%; /* Full width */
    margin: 0 auto 2rem;
    border-top: 4px solid #1e3a8a;
}

.feedback-section h2 {
    font-size: 1.5rem;
    margin-bottom: 1rem;
    color: #1e3a8a;
    font-weight: 600;
}

.feedback-section textarea {
    width: 100%; /* Ensures it takes up full width */
    border: 1px solid #ccc;
    border-radius: 0.5rem;
    padding: 15px; /* Increased padding for better visibility */
    resize: none;
    margin-bottom: 1rem;
    box-sizing: border-box; /* Ensures padding does not affect width */
}

.star-rating {
    display: flex;
    flex-direction: row-reverse;
    justify-content: flex-start;
    margin-bottom: 1rem;
}

.star-rating input {
    display: none;
}

.star-rating label {
    font-size: 1.8rem;
    color: #ccc;
    cursor: pointer;
    transition: color 0.2s;
    margin-right: 5px;
}

.star-rating input:checked ~ label,
.star-rating label:hover,
.star-rating label:hover ~ label {
    color: gold;
}

.feedback-section button {
    width: 100%; /* Ensure the button takes up the full width */
    background-color: #1e3a8a;
    color: white;
    padding: 15px; /* Increased padding for a more prominent button */
    border: none;
    border-radius: 0.5rem;
    font-weight: 600;
    cursor: pointer;
    transition: background 0.3s ease;
}

.feedback-section button:hover {
    background-color: #254edb;
}

.confirmation-message {
    display: none;
    margin-top: 1rem;
    padding: 10px;
    background-color: #d4edda;
    color: #155724;
    border: 1px solid #c3e6cb;
    border-radius: 5px;
    text-align: center;
    transition: all 0.3s ease;
}

@media screen and (max-width: 768px) {
    .main-content {
        margin-left: 0;
        padding: 1rem;
    }
}




            .monitored-media-section {
    background: #f0f4ff;
    border-radius: 15px;
    padding: 20px;
    margin-bottom: 30px;
    box-shadow: 0 4px 8px rgba(30, 58, 138, 0.1);
    animation: fadeInUp 0.8s ease-in-out;
}

.section-title {
    font-size: 1.5rem;
    font-weight: 700;
    color: #1e3a8a;
    margin-bottom: 15px;
    text-align: center;
}

.media-grid {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 15px;
}

.media-card {
    background: white;
    border-radius: 10px;
    padding: 15px 20px;
    text-align: center;
    width: 160px;
    transition: transform 0.3s, box-shadow 0.3s;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    font-weight: 600;
    color: #1e3a8a;
    text-decoration: none;
    display: block;
    cursor: pointer;
}

.media-card i {
    font-size: 2rem;
    margin-bottom: 10px;
    color: #1e3a8a;
    display: block;
}

.media-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 6px 15px rgba(0, 0, 0, 0.15);
    color: #1e3a8a;
    text-decoration: none;
}

.media-card:visited {
    color: #1e3a8a;
    text-decoration: none;
}

.media-card:focus {
    color: #1e3a8a;
    text-decoration: none;
    outline: 2px solid #1e3a8a;
    outline-offset: 2px;
}

/* Animation */
@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(15px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}


            
        </style>
    </head>

    <body id="body-pd">
        <!-- Sidebar -->
        <div class="l-navbar" id="nav-bar">
            <nav class="nav">
                <div>
                    <div class="nav_list">
                        <div class="nav_logo">
                            <img width="150" src="{{ asset('/logo/crdlogo.png') }}" class="nav_logo-img">
                        </div>
                           
                        <!-- Newspaper News -->
                        <a href="#newsSubmenu" class="nav_link" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="newsSubmenu">
                            <i class='bx bx-news nav_icon'></i>
                            <span class="nav_name">Newspaper News ▼</span>
                        </a>
                        <div class="collapse" id="newsSubmenu">
                            <a href="{{url('/newss/upload')}}" class="nav_link">
                                <i class='bx bx-upload nav_icon'></i>
                                <span class="nav_name">Upload Image</span>
                            </a>
                            <a href="{{url('/news/create')}}" class="nav_link">
                                <i class='bx bx-link nav_icon'></i>
                                <span class="nav_name">Go to URL</span>
                            </a>
                        </div>

                        <!-- website News -->
                        <a href="#webSubmenu" class="nav_link" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="webSubmenu">
                            <i class="bx bx-globe nav_icon"></i>
                            <span class="nav_name">Website Media News ▼</span>
                        </a>
                        <div class="collapse" id="webSubmenu">
                            <a href="{{url('/websites/webupload')}}" class="nav_link">
                                <i class='bx bx-image-add nav_icon'></i>
                                <span class="nav_name">Upload Image</span>
                            </a>
                            <a href="{{url('/websites/videos/vupload')}}" class="nav_link">
                                <i class='bx bx-video nav_icon'></i>
                                <span class="nav_name">Upload Video</span>
                            </a>
                        </div>

                        <!-- Social Media News -->
                        <a href="#socialSubmenu" class="nav_link" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="socialSubmenu">
                            <i class='bx bx-share-alt nav_icon'></i>
                            <span class="nav_name">Social Media News ▼</span>
                        </a>
                        <div class="collapse" id="socialSubmenu">
                            <a href="{{url('/socialmedia/upload')}}" class="nav_link">
                                <i class='bx bx-image-add nav_icon'></i>
                                <span class="nav_name">Upload Image</span>
                            </a>
                            <a href="{{url('/socialmedia/shortvideos/vupload')}}" class="nav_link">
                                <i class='bx bx-movie nav_icon'></i>
                                <span class="nav_name">Upload Short Video</span>
                            </a>
                        </div>

                        <!-- Radio Channel News -->
                        <a href="{{url('/radiochannel/upload')}}" class="nav_link">
                            <i class="bx bx-radio nav_icon"></i>
                            <span class="nav_name">Radio Channel News</span>
                        </a>



                        <!-- television Channel News -->
                        <a href="#teleSubmenu" class="nav_link" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="socialSubmenu">
                            <i class='bx bx-tv nav_icon'></i>
                            <span class="nav_name">Television Channel News ▼</span>
                        </a>
                        <div class="collapse" id="teleSubmenu">
                            <a href="{{url('/telechannels/upload')}}" class="nav_link">
                                <i class='bx bx-image-add nav_icon'></i>
                                <span class="nav_name">Upload Image</span>
                            </a>
                            <a href="{{url('/telechannels/videos/vupload')}}" class="nav_link">
                                <i class='bx bx-video nav_icon'></i>
                                <span class="nav_name">Upload Video</span>
                            </a>
                        </div>
                    </div>
                </div>
            </nav>
        </div>

        <!-- Media Types Monitored Section -->
<div class="monitored-media-section mt-4">
    <h2 class="section-title">📡 Media Types We Monitor</h2>
    <div class="media-grid">
        <!-- Newspaper (No dropdown) -->
        <a href="{{url('/newss/shows')}}" class="media-card" style="text-decoration: none; color: inherit;">
            <i class='bx bx-news'></i>
            <span>Newspapers</span>
        </a>

        <!-- Websites (With Dropdown) -->
        <div class="dropdown media-card" style="position: relative; display: inline-block;">
            <div class="media-card" style="cursor: pointer;" onclick="toggleDropdown('websites-dropdown')">
                <i class='bx bx-world'></i>
                <span>Websites <i class='bx bx-chevron-down'></i></span>
            </div>
            <div id="websites-dropdown" class="dropdown-content" style="display: none;">
                <a href="{{url('/websites/webshows')}}">
                    <i class='bx bx-image'></i> Image News
                </a>
                <a href="{{url('/websites/videos/vshow')}}">
                    <i class='bx bx-video'></i> Video News
                </a>
            </div>
        </div>

        <!-- Social Media (With Dropdown) -->
        <div class="dropdown media-card" style="position: relative; display: inline-block;">
            <div class="media-card" style="cursor: pointer;" onclick="toggleDropdown('social-dropdown')">
                <i class='bx bxl-facebook-square'></i>
                <span>Social Media <i class='bx bx-chevron-down'></i></span>
            </div>
            <div id="social-dropdown" class="dropdown-content" style="display: none;">
                <a href="{{url('/socialmedia/shows')}}">
                    <i class='bx bx-image'></i> Image News
                </a>
                <a href="{{url('/socialmedia/shortvideos/vshow')}}">
                    <i class='bx bx-video'></i> Short Videos
                </a>
            </div>
        </div>

        <!-- Radio Channels (No dropdown) -->
        <a href="{{url('/radiochannel/show')}}" class="media-card" style="text-decoration: none; color: inherit;">
            <i class='bx bx-radio'></i>
            <span>Radio Channels</span>
        </a>

        <!-- TV Channels (With Dropdown) -->
        <div class="dropdown media-card" style="position: relative; display: inline-block;">
            <div class="media-card" style="cursor: pointer;" onclick="toggleDropdown('tv-dropdown')">
                <i class='bx bx-tv'></i>
                <span>TV Channels <i class='bx bx-chevron-down'></i></span>
            </div>
            <div id="tv-dropdown" class="dropdown-content" style="display: none;">
                <a href="{{url('/telechannels/shows')}}">
                    <i class='bx bx-image'></i> Image News
                </a>
                <a href="{{url('/telechannels/videos/vshow')}}">
                    <i class='bx bx-video'></i> Video News
                </a>
            </div>
        </div>
    </div>
</div>

<style>
/* Dropdown styles */
.dropdown {
    position: relative;
    display: inline-block;
}

.dropdown-content {
    position: absolute;
    background-color: white;
    min-width: 200px;
    box-shadow: 0px 8px 16px 0px rgba(0,0,0,0.2);
    z-index: 1;
    border-radius: 8px;
    overflow: hidden;
    top: 100%;
    left: 0;
    margin-top: 5px;
}

.dropdown-content a {
    color: #333;
    padding: 12px 16px;
    text-decoration: none;
    display: flex;
    align-items: center;
    gap: 10px;
    transition: all 0.3s ease;
}

.dropdown-content a:hover {
    background-color: #f1f1f1;
    color: #1e3a8a;
}

.dropdown-content i {
    font-size: 1.2rem;
}

/* Keep the media card hover effect for the parent */
.media-card {
    transition: all 0.3s ease;
}

.media-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 6px 15px rgba(0, 0, 0, 0.15);
    color: #1e3a8a;
}
</style>

<script>
function toggleDropdown(id) {
    // Close all other dropdowns
    document.querySelectorAll('.dropdown-content').forEach(dropdown => {
        if (dropdown.id !== id) {
            dropdown.style.display = 'none';
        }
    });
    
    // Toggle the clicked dropdown
    const dropdown = document.getElementById(id);
    if (dropdown.style.display === 'block') {
        dropdown.style.display = 'none';
    } else {
        dropdown.style.display = 'block';
    }
}

// Close the dropdown if clicked outside
window.onclick = function(event) {
    if (!event.target.matches('.media-card')) {
        document.querySelectorAll('.dropdown-content').forEach(dropdown => {
            dropdown.style.display = 'none';
        });
    }
}
</script>

<div class="monitored-media-section mt-4">
    <h2 class="section-title">Give Your Feedback</h2>
    

        <!-- Main Content Area -->
        <div class="main-content">
            <!-- Feedback Section -->
            <div class="feedback-section">
                <h2>Give Your Feedback</h2>
                <form id="feedback-form">
                    @csrf
                    <label for="rating">Rate Us:</label>
                    <div class="star-rating">
                        <input type="radio" id="star5" name="rating" value="5"><label for="star5">★</label>
                        <input type="radio" id="star4" name="rating" value="4"><label for="star4">★</label>
                        <input type="radio" id="star3" name="rating" value="3"><label for="star3">★</label>
                        <input type="radio" id="star2" name="rating" value="2"><label for="star2">★</label>
                        <input type="radio" id="star1" name="rating" value="1"><label for="star1">★</label>
                    </div>
                    <textarea id="comment" name="comment" placeholder="Your comment..." rows="4"></textarea>
                    <button type="submit">Submit Feedback</button>
                </form>
                <div id="confirmation-message" class="confirmation-message">Thank you for your feedback!</div>
            </div>

            <!-- Main Dynamic Content -->
            <div class="content no-shadow">
                <div class="content">
                    @yield('content')
                </div>
            </div>
        </div>

       
<script>
    document.addEventListener("DOMContentLoaded", function () {
        // Handle nav link active state
        const linkColor = document.querySelectorAll('.nav_link');
        linkColor.forEach(l => l.addEventListener('click', function () {
            linkColor.forEach(l => l.classList.remove('active'));
            this.classList.add('active');
        }));

        // Handle feedback form submission
        document.getElementById('feedback-form').addEventListener('submit', function(e) {
            e.preventDefault();

            const form = this;
            const formData = new FormData(form);

            fetch('/feedback', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value
                },
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                const confirmation = document.getElementById('confirmation-message');
                confirmation.style.display = 'block';
                confirmation.style.opacity = '0';
                confirmation.style.transform = 'translateY(-10px)';

                setTimeout(() => {
                    confirmation.style.opacity = '1';
                    confirmation.style.transform = 'translateY(0)';
                }, 100);

                setTimeout(() => {
                    confirmation.style.display = 'none';
                }, 3000);

                form.reset();
            })
            .catch(error => {
                console.error('Feedback submission failed:', error);
            });
        });
    });
</script>
        </script>
    </body>
    </html>
</x-app-layout>