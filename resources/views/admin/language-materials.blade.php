@extends('layouts.dashboard')

@section('content')
    <style>
        /* Container Styles */
        .materials-container {
            padding: 2rem;
            background-color: white;
            border-radius: 12px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.12);
            width: 100%;
        }

        .materials-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid #f0ebff;
            flex-wrap: wrap;
            gap: 1rem;
        }

        .materials-title {
            color: #6a4cff;
            font-weight: 700;
            font-size: 1.75rem;
            margin: 0;
        }

        /* Search and Filter Styles */
        .search-filter-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
            width: 100%;
        }

        .search-box {
            display: flex;
            gap: 0.5rem;
            grid-column: 1 / -1;
        }

        .search-input {
            flex-grow: 1;
            padding: 0.5rem 1rem;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            font-size: 0.875rem;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .search-input:focus {
            border-color: #6a4cff;
            box-shadow: 0 0 0 3px rgba(106, 76, 255, 0.1);
            outline: none;
        }

        .search-button {
            padding: 0.5rem 1rem;
            background-color: #6a4cff;
            color: white;
            border: none;
            border-radius: 8px;
            font-weight: 500;
            font-size: 0.875rem;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .search-button:hover {
            background-color: #5a3ce6;
        }

        .filter-group {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }

        .filter-label {
            color: #4a5568;
            font-weight: 600;
            font-size: 0.875rem;
        }

        .filter-select {
            width: 100%;
            padding: 0.5rem;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            font-size: 0.875rem;
        }

        /* New Dual Range Input Styles */
        .range-slider-container {
            position: relative;
            width: 100%;
        }

        .range-slider {
            width: 100%;
            height: 8px;
            -webkit-appearance: none;
            background: #e2e8f0;
            border-radius: 4px;
            outline: none;
            margin: 15px 0;
        }

        .range-slider::-webkit-slider-thumb {
            -webkit-appearance: none;
            appearance: none;
            width: 16px;
            height: 16px;
            border-radius: 50%;
            background: #6a4cff;
            cursor: pointer;
        }

        .range-slider::-moz-range-thumb {
            width: 16px;
            height: 16px;
            border-radius: 50%;
            background: #6a4cff;
            cursor: pointer;
        }

        .range-inputs {
            display: flex;
            justify-content: space-between;
            gap: 1rem;
        }

        .range-input {
            width: 48%;
            padding: 0.5rem;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            font-size: 0.875rem;
            text-align: center;
        }

        .range-value {
            font-size: 0.75rem;
            color: #718096;
            text-align: center;
        }

        /* Add Article Button */
        .add-article-btn {
            padding: 0.5rem 1rem;
            background-color: #6a4cff;
            color: white;
            border: none;
            border-radius: 8px;
            font-weight: 500;
            font-size: 0.875rem;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            display: flex;
            align-items: center;
            gap: 0.5rem;
            text-decoration: none;
        }

        .add-article-btn:hover {
            background-color: #5a3ce6;
            transform: translateY(-2px);
        }

        /* Materials Grid */
        .materials-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 1.5rem;
            width: 100%;
        }

        .material-card {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.12);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            border: 1px solid #f0ebff;
            display: flex;
            flex-direction: column;
        }

        .material-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
            border-color: #6a4cff;
        }

        .material-thumbnail {
            position: relative;
            padding-top: 56.25%;
            /* 16:9 aspect ratio */
            background-color: #f8f5ff;
        }

        .material-thumbnail img {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .material-play-icon {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            color: white;
            background-color: rgba(106, 76, 255, 0.8);
            width: 50px;
            height: 50px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
        }

        .material-body {
            padding: 1.5rem;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
        }

        .material-title {
            color: #6a4cff;
            font-weight: 600;
            font-size: 1.125rem;
            margin-bottom: 0.5rem;
            display: -webkit-box;
            -webkit-line-amp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .material-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 0.75rem;
            margin-bottom: 1rem;
        }

        .meta-item {
            display: flex;
            align-items: center;
            gap: 0.25rem;
            font-size: 0.75rem;
            color: #718096;
        }

        .material-languages {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            margin-bottom: 1rem;
        }

        .language-flag {
            width: 24px;
            height: 18px;
            border-radius: 2px;
            object-fit: cover;
            box-shadow: 0 0 1px rgba(0, 0, 0, 0.2);
        }

        .material-footer {
            margin-top: auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .material-rating {
            display: flex;
            align-items: center;
            gap: 0.25rem;
        }

        .star {
            color: #ecc94b;
            font-size: 0.875rem;
        }

        .material-level {
            padding: 0.25rem 0.5rem;
            border-radius: 4px;
            font-size: 0.75rem;
            font-weight: 500;
        }

        .level-easy {
            background-color: #f0fff4;
            color: #38a169;
        }

        .level-medium {
            background-color: #ebf8ff;
            color: #3182ce;
        }

        .level-hard {
            background-color: #fff5f5;
            color: #e53e3e;
        }

        .material-actions {
            display: flex;
            justify-content: flex-end;
            margin-bottom: 0.5rem;
        }

        .edit-button {
            background-color: #6a4cff;
            color: white;
            border: none;
            border-radius: 4px;
            padding: 0.25rem 0.5rem;
            font-size: 0.75rem;
            cursor: pointer;
            transition: all 0.2s ease;
            display: flex;
            align-items: center;
            gap: 0.25rem;
        }

        .edit-button:hover {
            background-color: #5a3ce0;
            transform: translateY(-1px);
        }

        .edit-button i {
            font-size: 0.65rem;
        }

        /* Pagination Styles - Hidden for infinite scroll */
        .pagination-container {
            display: none;
        }

        /* Loading spinner styles */
        .loading-spinner {
            display: none;
            text-align: center;
            padding: 2rem;
            color: #6a4cff;
            width: 100%;
        }

        .loading-spinner.active {
            display: block;
        }

        .spinner {
            border: 3px solid #f3f3f3;
            border-top: 3px solid #6a4cff;
            border-radius: 50%;
            width: 30px;
            height: 30px;
            animation: spin 1s linear infinite;
            margin: 0 auto;
        }

        @keyframes spin {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
        }

        .checkbox-container {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            height: 100%;
            cursor: pointer;
        }

        .custom-checkbox {
            position: relative;
            width: 20px;
            height: 20px;
            border: 2px solid #e2e8f0;
            border-radius: 6px;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .custom-checkbox::after {
            content: '';
            position: absolute;
            width: 12px;
            height: 12px;
            background-color: #6a4cff;
            border-radius: 3px;
            transform: scale(0);
            transition: transform 0.2s ease;
        }

        #myWorkFilter:checked+.custom-checkbox::after {
            transform: scale(1);
        }

        #myWorkFilter:checked+.custom-checkbox {
            border-color: #6a4cff;
            background-color: #f8f5ff;
        }

        .checkbox-label {
            font-size: 0.875rem;
            color: #4a5568;
            font-weight: 600;
            white-space: nowrap;
            user-select: none;
        }

        /* Hide the default checkbox */
        #myWorkFilter {
            position: absolute;
            opacity: 0;
            height: 0;
            width: 0;
        }

        /* Adjust grid to fit the checkbox */
        .search-filter-container {
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        }

        /* No more results message */
        .no-more-results {
            text-align: center;
            padding: 2rem;
            color: #718096;
            font-style: italic;
            width: 100%;
            display: none;
        }

        .no-more-results.show {
            display: block;
        }

        .material-card-link {
            display: block;
            text-decoration: none;
            color: inherit;
        }
    </style>

    <div class="materials-container">
        <div class="materials-header">
            <h1 class="materials-title">{{ $adminName . '\'s ' . $languageName . ' Materials' }}</h1>

        </div>

        <form id="searchForm" method="GET" action="{{ route('admin.language.materials', [$adminId, $languageId]) }}"
            class="search-filter-container">
            <input type="hidden" name="_token" id="csrfToken" value="csrf_token_placeholder">

            <div class="search-box">
                <input type="text" name="search" id="searchInput" class="search-input"
                    placeholder="Search materials by name..." value="{{ request('search') }}">
                <button type="submit" class="search-button">
                    <i class="fas fa-search"></i> Search
                </button>
            </div>

            <div class="filter-group">
                <label for="typeFilter" class="filter-label">Type</label>
                <select name="type" id="typeFilter" class="filter-select">
                    <option value="" {{ request('type') == '' ? 'selected' : '' }}>All Levels</option>
                    <option value="video" {{ request('type') == 'video' ? 'selected' : '' }}>Video</option>
                    <option value="article" {{ request('type') == 'article' ? 'selected' : '' }}>Article</option>
                    <option value="deck" {{ request('type') == 'deck' ? 'selected' : '' }}>Deck</option>
                </select>
            </div>

            <div class="filter-group">
                <label class="filter-label">Duration (minutes)</label>
                <div class="range-slider-container">
                    <div class="range-inputs">
                        <input type="number" name="min_duration" id="minDuration" class="range-input" min="1" max="120"
                            value="{{ request('min_duration', 1) }}" placeholder="Min">
                        <span>-</span>
                        <input type="number" name="max_duration" id="maxDuration" class="range-input" min="1" max="120"
                            value="{{ request('max_duration', 120) }}" placeholder="Max">
                    </div>
                    <div class="range-value" id="durationValue">
                        @if(request('min_duration') || request('max_duration') != 120)
                            {{ request('min_duration', 1) }} to {{ request('max_duration', 120) }} min
                        @else
                            Any duration
                        @endif
                    </div>
                </div>
            </div>

            <div class="filter-group">
                <label for="ratingFilter" class="filter-label">Minimum Rating</label>
                <select name="rating" id="ratingFilter" class="filter-select">
                    <option value="0" {{ request('rating') == 0 ? 'selected' : '' }}>Any Rating</option>
                    <option value="3" {{ request('rating') == 3 ? 'selected' : '' }}>3+ Stars</option>
                    <option value="4" {{ request('rating') == 4 ? 'selected' : '' }}>4+ Stars</option>
                    <option value="5" {{ request('rating') == 5 ? 'selected' : '' }}>5 Stars</option>
                </select>
            </div>

            <div class="filter-group">
                <label for="levelFilter" class="filter-label">Difficulty Level</label>
                <select name="level" id="levelFilter" class="filter-select">
                    <option value="" {{ request('level') == '' ? 'selected' : '' }}>All Levels</option>
                    <option value="easy" {{ request('level') == 'easy' ? 'selected' : '' }}>Easy</option>
                    <option value="medium" {{ request('level') == 'medium' ? 'selected' : '' }}>Medium</option>
                    <option value="hard" {{ request('level') == 'hard' ? 'selected' : '' }}>Hard</option>
                </select>
            </div>
        </form>

        <div class="materials-grid" id="materialsGrid">
            @foreach($materials as $material)
                @if ($material->type == 'article')
                    <a href="{{ route('article.show', $material->id) }}" class="material-card-link">
                        <div class="material-card">
                            <div class="material-thumbnail">
                                <img src="{{ $material->photo ? 'storage/' . $material->photo : asset('images/article-placeholder.jpg') }}"
                                    alt="{{ $material->name }}">
                                <div class="material-play-icon">
                                    <i class="fas fa-file-alt"></i>
                                </div>
                            </div>
                            <div class="material-body">
                                @if (Auth::user()->role === 'super-admin' || Auth::user()->id == $material->user_id)
                                    <form action="{{route('article.edit', $material->id)}}" method="get">
                                        <div class="material-actions">
                                            <button type="submit" class="edit-button">
                                                <i class="fas fa-edit"></i> Edit
                                            </button>
                                        </div>
                                    </form>
                                @endif
                                <h3 class="material-title">{{ $material->name }}</h3>

                                <div class="material-languages">
                                    <img src="{{ $material->foreignLanguage->image }}" alt="{{ $material->foreignLanguage->name }}"
                                        class="language-flag">
                                </div>

                                <div class="material-meta">
                                    <span class="meta-item">
                                        <i class="far fa-clock"></i> {{ formatDuration($material->duration) }}
                                    </span>
                                </div>

                                <div class="material-footer">
                                    @if($material->rate)
                                        <div class="material-rating">
                                            @for($i = 1; $i <= 5; $i++)
                                                @php
                                                    if ($material->rate >= $i) {
                                                        $iconClass = 'fas fa-star'; // full star
                                                    } elseif ($material->rate >= ($i - 0.5)) {
                                                        $iconClass = 'fas fa-star-half-alt'; // half star
                                                    } else {
                                                        $iconClass = 'far fa-star'; // empty star
                                                    }
                                                @endphp
                                                <i class="{{ $iconClass }} star"></i>
                                            @endfor
                                        </div>
                                    @endif

                                    <span class="material-level level-{{ $material->level }}">
                                        {{ ucfirst($material->level) }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </a>
                @elseif ($material->type == 'video')
                    <a href="{{ 'https://www.youtube.com/watch?v=' . $material->video_id }}" class="material-card-link"
                        target="_blank">
                        <div class="material-card">
                            <div class="material-thumbnail">
                                <img src="{{ $material->photo ? $material->photo : asset('images/video-placeholder.jpg') }}"
                                    alt="{{ $material->name }}">
                                <div class="material-play-icon">
                                    <i class="fas fa-play"></i>
                                </div>
                            </div>
                            <div class="material-body">
                                @if (Auth::user()->role === 'super-admin' || Auth::user()->id == $material->user_id)
                                    <form action="{{route('video.edit', $material->id)}}" method="get">
                                        <div class="material-actions">
                                            <button type="submit" class="edit-button">
                                                <i class="fas fa-edit"></i> Edit
                                            </button>
                                        </div>
                                    </form>
                                @endif

                                <h3 class="material-title">{{ $material->name }}</h3>

                                <div class="material-languages">
                                    <img src="{{$material->foreignLanguage->image }}" alt="{{ $material->foreignLanguage->name }}"
                                        class="language-flag">
                                </div>

                                <div class="material-meta">
                                    <span class="meta-item">
                                        <i class="far fa-clock"></i> {{ formatDuration($material->duration) }}
                                    </span>
                                </div>

                                <div class="material-footer">
                                    @if($material->rate)
                                        <div class="material-rating">
                                            @for($i = 1; $i <= 5; $i++)
                                                @php
                                                    if ($material->rate >= $i) {
                                                        $iconClass = 'fas fa-star';
                                                    } elseif ($material->rate >= ($i - 0.5)) {
                                                        $iconClass = 'fas fa-star-half-alt';
                                                    } else {
                                                        $iconClass = 'far fa-star';
                                                    }
                                                @endphp
                                                <i class="{{ $iconClass }} star"></i>
                                            @endfor
                                        </div>
                                    @endif

                                    <span class="material-level level-{{ $material->level }}">
                                        {{ ucfirst($material->level) }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </a>
                @else
                    <a href="{{ route('deck.show', $material) }}" class="material-card-link">
                        <div class="material-card">
                            <div class="material-thumbnail">
                                <img src="{{ $material->photo ? 'storage/' . $material->photo : asset('images/deck-placeholder.jpg') }}"
                                    alt="{{ $material->name }}">
                                <div class="material-play-icon">
                                    <i class="fas fa-layer-group"></i>
                                </div>
                            </div>
                            <div class="material-body">
                                @if (Auth::user()->role === 'super-admin' || Auth::user()->id == $material->user_id)
                                    <form action="{{route('deck.edit', $material->id)}}" method="get">
                                        <div class="material-actions">
                                            <button type="submit" class="edit-button">
                                                <i class="fas fa-edit"></i> Edit
                                            </button>
                                        </div>
                                    </form>
                                @endif
                                <h3 class="material-title">{{ $material->name }}</h3>

                                <div class="material-languages">
                                    <img src="{{ $material->motherlanguage->image }}" alt="{{ $material->motherlanguage->name }}"
                                        class="language-flag">
                                    ➡️
                                    <img src="{{ $material->foreignLanguage->image}}" alt="{{ $material->foreignLanguage->name }}"
                                        class="language-flag">
                                </div>

                                <div class="material-meta">
                                    <span class="meta-item">
                                        <i class="far fa-clock"></i> {{ count($material->material_cards) }} cards
                                    </span>
                                </div>

                                <div class="material-footer">
                                    @if($material->rate)
                                        <div class="material-rating">
                                            @for($i = 1; $i <= 5; $i++)
                                                @php
                                                    if ($material->rate >= $i) {
                                                        $iconClass = 'fas fa-star'; // full star
                                                    } elseif ($material->rate >= ($i - 0.5)) {
                                                        $iconClass = 'fas fa-star-half-alt'; // half star
                                                    } else {
                                                        $iconClass = 'far fa-star'; // empty star
                                                    }
                                                @endphp
                                                <i class="{{ $iconClass }} star"></i>
                                            @endfor
                                        </div>
                                    @endif

                                    <span class="material-level level-{{ $material->level }}">
                                        {{ ucfirst($material->level) }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </a>
                @endif
            @endforeach
        </div>

        <!-- Loading spinner for infinite scroll -->
        <div id="loadingSpinner" class="loading-spinner">
            <div class="spinner"></div>
            <p>Loading more materials...</p>
        </div>

        <!-- No more results message -->
        <div id="noMoreResults" class="no-more-results">
            <p>No more materials to load</p>
        </div>

        <!-- Hidden pagination for initial data -->
        @if($materials->hasPages())
            <div class="pagination-container" id="paginationContainer">
                <div class="pagination">
                    {{-- Previous Page Link --}}
                    @if($materials->onFirstPage())
                        <span class="page-item disabled">&laquo;</span>
                    @else
                        <a href="{{ $materials->previousPageUrl() }}" class="page-item">&laquo;</a>
                    @endif

                    {{-- Pagination Elements --}}
                    @foreach($materials->getUrlRange(1, $materials->lastPage()) as $page => $url)
                        @if($page == $materials->currentPage())
                            <span class="page-item active">{{ $page }}</span>
                        @else
                            <a href="{{ $url }}" class="page-item">{{ $page }}</a>
                        @endif
                    @endforeach

                    {{-- Next Page Link --}}
                    @if($materials->hasMorePages())
                        <a href="{{ $materials->nextPageUrl() }}" class="page-item">&raquo;</a>
                    @else
                        <span class="page-item disabled">&raquo;</span>
                    @endif
                </div>
            </div>
        @endif
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Update duration value display
            const minDurationInput = document.getElementById('minDuration');
            const maxDurationInput = document.getElementById('maxDuration');
            const durationValue = document.getElementById('durationValue');
            document.getElementById('csrfToken').value = '{{ csrf_token() }}';

            function updateDurationDisplay() {
                const min = minDurationInput.value;
                const max = maxDurationInput.value;

                if (min == 1 && max == 120) {
                    durationValue.textContent = 'Any duration';
                } else {
                    durationValue.textContent = `${min} to ${max} min`;
                }
            }

            minDurationInput.addEventListener('change', function () {
                if (parseInt(this.value) > parseInt(maxDurationInput.value)) {
                    this.value = maxDurationInput.value;
                }
                updateDurationDisplay();
            });

            maxDurationInput.addEventListener('change', function () {
                if (parseInt(this.value) < parseInt(minDurationInput.value)) {
                    this.value = minDurationInput.value;
                }
                updateDurationDisplay();
            });

            // Submit form when filters change
            const filters = document.querySelectorAll('#languageFilter, #ratingFilter, #levelFilter, #myWorkFilter, #typeFilter');
            filters.forEach(filter => {
                filter.addEventListener('change', function () {
                    document.getElementById('searchForm').submit();
                });
            });

            // Infinite scroll implementation
            let currentPage = {{ $materials->currentPage() }};
            let lastPage = {{ $materials->lastPage() }};
            let isLoading = false;
            const loadingSpinner = document.getElementById('loadingSpinner');
            const materialsGrid = document.getElementById('materialsGrid');
            const noMoreResults = document.getElementById('noMoreResults');

            // Check if there are more pages to load
            if (currentPage >= lastPage) {
                noMoreResults.classList.add('show');
                return; // No need for infinite scroll if there's only one page
            }

            // Function to load more articles
            function loadMoreArticles() {
                if (isLoading || currentPage >= lastPage) return;

                isLoading = true;
                loadingSpinner.classList.add('active');

                currentPage++;

                // Get current filter values
                const formData = new FormData(document.getElementById('searchForm'));
                formData.append('page', currentPage);

                // Convert FormData to URL-encoded string
                const searchParams = new URLSearchParams(formData);
                const adminId = {{ $adminId }};
                const languageId = {{$languageId}};

                fetch(`/admins/${adminId}/languages/${languageId}/materials?${searchParams.toString()}`, {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': document.getElementById('csrfToken').value
                    }
                })
                    .then(response => response.json())
                    .then(data => {
                        if (data.html) {
                            // Create a temporary container to parse the HTML
                            const tempDiv = document.createElement('div');
                            tempDiv.innerHTML = data.html;

                            // Extract and append the material cards
                            const newMaterials = tempDiv.querySelectorAll('.material-card-link');
                            newMaterials.forEach(card => {
                                materialsGrid.appendChild(card);
                            });

                            // Update last page
                            lastPage = data.last_page;

                            // Show no more results message if we've reached the end
                            if (currentPage >= lastPage) {
                                noMoreResults.classList.add('show');
                            }
                        }

                        isLoading = false;
                        loadingSpinner.classList.remove('active');
                    })
                    .catch(error => {
                        console.error('Error loading more materials:', error);
                        isLoading = false;
                        loadingSpinner.classList.remove('active');
                        currentPage--; // Revert page on error
                    });
            }

            // Set up scroll event listener with throttling
            let scrollTimeout;
            window.addEventListener('scroll', function () {
                clearTimeout(scrollTimeout);
                scrollTimeout = setTimeout(function () {
                    const scrollPosition = window.innerHeight + window.scrollY;
                    const pageHeight = document.documentElement.offsetHeight;
                    const threshold = 200; // pixels from bottom to trigger load

                    if (scrollPosition >= pageHeight - threshold && !isLoading && currentPage < lastPage) {
                        loadMoreArticles();
                    }
                }, 100);
            });

            // Also trigger on page load if content doesn't fill the screen
            setTimeout(() => {
                if (window.innerHeight >= document.documentElement.offsetHeight - 100 &&
                    !isLoading && currentPage < lastPage) {
                    loadMoreArticles();
                }
            }, 500);
        });
    </script>
@endsection