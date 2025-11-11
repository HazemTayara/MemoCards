@extends('layouts.dashboard')

@section('content')
    <style>
        /* Your existing CSS remains the same */
        /* Widgets Grid */
        .widgets-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 1.5rem;
            margin-bottom: 1rem;
        }

        .widget {
            background: white;
            border-radius: 12px;
            padding: 1.5rem;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.07);
            border: 1px solid #f0ebff;
            display: flex;
            align-items: center;
            gap: 1rem;
            transition: all 0.3s ease;
        }

        .widget:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(106, 76, 255, 0.15);
        }

        .widget-icon {
            width: 60px;
            height: 60px;
            border-radius: 12px;
            background: #f8f5ff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            color: #6a4cff;
        }

        .widget-content {
            flex: 1;
        }

        .widget-number {
            font-size: 1.75rem;
            font-weight: 700;
            color: #6a4cff;
            line-height: 1.2;
        }

        .widget-text {
            color: #718096;
            font-size: 0.9rem;
            font-weight: 500;
        }

        /* Container Styles */
        .user-management-container {
            padding: 2rem;
            background-color: white;
            border-radius: 12px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.12);
            width: 100%;
            margin: 0;
        }

        .user-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid #f0ebff;
        }

        .user-title {
            color: #6a4cff;
            font-weight: 700;
            font-size: 1.75rem;
            margin: 0;
        }

        .chart-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
        }

        .chart-title {
            color: #6a4cff;
            font-weight: 700;
            font-size: 1.5rem;
            margin: 0;
        }

        .language-flag {
            width: 24px;
            height: 18px;
            border-radius: 2px;
            object-fit: cover;
            margin-right: 8px;
            box-shadow: 0 0 1px rgba(0, 0, 0, 0.2);
            vertical-align: middle;
        }

        .flag-label {
            display: inline-flex;
            align-items: center;
            height: 24px;
        }

        /* Chart Layout */
        .chart-layout {
            display: flex;
            gap: 1.5rem;
            margin-top: 1.5rem;
        }

        .main-chart-container {
            flex: 2;
            position: relative;
            height: 400px;
            background-color: white;
            border-radius: 12px;
            padding: 1.5rem;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.12);
            border: 1px solid #f0ebff;
        }

        .chart-container {
            flex: 2;
            position: relative;
            height: 400px;
            background-color: white;
            border-radius: 12px;
            padding: 1.5rem;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.12);
            border: 1px solid #f0ebff;
        }

        .chart-sidebar {
            flex: 1;
        }

        .pie-chart-container {
            background-color: white;
            border-radius: 12px;
            padding: 1rem 1.5rem;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.12);
            border: 1px solid #f0ebff;
            height: 400px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }

        .pie-chart-container canvas {
            width: 250px !important;
            height: 250px !important;
            max-width: 100%;
            flex: 1;
            min-height: 0;
        }

        .pie-legend {
            margin-top: 1rem;
        }

        .legend-item {
            display: flex;
            align-items: center;
            margin-bottom: 0.5rem;
        }

        .legend-color {
            width: 16px;
            height: 16px;
            border-radius: 4px;
            margin-right: 8px;
            display: inline-block;
        }

        .legend-label {
            font-size: 0.9rem;
            color: #4a5568;
        }

        .user-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 1.5rem;
        }

        .user-table th,
        .user-table td {
            padding: 1rem;
            text-align: left;
            border-bottom: 1px solid #f0ebff;
        }

        .user-table th {
            background-color: #f8f5ff;
            color: #6a4cff;
            font-weight: 600;
        }

        .user-table tr:hover {
            background-color: #faf9ff;
        }

        /* Language Flag Styles */
        .language-flag {
            width: 24px;
            height: 18px;
            border-radius: 4px;
            object-fit: cover;
            margin-right: 0.5rem;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.1);
        }

        .flag-container {
            display: inline-block;
            position: relative;
            margin-right: 0.5rem;
        }

        .flag-tooltip {
            visibility: hidden;
            width: auto;
            background-color: #333;
            color: #fff;
            text-align: center;
            border-radius: 4px;
            padding: 5px 8px;
            position: absolute;
            z-index: 1;
            bottom: 125%;
            left: 50%;
            transform: translateX(-50%);
            opacity: 0;
            transition: opacity 0.3s;
            font-size: 12px;
            white-space: nowrap;
        }

        .flag-container:hover .flag-tooltip {
            visibility: visible;
            opacity: 1;
        }

        .action-btn {
            padding: 0.5rem 1rem;
            border-radius: 8px;
            font-weight: 500;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            cursor: pointer;
            font-size: 0.875rem;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            text-decoration: none;
        }

        .edit-btn {
            background-color: #6a4cff;
            border: none;
            color: white;
        }

        .edit-btn:hover {
            background-color: #5a3ce6;
            transform: translateY(-2px);
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }
    </style>

    <div class="user-management-container">
        <div class="user-header">
            <h1 class="user-title">Home</h1>
        </div>

        <!-- Widgets Grid -->
        <div class="widgets-grid">
            <div class="widget">
                <div class="widget-icon">
                    <i class="fas fa-users"></i>
                </div>
                <div class="widget-content">
                    <div class="widget-number">{{ $totalUsers }}</div>
                    <div class="widget-text">Total Users</div>
                </div>
            </div>

            <div class="widget">
                <div class="widget-icon">
                    <i class="fas fa-box"></i>
                </div>
                <div class="widget-content">
                    <div class="widget-number">{{ $totalUserDecks }}</div>
                    <div class="widget-text">Total Decks</div>
                </div>
            </div>

            <div class="widget">
                <div class="widget-icon">
                    <i class="fas fa-file-alt"></i>
                </div>
                <div class="widget-content">
                    <div class="widget-number">{{ $totalMasteredCards }}</div>
                    <div class="widget-text">Total Mastered Cards</div>
                </div>
            </div>

            <div class="widget">
                <div class="widget-icon">
                    <i class="fas fa-newspaper"></i>
                </div>
                <div class="widget-content">
                    <div class="widget-number">{{$totalMaterials}}</div>
                    <div class="widget-text">Total Materials</div>
                </div>
            </div>
        </div>

        <div style="display: none;">
            <pre id="languageDataDebug">{{ json_encode($languageStats, JSON_PRETTY_PRINT) }}</pre>
            <pre
                id="contentDataDebug">Videos: {{ $totalVideos }}, Decks: {{ $totalDecks }}, Articles: {{ $totalArticles }}</pre>
        </div>

        <div class="chart-layout">
            <div class="main-chart-container">
                <canvas id="languageChart"></canvas>
            </div>

            <div class="chart-sidebar">
                <div class="pie-chart-container">
                    <canvas id="contentPieChart"></canvas>
                    <div class="pie-legend">
                        <div class="legend-item">
                            <span class="legend-color" style="background-color: rgba(106, 76, 255, 0.7);"></span>
                            <span class="legend-label">Videos: <span id="videoCount">0</span></span>
                        </div>
                        <div class="legend-item">
                            <span class="legend-color" style="background-color: rgba(255, 99, 132, 0.7);"></span>
                            <span class="legend-label">Decks: <span id="deckCount">0</span></span>
                        </div>
                        <div class="legend-item">
                            <span class="legend-color" style="background-color: rgba(54, 162, 235, 0.7);"></span>
                            <span class="legend-label">Articles: <span id="articleCount">0</span></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <table class="user-table">
            <thead>
                <tr>
                    <th style="border-top-left-radius: 12px">Rank</th>
                    <th>User Name</th>
                    <th>Mother Language</th>
                    <th>Learning Languages</th>
                    <th>Total Mastered Cards</th>
                    <th style="border-top-right-radius: 12px">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($topLearners as $index => $user)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $user->name }}</td>
                        <td>
                            @if($user->primaryLanguage)
                                <div class="flag-container">
                                    <img src="{{ $user->primaryLanguage->image }}" alt="{{ $user->primaryLanguage->name }}"
                                        class="language-flag">
                                    <span class="flag-tooltip">
                                        {{ $user->primaryLanguage->name }}
                                    </span>
                                </div>
                            @else
                                <span class="view-only-text">Not set</span>
                            @endif
                        </td>
                        <td>
                            @php
                                $languageUsers = $user->decks->groupBy('language_id')->map(function ($decks, $langId) {
                                    $language = App\Models\Language::find($langId);
                                    $masteredCount = $decks->sum(function ($deck) {
                                        return $deck->cards->whereNotNull('mastered_at')->count();
                                    });
                                    return [
                                        'name' => $language->name,
                                        'mastered' => $masteredCount
                                    ];
                                });
                            @endphp

                            @foreach($languageUsers as $stat)
                                <span class="language-badge">
                                    {{ $stat['name'] }}: {{ $stat['mastered'] }}
                                </span>
                            @endforeach
                        </td>
                        <td>{{ $user->cards_count }}</td>
                        <td>
                            @if(Auth::user()->role === 'super-admin' || Auth::user()->role === 'admin')
                                <a href="{{ route('user.details', $user->id) }}" class="action-btn edit-btn">
                                    <i class="fas fa-eye"></i> Show
                                </a>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    @section('scripts')
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2.0.0"></script>
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                console.log("DOM loaded, initializing charts...");

                // Get language data from PHP - handle both array and object formats
                let languageData = @json($languageStats);

                console.log("Language data:", languageData);
                console.log("Type of languageData:", typeof languageData);

                // Convert object to array if needed
                if (languageData && typeof languageData === 'object' && !Array.isArray(languageData)) {
                    console.log("Converting object to array");
                    languageData = Object.values(languageData);
                    console.log("Converted language data:", languageData);
                }

                // languageData = [{ "id": 2, "name": "English", "image": "language_images\/qWDFP90V1KCVplm7QlFq39KIKDVKvQ383rl65Ufw.png", "code": "en", "user_count": 5 }, { "id": 3, "name": "Spanish", "image": "language_images\/3QVautphlsyRQHnkgxKOWBFum2Xx2yJdub8kzOzH.png", "code": "es", "user_count": 4 }, { "id": 4, "name": "German", "image": "language_images\/IIaK3br2PaMrV2BQdOKXslmQzR1486jwLynPoUpq.png", "code": "de", "user_count": 10 }, { "id": 1, "name": "Arabic", "image": "language_images\/hnIJUwiavJCdHGOcW3uboyKB5Al7rPzFFGCSst6E.png", "code": "ar", "user_count": 7 }, { "id": 5, "name": "French", "image": "language_images\/4qnaAnjut2ohJamsogISquxQ5ZM8696ATjf69GR9.png", "code": "fr", "user_count": 9 }, { "id": 6, "name": "Italian", "image": "language_images\/PxgacZGnOV7WenhUMIJkLeh0yPmxN4zqtvDtcQpm.png", "code": "it", "user_count": 4 }, { "id": 7, "name": "Turkish", "image": "language_images\/TmS6Ej5ve6p4EEh45ARWCXyczHZQnN96Ln0BE61g.png", "code": "tr", "user_count": 5 }, { "id": 8, "name": "Albanian", "image": "language_images\/V3bSBiXPOVPgnl48EQXVBfVjKNxdYQpHvMFI2z7B.png", "code": "sq", "user_count": 4 }];

                // Ensure languageData is always an array
                if (!Array.isArray(languageData)) {
                    console.warn("languageData is not an array, defaulting to empty array");
                    languageData = [];
                }

                // Get content data from PHP
                const contentData = {
                    totalVideos: {{ $totalVideos ?? 0 }},
                    totalDecks: {{ $totalDecks ?? 0 }},
                    totalArticles: {{ $totalArticles ?? 0 }}
                                                                            };
                console.log("Content data:", contentData);

                const colorPalette = [
                    'rgba(106, 76, 255, 0.7)',
                    'rgba(255, 99, 132, 0.7)',
                    'rgba(54, 162, 235, 0.7)',
                    'rgba(255, 159, 64, 0.7)',
                    'rgba(75, 192, 192, 0.7)',
                    'rgba(153, 102, 255, 0.7)',
                    'rgba(255, 205, 86, 0.7)'
                ];

                // Create language chart
                try {
                    const ctx = document.getElementById('languageChart').getContext('2d');

                    // Filter out languages with 0 users for better visualization
                    // let filteredLanguageData = languageData.filter(lang => lang.user_count > 0);

                    // // If all languages have 0 users, show a message or demo data
                    // if (filteredLanguageData.length === 0) {
                    //     console.warn("All languages have 0 users, showing demo data");
                    //     // Create demo data based on your actual languages
                    //     filteredLanguageData = languageData.slice(0, Math.min(3, languageData.length)).map((lang, index) => ({
                    //         ...lang,
                    //         user_count: [5, 3, 2][index] || 1
                    //     }));
                    // }

                    const labels = languageData.map(lang => lang.name);
                    const data = languageData.map(lang => lang.user_count);

                    console.log("Chart labels:", labels);
                    console.log("Chart data:", data);

                    const languageChart = new Chart(ctx, {
                        type: 'bar',
                        data: {
                            labels: labels,
                            datasets: [{
                                label: 'Number of Users Learning',
                                data: data,
                                backgroundColor: colorPalette.slice(0, labels.length),
                                borderColor: colorPalette.slice(0, labels.length).map(color => color.replace('0.7', '1')),
                                borderWidth: 1,
                                borderRadius: 6,
                                barPercentage: 0.6,
                                categoryPercentage: 0.8
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            scales: {
                                y: {
                                    beginAtZero: true,
                                    suggestedMin: 0,
                                    suggestedMax: Math.max(...data) > 0 ? Math.max(...data) + 2 : 10,
                                    title: {
                                        display: true,
                                        text: 'Number of Users',
                                        color: '#4a5568',
                                        font: {
                                            weight: '600'
                                        }
                                    },
                                    ticks: {
                                        stepSize: Math.max(1, Math.ceil(Math.max(...data) / 5)),
                                        precision: 0,
                                        color: '#718096'
                                    },
                                    grid: {
                                        color: '#e2e8f0'
                                    }
                                },
                                x: {
                                    title: {
                                        display: true,
                                        text: 'Languages',
                                        color: '#4a5568',
                                        font: {
                                            weight: '600'
                                        }
                                    },
                                    ticks: {
                                        color: '#718096'
                                    },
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
                                    callbacks: {
                                        label: function (context) {
                                            return `${context.parsed.y} users`;
                                        }
                                    }
                                }
                            },
                            animation: {
                                duration: 1000,
                                easing: 'easeOutQuart'
                            }
                        }
                    });
                    console.log("Language chart created successfully");

                } catch (error) {
                    console.error("Error creating language chart:", error);
                    // Display error message
                    const ctx = document.getElementById('languageChart').getContext('2d');
                    ctx.font = '16px Arial';
                    ctx.fillStyle = '#718096';
                    ctx.textAlign = 'center';
                    ctx.fillText('Error loading chart data: ' + error.message, ctx.canvas.width / 2, ctx.canvas.height / 2);
                }

                // Create content distribution pie chart
                try {
                    const pieCtx = document.getElementById('contentPieChart').getContext('2d');
                    const pieChart = new Chart(pieCtx, {
                        type: 'doughnut',
                        data: {
                            labels: ['Videos', 'Decks', 'Articles'],
                            datasets: [{
                                data: [contentData.totalVideos, contentData.totalDecks, contentData.totalArticles],
                                backgroundColor: [
                                    'rgba(106, 76, 255, 0.7)',
                                    'rgba(255, 99, 132, 0.7)',
                                    'rgba(54, 162, 235, 0.7)'
                                ],
                                borderColor: [
                                    'rgba(106, 76, 255, 1)',
                                    'rgba(255, 99, 132, 1)',
                                    'rgba(54, 162, 235, 1)'
                                ],
                                borderWidth: 1
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            plugins: {
                                legend: {
                                    display: false
                                },
                                tooltip: {
                                    callbacks: {
                                        label: function (context) {
                                            return `${context.label}: ${context.raw}`;
                                        }
                                    }
                                }
                            },
                            cutout: '60%'
                        }
                    });
                    console.log("Pie chart created successfully");
                } catch (error) {
                    console.error("Error creating pie chart:", error);
                }

                // Update the legend numbers
                document.getElementById('videoCount').textContent = contentData.totalVideos;
                document.getElementById('deckCount').textContent = contentData.totalDecks;
                document.getElementById('articleCount').textContent = contentData.totalArticles;
            });
        </script>
    @endsection
@endsection