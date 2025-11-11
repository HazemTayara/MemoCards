@extends('layouts.dashboard')

@section('content')
    <style>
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

        /* Search and Filter Styles */
        .search-filter-container {
            display: flex;
            flex-wrap: wrap;
            gap: 1rem;
            margin-bottom: 2rem;
            align-items: flex-end;
        }

        .search-box {
            flex: 1;
            min-width: 300px;
            position: relative;
        }

        .search-input {
            width: 100%;
            padding: 0.75rem 1rem 0.75rem 2.5rem;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            font-size: 0.875rem;
            transition: all 0.3s ease;
            background-color: #f8f9fa;
        }

        .search-input:focus {
            outline: none;
            border-color: #6a4cff;
            box-shadow: 0 0 0 2px rgba(106, 76, 255, 0.2);
            background-color: white;
        }

        .search-icon {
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

        .filter-select {
            min-width: 200px;
            padding: 0.75rem 1rem;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            font-size: 0.875rem;
            background-color: #f8f9fa;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .filter-select:focus {
            outline: none;
            border-color: #6a4cff;
            box-shadow: 0 0 0 2px rgba(106, 76, 255, 0.2);
            background-color: white;
        }

        /* Multi-select specific styles */
        .multiselect {
            position: relative;
            min-width: 200px;
        }

        .select-box {
            position: relative;
        }

        .select-box select {
            width: 100%;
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

        .select-box:after {
            content: "▼";
            font-size: 0.75rem;
            top: 50%;
            right: 1rem;
            position: absolute;
            transform: translateY(-50%);
            pointer-events: none;
            color: #4a5568;
        }

        .over-select {
            position: absolute;
            left: 0;
            right: 0;
            top: 0;
            bottom: 0;
            cursor: pointer;
        }

        #learning-language-checkboxes {
            display: none;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            background-color: white;
            position: absolute;
            width: 100%;
            max-height: 300px;
            overflow-y: auto;
            z-index: 1000;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            margin-top: 0.25rem;
        }

        #learning-language-checkboxes label {
            display: block;
            padding: 0.75rem 1rem;
            cursor: pointer;
            transition: all 0.2s;
        }

        #learning-language-checkboxes label:hover {
            background-color: #f8f5ff;
        }

        #learning-language-checkboxes input {
            margin-right: 0.75rem;
        }

        .selected-languages {
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem;
            margin-top: 0.5rem;
        }

        .language-tag {
            background-color: #f0ebff;
            color: #6a4cff;
            padding: 0.25rem 0.5rem;
            border-radius: 4px;
            font-size: 0.75rem;
            display: flex;
            align-items: center;
            gap: 0.25rem;
        }

        .remove-tag {
            cursor: pointer;
            font-size: 0.875rem;
            line-height: 1;
        }

        .filter-label {
            display: block;
            margin-bottom: 0.5rem;
            font-size: 0.875rem;
            color: #4a5568;
            font-weight: 500;
        }

        .filter-wrapper {
            display: flex;
            flex-direction: column;
        }

        .clear-filters {
            padding: 0.75rem 1rem;
            background-color: transparent;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            color: #4a5568;
            font-size: 0.875rem;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .clear-filters:hover {
            background-color: #f8f5ff;
            border-color: #6a4cff;
            color: #6a4cff;
        }

        /* Table Styles */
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

        /* Button Styles */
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

        .delete-btn {
            background-color: #ff4c4c;
            border: none;
            color: white;
        }

        .delete-btn:hover {
            background-color: #e63c3c;
            transform: translateY(-2px);
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .add-btn {
            background-color: #6a4cff;
            border: none;
            color: white;
            padding: 0.75rem 1.5rem;
            border-radius: 8px;
            font-weight: 500;
        }

        .add-btn:hover {
            background-color: #5a3ce6;
            transform: translateY(-2px);
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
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

        /* Pagination Styles */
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

        .view-only-text {
            color: #a0aec0;
            font-style: italic;
        }

        /* Responsive adjustments */
        @media (max-width: 768px) {
            .search-filter-container {
                flex-direction: column;
            }

            .search-box {
                min-width: 100%;
            }

            .filter-group {
                width: 100%;
            }

            .filter-wrapper {
                min-width: 100%;
            }

            .multiselect {
                min-width: 100%;
                width: 100%;
            }
        }
    </style>

    <div class="user-management-container">
        <div class="user-header">
            <h1 class="user-title">User Management</h1>
        </div>

        <!-- Search and Filter Section -->
        <div class="search-filter-container">
            <div class="search-box">
                <label for="user-search" class="filter-label">Search Users</label>
                <div style="position: relative;">
                    <i class="fas fa-search search-icon"></i>
                    <input type="text" id="user-search" class="search-input" placeholder="Search by name or email...">
                </div>
            </div>

            <div class="filter-group">
                <div class="filter-wrapper">
                    <label for="mother-language" class="filter-label">Mother Language</label>
                    <select id="mother-language" class="filter-select">
                        <option value="">All Languages</option>
                        @foreach($languages as $language)
                            <option value="{{ $language->id }}">{{ $language->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="filter-wrapper">
                    <label class="filter-label">Learning Languages</label>
                    <div class="multiselect">
                        <div class="select-box">
                            <select id="learning-language-select">
                                <option>Select languages</option>
                            </select>
                            <div class="over-select"></div>
                        </div>
                        <div id="learning-language-checkboxes">
                            @foreach($languages as $language)
                                <label for="learning-language-{{ $language->id }}">
                                    <input type="checkbox" id="learning-language-{{ $language->id }}"
                                        value="{{ $language->id }}" data-name="{{ $language->name }}" />
                                    {{ $language->name }}
                                </label>
                            @endforeach
                        </div>
                        <div class="selected-languages" id="selected-languages-container">
                            <!-- Selected languages will appear here -->
                        </div>
                    </div>
                </div>

                <button class="clear-filters">
                    <i class="fas fa-times"></i> Clear
                </button>
            </div>
        </div>

        <table class="user-table">
            <thead>
                <tr>
                    <th style="border-top-left-radius: 8px">Name</th>
                    <th>Email</th>
                    <th>Mother Language</th>
                    <th>Learning Languages</th>
                    <th style="border-top-right-radius: 8px">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($users as $user)
                    <tr data-mother-language="{{ $user->primaryLanguage ? $user->primaryLanguage->id : '' }}"
                        data-learning-languages="{{ $user->decks->pluck('language.id')->implode(',') }}"
                        data-name="{{ strtolower($user->name) }}" data-email="{{ strtolower($user->email) }}">
                        <td>{{ $user->name }}</td>
                        <td>{{ $user->email }}</td>
                        <td>
                            @if($user->primaryLanguage)
                                <div class="flag-container">
                                    <img src={{ $user->primaryLanguage->image }}
                                        alt="{{ $user->primaryLanguage->name }}" class="language-flag">
                                    <span class="flag-tooltip">
                                        {{ $user->primaryLanguage->name }}
                                    </span>
                                </div>
                            @else
                                <span class="view-only-text">Not set</span>
                            @endif
                        </td>
                        <td>
                            @foreach($user->decks as $deck)
                                <div class="flag-container">
                                    <img src={{ $deck->language->image }} alt="{{ $deck->language->name }}"
                                        class="language-flag">
                                    <span class="flag-tooltip">
                                        {{ $deck->language->name }}
                                    </span>
                                </div>
                            @endforeach
                        </td>
                        <td>
                            @if(Auth::user()->role === 'super-admin' || Auth::user()->role === 'admin')
                                <a href="{{ route('user.details', $user->id) }}" class="action-btn edit-btn">
                                    <i class="fas fa-eye"></i> Show
                                </a>
                                {{-- <a href="#" class="action-btn delete-btn">
                                    <i class="fas fa-trash"></i> Delete
                                </a> --}}
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="pagination">
            @if($users->currentPage() > 1)
                <a href="{{ $users->previousPageUrl() }}" class="page-item">
                    <i class="fas fa-chevron-left"></i>
                </a>
            @endif

            @for($i = 1; $i <= $users->lastPage(); $i++)
                <a href="{{ $users->url($i) }}" class="page-item {{ $users->currentPage() == $i ? 'active' : '' }}">
                    {{ $i }}
                </a>
            @endfor

            @if($users->hasMorePages())
                <a href="{{ $users->nextPageUrl() }}" class="page-item">
                    <i class="fas fa-chevron-right"></i>
                </a>
            @endif
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Initialize with dropdown closed
            const learningLanguageCheckboxes = document.getElementById('learning-language-checkboxes');
            learningLanguageCheckboxes.style.display = 'none';

            // Multi-select functionality
            const selectBox = document.querySelector('.select-box');
            const overSelect = document.querySelector('.over-select');
            const selectedLanguagesContainer = document.getElementById('selected-languages-container');
            let selectedLanguages = [];

            // Toggle checkboxes visibility
            function showCheckboxes(e) {
                e.stopPropagation();
                learningLanguageCheckboxes.style.display = learningLanguageCheckboxes.style.display === 'block' ? 'none' : 'block';
            }

            // Close the dropdown when clicking outside
            document.addEventListener('click', function () {
                learningLanguageCheckboxes.style.display = 'none';
            });

            // Prevent dropdown from closing when clicking inside it
            learningLanguageCheckboxes.addEventListener('click', function (e) {
                e.stopPropagation();
            });

            // Add click handler to the select box
            selectBox.addEventListener('click', showCheckboxes);

            // Handle checkbox changes
            learningLanguageCheckboxes.addEventListener('change', function (e) {
                if (e.target.type === 'checkbox') {
                    const languageId = e.target.value;
                    const languageName = e.target.dataset.name;

                    if (e.target.checked) {
                        if (!selectedLanguages.includes(languageId)) {
                            selectedLanguages.push(languageId);
                            addLanguageTag(languageId, languageName);
                        }
                    } else {
                        selectedLanguages = selectedLanguages.filter(id => id !== languageId);
                        removeLanguageTag(languageId);
                    }

                    filterUsers();
                }
            });

            // Add a language tag to the display
            function addLanguageTag(languageId, languageName) {
                const tag = document.createElement('div');
                tag.className = 'language-tag';
                tag.id = `language-tag-${languageId}`;
                tag.innerHTML = `
                        ${languageName}
                        <span class="remove-tag" data-id="${languageId}">&times;</span>
                    `;
                selectedLanguagesContainer.appendChild(tag);

                // Add click handler for remove button
                tag.querySelector('.remove-tag').addEventListener('click', function (e) {
                    e.stopPropagation();
                    const idToRemove = this.dataset.id;
                    selectedLanguages = selectedLanguages.filter(id => id !== idToRemove);
                    document.getElementById(`learning-language-${idToRemove}`).checked = false;
                    removeLanguageTag(idToRemove);
                    filterUsers();
                });
            }

            // Remove a language tag from the display
            function removeLanguageTag(languageId) {
                const tag = document.getElementById(`language-tag-${languageId}`);
                if (tag) {
                    tag.remove();
                }
            }

            // Clear all selected languages
            function clearSelectedLanguages() {
                selectedLanguages = [];
                selectedLanguagesContainer.innerHTML = '';
                document.querySelectorAll('#learning-language-checkboxes input[type="checkbox"]').forEach(checkbox => {
                    checkbox.checked = false;
                });
            }

            // Search functionality
            const searchInput = document.getElementById('user-search');
            const motherLanguageSelect = document.getElementById('mother-language');
            const clearFiltersBtn = document.querySelector('.clear-filters');
            const userTable = document.querySelector('.user-table tbody');
            const rows = userTable.querySelectorAll('tr');

            // Function to filter rows based on search and filters
            function filterUsers() {
                const searchTerm = searchInput.value.toLowerCase().trim();
                const motherLanguage = motherLanguageSelect.value;

                rows.forEach(row => {
                    const name = row.dataset.name || '';
                    const email = row.dataset.email || '';
                    const motherLang = row.dataset.motherLanguage || '';
                    const learningLangs = row.dataset.learningLanguages ? row.dataset.learningLanguages.split(',') : [];

                    // Check search term
                    const matchesSearch = searchTerm === '' ||
                        name.includes(searchTerm) ||
                        email.includes(searchTerm);

                    // Check mother language
                    const matchesMother = motherLanguage === '' ||
                        motherLang === motherLanguage;

                    // Check learning languages - show if user is learning ANY selected language
                    let matchesLearning = selectedLanguages.length === 0;
                    if (selectedLanguages.length > 0 && learningLangs.length > 0) {
                        matchesLearning = selectedLanguages.some(selectedLang =>
                            learningLangs.includes(selectedLang)
                        );
                    }

                    // Show/hide row based on all conditions
                    row.style.display = (matchesSearch && matchesMother && matchesLearning) ? '' : 'none';
                });
            }

            // Event listeners
            searchInput.addEventListener('input', filterUsers);
            motherLanguageSelect.addEventListener('change', filterUsers);

            // Clear filters
            clearFiltersBtn.addEventListener('click', function () {
                searchInput.value = '';
                motherLanguageSelect.value = '';
                clearSelectedLanguages();
                filterUsers();
            });
        });
    </script>
@endsection