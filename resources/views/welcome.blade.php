<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Professional NewsPaper Monitoring</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />
    
    <!-- Styles -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
     
html, body {
    height: 100%;
    margin: 0;
    display: flex;
    flex-direction: column;
    background-color: #121212;
    color: #ffffff;
    font-family: 'Instrument Sans', sans-serif;
}

main {
    flex: 1;
}

        .navbar {
            background-color: #1E3A8A;
            padding: 15px;
        }
        .hero-section {
            background: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)), url('https://via.placeholder.com/1600x900/0000FF/808080?text=News+Background');
            background-size: cover;
            background-position: center;
            padding: 120px 20px;
            text-align: center;
        }
        .hero-section h1 {
            font-size: 3rem;
            font-weight: 700;
            opacity: 0;
            transform: translateY(30px);
            animation: fadeUp 1s ease forwards;
        }
        .hero-section p {
            font-size: 1.2rem;
            max-width: 600px;
            margin: 20px auto 0;
            opacity: 0;
            transform: translateY(30px);
            animation: fadeUp 1.2s ease forwards;
            animation-delay: 0.3s;
        }
        .hero-section .btn {
            font-size: 1rem;
            margin-top: 20px;
            opacity: 0;
            transform: translateY(30px);
            animation: fadeUp 1.2s ease forwards;
            animation-delay: 0.6s;
            transition: transform 0.3s, box-shadow 0.3s;
        }
        .hero-section .btn:hover {
            transform: scale(1.05);
            box-shadow: 0 4px 20px rgba(255, 255, 255, 0.2);
        }

        @keyframes fadeUp {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .news-card {
            background-color: #1E1E2F;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 15px;
            transition: transform 0.3s ease-in-out;
            width: 100%;
            min-height: 250px;
        }
        .news-card:hover {
            transform: translateY(-5px);
        }

        .card {
            background-color: rgba(255, 255, 255, 0.6);
            border: 1px solid rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border-radius: 15px;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            opacity: 0;
            transform: translateY(20px);
        }
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
        }

        .card-title {
            font-weight: bold;
        }

        .footer {
            background-color:rgb(19, 30, 60);
            padding: 20px;
            color: #ffffff;
            text-align: center;
        }

        .fade-in {
            opacity: 1 !important;
            transform: translateY(0) !important;
            transition: opacity 0.6s ease, transform 0.6s ease;
        }
    </style>
</head>
<body>
    <main>
    <nav class="navbar navbar-expand-lg navbar-dark">
        <img src="{{ asset('storage/navbarimages/crdlogo.png') }}" alt="Navbar Image" width="90" height="90">
        <img src="{{ asset('storage/navbarimages/government.png') }}" alt="Navbar Image" width="95" height="80">
         <p style="font-size: 20px;"> <br> <a class="navbar-brand" href="#"><b>News Archival System</b></a> <br>Ministry of Defence</p>
        <div class="container">
            <div class="ms-auto">
                @if (Route::has('login'))
                    <div class="d-flex gap-3">
                        @auth
                            <a href="{{ url('/dashboard') }}" class="btn btn-light">Dashboard</a>
                        @else
                            <a href="{{ route('login') }}" class="btn btn-outline-light">Log in</a>
                             <!-- @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="btn btn-light">Register</a>
                            @endif  -->

                             
                        @endauth
                    </div>
                @endif
            </div>
        </div>
    </nav>

    <section class="hero-section text-white">
        <div class="container">
            <h1>Real-time News Monitoring</h1>
            <p>Track and analyze news articles against the government in real-time.</p>
        </div>
    </section>
    </div>
    </main>

   <footer class="footer">
    <p style="font-size: 20px; font-weight: bold; margin-bottom: 10px;">
        News Archival System 
    </p>
    <p>
        Ministry of Defence
    </p>

    <p>&copy; 2025 News Monitor. All Rights Reserved.</p>

    <div>
        <a href="#" class="text-light">Privacy Policy</a> | 
        <a href="#" class="text-light">Terms of Service</a> | 
        <a href="#" class="text-light">Contact</a>
    </div>

    <div style="margin-top: 10px;">
        <img src="{{ asset('storage/navbarimages/crdlogo.png') }}" alt="Logo" style="width: 100px; height: auto;">
    </div> 
</footer>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const cards = document.querySelectorAll('.card');

        function checkScroll() {
            const triggerBottom = window.innerHeight * 0.9;

            cards.forEach(card => {
                const cardTop = card.getBoundingClientRect().top;

                if (cardTop < triggerBottom) {
                    card.classList.add('fade-in');
                }
            });
        }

        window.addEventListener('scroll', checkScroll);
        checkScroll();
    });
</script>
