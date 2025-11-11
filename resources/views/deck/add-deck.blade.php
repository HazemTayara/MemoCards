@extends('layouts.dashboard')

@section('content')
    <style>
        /* Container Styles */
        .deck-container {
            padding: 2rem;
            background-color: white;
            border-radius: 12px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.12);
            width: 100%;
        }

        .deck-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid #f0ebff;
        }

        .deck-title {
            color: #6a4cff;
            font-weight: 700;
            font-size: 1.75rem;
            margin: 0;
        }

        /* Form Styles */
        .deck-form {
            display: grid;
            grid-template-columns: 1fr;
            gap: 1.5rem;
        }

        .form-group {
            margin-bottom: 1rem;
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

        /* Language Selection */
        /* .language-selection {
                                        display: grid;
                                        grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
                                        gap: 1rem;
                                        margin-top: 1rem;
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
                                    }

                                    .language-option:hover {
                                        border-color: #6a4cff;
                                        background-color: #f8f5ff;
                                    }

                                    .language-option.selected {
                                        border-color: #6a4cff;
                                        background-color: rgba(106, 76, 255, 0.1);
                                    }

                                    .language-flag {
                                        width: 40px;
                                        height: 30px;
                                        border-radius: 4px;
                                        object-fit: cover;
                                        margin-bottom: 0.5rem;
                                        box-shadow: 0 1px 2px rgba(0, 0, 0, 0.1);
                                    } */

        /* Level Selection */
        .level-options {
            display: flex;
            gap: 1rem;
            margin-top: 0.5rem;
        }

        .level-option {
            padding: 0.5rem 1rem;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .level-option:hover {
            border-color: #6a4cff;
            background-color: #f8f5ff;
        }

        .level-option.selected {
            border-color: #6a4cff;
            background-color: rgba(106, 76, 255, 0.1);
        }

        /* Card Management */
        .cards-section {
            margin-top: 2rem;
        }

        .cards-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
        }

        .cards-title {
            color: #6a4cff;
            font-weight: 600;
            font-size: 1.25rem;
        }

        .add-card-btn {
            padding: 0.5rem 1rem;
            background-color: #6a4cff;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .add-card-btn:hover {
            background-color: #5a3ce6;
        }

        .cards-list {
            display: grid;
            grid-template-columns: 1fr;
            gap: 1rem;
        }

        .card-item {
            padding: 1.5rem;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            background-color: #f8f9fa;
        }

        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
        }

        .card-number {
            font-weight: 600;
            color: #6a4cff;
        }

        .remove-card-btn {
            background: none;
            border: none;
            color: #e53e3e;
            cursor: pointer;
            font-size: 1.25rem;
        }

        .card-fields {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
        }

        @media (max-width: 768px) {
            .card-fields {
                grid-template-columns: 1fr;
            }
        }

        /* File Upload */
        .file-upload {
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 2rem;
            border: 2px dashed #e2e8f0;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .file-upload:hover {
            border-color: #6a4cff;
            background-color: #f8f5ff;
        }

        .file-upload-icon {
            font-size: 2rem;
            color: #6a4cff;
            margin-bottom: 1rem;
        }

        .file-upload input {
            display: none;
        }

        .image-preview {
            max-width: 100%;
            max-height: 200px;
            border-radius: 8px;
            margin-top: 1rem;
            display: none;
        }

        /* Button Styles */
        .form-actions {
            display: flex;
            justify-content: flex-end;
            gap: 1rem;
            margin-top: 2rem;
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

        .excel-upload-section {
            margin-top: 2rem;
            padding: 1.5rem;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            background-color: #f8f9fa;
        }

        .excel-instructions {
            margin-bottom: 1.5rem;
            padding: 1rem;
            background-color: #f0f4ff;
            border-radius: 8px;
            border-left: 4px solid #6a4cff;
        }

        .excel-upload-box {
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 2rem;
            border: 2px dashed #e2e8f0;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            background-color: white;
        }

        .excel-upload-box:hover {
            border-color: #6a4cff;
            background-color: #f8f5ff;
        }

        .excel-icon {
            font-size: 2.5rem;
            color: #6a4cff;
            margin-bottom: 1rem;
        }

        .excel-upload-text {
            text-align: center;
            margin-bottom: 1rem;
        }

        .download-template-btn {
            margin-top: 1rem;
            padding: 0.5rem 1rem;
            background-color: #6a4cff;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .download-template-btn:hover {
            background-color: #5a3ce6;
        }

        /* Preview Table */
        .preview-section {
            margin-top: 2rem;
            display: none;
        }

        .preview-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 1rem;
        }

        .preview-table th,
        .preview-table td {
            padding: 0.75rem;
            border: 1px solid #e2e8f0;
            text-align: left;
        }

        .preview-table th {
            background-color: #f0ebff;
            color: #6a4cff;
            font-weight: 600;
        }

        .preview-table tr:nth-child(even) {
            background-color: #f8f9fa;
        }

        /* Status Messages */
        .upload-status {
            margin-top: 1rem;
            padding: 1rem;
            border-radius: 8px;
            display: none;
        }

        .status-success {
            background-color: #f0fff4;
            border-left: 4px solid #38a169;
            color: #38a169;
        }

        .status-error {
            background-color: #fff5f5;
            border-left: 4px solid #e53e3e;
            color: #e53e3e;
        }



        /* Error message styling */
        .error-message {
            color: #dc3545;
            font-size: 0.875rem;
            margin-top: 0.25rem;
            padding: 0.25rem 0.5rem;
            background-color: #f8d7da;
            border-radius: 4px;
            display: inline-block;
        }

        /* Invalid field styling */
        .is-invalid {
            border-color: #dc3545 !important;
        }

        /* Alert styling */
        .alert {
            padding: 1rem;
            margin-bottom: 1.5rem;
            border-radius: 4px;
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
    </style>

    <div class="deck-container">
        <div class="deck-header">
            <h1 class="deck-title">Create New Deck</h1>
        </div>

        <form id="deckForm" action="{{ route('deck.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger">
                    {{ session('error') }}
                </div>
            @endif

            <input type="hidden" name="type" value="deck">
            <input type="hidden" name="mlanguage_id" id="mlanguage_id" value="{{ Auth::user()->language_id }}">
            <input type="hidden" name="cards_data" id="cardsData" value="{{ old('cards_data') }}">

            <div class="deck-form">
                <!-- Deck Name -->
                <div class="form-group">
                    <label for="name" class="form-label">Deck Name</label>
                    <input type="text" id="name" name="name" class="form-control @error('name') is-invalid @enderror"
                        value="{{ old('name') }}" required>
                    @error('name')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Mother Language -->
                <div class="form-group">
                    <label class="form-label">Mother Language</label>
                    <div class="language-selection-section">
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
                        <input type="hidden" name="mlanguage_id" id="selectedSpokenLanguages">
                    </div>
                </div>

                <!-- Foreign Language -->
                <div class="form-group">
                    <label class="form-label">Foreign Language</label>
                    <div class="language-selection-section">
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
                        <input type="hidden" name="flanguage_id" id="selectedMotherLanguage">
                    </div>
                </div>

                <!-- Difficulty Level -->
                <div class="form-group">
                    <label class="form-label">Difficulty Level</label>
                    <div class="level-options @error('level') is-invalid @enderror">
                        <div class="level-option @if(old('level') == 'easy') selected @endif"
                            onclick="selectLevel(this, 'easy')">Easy</div>
                        <div class="level-option @if(old('level') == 'medium') selected @endif"
                            onclick="selectLevel(this, 'medium')">Medium</div>
                        <div class="level-option @if(old('level') == 'hard') selected @endif"
                            onclick="selectLevel(this, 'hard')">Hard</div>
                    </div>
                    <input type="hidden" name="level" id="selectedLevel" value="{{ old('level') }}" required>
                    @error('level')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Deck Cover Image -->
                <div class="form-group">
                    <label class="form-label">Deck Cover Image</label>
                    <div class="file-upload @error('photo') is-invalid @enderror"
                        onclick="document.getElementById('photo').click()">
                        <div class="file-upload-icon">
                            <i class="fas fa-cloud-upload-alt"></i>
                        </div>
                        <div class="file-upload-text">
                            Click to upload or drag and drop<br>
                            <small>Recommended size: 800x450px</small>
                        </div>
                        <input type="file" id="photo" name="photo" accept="image/*" onchange="previewImage(this)">
                    </div>
                    <img id="imagePreview" class="image-preview" alt="Preview" @if(old('photo_preview'))
                    src="{{ old('photo_preview') }}" style="display:block;" @endif>
                    @error('photo')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Excel Upload Section -->
                <div class="excel-upload-section">
                    <div class="excel-upload-box @error('cards_data') is-invalid @enderror"
                        onclick="document.getElementById('excelFile').click()">
                        <div class="excel-icon">
                            <i class="fas fa-file-excel"></i>
                        </div>
                        <div class="excel-upload-text">
                            <strong>Click to upload your Excel file</strong><br>
                            <small>.xlsx or .csv format</small>
                        </div>
                        <a href="{{ route('admin.materials.download-template') }}" class="download-template-btn">
                            <i class="fas fa-download"></i> Download Template
                        </a>
                        <input type="file" id="excelFile" name="excel_file" accept=".xlsx,.csv" style="display:none;"
                            onchange="handleExcelUpload(this)">
                    </div>
                    @error('cards_data')
                        <div class="error-message">{{ $message }}</div>
                    @enderror

                    <div id="uploadStatus" class="upload-status"></div>

                    <div class="preview-section" id="previewSection" @if(!old('cards_data')) style="display:none;" @endif>
                        <h4>Preview of Imported Cards</h4>
                        <div class="table-responsive">
                            <table class="preview-table">
                                <thead>
                                    <tr>
                                        <th>Foreign Word</th>
                                        <th>Translation</th>
                                        <th>Example</th>
                                    </tr>
                                </thead>
                                <tbody id="previewTableBody">
                                    @if(old('cards_data'))
                                        @foreach(json_decode(old('cards_data'), true) as $card)
                                            <tr>
                                                <td>{{ $card['flanguage_word'] }}</td>
                                                <td>{{ $card['mlanguage_word'] }}</td>
                                                <td>{{ $card['example'] ?? '' }}</td>
                                            </tr>
                                        @endforeach
                                    @endif
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="form-actions">
                    <a href="{{ route('decks') }}" class="btn btn-outline">Cancel</a>
                    <button type="submit" class="btn btn-primary" id="submitButton">
                        Create Deck
                    </button>
                </div>
            </div>
        </form>
    </div>

    <!-- Include SheetJS for Excel parsing -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>

    <script>

        document.addEventListener('DOMContentLoaded', function () {
            // Initialize form with any existing errors
            const errorElements = document.querySelectorAll('.is-invalid');
            if (errorElements.length > 0) {
                errorElements[0].scrollIntoView({ behavior: 'smooth', block: 'center' });
            }

            // If we have cards data, enable submit button
            if (document.getElementById('cardsData').value) {
                document.getElementById('submitButton').disabled = false;
            }
        });

        document.getElementById('deckForm').addEventListener('submit', function (e) {
            let isValid = true;

            // Validate deck name
            if (!document.getElementById('name').value.trim()) {
                document.getElementById('name').classList.add('is-invalid');
                isValid = false;
            }

            // Validate foreign language
            if (!document.getElementById('selectedLanguage').value) {
                document.getElementById('languageSelection').classList.add('is-invalid');
                isValid = false;
            }

            // Validate level
            if (!document.getElementById('selectedLevel').value) {
                document.querySelector('.level-options').classList.add('is-invalid');
                isValid = false;
            }

            // Validate photo
            if (!document.getElementById('photo').files.length) {
                document.querySelector('.file-upload').classList.add('is-invalid');
                isValid = false;
            }

            // Validate cards data
            if (!document.getElementById('cardsData').value) {
                document.querySelector('.excel-upload-box').classList.add('is-invalid');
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

        function handleExcelUpload(input) {
            const file = input.files[0];
            if (!file) return;

            const reader = new FileReader();
            const statusDiv = document.getElementById('uploadStatus');

            reader.onload = function (e) {
                try {
                    const content = e.target.result;
                    let jsonData = [];

                    if (file.name.endsWith('.csv')) {
                        // Parse CSV
                        const lines = content.split('\n');
                        const headers = lines[0].split(',').map(h => h.trim());

                        for (let i = 1; i < lines.length; i++) {
                            if (!lines[i].trim()) continue;

                            const values = lines[i].split(/,(?=(?:[^\"]*\"[^\"]*\")*[^\"]*$)/);
                            const row = {};

                            headers.forEach((header, index) => {
                                row[header] = values[index] ? values[index].trim().replace(/^"|"$/g, '') : '';
                            });

                            jsonData.push(row);
                        }
                    } else {
                        // For XLSX - still using SheetJS
                        const data = new Uint8Array(e.target.result);
                        const workbook = XLSX.read(data, { type: 'array' });
                        const firstSheet = workbook.Sheets[workbook.SheetNames[0]];
                        jsonData = XLSX.utils.sheet_to_json(firstSheet, { header: ['flanguage_word', 'mlanguage_word', 'example'] });

                        // Remove header row if exists
                        if (jsonData[0] && jsonData[0].flanguage_word === 'flanguage_word') {
                            jsonData.shift();
                        }
                    }

                    // Rest of your validation and processing...
                    const validCards = [];
                    const errors = [];

                    jsonData.forEach((row, index) => {
                        if (!row.flanguage_word || !row.mlanguage_word) {
                            errors.push(`Row ${index + 1}: Missing required fields`);
                        } else {
                            validCards.push({
                                flanguage_word: row.flanguage_word.toString(),
                                mlanguage_word: row.mlanguage_word.toString(),
                                example: row.example ? row.example.toString() : null
                            });
                        }
                    });

                    if (errors.length > 0) {
                        showStatus(`Found ${errors.length} error(s) in your file. First error: ${errors[0]}`, 'error');
                        return;
                    }

                    if (validCards.length === 0) {
                        showStatus('No valid cards found in the file', 'error');
                        return;
                    }

                    showPreview(validCards);
                    showStatus(`Successfully imported ${validCards.length} cards`, 'success');
                    document.getElementById('cardsData').value = JSON.stringify(validCards);

                } catch (error) {
                    showStatus('Error processing file: ' + error.message, 'error');
                    console.error(error);
                }
            };

            if (file.name.endsWith('.csv')) {
                reader.readAsText(file);
            } else {
                reader.readAsArrayBuffer(file);
            }
        }

        function showPreview(cards) {
            const previewSection = document.getElementById('previewSection');
            const tbody = document.getElementById('previewTableBody');

            // Clear previous content
            tbody.innerHTML = '';

            // Add cards to table
            cards.slice(0, 10).forEach(card => { // Show first 10 as preview
                const row = document.createElement('tr');
                row.innerHTML = `
                                                                                                                            <td>${card.flanguage_word}</td>
                                                                                                                            <td>${card.mlanguage_word}</td>
                                                                                                                            <td>${card.example || '-'}</td>
                                                                                                                        `;
                tbody.appendChild(row);
            });

            // Show "and X more..." if there are more cards
            if (cards.length > 10) {
                const row = document.createElement('tr');
                row.innerHTML = `
                                                                                                                            <td colspan="3" style="text-align: center; font-style: italic;">
                                                                                                                                and ${cards.length - 10} more cards...
                                                                                                                            </td>
                                                                                                                        `;
                tbody.appendChild(row);
            }

            previewSection.style.display = 'block';
        }

        function showStatus(message, type) {
            const statusDiv = document.getElementById('uploadStatus');
            statusDiv.textContent = message;
            statusDiv.className = `upload-status status-${type}`;
            statusDiv.style.display = 'block';
        }

        let selectedMotherLanguage = null;
        let selectedSpokenLanguage = null; // Changed to singular since user selects one

        function selectMotherLanguage(element, languageId) {
            // Don't allow selection if this language is already selected as spoken
            if (selectedSpokenLanguage === languageId) return;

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
            // Don't allow selection if this language is already selected as mother
            if (selectedMotherLanguage === languageId) return;

            // Reset previous selection (since only one spoken language is allowed)
            document.querySelectorAll('#spokenLanguageSelection .language-option').forEach(opt => {
                opt.classList.remove('selected');
            });

            // Toggle selection
            if (selectedSpokenLanguage === languageId) {
                // Deselect if clicking the same language
                selectedSpokenLanguage = null;
                element.classList.remove('selected');
            } else {
                // Select new language
                selectedSpokenLanguage = languageId;
                element.classList.add('selected');
            }

            document.getElementById('selectedSpokenLanguages').value = selectedSpokenLanguage;
            updateLanguageOptions();
        }

        function updateLanguageOptions() {
            // Disable mother language in spoken languages
            document.querySelectorAll('#spokenLanguageSelection .language-option').forEach(opt => {
                const languageId = parseInt(opt.dataset.languageId);

                if (languageId === selectedMotherLanguage) {
                    opt.classList.add('disabled');
                    // If this was selected, deselect it
                    if (selectedSpokenLanguage === languageId) {
                        selectedSpokenLanguage = null;
                        opt.classList.remove('selected');
                        document.getElementById('selectedSpokenLanguages').value = '';
                    }
                } else {
                    opt.classList.remove('disabled');
                }
            });

            // Disable spoken language in mother languages
            document.querySelectorAll('#motherLanguageSelection .language-option').forEach(opt => {
                const languageId = parseInt(opt.dataset.languageId);

                if (languageId === selectedSpokenLanguage) {
                    opt.classList.add('disabled');
                    // If this was selected, deselect it
                    if (selectedMotherLanguage === languageId) {
                        selectedMotherLanguage = null;
                        opt.classList.remove('selected');
                        document.getElementById('selectedMotherLanguage').value = '';
                    }
                } else {
                    opt.classList.remove('disabled');
                }
            });
        }

        // Level selection
        function selectLevel(element, level) {
            // Reset previous selection
            document.querySelectorAll('.level-options .level-option').forEach(opt => {
                opt.classList.remove('selected');
            });

            // Set new selection
            element.classList.add('selected');
            document.getElementById('selectedLevel').value = level;
        }

        // Image preview
        function previewImage(input) {
            const preview = document.getElementById('imagePreview');
            const file = input.files[0];
            const reader = new FileReader();

            reader.onload = function (e) {
                preview.src = e.target.result;
                preview.style.display = 'block';
            }

            if (file) {
                reader.readAsDataURL(file);
            }
        }

        // Card management
        let cardCount = 0;

        function addCard() {
            cardCount++;
            const cardId = 'card_' + cardCount;

            const cardHtml = `
                                                                                                                                <div class="card-item" id="${cardId}">
                                                                                                                                    <div class="card-header">
                                                                                                                                        <span class="card-number">Card #${cardCount}</span>
                                                                                                                                        <button type="button" class="remove-card-btn" onclick="removeCard('${cardId}')">
                                                                                                                                            <i class="fas fa-times"></i>
                                                                                                                                        </button>
                                                                                                                                    </div>
                                                                                                                                    <div class="card-fields">
                                                                                                                                        <div class="form-group">
                                                                                                                                            <label class="form-label">Foreign Word</label>
                                                                                                                                            <input type="text" name="cards[${cardCount}][flanguage_word]" class="form-control" required>
                                                                                                                                        </div>
                                                                                                                                        <div class="form-group">
                                                                                                                                            <label class="form-label">Mother Language Word</label>
                                                                                                                                            <input type="text" name="cards[${cardCount}][mlanguage_word]" class="form-control" required>
                                                                                                                                        </div>
                                                                                                                                        <div class="form-group" style="grid-column: span 2">
                                                                                                                                            <label class="form-label">Example Sentence (Optional)</label>
                                                                                                                                            <input type="text" name="cards[${cardCount}][example]" class="form-control">
                                                                                                                                        </div>
                                                                                                                                    </div>
                                                                                                                                </div>
                                                                                                                            `;

            document.getElementById('cardsList').insertAdjacentHTML('beforeend', cardHtml);
        }

        function removeCard(cardId) {
            document.getElementById(cardId).remove();
            // Renumber remaining cards
            const cards = document.querySelectorAll('.card-number');
            cards.forEach((card, index) => {
                card.textContent = 'Card #' + (index + 1);
            });
        }

        // Add first card by default
        document.addEventListener('DOMContentLoaded', function () {
            addCard();
        });
    </script>
@endsection