@extends('layouts.dashboard')

@section('content')
    <style>
        /* Container Styles */
        .admin-container {
            padding: 2rem;
            background-color: white;
            border-radius: 12px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.12);
            width: 100%;
            max-width: none;
            /* Removed max-width constraint */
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

        /* Form Styles */
        .admin-form {
            display: grid;
            grid-template-columns: 1fr;
            gap: 1.5rem;
            width: 100%;
        }

        .form-row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 1.5rem;
            width: 100%;
        }

        .form-group {
            margin-bottom: 1rem;
            width: 100%;
        }

        .form-label {
            display: block;
            margin-bottom: 0.5rem;
            color: #4a5568;
            font-weight: 600;
        }

        .form-control {
            width: 100%;
            padding: 0.75rem;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            font-size: 1rem;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .form-control:focus {
            border-color: #6a4cff;
            box-shadow: 0 0 0 3px rgba(106, 76, 255, 0.1);
            outline: none;
        }

        /* Language Selection Styles */
        .language-selection-section {
            margin-top: 1.5rem;
            width: 100%;
        }

        .section-title {
            color: #6a4cff;
            font-weight: 600;
            font-size: 1.25rem;
            margin-bottom: 1rem;
            position: relative;
            padding-left: 15px;
        }

        .section-title::before {
            content: "";
            position: absolute;
            left: 0;
            top: 5px;
            height: 70%;
            width: 4px;
            background-color: #6a4cff;
            border-radius: 2px;
        }

        .language-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
            gap: 1rem;
            width: 100%;
        }

        .language-option {
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 1rem;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            text-align: center;
            width: 100%;
        }

        .language-option:hover {
            border-color: #6a4cff;
            background-color: #f8f5ff;
        }

        .language-option.selected {
            border-color: #6a4cff;
            background-color: rgba(106, 76, 255, 0.1);
        }

        .language-option.disabled {
            opacity: 0.5;
            pointer-events: none;
            background-color: #f5f5f5;
        }

        .language-flag {
            width: 40px;
            height: 30px;
            border-radius: 4px;
            object-fit: cover;
            margin-bottom: 0.5rem;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.1);
        }

        .language-name {
            font-size: 0.875rem;
            color: #4a5568;
        }

        /* Button Styles */
        .form-actions {
            display: flex;
            justify-content: flex-end;
            gap: 1rem;
            margin-top: 2rem;
            width: 100%;
        }

        .btn {
            padding: 0.75rem 1.5rem;
            border-radius: 8px;
            font-weight: 500;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            cursor: pointer;
        }

        .btn-primary {
            background-color: #6a4cff;
            border: none;
            color: white;
        }

        .btn-primary:hover {
            background-color: #5a3ce6;
            transform: translateY(-2px);
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .btn-outline {
            border: 1px solid #e2e8f0;
            background-color: white;
            color: #4a5568;
        }

        .btn-outline:hover {
            background-color: #f8f9fa;
        }
    </style>

    <div class="admin-container">
        <div class="admin-header">
            <h1 class="admin-title">Add New Admin</h1>
        </div>

        <form action="{{ route('admin.store') }}" method="POST" class="admin-form">
            @csrf

            <div class="form-row">
                <div class="form-group">
                    <label for="name" class="form-label">Name</label>
                    <input type="text" id="name" name="name" class="form-control" required>
                </div>

                <div class="form-group">
                    <label for="email" class="form-label">Email Address</label>
                    <input type="email" id="email" name="email" class="form-control" required>
                </div>
            </div>

            <div class="language-selection-section">
                <h3 class="section-title">Mother Language</h3>
                <div class="language-grid" id="motherLanguageSelection">
                    @foreach($languages as $language)
                        <div class="language-option" data-language-id="{{ $language->id }}"
                            onclick="selectMotherLanguage(this, {{ $language->id }})">
                            <img src={{ $language->image }} alt="{{ $language->name }}"
                                class="language-flag">
                            <span class="language-name">{{ $language->name }}</span>
                        </div>
                    @endforeach
                </div>
                <input type="hidden" name="language_id" id="selectedMotherLanguage">
            </div>

            <div class="language-selection-section">
                <h3 class="section-title">Spoken Languages</h3>
                <div class="language-grid" id="spokenLanguageSelection">
                    @foreach($languages as $language)
                        <div class="language-option" data-language-id="{{ $language->id }}"
                            onclick="toggleSpokenLanguage(this, {{ $language->id }})">
                            <img src={{ $language->image }} alt="{{ $language->name }}"
                                class="language-flag">
                            <span class="language-name">{{ $language->name }}</span>
                        </div>
                    @endforeach
                </div>
                <input type="hidden" name="spoken_languages" id="selectedSpokenLanguages">
            </div>

            <div class="form-actions">
                <a href="{{ route('admins') }}" class="btn btn-outline">Cancel</a>
                <button type="submit" class="btn btn-primary">Create Admin</button>
            </div>
        </form>
    </div>

    <script>
        let selectedMotherLanguage = null;
        let selectedSpokenLanguages = [];

        function selectMotherLanguage(element, languageId) {
            // Reset previous selection
            document.querySelectorAll('#motherLanguageSelection .language-option').forEach(opt => {
                opt.classList.remove('selected');
            });

            // Set new selection
            element.classList.add('selected');
            selectedMotherLanguage = languageId;
            document.getElementById('selectedMotherLanguage').value = languageId;

            // Update spoken languages availability
            updateLanguageOptions();
        }

        function toggleSpokenLanguage(element, languageId) {
            const index = selectedSpokenLanguages.indexOf(languageId);

            if (index === -1) {
                selectedSpokenLanguages.push(languageId);
                element.classList.add('selected');
            } else {
                selectedSpokenLanguages.splice(index, 1);
                element.classList.remove('selected');
            }

            document.getElementById('selectedSpokenLanguages').value = JSON.stringify(selectedSpokenLanguages);
            updateLanguageOptions();
        }

        function updateLanguageOptions() {
            // Disable mother language in spoken languages
            document.querySelectorAll('#spokenLanguageSelection .language-option').forEach(opt => {
                const languageId = parseInt(opt.dataset.languageId);

                if (languageId === selectedMotherLanguage) {
                    opt.classList.add('disabled');
                    // Remove if already selected
                    const index = selectedSpokenLanguages.indexOf(languageId);
                    if (index !== -1) {
                        selectedSpokenLanguages.splice(index, 1);
                        opt.classList.remove('selected');
                    }
                } else {
                    opt.classList.remove('disabled');
                }
            });

            // Disable spoken languages in mother language
            document.querySelectorAll('#motherLanguageSelection .language-option').forEach(opt => {
                const languageId = parseInt(opt.dataset.languageId);

                if (selectedSpokenLanguages.includes(languageId)) {
                    opt.classList.add('disabled');
                    if (selectedMotherLanguage === languageId) {
                        selectedMotherLanguage = null;
                        opt.classList.remove('selected');
                        document.getElementById('selectedMotherLanguage').value = '';
                    }
                } else {
                    opt.classList.remove('disabled');
                }
            });

            // Update hidden field
            document.getElementById('selectedSpokenLanguages').value = JSON.stringify(selectedSpokenLanguages);
        }
    </script>
@endsection