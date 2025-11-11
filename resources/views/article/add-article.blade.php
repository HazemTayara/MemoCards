@extends('layouts.dashboard')

@section('content')
    <style>
        /* Container Styles */
        .article-container {
            padding: 2rem;
            background-color: white;
            border-radius: 12px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.12);
            width: 100%;
            margin: 0 auto;
        }

        .article-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid #f0ebff;
        }

        .article-title {
            color: #6a4cff;
            font-weight: 700;
            font-size: 1.75rem;
            margin: 0;
        }

        /* Form Styles */
        .article-form {
            display: grid;
            grid-template-columns: 1fr;
            gap: 1.5rem;
            width: 100%;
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

        /* Language Selection */
        .language-grid {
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
        }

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

        /* Text Editor */
        .text-editor {
            width: 100%;
            min-height: 400px;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 1rem;
        }

        /* File Upload */
        .file-upload {
            width: 100%;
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

        .file-upload-text {
            color: #4a5568;
            text-align: center;
        }

        .file-upload input {
            display: none;
        }

        /* Preview */
        .image-preview {
            width: 100%;
            max-width: 100%;
            max-height: 400px;
            border-radius: 8px;
            margin-top: 1rem;
            display: none;
            object-fit: contain;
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

        .is-invalid {
            border-color: #dc3545 !important;
        }

        .invalid-feedback {
            color: #dc3545;
            font-size: 0.875em;
            margin-top: 0.25rem;
        }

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
            color: #155724;
            background-color: #d4edda;
            border-color: #c3e6cb;
            padding: 0.75rem 1.25rem;
            margin-bottom: 1rem;
            border-radius: 0.25rem;
        }

        .error-message {
            color: #dc3545;
            font-size: 0.875rem;
            margin-top: 0.25rem;
            padding: 0.25rem 0.5rem;
            background-color: #f8d7da;
            border-radius: 4px;
            display: inline-block;
        }
    </style>

    <div class="article-container">
        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <div class="article-header">
            <h1 class="article-title">Create Article</h1>
        </div>

        <form action="{{ route('article.store') }}" method="POST" class="article-form" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="type" value="article">

            <!-- Article Title -->
            <div class="form-group">
                <label for="name" class="form-label">Article Title</label>
                <input type="text" id="name" name="name" class="form-control @error('name') is-invalid @enderror"
                    value="{{ old('name') }}" required>
                @error('name')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>

            <!-- Language Selection -->
            <div class="form-group">
                <label class="form-label">Language</label>
                <div class="language-grid @error('flanguage_id') is-invalid @enderror" id="languageSelection">
                    @foreach($languages as $language)
                        <div class="language-option @if(old('flanguage_id') == $language->id) selected @endif"
                            data-language-id="{{ $language->id }}" onclick="selectLanguage(this, {{ $language->id }})">
                            <img src={{ $language->image }} alt="{{ $language->name }}"
                                class="language-flag">
                            <span>{{ $language->name }}</span>
                        </div>
                    @endforeach
                </div>
                <input type="hidden" name="flanguage_id" id="selectedLanguage" value="{{ old('flanguage_id') }}" required>
                @error('flanguage_id')
                    <div class="error-message">{{ $message }}</div>
                @enderror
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

            <!-- Featured Image -->
            <div class="form-group">
                <label class="form-label">Featured Image</label>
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
                <img id="imagePreview" class="image-preview" alt="Preview">
                @error('photo')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>

            <!-- Article Content -->
            <div class="form-group">
                <label for="text" class="form-label">Article Content</label>
                <textarea id="text" name="text" class="form-control text-editor @error('text') is-invalid @enderror"
                    required>{{ old('text') }}</textarea>
                @error('text')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-actions">
                <a href="{{ route('articles') }}" class="btn btn-outline">Cancel</a>
                <button type="submit" class="btn btn-primary">Publish Article</button>
            </div>
        </form>
    </div>

    <script>
        // Language selection
        function selectLanguage(element, languageId) {
            // Reset previous selection
            document.querySelectorAll('#languageSelection .language-option').forEach(opt => {
                opt.classList.remove('selected');
            });

            // Set new selection
            element.classList.add('selected');
            document.getElementById('selectedLanguage').value = languageId;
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

        // Initialize text editor (using CDN for simplicity)
        document.addEventListener('DOMContentLoaded', function () {
            // Load CKEditor from CDN
            const script = document.createElement('script');
            script.src = 'https://cdn.ckeditor.com/4.16.2/standard/ckeditor.js';
            script.onload = function () {
                CKEDITOR.replace('text', {
                    toolbar: [
                        { name: 'basicstyles', items: ['Bold', 'Italic', 'Underline', 'Strike'] },
                        { name: 'paragraph', items: ['NumberedList', 'BulletedList'] },
                        { name: 'links', items: ['Link', 'Unlink'] },
                        { name: 'document', items: ['Source'] }
                    ],
                    height: 300
                });
            };
            document.head.appendChild(script);
        });

        CKEDITOR.replace('text', {
            toolbar: [
                { name: 'basicstyles', items: ['Bold', 'Italic', 'Underline', 'Strike'] },
                { name: 'paragraph', items: ['NumberedList', 'BulletedList'] },
                { name: 'links', items: ['Link', 'Unlink'] },
                { name: 'document', items: ['Source'] }
            ],
            height: 400,
            width: '100%'  // Add this line
        });

        document.querySelector('.article-form').addEventListener('submit', function (e) {
            let isValid = true;

            // Validate title
            if (!document.getElementById('name').value.trim()) {
                isValid = false;
                document.getElementById('name').classList.add('is-invalid');
            }

            // Validate language
            if (!document.getElementById('selectedLanguage').value) {
                isValid = false;
                document.querySelector('#languageSelection').classList.add('is-invalid');
            }

            // Validate level
            if (!document.getElementById('selectedLevel').value) {
                isValid = false;
                document.querySelector('.level-options').classList.add('is-invalid');
            }

            // Validate photo
            if (!document.getElementById('photo').files.length) {
                isValid = false;
                document.querySelector('.file-upload').classList.add('is-invalid');
            }

            // Validate content
            if (!document.getElementById('text').value.trim()) {
                isValid = false;
                document.getElementById('text').classList.add('is-invalid');
            }

            if (!isValid) {
                e.preventDefault();
                // Scroll to first error
                const firstError = document.querySelector('.is-invalid');
                if (firstError) {
                    firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });
                }
            }
        });

        // Add event listeners to clear invalid state when user corrects
        document.getElementById('name').addEventListener('input', function () {
            this.classList.remove('is-invalid');
        });

        // Initialize with any existing errors
        document.addEventListener('DOMContentLoaded', function () {
            // Highlight any fields that already have errors
            const errorElements = document.querySelectorAll('.is-invalid');
            errorElements.forEach(el => {
                el.scrollIntoView({ behavior: 'smooth', block: 'center' });
            });
        });

        // Clear error state when user interacts with fields
        document.getElementById('name').addEventListener('input', function () {
            this.classList.remove('is-invalid');
        });

        // For language selection
        function selectLanguage(element, languageId) {
            document.getElementById('selectedLanguage').value = languageId;
            document.querySelectorAll('.language-option').forEach(el => el.classList.remove('selected'));
            element.classList.add('selected');
            document.getElementById('languageSelection').classList.remove('is-invalid');
        }

        // For level selection
        function selectLevel(element, level) {
            document.getElementById('selectedLevel').value = level;
            document.querySelectorAll('.level-option').forEach(el => el.classList.remove('selected'));
            element.classList.add('selected');
            document.querySelector('.level-options').classList.remove('is-invalid');
        }

        // For file upload
        document.getElementById('photo').addEventListener('change', function () {
            document.querySelector('.file-upload').classList.remove('is-invalid');
        });

        // For text editor
        document.getElementById('text').addEventListener('input', function () {
            this.classList.remove('is-invalid');
        });    </script>
@endsection