@extends('layouts.dashboard')

@section('content')
    <style>
        /* Button Styles */
        .btn-primary {
            background-color: #6a4cff;
            border: none;
            padding: 0.5rem 1rem;
            border-radius: 8px;
            font-weight: 500;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            color: white;
        }

        .btn-primary:hover {
            background-color: #5a3ce6;
            transform: translateY(-2px);
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .btn-outline-primary {
            border: 1px solid #6a4cff;
            color: #f8f5ff;
            background-color: #6a4cff;
            padding: 0.375rem 0.75rem;
            border-radius: 8px;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .btn-outline-primary:hover {
            background-color: #6a4cff;
            color: #f8f5ff;
            transform: translateY(-4px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }

        /* Modal Styles */
        .modal-content {
            border-radius: 12px;
            border: none;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }

        .modal-header {
            border-bottom: 1px solid #f0ebff;
            padding: 1.5rem;
        }

        .modal-title {
            color: #6a4cff;
            font-weight: 600;
        }

        .modal-body {
            padding: 1.5rem;
        }

        .modal-footer {
            border-top: 1px solid #f0ebff;
            padding: 1rem 1.5rem;
        }

        .language-container {
            padding: 2rem;
            background-color: white;
            border-radius: 12px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.12);
        }

        .language-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid #f0ebff;
        }

        .language-title {
            color: #6a4cff;
            font-weight: 700;
            font-size: 1.75rem;
            margin: 0;
        }

        .language-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
            gap: 1.5rem;
        }

        .language-card {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.12);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            border: 1px solid #f0ebff;
            display: flex;
            flex-direction: column;
            position: relative;
            padding-bottom: 20px; 
        }

        .language-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
            border-color: #6a4cff;
        }

        .language-card-body {
            padding: 1.5rem;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
        }

        .language-flag {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid #6a4cff;
            margin: 0 auto 1rem;
            background-color: #f8f5ff;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .language-flag i {
            color: #6a4cff;
            font-size: 2rem;
        }

        .language-name {
            color: #6a4cff;
            font-weight: 600;
            font-size: 1.25rem;
            text-align: center;
            margin-bottom: 0.5rem;
        }

        .language-code {
            color: #718096;
            text-align: center;
            font-size: 0.875rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            margin-bottom: 1.5rem;
        }

        .language-infos {
            color: #282829;
            text-align: center;
            font-size: 1rem;
            font-weight: 600;
            margin-top: -10px;
        }

        .language-actions {
            position: absolute;
            margin-right: 80px;
            bottom: 1rem;
            right: 1rem;
            z-index: 10;
        }

        @media (max-width: 768px) {
            .language-grid {
                grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            }

            .language-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 1rem;
            }
        }

        /* Error message styling */
        .is-invalid {
            border-color: #dc3545 !important;
        }

        .invalid-feedback {
            color: #dc3545;
            font-size: 0.875em;
            margin-top: 0.25rem;
            display: block;
        }

        .alert {
            padding: 0.75rem 1.25rem;
            margin-bottom: 1rem;
            border-radius: 0.25rem;
        }

        .alert-danger {
            background-color: #f8d7da;
            border-color: #f5c6cb;
            color: #721c24;
        }

        .alert-success {
            background-color: #d4edda;
            border-color: #c3e6cb;
            color: #155724;
        }

        .language-card-link {
            display: block;
            text-decoration: none;
            color: inherit;
        }

        .language-card-content {
            position: relative;
        }
    </style>

    <div class="language-container">
        <div class="language-header">
            <h1 class="language-title">Languages</h1>
            @if (Auth::user()->role === 'super-admin')
                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addLanguageModal">
                    <i class="fas fa-plus me-2"></i>Add New Language
                </button>
            @endif
        </div>

        <div class="language-grid">
            @foreach($languages as $language)
                <div class="language-card">
                    <a class="language-card-link" href="{{ route('language.details', $language->id) }}">
                        <div class="language-card-body">
                            <div class="text-center">
                                @if($language->image)
                                    <img src="{{ $language->image }}" alt="{{ $language->name }}" class="language-flag">
                                @else
                                    <div class="language-flag">
                                        <i class="fas fa-globe"></i>
                                    </div>
                                @endif
                            </div>

                            <h3 class="language-name">{{ $language->name }}</h3>
                            <p class="language-code">{{ strtoupper($language->code) }}</p>
                            <p class="language-infos">{{ 'Learners: ' . count($language->decks) }}</p>
                            <p class="language-infos">
                                {{ 'Native Speakers: ' . count($language->nativeSpeakers->where('role', 'user')) }}
                            </p>
                        </div>
                    </a>

                    <div class="language-actions">
                        @if (Auth::user()->role === 'super-admin')
                            <button type="button" class="btn btn-sm btn-outline-primary edit-language-btn" data-bs-toggle="modal"
                                data-bs-target="#editLanguageModal" data-id="{{ $language->id }}" data-name="{{ $language->name }}"
                                data-code="{{ $language->code }}"
                                data-flag="{{ $language->image ? extractCountryCode($language->image) : '' }}">
                                <i class="fas fa-edit me-2"></i> Edit
                            </button>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Add Language Modal -->
    <div class="modal fade" id="addLanguageModal" tabindex="-1" aria-labelledby="addLanguageModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addLanguageModalLabel">Add New Language</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="addLanguageForm" action="{{ route('language.store') }}" method="POST">
                    @csrf
                    @if(session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="alert alert-danger">
                            <ul>
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="modal-body">
                        <!-- Language Name -->
                        <div class="mb-3">
                            <label for="name" class="form-label">Language Name</label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" id="name"
                                name="name" value="{{ old('name') }}" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Language Code -->
                        <div class="mb-3">
                            <label for="code" class="form-label">Language Code</label>
                            <input type="text" class="form-control @error('code') is-invalid @enderror" id="code"
                                name="code" value="{{ old('code') }}" required>
                            @error('code')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Language Flag -->
                        <div class="mb-3">
                            <label for="flag" class="form-label">Language Flag (Country Code)</label>
                            <input type="text" class="form-control @error('flag') is-invalid @enderror" id="flag"
                                name="flag" value="{{ old('flag') }}" placeholder="e.g., es for Spain, fr for France">
                            @error('flag')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div id="addFlagPreview" class="mt-2"></div>
                            <small class="form-text text-muted">
                                Enter a 2-letter country code. The flag will be automatically generated.
                            </small>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"
                            style="background-color: white; color: #282829;">Cancel</button>
                        <button type="submit" class="btn btn-primary">Save Language</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Edit Language Modal -->
    <div class="modal fade" id="editLanguageModal" tabindex="-1" aria-labelledby="editLanguageModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editLanguageModalLabel">Edit Language</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="editLanguageForm" action="" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="modal-body">
                        @if($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <div class="mb-3">
                            <label for="edit_name" class="form-label">Language Name</label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" id="edit_name"
                                name="name" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="edit_code" class="form-label">Language Code</label>
                            <input type="text" class="form-control @error('code') is-invalid @enderror" id="edit_code"
                                name="code" required>
                            @error('code')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="edit_flag" class="form-label">Language Flag (Country Code)</label>
                            <input type="text" class="form-control @error('flag') is-invalid @enderror" id="edit_flag"
                                name="flag" placeholder="e.g., es for Spain, fr for France">
                            @error('flag')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div id="currentImageContainer" class="mt-2"></div>
                            <small class="form-text text-muted">
                                Enter a 2-letter country code. The flag will be automatically generated.
                            </small>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" style="background-color: white; color: #282829;">Cancel</button>
                        <button type="submit" class="btn btn-primary">Update Language</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        // Function to show flag preview
        function showFlagPreview(inputId, previewContainerId) {
            const flagInput = document.getElementById(inputId);
            const previewContainer = document.getElementById(previewContainerId);

            if (!flagInput || !previewContainer) return;

            flagInput.addEventListener('input', function () {
                const flagCode = this.value.trim().toLowerCase();

                if (flagCode && flagCode.length === 2) {
                    previewContainer.innerHTML = `
                            <p class="small mb-1">Preview:</p>
                            <img src="https://flagcdn.com/${flagCode}.svg" 
                                 alt="Flag preview" style="max-width: 100px; height: auto;" 
                                 class="img-thumbnail" onerror="this.style.display='none'">
                        `;
                } else {
                    previewContainer.innerHTML = '';
                }
            });
        }

        // Function to initialize modals
        function initializeModals() {
            // Initialize with any existing errors
            const errorElements = document.querySelectorAll('.is-invalid');
            if (errorElements.length > 0) {
                errorElements[0].scrollIntoView({ behavior: 'smooth', block: 'center' });
            }

            // Set up flag preview for add modal
            showFlagPreview('flag', 'addFlagPreview');

            // Set up flag preview for edit modal
            showFlagPreview('edit_flag', 'currentImageContainer');

            // Clear error state when user types
            const clearErrorOnInput = (elementId) => {
                const element = document.getElementById(elementId);
                if (element) {
                    element.addEventListener('input', function () {
                        this.classList.remove('is-invalid');
                    });
                }
            };

            clearErrorOnInput('name');
            clearErrorOnInput('code');
            clearErrorOnInput('flag');
            clearErrorOnInput('edit_name');
            clearErrorOnInput('edit_code');
            clearErrorOnInput('edit_flag');
        }

        // Form submission validation for add form
        document.getElementById('addLanguageForm').addEventListener('submit', function (e) {
            let isValid = true;

            // Validate name
            if (!document.getElementById('name').value.trim()) {
                document.getElementById('name').classList.add('is-invalid');
                isValid = false;
            }

            // Validate code
            if (!document.getElementById('code').value.trim()) {
                document.getElementById('code').classList.add('is-invalid');
                isValid = false;
            }

            if (!isValid) {
                e.preventDefault();
                const firstError = document.querySelector('.is-invalid');
                if (firstError) {
                    firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });
                }
            }
        });

        // Edit button click handler
        function setupEditButtons() {
            document.querySelectorAll('.edit-language-btn').forEach(button => {
                button.addEventListener('click', function () {
                    const id = this.getAttribute('data-id');
                    const name = this.getAttribute('data-name');
                    const code = this.getAttribute('data-code');
                    const flagCode = this.getAttribute('data-flag');

                    // Set form action with proper route
                    const form = document.getElementById('editLanguageForm');
                    form.action = `/language/${id}`;

                    // Clear previous errors
                    form.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'));
                    const errorAlerts = form.querySelectorAll('.alert-danger, .invalid-feedback');
                    errorAlerts.forEach(el => el.remove());

                    // Fill form fields
                    document.getElementById('edit_name').value = name;
                    document.getElementById('edit_code').value = code;
                    document.getElementById('edit_flag').value = flagCode;

                    // Display current flag preview
                    const imageContainer = document.getElementById('currentImageContainer');
                    if (flagCode) {
                        imageContainer.innerHTML = `
                                <p class="small mb-1">Current Flag:</p>
                                <img src="https://flagcdn.com/${flagCode}.svg" alt="${name}" 
                                     style="max-width: 100px; height: auto;" class="img-thumbnail">
                            `;
                    } else {
                        imageContainer.innerHTML = '<p class="small text-muted">No flag set</p>';
                    }
                });
            });
        }

        // Initialize when DOM is loaded
        document.addEventListener('DOMContentLoaded', function () {
            initializeModals();
            setupEditButtons();

            // Card animation
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.style.opacity = 1;
                        entry.target.style.transform = 'translateY(0)';
                    }
                });
            }, { threshold: 0.1 });

            document.querySelectorAll('.language-card').forEach(card => {
                card.style.opacity = 0;
                card.style.transform = 'translateY(20px)';
                card.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
                observer.observe(card);
            });
        });
    </script>
@endsection