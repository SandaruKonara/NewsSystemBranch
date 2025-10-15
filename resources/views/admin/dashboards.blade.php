@extends('admin.home')

@section('content')
    <style>
        body {
            background-color: #f8f9fa;
        }

        .dashboard-card {
            border-radius: 1rem;
            transition: all 0.2s ease-in-out;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.06);
        }

        .dashboard-card:hover {
            transform: translateY(-3px);
        }

        .dashboard-header {
            color: #2c3e50;
        }

        .card-header-title {
            font-size: 1.2rem;
            font-weight: 600;
        }

        .action-buttons {
            display: flex;
            gap: 10px;
        }

        /* Custom style for dropdown submenu */
        .dropdown-submenu {
            position: relative;
        }

        .dropdown-submenu .dropdown-menu {
            top: 0;
            left: 100%;
            margin-left: 0.1rem;
            margin-right: 0.1rem;
            display: none;
            position: absolute;
        }

        .dropdown-submenu:hover>.dropdown-menu {
            display: block;
        }

        /* Calendar styles */
        #calendar {
            max-width: 100%;
            /* Let calendar fill the card width */
            width: 100%;
            /* Full width */
            height: 100%;
            /* Full height of parent */
            margin: 0;
            /* Remove vertical margins */
            background: transparent;
            /* Use card's background */
            box-shadow: none;
            /* Remove calendar box shadow (card already has it) */
            padding: 0;
            display: flex;
            flex-direction: column;
            justify-content: flex-start;
        }

        /* Make header buttons and title responsive */
        #calendar header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
            padding: 0 10px;
        }

        /* Calendar table fills the width */
        #calendar table {
            width: 100%;
            height: 100%;
            /* Fill vertical space */
            border-collapse: collapse;
            text-align: center;
        }

        /* Ensure table body expands */
        #calendar tbody {
            height: 100%;
        }

        /* Calendar cells should adjust */
        #calendar td {
            padding: 10px 0;
            border-radius: 50%;
            cursor: pointer;
            transition: background-color 0.3s ease;
            vertical-align: middle;
            width: 14.28%;
            /* Equal width for 7 days */
            height: 50px;
            /* You can adjust height as needed */
            box-sizing: border-box;
        }

        /* Optionally, make the calendar scroll if too tall */
        #calendar {
            overflow-y: auto;
        }

        #calendar header h2 {
            margin: 0;
            font-weight: 700;
            color: #2c3e50;
        }

        #calendar th {
            color: #60a3bc;
            font-weight: 700;
            padding-bottom: 10px;
        }

        #calendar td {
            padding: 10px 0;
            border-radius: 50%;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        #calendar td:hover:not(.disabled):not(.today) {
            background-color: #d6e4ff;
        }

        #calendar td.today {
            background-color: #4a69bd;
            color: white;
            font-weight: 700;
        }

        #calendar td.disabled {
            color: #ccc;
            cursor: default;
        }
    </style>

    <div class="container py-4">
        <!-- Dashboard Title -->
        <div class="text-center mb-4">
            <h2 class="fw-bold dashboard-header">📊 News Monitoring Dashboard</h2>
            <p class="text-muted">Get insights about news coverage and user registrations</p>
        </div>

        <div class="d-flex justify-content-start mb-3">
            <div class="dropdown">
                <button class="btn btn-primary dropdown-toggle" type="button" id="mediaDropdown" data-bs-toggle="dropdown"
                    aria-expanded="false">
                    Select Media Type
                </button>
                <ul class="dropdown-menu" aria-labelledby="mediaDropdown">
                    <li><a class="dropdown-item" href="{{ route('newss.shows') }}">Newspapers</a></li>

                    <!-- Social Media with submenu -->
                    <li class="dropdown-submenu">
                        <a class="dropdown-item dropdown-toggle" href="#">Social Media</a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="{{ route('socialmedia.shows') }}">Social Media Images</a>
                            </li>
                            <li><a class="dropdown-item" href="{{ route('socialmedia.videos.vshow') }}">Social Media
                                    Videos</a></li>
                        </ul>
                    </li>

                    <!-- TV Channels with submenu -->
                    <li class="dropdown-submenu">
                        <a class="dropdown-item dropdown-toggle" href="#">TV Channels</a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="{{ route('telechannels.videos.vshow') }}">TV Channel
                                    Videos</a></li>
                            <li><a class="dropdown-item" href="{{ route('telechannels.shows') }}">TV Channel Images</a></li>
                        </ul>
                    </li>

                    <!-- FM Radios -->
                    <li><a class="dropdown-item" href="{{ route('radiochannel.rshow') }}">FM Radios</a></li>

                    <!-- Websites with submenu -->
                    <li class="dropdown-submenu">
                        <a class="dropdown-item dropdown-toggle" href="#">Websites</a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="{{ route('websites.webshows') }}">Website Images</a></li>
                            <li><a class="dropdown-item" href="{{ route('websites.videos.vshow') }}">Website Videos</a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
        <br>

        <!-- Stat Cards Row 1 -->
        <div class="row">
            <div class="col-md-4 mb-4">
                <div class="card text-white dashboard-card" style="background-color: #4a69bd;">
                    <div class="card-header"> Newspaper News</div>
                    <div class="card-body text-center">
                        <h3 class="fw-bold display-6">{{ $newspaperNewsCount ?? 0 }}</h3>
                        <p class="text-light">From printed sources</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card text-white dashboard-card" style="background-color: #60a3bc;">
                    <div class="card-header"> Social Media News</div>
                    <div class="card-body text-center">
                        <h3 class="fw-bold display-6">{{ $socialMediaNewsCount ?? 0 }}</h3>
                        <p class="text-light">Monitored from platforms</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card text-white dashboard-card" style="background-color: #3b3b98;">
                    <div class="card-header"> TV Channel News</div>
                    <div class="card-body text-center">
                        <h3 class="fw-bold display-6">{{ $tvChannelNewsCount ?? 0 }}</h3>
                        <p class="text-light">TV broadcast coverage</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Stat Cards Row 2 -->
        <div class="row">
            <div class="col-md-4 mb-4">
                <div class="card text-white dashboard-card" style="background-color: #58b19f;">
                    <div class="card-header"> Radio Channel News</div>
                    <div class="card-body text-center">
                        <h3 class="fw-bold display-6">{{ $radioChannelNewsCount ?? 0 }}</h3>
                        <p class="text-light">From FM/AM channels</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card text-white dashboard-card" style="background-color: #079992;">
                    <div class="card-header"> Website News</div>
                    <div class="card-body text-center">
                        <h3 class="fw-bold display-6">{{ $websiteNewsCount ?? 0 }}</h3>
                        <p class="text-light">News gathered from sites</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card text-white dashboard-card" style="background-color: #1e3799;">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <span>👥 Registered Users</span>
                        <span class="badge bg-light text-dark">{{ now()->format('Y') }}</span>
                    </div>
                    <div class="card-body text-center">
                        <h3 class="fw-bold display-5">{{ $usercount ?? 0 }}</h3>
                        <p class="text-light">Active platform members</p>
                    </div>
                </div>
            </div>
        </div>
        <br><br>

        <div class="row">
            <!-- Chart Column -->
            <div class="col-md-6 mb-4">
                <div class="card dashboard-card h-100">
                    <div class="card-header bg-white d-flex justify-content-between align-items-center">
                        <span class="card-header-title">📈 News Type Comparison </span>
                    </div>
                    <div class="card-body">
                        <canvas id="newsChart" height="220"></canvas>
                    </div>
                </div>
            </div>

            <!-- Calendar Column -->
            <div class="col-md-6 mb-4">
                <div class="card dashboard-card h-100 p-3">
                    <div id="calendar">
                        <header>
                            <button id="prevMonth">&#8249;</button>
                            <h2 id="monthYear"></h2>
                            <button id="nextMonth">&#8250;</button>
                        </header>
                        <table>
                            <thead>
                                <tr>
                                    <th>Sun</th>
                                    <th>Mon</th>
                                    <th>Tue</th>
                                    <th>Wed</th>
                                    <th>Thu</th>
                                    <th>Fri</th>
                                    <th>Sat</th>
                                </tr>
                            </thead>
                            <tbody id="calendarBody">
                                <!-- Calendar days will be generated here -->
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Chart.js CDN -->
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

        <script>
            // Wait for the DOM to be fully loaded
            document.addEventListener('DOMContentLoaded', function() {
                // Chart.js code
                const ctx = document.getElementById('newsChart');
                if (ctx) {
                    const newsChart = new Chart(ctx, {
                        type: 'bar',
                        data: {
                            labels: ['Newspaper', 'Social Media', 'Television', 'Radio', 'Website'],
                            datasets: [{
                                label: 'News Count',
                                data: [
                                    {{ $newspaperNewsCount ?? 0 }},
                                    {{ $socialMediaNewsCount ?? 0 }},
                                    {{ $tvChannelNewsCount ?? 0 }},
                                    {{ $radioChannelNewsCount ?? 0 }},
                                    {{ $websiteNewsCount ?? 0 }}
                                ],
                                backgroundColor: [
                                    '#4a69bd',
                                    '#60a3bc',
                                    '#3b3b98',
                                    '#58b19f',
                                    '#079992'
                                ],
                                borderRadius: 10,
                                barThickness: 40
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            scales: {
                                y: {
                                    beginAtZero: true,
                                    ticks: {
                                        stepSize: 1
                                    },
                                    grid: {
                                        color: '#eee'
                                    }
                                },
                                x: {
                                    grid: {
                                        display: false
                                    }
                                }
                            },
                            plugins: {
                                legend: {
                                    display: false
                                },
                                tooltip: {
                                    backgroundColor: '#2c3e50',
                                    titleColor: '#fff',
                                    bodyColor: '#fff'
                                }
                            }
                        }
                    });
                }

            // Calendar Code
            const monthYear = document.getElementById('monthYear');
            const calendarBody = document.getElementById('calendarBody');
            const prevMonthBtn = document.getElementById('prevMonth');
            const nextMonthBtn = document.getElementById('nextMonth');

            let currentDate = new Date();

            function renderCalendar() {
                const year = currentDate.getFullYear();
                const month = currentDate.getMonth();

                // Set month-year header
                const monthNames = [
                    "January", "February", "March", "April", "May", "June",
                    "July", "August", "September", "October", "November", "December"
                ];
                monthYear.textContent = `${monthNames[month]} ${year}`;

                // First day of the month (day of week)
                const firstDay = new Date(year, month, 1).getDay();

                // Number of days in the month
                const daysInMonth = new Date(year, month + 1, 0).getDate();

                // Clear previous cells
                calendarBody.innerHTML = '';

                let date = 1;
                for (let i = 0; i < 6; i++) { // 6 rows (weeks)
                    const row = document.createElement('tr');

                    for (let j = 0; j < 7; j++) { // 7 days per week
                        const cell = document.createElement('td');

                        if (i === 0 && j < firstDay) {
                            // Empty cells before first day
                            cell.classList.add('disabled');
                            cell.textContent = '';
                        } else if (date > daysInMonth) {
                            // Empty cells after last day
                            cell.classList.add('disabled');
                            cell.textContent = '';
                        } else {
                            cell.textContent = date;

                            // Highlight today
                            const today = new Date();
                            if (
                                date === today.getDate() &&
                                month === today.getMonth() &&
                                year === today.getFullYear()
                            ) {
                                cell.classList.add('today');
                            }
                            date++;
                        }
                        row.appendChild(cell);
                    }
                    calendarBody.appendChild(row);
                    if (date > daysInMonth) break; // stop when done
                }
            }

            prevMonthBtn.addEventListener('click', () => {
                currentDate.setMonth(currentDate.getMonth() - 1);
                renderCalendar();
            });

            nextMonthBtn.addEventListener('click', () => {
                currentDate.setMonth(currentDate.getMonth() + 1);
                renderCalendar();
            });

            // Initial render
            renderCalendar();
        </script>
@endsection