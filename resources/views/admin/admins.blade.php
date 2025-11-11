@extends('layouts.dashboard')

@section('content')
    <style>
        /* Container Styles */
        .admin-management-container {
            padding: 2rem;
            background-color: white;
            border-radius: 12px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.12);
            width: 100%;
            margin: 0;
        }

        .admin-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid #f0ebff;
        }

        .admin-title {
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

        #spoken-language-checkboxes {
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

        #spoken-language-checkboxes label {
            display: block;
            padding: 0.75rem 1rem;
            cursor: pointer;
            transition: all 0.2s;
        }

        #spoken-language-checkboxes label:hover {
            background-color: #f8f5ff;
        }

        #spoken-language-checkboxes input {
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
        .admin-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 1.5rem;
        }

        .admin-table th,
        .admin-table td {
            padding: 1rem;
            text-align: left;
            border-bottom: 1px solid #f0ebff;
        }

        .admin-table th {
            background-color: #f8f5ff;
            color: #6a4cff;
            font-weight: 600;
        }

        .admin-table tr:hover {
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

        .add-btn:hover {
            background-color: #5a3ce6;
            transform: translateY(-2px);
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

        .confirmation-modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            z-index: 1000;
            backdrop-filter: blur(4px);
        }

        .modal-content {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background-color: white;
            padding: 2rem;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
            max-width: 400px;
            width: 90%;
            text-align: center;
        }

        .modal-icon {
            font-size: 3rem;
            color: #ff4c4c;
            margin-bottom: 1rem;
        }

        .modal-title {
            font-size: 1.25rem;
            font-weight: 600;
            color: #2d3748;
            margin-bottom: 0.5rem;
        }

        .modal-message {
            color: #718096;
            margin-bottom: 2rem;
            line-height: 1.5;
        }

        .modal-actions {
            display: flex;
            gap: 1rem;
            justify-content: center;
        }

        .modal-btn {
            padding: 0.75rem 1.5rem;
            border: none;
            border-radius: 8px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s ease;
            min-width: 100px;
        }

        .cancel-btn {
            background-color: #e2e8f0;
            color: #4a5568;
        }

        .cancel-btn:hover {
            background-color: #cbd5e0;
        }

        .confirm-delete-btn {
            background-color: #ff4c4c;
            color: white;
        }

        .confirm-delete-btn:hover {
            background-color: #e63c3c;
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

    <div class="admin-management-container">
        <div class="admin-header">
            <h1 class="admin-title">Admin Management</h1>
            @if(Auth::user()->role === 'super-admin')
                <a href="{{ route('admin.create') }}" class="add-btn">
                    <i class="fas fa-plus"></i> Add New Admin
                </a>
            @endif
        </div>

        <!-- Search and Filter Section -->
        <div class="search-filter-container">
            <div class="search-box">
                <label for="admin-search" class="filter-label">Search Admins</label>
                <div style="position: relative;">
                    <i class="fas fa-search search-icon"></i>
                    <input type="text" id="admin-search" class="search-input" placeholder="Search by name or email...">
                </div>
            </div>

            <div class="filter-group">
                <div class="filter-wrapper">
                    <label for="primary-language" class="filter-label">Primary Language</label>
                    <select id="primary-language" class="filter-select">
                        <option value="">All Languages</option>
                        @foreach($languages as $language)
                            <option value="{{ $language->id }}">{{ $language->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="filter-wrapper">
                    <label class="filter-label">Spoken Languages</label>
                    <div class="multiselect">
                        <div class="select-box">
                            <select id="spoken-language-select">
                                <option>Select languages</option>
                            </select>
                            <div class="over-select"></div>
                        </div>
                        <div id="spoken-language-checkboxes">
                            @foreach($languages as $language)
                                <label for="spoken-language-{{ $language->id }}">
                                    <input type="checkbox" id="spoken-language-{{ $language->id }}" value="{{ $language->id }}"
                                        data-name="{{ $language->name }}" />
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

        <table class="admin-table">
            <thead>
                <tr>
                    <th style="border-top-left-radius: 8px">Name</th>
                    <th>Email</th>
                    <th>Primary Language</th>
                    <th>Spoken Languages</th>
                    <th style="border-top-right-radius: 8px">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($admins as $admin)
                    <tr data-primary-language="{{ $admin->primaryLanguage ? $admin->primaryLanguage->id : '' }}"
                        data-spoken-languages="{{ $admin->spokenLanguages->pluck('id')->implode(',') }}"
                        data-name="{{ strtolower($admin->name) }}" data-email="{{ strtolower($admin->email) }}">
                        <td>{{ $admin->name }}</td>
                        <td>{{ $admin->email }}</td>
                        <td>
                            @if($admin->primaryLanguage)
                                <div class="flag-container">
                                    <img src={{$admin->primaryLanguage->image}} alt="{{ $admin->primaryLanguage->name }}"
                                        class="language-flag">
                                    <span class="flag-tooltip">
                                        {{ $admin->primaryLanguage->name }}
                                    </span>
                                </div>
                            @else
                                <span class="view-only-text">Not set</span>
                            @endif
                        </td>
                        <td>
                            @if($admin->spokenLanguages->count() > 0)
                                @php
                                    $languages = $admin->spokenLanguages->sortBy('id');
                                @endphp
                                @foreach($languages as $language)
                                    <div class="flag-container">
                                        <img src={{ $language->image }} alt="{{ $language->name }}" class="language-flag">
                                        <span class="flag-tooltip">
                                            {{ $language->name }}
                                        </span>
                                    </div>
                                @endforeach
                            @else
                                <span class="view-only-text">None</span>
                            @endif
                        </td>
                        <td>
                            @if(Auth::user()->role === 'super-admin')
                                <a href="{{ route('admin.details', $admin->id) }}" class="action-btn edit-btn">
                                    <i class="fas fa-eye"></i> Show
                                </a>
                                <button class="action-btn delete-btn delete-admin-btn" data-admin-id="{{ $admin->id }}"
                                    data-admin-name="{{ $admin->name }}">
                                    <i class="fas fa-trash"></i> Delete
                                </button>
                            @else
                                <span class="view-only-text">View only</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="pagination">
            @if($admins->currentPage() > 1)
                <a href="{{ $admins->previousPageUrl() }}" class="page-item">
                    <i class="fas fa-chevron-left"></i>
                </a>
            @endif

            @for($i = 1; $i <= $admins->lastPage(); $i++)
                <a href="{{ $admins->url($i) }}" class="page-item {{ $admins->currentPage() == $i ? 'active' : '' }}">
                    {{ $i }}
                </a>
            @endfor

            @if($admins->hasMorePages())
                <a href="{{ $admins->nextPageUrl() }}" class="page-item">
                    <i class="fas fa-chevron-right"></i>
                </a>
            @endif
        </div>
    </div>

    <!-- Confirmation Modal -->
    <div class="confirmation-modal" id="deleteConfirmationModal">
        <div class="modal-content">
            <div class="modal-icon">
                <i class="fas fa-exclamation-triangle"></i>
            </div>
            <h3 class="modal-title">Confirm Deletion</h3>
            <p class="modal-message" id="modalMessage">
                Are you sure you want to delete this admin? This action cannot be undone.
            </p>
            <div class="modal-actions">
                <button class="modal-btn cancel-btn" id="cancelDelete">
                    Cancel
                </button>
                <form id="deleteForm" method="POST" style="display: inline;">
                    @csrf
                    @method('POST')
                    <button type="submit" class="modal-btn confirm-delete-btn">
                        Delete
                    </button>
                </form>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Initialize with dropdown closed
            const spokenLanguageCheckboxes = document.getElementById('spoken-language-checkboxes');
            spokenLanguageCheckboxes.style.display = 'none';

            // Multi-select functionality
            const selectBox = document.querySelector('.select-box');
            const overSelect = document.querySelector('.over-select');
            const selectedLanguagesContainer = document.getElementById('selected-languages-container');
            let selectedLanguages = [];

            // Toggle checkboxes visibility
            function showCheckboxes(e) {
                e.stopPropagation();
                spokenLanguageCheckboxes.style.display = spokenLanguageCheckboxes.style.display === 'block' ? 'none' : 'block';
            }

            // Close the dropdown when clicking outside
            document.addEventListener('click', function () {
                spokenLanguageCheckboxes.style.display = 'none';
            });

            // Prevent dropdown from closing when clicking inside it
            spokenLanguageCheckboxes.addEventListener('click', function (e) {
                e.stopPropagation();
            });

            // Add click handler to the select box
            selectBox.addEventListener('click', showCheckboxes);

            // Handle checkbox changes
            spokenLanguageCheckboxes.addEventListener('change', function (e) {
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

                    filterAdmins();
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
                    document.getElementById(`spoken-language-${idToRemove}`).checked = false;
                    removeLanguageTag(idToRemove);
                    filterAdmins();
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
                document.querySelectorAll('#spoken-language-checkboxes input[type="checkbox"]').forEach(checkbox => {
                    checkbox.checked = false;
                });
            }

            // Search functionality
            const searchInput = document.getElementById('admin-search');
            const primaryLanguageSelect = document.getElementById('primary-language');
            const clearFiltersBtn = document.querySelector('.clear-filters');
            const adminTable = document.querySelector('.admin-table tbody');
            const rows = adminTable.querySelectorAll('tr');

            // Function to filter rows based on search and filters
            function filterAdmins() {
                const searchTerm = searchInput.value.toLowerCase().trim();
                const primaryLanguage = primaryLanguageSelect.value;

                rows.forEach(row => {
                    const name = row.dataset.name || '';
                    const email = row.dataset.email || '';
                    const primaryLang = row.dataset.primaryLanguage || '';
                    const spokenLangs = row.dataset.spokenLanguages ? row.dataset.spokenLanguages.split(',') : [];

                    // Check search term
                    const matchesSearch = searchTerm === '' ||
                        name.includes(searchTerm) ||
                        email.includes(searchTerm);

                    // Check primary language
                    const matchesPrimary = primaryLanguage === '' ||
                        primaryLang === primaryLanguage;

                    // Check spoken languages - show if admin speaks ANY selected language
                    let matchesSpoken = selectedLanguages.length === 0;
                    if (selectedLanguages.length > 0 && spokenLangs.length > 0) {
                        matchesSpoken = selectedLanguages.some(selectedLang =>
                            spokenLangs.includes(selectedLang)
                        );
                    }

                    // Show/hide row based on all conditions
                    row.style.display = (matchesSearch && matchesPrimary && matchesSpoken) ? '' : 'none';
                });
            }

            // Event listeners
            searchInput.addEventListener('input', filterAdmins);
            primaryLanguageSelect.addEventListener('change', filterAdmins);

            // Clear filters
            clearFiltersBtn.addEventListener('click', function () {
                searchInput.value = '';
                primaryLanguageSelect.value = '';
                clearSelectedLanguages();
                filterAdmins();
            });

            // Delete confirmation functionality
            const deleteButtons = document.querySelectorAll('.delete-admin-btn');
            const modal = document.getElementById('deleteConfirmationModal');
            const modalMessage = document.getElementById('modalMessage');
            const deleteForm = document.getElementById('deleteForm');
            const cancelButton = document.getElementById('cancelDelete');

            deleteButtons.forEach(button => {
                button.addEventListener('click', function (e) {
                    e.preventDefault();

                    const adminId = this.getAttribute('data-admin-id');
                    const adminName = this.getAttribute('data-admin-name');

                    // Update modal message with admin name
                    modalMessage.textContent = `Are you sure you want to delete admin "${adminName}"? This action cannot be undone.`;

                    // Set form action to match your route
                    deleteForm.action = `{{ url('admins/destroy') }}/${adminId}`;

                    // Show modal
                    modal.style.display = 'block';
                });
            });

            // Close modal when cancel button is clicked
            cancelButton.addEventListener('click', function () {
                modal.style.display = 'none';
            });

            // Close modal when clicking outside the modal content
            modal.addEventListener('click', function (e) {
                if (e.target === modal) {
                    modal.style.display = 'none';
                }
            });

            // Close modal with Escape key
            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape' && modal.style.display === 'block') {
                    modal.style.display = 'none';
                }
            });
        });
    </script>
@endsection