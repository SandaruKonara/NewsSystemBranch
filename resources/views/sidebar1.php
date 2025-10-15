<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Media Monitoring</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">

    <!-- Boxicons CDN -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/boxicons@latest/css/boxicons.min.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700&display=swap" rel="stylesheet">

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta2/dist/js/bootstrap.bundle.min.js"></script>

    <style>
        :root {
            --header-height: 0rem;
            --nav-width: 250px; /* Set fixed width for sidebar */
            --first-color: #1e3a8a; /* Navy blue color */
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
            left: 0; /* Fixed to the left */
            width: var(--nav-width); /* Fixed sidebar width */
            height: 100vh;
            background-color: var(--first-color); /* Navy blue color */
            padding: 1rem;
            z-index: var(--z-fixed);
            overflow-y: auto; /* Scrollable sidebar if content overflows */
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
            padding: 20px 0; /* Add spacing around the logo */
        }

        .nav_logo-img {
            max-width: 100%;
            height: auto;
        }

        .nav_link {
            position: relative;
            color: var(--first-color-light);
            margin-bottom: 1.5rem;
            transition: .3s;
            font-size: 0.9rem;
        }

        .nav_link:hover {
            color: var(--white-color);
        }

        .nav_icon {
            font-size: 1.25rem;
        }
       /* Responsive Design */
       @media screen and (min-width: 768px) {
            body {
                margin: calc(var(--header-height) + 1rem) 0 0 0;
                padding-left: calc(var(--nav-width) + 2rem);
            }

            .l-navbar {
                left: 0;
                padding: 1rem 1rem 0 0;
            }

           
        }

  </style>
  </head>
  <body>
    <!-- Sidebar -->
    <div class="l-navbar" id="nav-bar">
        <nav class="nav">
            <div>
            <div class="nav_list">

            <div class="nav_logo">
        
                <img width="150" src="{{ asset('/logo/crdlogo.png') }}" class="nav_logo-img">
                
            </div>
           
    <!-- Dashboard -->
    <a href="#" class="nav_link"> 
        <i class='bx bx-home nav_icon'></i> 
        <span class="nav_name">Dashboard</span> 
    </a>

        <!-- Master File Dropdown -->
        <a href="#masterFileSubmenu" class="nav_link" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="masterFileSubmenu"> 
            <i class='bx bx-folder nav_icon'></i> 
            <span class="nav_name">Master File ▼</span>
        </a>
        <div class="collapse" id="masterFileSubmenu">
        <a href="{{url('/categories')}}" class="nav_link"> 
            <i class='bx bx-category nav_icon'></i> 
            <span class="nav_name">Category</span>
        </a>
        <a href="{{url('/classifications')}}" class="nav_link"> 
            <i class='bx bx-sort nav_icon'></i> 
            <span class="nav_name">Classification</span>
        </a>
        <a href="{{url('/keywords')}}" class="nav_link"> 
            <i class='bx bx-key nav_icon'></i> 
            <span class="nav_name">Keyword</span>
        </a>

        <!-- Media Section Inside Master File -->
        <a href="#mediaSubmenu" class="nav_link" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="mediaSubmenu">
            <i class='bx bx-news nav_icon'></i> 
            <span class="nav_name"> Media ▼</span> 
        </a>
        <div class="collapse" id="mediaSubmenu">
            <a href="{{url('media/telechannels')}}" class="nav_link">Television Channels</a>
            <a href="{{url('media/radiochannels')}}" class="nav_link">Radio Channels</a>
            <a href="{{url('media/websites')}}" class="nav_link">Websites</a>
            <a href="{{url('media/newspapers')}}" class="nav_link">Newspapers</a>
            <a href="{{url('media/socialmedias')}}" class="nav_link">Social Media</a>
        </div>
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

    <!-- Website News -->
    <a href="{{url('/websites/webupload')}}" class="nav_link"> 
        <i class="bx bx-globe nav_icon"></i> 
        <span class="nav_name">Website News</span> 
    </a>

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
        <a href="{{url('/socialmedia/videos/vupload')}}" class="nav_link"> 
            <i class='bx bx-video nav_icon'></i> 
            <span class="nav_name">Upload Video</span> 
        </a>
    </div>

    <!-- Radio Channel News -->
    <a href="{{url('/radiochannel/upload')}}" class="nav_link"> 
        <i class="bx bx-radio nav_icon"></i> 
        <span class="nav_name">Radio Channel News</span> 
    </a>

    <!-- Television Channel News -->
    <a href="#" class="nav_link"> 
        <i class="bx bx-tv nav_icon"></i> 
        <span class="nav_name">Television Channel News</span> 
    </a>  
</div>
    </div>
    </nav>
    </div>

  </body>