@extends('layouts.dashboard')
@section('content')
    <!-- Add required CSS and JS libraries -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        :root {
            --primary: #6a4cff;
            --primary-light: #7d62ff;
            --primary-dark: #5a3ee0;
            --secondary: #f8f9fa;
            --dark: #212529;
            --gray: #6c757d;
            --light-gray: #dee2e6;
            --success: #28a745;
            --warning: #ffc107;
            --danger: #dc3545;
            --white: #ffffff;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background-color: #f5f7fb;
            color: var(--dark);
            line-height: 1.6;
        }

        .container {
            padding: 2rem;
            background-color: white;
            border-radius: 12px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.12);
        }

        header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 0;
            margin-bottom: 30px;
            border-bottom: 1px solid var(--light-gray);
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 10px;
            color: var(--primary);
            font-weight: 700;
            font-size: 24px;
        }

        .logo i {
            font-size: 28px;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background-color: var(--primary);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
        }

        .language-header {
            display: flex;
            align-items: center;
            gap: 20px;
            margin-bottom: 30px;
            background: var(--white);
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        }

        .language-flag {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid var(--primary);
        }

        .language-info h1 {
            font-size: 32px;
            margin-bottom: 5px;
            color: var(--dark);
        }

        .language-info p {
            color: var(--gray);
            font-size: 16px;
        }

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

        .charts-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(500px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .chart-card {
            background: var(--white);
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        }

        .chart-card h2 {
            font-size: 20px;
            margin-bottom: 20px;
            color: var(--dark);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .chart-card h2 i {
            color: var(--primary);
        }

        .chart-container {
            position: relative;
            height: 300px;
            width: 100%;
        }

        @media (max-width: 768px) {
            .charts-container {
                grid-template-columns: 1fr;
            }

            .chart-card {
                padding: 15px;
            }

            .chart-container {
                height: 250px;
            }
        }

        .badge {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            margin-right: 5px;
            margin-bottom: 5px;
        }

        .badge-primary {
            background-color: rgba(106, 76, 255, 0.1);
            color: var(--primary);
        }

        .badge-success {
            background-color: rgba(40, 167, 69, 0.1);
            color: var(--success);
        }

        .badge-warning {
            background-color: rgba(255, 193, 7, 0.1);
            color: var(--warning);
        }

        .badge-danger {
            background-color: rgba(220, 53, 69, 0.1);
            color: var(--danger);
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

        /* Language Flag Styles */
        /* .language-flag {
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
                        } */
    </style>

    <div class="container">
        <div class="language-header">
            <img src={{ $language->image }} alt={{$language->name}} class="language-flag">
            <div class="language-info">
                <h1>{{$language->name}}</h1>
            </div>
        </div>

        <div class="widgets-grid">
            <div class="widget">
                <div class="widget-icon">
                    <i class="fas fa-users"></i>
                </div>
                <div class="widget-content">
                    <div class="widget-number">{{ $nativeSpeakersCount }}</div>
                    <div class="widget-text">Native Speakers</div>
                </div>
            </div>

            <div class="widget">
                <div class="widget-icon">
                    <i class="fas fa-box"></i>
                </div>
                <div class="widget-content">
                    <div class="widget-number">{{ $learnersCount }}</div>
                    <div class="widget-text">Learners</div>
                </div>
            </div>

            <div class="widget">
                <div class="widget-icon">
                    <i class="fas fa-file-alt"></i>
                </div>
                <div class="widget-content">
                    <div class="widget-number">{{ $materialsCount }}</div>
                    <div class="widget-text">Materials</div>
                </div>
            </div>

            <div class="widget">
                <div class="widget-icon">
                    <i class="fas fa-newspaper"></i>
                </div>
                <div class="widget-content">
                    <div class="widget-number">{{$languageRank . '#'}}</div>
                    <div class="widget-text">Language Rank</div>
                </div>
            </div>
        </div>

        <div class="charts-container">
            <div class="chart-card">
                <h2><i class="fas fa-chart-bar"></i> Languages Learned by {{ $language->name }} Native Speakers</h2>
                <div class="chart-container">
                    <canvas id="languagesChart"></canvas>
                </div>
            </div>
            <div class="chart-card">
                <h2><i class="fas fa-chart-pie"></i> Materials by Type</h2>
                <div class="chart-container">
                    <canvas id="materialsChart"></canvas>
                </div>
            </div>
        </div>

        <div class="chart-card">
            <h2><i class="fas fa-chart-bar"></i>Top 10 {{ $language->name }} Native Learners</h2>
            <table class="user-table">
                <thead>
                    <tr>
                        <th style="border-top-left-radius: 12px">Rank</th>
                        <th>Name</th>
                        <th>Learning Languages</th>
                        <th>Total Mastered Cards</th>
                        <th style="border-top-right-radius: 12px">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($topNativeLearners as $index => $user)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $user->name }}</td>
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
                            <td>{{ $user->mastered_cards }}</td>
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

        <div style="margin-top: 20px" class="chart-card">
            <h2><i class="fas fa-chart-bar"></i>Top 10 {{ $language->name }} Learners</h2>
            <table class="user-table">
                <thead>
                    <tr>
                        <th style="border-top-left-radius: 12px">Rank</th>
                        <th>Name</th>
                        <th>Mother Language</th>
                        <th>Total Mastered Cards</th>
                        <th style="border-top-right-radius: 12px">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($topLearners as $index => $user)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $user->name }}</td>
                            <td>{{ $user->primaryLanguage->name }}</td>
                            <td>{{ $user->mastered_cards }}</td>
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

        {{-- <div class="chart-card">
            <h2><i class="fas fa-tags"></i> Popular Tags</h2>
            <div>
                <span class="badge badge-primary">Vocabulary</span>
                <span class="badge badge-success">Grammar</span>
                <span class="badge badge-warning">Conversation</span>
                <span class="badge badge-danger">Business</span>
                <span class="badge badge-primary">Travel</span>
                <span class="badge badge-success">Beginner</span>
                <span class="badge badge-warning">Intermediate</span>
                <span class="badge badge-danger">Advanced</span>
                <span class="badge badge-primary">Slang</span>
                <span class="badge badge-success">Pronunciation</span>
            </div>
        </div> --}}
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Check if charts elements exist before trying to render them
            if (document.getElementById('languagesChart')) {
                // Languages learned by native speakers (Bar Chart)
                const languagesCtx = document.getElementById('languagesChart').getContext('2d');
                const colorPalette = [
                    'rgba(106, 76, 255, 0.7)',
                    'rgba(255, 99, 132, 0.7)',
                    'rgba(54, 162, 235, 0.7)',
                    'rgba(255, 159, 64, 0.7)',
                    'rgba(75, 192, 192, 0.7)',
                    'rgba(153, 102, 255, 0.7)',
                    'rgba(255, 205, 86, 0.7)'
                ];

                const languageData = @json($languagesLearned);

                const labels = languageData.map(lang => lang.name);
                const data = languageData.map(lang => lang.learners);
                new Chart(languagesCtx, {
                    type: 'bar',
                    data: {
                        labels: labels,
                        datasets: [{
                            label: 'Number of Learners',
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
                                    text: 'Number of Learners',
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
            }

            if (document.getElementById('materialsChart')) {
                // Materials by type (Pie Chart)
                const materialsCtx = document.getElementById('materialsChart').getContext('2d');
                const data = @json($materialsByType);
                const video = data.find(item => item.type === "video").count;
                const article = data.find(item => item.type === "article").count;
                const deck = data.find(item => item.type === "deck").count;

                new Chart(materialsCtx, {
                    type: 'doughnut',
                    data: {
                        labels: ['Videos', 'Decks', 'Articles'],
                        datasets: [{
                            data: [video, deck, article],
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
                                position: 'right',
                            },
                            tooltip: {
                                callbacks: {
                                    label: function (context) {
                                        return `${context.label}: ${context.raw}`;
                                    }
                                }
                            }
                        }
                    }
                });
            }
        });
    </script>
@endsection