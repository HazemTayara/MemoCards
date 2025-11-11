@extends('layouts.dashboard')

@section('content')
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

        .container {
            max-width: 100%;
            margin: 0 auto;
            background: var(--white);
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            overflow: hidden;
            padding: 2rem;
        }

        .header {
            padding: 20px 30px;
            border-radius: 12px;
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: white;
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .back-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 20px;
            background-color: rgba(255, 255, 255, 0.2);
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            text-decoration: none;
            transition: background-color 0.3s;
        }

        .back-btn:hover {
            background-color: rgba(255, 255, 255, 0.3);
        }

        .user-info {
            text-align: center;
        }

        .user-info h1 {
            font-size: 28px;
            margin-bottom: 5px;
        }

        .user-info p {
            opacity: 0.9;
        }

        .language-info {
            display: flex;
            align-items: center;
            gap: 15px;
            justify-content: center;
            margin-top: 10px;
        }

        .language-flag {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid white;
        }

        .section-title {
            font-size: 20px;
            margin-bottom: 20px;
            color: var(--dark);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .section-title i {
            color: var(--primary);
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

        .filters-container {
            display: flex;
            flex-wrap: wrap;
            gap: 1rem;
            margin-top: 3rem;
            margin-bottom: 1rem;
            align-items: flex-end;
        }

        .search-box {
            flex: 1;
            min-width: 300px;
            position: relative;
        }

        .search-box input {
            width: 100%;
            padding: 0.75rem 1rem 0.75rem 2.5rem;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            font-size: 0.875rem;
            transition: all 0.3s ease;
            background-color: #f8f9fa;
        }

        .search-box input:focus {
            outline: none;
            border-color: #6a4cff;
            box-shadow: 0 0 0 2px rgba(106, 76, 255, 0.2);
            background-color: white;
        }

        .search-box i {
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: #a0aec0;
        }

        .filter-group {
            display: flex;
            flex-wrap: wrap;
            gap: 1rem;
        }

        .filter-wrapper {
            position: relative;
            display: flex;
            flex-direction: column;
        }

        .filter-select {
            min-width: 200px;
            padding: 0.75rem 1rem;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            font-size: 0.875rem;
            background-color: #f8f9fa;
            cursor: pointer;
            transition: all 0.3s ease;
            appearance: none;
            padding-right: 2.5rem;
        }

        .filter-select:focus {
            outline: none;
            border-color: #6a4cff;
            box-shadow: 0 0 0 2px rgba(106, 76, 255, 0.2);
            background-color: white;
        }

        .filter-wrapper:after {
            content: "▼";
            font-size: 0.75rem;
            top: 50%;
            right: 1rem;
            position: absolute;
            transform: translateY(-50%);
            pointer-events: none;
            color: #4a5568;
        }

        .cards-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 1.5rem;
        }

        .cards-table th {
            background-color: #f8f5ff;
            color: #6a4cff;
            padding: 1rem;
            text-align: left;
            font-weight: 600;
            border-bottom: 1px solid #f0ebff;
        }

        .cards-table th:first-child {
            border-top-left-radius: 8px;
        }

        .cards-table th:last-child {
            border-top-right-radius: 8px;
        }

        .cards-table td {
            padding: 1rem;
            border-bottom: 1px solid #f0ebff;
        }

        .cards-table tr:hover {
            background-color: #faf9ff;
        }

        .pagination {
            display: flex;
            justify-content: center;
            gap: 0.5rem;
            margin-top: 2rem;
        }

        .page-item {
            padding: 0.5rem 1rem;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            display: block;
            text-decoration: none;
            color: inherit;
        }

        .page-item:hover {
            background-color: #f8f5ff;
        }

        .page-item.active {
            background-color: #6a4cff;
            color: white;
            border-color: #6a4cff;
        }

        .status-badge {
            display: inline-block;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        .status-learning {
            background-color: rgba(255, 193, 7, 0.1);
            color: var(--warning);
        }

        .status-review {
            background-color: rgba(0, 123, 255, 0.1);
            color: #007bff;
        }

        .status-mastered {
            background-color: rgba(40, 167, 69, 0.1);
            color: var(--success);
        }

        .no-results {
            text-align: center;
            padding: 2rem;
            color: #718096;
        }

        .no-results i {
            font-size: 3rem;
            margin-bottom: 1rem;
            color: #e2e8f0;
        }

        /* CHART SPECIFIC STYLES */
        .timeline-section {
            margin: 2rem 0;
        }

        .chart-container {
            background: white;
            padding: 1.5rem;
            border-radius: 12px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.07);
            margin-bottom: 1.5rem;
            position: relative;
            height: 400px;
            width: 100%;
        }

        #deckTimelineChart {
            width: 100% !important;
            height: 100% !important;
            display: block !important;
        }

        .today-stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            margin-top: 1.5rem;
        }

        .today-stat-card {
            background: #f8f9fa;
            padding: 1.5rem;
            border-radius: 8px;
            text-align: center;
            border-left: 4px solid transparent;
        }

        .today-stat-card.added {
            border-left-color: #6a4cff;
            background: #f8f5ff;
        }

        .today-stat-card.reviewed {
            border-left-color: #e53e3e;
            background: #fff5f5;
        }

        .today-stat-card.due {
            border-left-color: #38a169;
            background: #f0fff4;
        }

        .today-stat-card h4 {
            font-size: 0.9rem;
            margin-bottom: 0.5rem;
            color: #718096;
        }

        .today-stat-number {
            font-size: 1.75rem;
            font-weight: bold;
            margin: 0;
        }

        .today-stat-card.added .today-stat-number {
            color: #6a4cff;
        }

        .today-stat-card.reviewed .today-stat-number {
            color: #e53e3e;
        }

        .today-stat-card.due .today-stat-number {
            color: #38a169;
        }

        @media (max-width: 768px) {
            .filters-container {
                flex-direction: column;
            }

            .search-box {
                min-width: 100%;
            }

            .filter-group {
                width: 100%;
            }

            .filter-wrapper {
                width: 100%;
            }

            .filter-select {
                width: 100%;
            }

            .cards-table-container {
                overflow-x: auto;
            }

            .cards-table {
                min-width: 700px;
            }

            .chart-container {
                height: 300px;
            }
        }
    </style>

    <div class="container">
        <div class="header">
            <a href="{{ route('user.details', $user->id) }}" class="back-btn">
                <i class="fas fa-arrow-left"></i> Back to User Profile
            </a>
            <div class="user-info">
                <h1>{{ $user->name }}'s Vocabulary Cards</h1>
                <div class="language-info">
                    <img src={{ $language->image }} class="language-flag"
                        alt="{{ $language->name }} Flag">
                    <p>{{ $language->name }} Language</p>
                </div>
            </div>
            <div></div>
        </div>

        <div class="widgets-grid">
            <div class="widget">
                <div class="widget-icon">
                    <i class="fas fa-users"></i>
                </div>
                <div class="widget-content">
                    <div class="widget-number">{{ $totalCards }}</div>
                    <div class="widget-text">Total Cards</div>
                </div>
            </div>

            <div class="widget">
                <div class="widget-icon">
                    <i class="fas fa-box"></i>
                </div>
                <div class="widget-content">
                    <div class="widget-number">{{ $masteredCards }}</div>
                    <div class="widget-text">Mastered Cards</div>
                </div>
            </div>

            <div class="widget">
                <div class="widget-icon">
                    <i class="fas fa-file-alt"></i>
                </div>
                <div class="widget-content">
                    <div class="widget-number">{{ $dueForReview }}</div>
                    <div class="widget-text">Due for Review</div>
                </div>
            </div>

            <div class="widget">
                <div class="widget-icon">
                    <i class="fas fa-file-alt"></i>
                </div>
                <div class="widget-content">
                    <div class="widget-number">{{ $masteryPercentage }}%</div>
                    <div class="widget-text">Mastery Level</div>
                </div>
            </div>
        </div>

        {{-- Timeline Chart Section --}}
        <div class="timeline-section">
            <h2 class="section-title">
                <i class="fas fa-chart-line"></i> Deck Activity (Last 30 Days)
            </h2>

            <div class="chart-container">
                <canvas id="deckTimelineChart"></canvas>
            </div>
        </div>

        <form method="GET" action="{{ request()->url() }}" id="filter-form">
            <div class="filters-container">
                <div class="search-box">
                    <i class="fas fa-search"></i>
                    <input type="text" placeholder="Search cards..." id="card-search" name="search"
                        value="{{ request('search') }}">
                </div>

                <div class="filter-group">
                    <div class="filter-wrapper">
                        <select class="filter-select" id="status-filter" name="status">
                            <option value="all" {{ request('status') == 'all' ? 'selected' : '' }}>All Statuses</option>
                            <option value="learning" {{ request('status') == 'learning' ? 'selected' : '' }}>Learning</option>
                            <option value="review" {{ request('status') == 'review' ? 'selected' : '' }}>Review</option>
                            <option value="mastered" {{ request('status') == 'mastered' ? 'selected' : '' }}>Mastered</option>
                        </select>
                    </div>

                    <div class="filter-wrapper">
                        <select class="filter-select" id="sort-filter" name="sort">
                            <option value="newest" {{ request('sort') == 'newest' || !request('sort') ? 'selected' : '' }}>
                                Newest First</option>
                            <option value="oldest" {{ request('sort') == 'oldest' ? 'selected' : '' }}>Oldest First</option>
                            <option value="due" {{ request('sort') == 'due' ? 'selected' : '' }}>Due for Review</option>
                        </select>
                    </div>
                </div>
            </div>
        </form>

        <div class="cards-table-container">
            <table class="cards-table">
                <thead>
                    <tr>
                        <th width="20%">Word</th>
                        <th width="20%">Translation</th>
                        <th width="30%">Example</th>
                        <th width="15%">Status</th>
                        <th width="15%">Last Review</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($cards as $card)
                        <tr>
                            <td class="word-cell">{{ $card->flang_word }}</td>
                            <td class="translation-cell">{{ $card->mlang_word }}</td>
                            <td class="example-cell">{{ $card->example ?? 'N/A' }}</td>
                            <td>
                                @if($card->mastered_at)
                                    <span class="status-badge status-mastered">Mastered</span>
                                @elseif($card->repetitions > 0)
                                    <span class="status-badge status-review">Review</span>
                                @else
                                    <span class="status-badge status-learning">Learning</span>
                                @endif
                            </td>
                            <td class="date-cell">{{ $card->next_review_date->diffForHumans() }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="no-results">
                                <i class="fas fa-inbox"></i>
                                <p>No cards found for this language</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pagination">
            @if($cards->currentPage() > 1)
                <a href="{{ $cards->previousPageUrl() }}" class="page-item">
                    <i class="fas fa-chevron-left"></i>
                </a>
            @endif

            @for($i = 1; $i <= $cards->lastPage(); $i++)
                <a href="{{ $cards->url($i) }}" class="page-item {{ $cards->currentPage() == $i ? 'active' : '' }}">
                    {{ $i }}
                </a>
            @endfor

            @if($cards->hasMorePages())
                <a href="{{ $cards->nextPageUrl() }}" class="page-item">
                    <i class="fas fa-chevron-right"></i>
                </a>
            @endif
        </div>
    </div>
@endsection

@section('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2.0.0"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const searchInput = document.getElementById('card-search');
            const statusFilter = document.getElementById('status-filter');
            const sortFilter = document.getElementById('sort-filter');
            const filterForm = document.getElementById('filter-form');

            let searchTimeout;

            function submitForm() {
                clearTimeout(searchTimeout);
                searchTimeout = setTimeout(function () {
                    filterForm.submit();
                }, 500);
            }

            searchInput.addEventListener('input', submitForm);
            statusFilter.addEventListener('change', submitForm);
            sortFilter.addEventListener('change', submitForm);
        });
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const timelineData = @json($timelineData);

            // Check if we have data
            if (!timelineData || timelineData.length === 0) {
                console.error('No timeline data available');
                return;
            }

            // Prepare chart data
            const dates = timelineData.map(item => {
                const date = new Date(item.date);
                return date.toLocaleDateString('en-US', {
                    month: 'short',
                    day: 'numeric'
                });
            });

            const cardsAdded = timelineData.map(item => item.cards_added);
            const cardsReviewed = timelineData.map(item => item.cards_reviewed);

            // Get canvas context
            const ctx = document.getElementById('deckTimelineChart');
            if (!ctx) {
                console.error('Canvas element not found');
                return;
            }

            // Destroy existing chart if it exists
            if (window.deckTimelineChart instanceof Chart) {
                window.deckTimelineChart.destroy();
            }

            // Create new chart with simplified options
            window.deckTimelineChart = new Chart(ctx, {
                type: 'line',
                data: {
                    labels: dates,
                    datasets: [
                        {
                            label: 'Cards Added',
                            data: cardsAdded,
                            borderColor: '#6a4cff',
                            backgroundColor: 'rgba(106, 76, 255, 0.1)',
                            borderWidth: 3,
                            tension: 0.4,
                            fill: true,
                            pointBackgroundColor: '#6a4cff',
                            pointBorderColor: '#ffffff',
                            pointBorderWidth: 2,
                            pointRadius: 5,
                            pointHoverRadius: 8
                        },
                        {
                            label: 'Cards Reviewed',
                            data: cardsReviewed,
                            borderColor: '#ff6384',
                            backgroundColor: 'rgba(255, 99, 132, 0.1)',
                            borderWidth: 3,
                            tension: 0.4,
                            fill: true,
                            pointBackgroundColor: '#ff6384',
                            pointBorderColor: '#ffffff',
                            pointBorderWidth: 2,
                            pointRadius: 5,
                            pointHoverRadius: 8
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'top',
                            labels: {
                                usePointStyle: true,
                                padding: 20,
                                font: {
                                    size: 13,
                                    weight: 'bold'
                                }
                            }
                        },
                        tooltip: {
                            mode: 'index',
                            intersect: false
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: {
                                color: 'rgba(0, 0, 0, 0.1)'
                            },
                            ticks: {
                                font: {
                                    size: 12
                                }
                            }
                        },
                        x: {
                            grid: {
                                color: 'rgba(0, 0, 0, 0.05)'
                            },
                            ticks: {
                                maxRotation: 45,
                                minRotation: 45,
                                font: {
                                    size: 11
                                }
                            }
                        }
                    }
                }
            });

            // Add resize handler
            window.addEventListener('resize', function () {
                if (window.deckTimelineChart) {
                    window.deckTimelineChart.resize();
                }
            });
        });
    </script>
@endsection