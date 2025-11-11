@extends('layouts.dashboard')

@section('content')
    <style>
        /* Video Container */
        .video-container {
            padding: 2rem;
            background-color: white;
            border-radius: 12px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.12);
            width: 100%;
            max-width: 100%;
            margin: 0 auto;
        }

        .video-header {
            margin-bottom: 2rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid #f0ebff;
        }

        .video-title {
            color: #6a4cff;
            font-weight: 700;
            font-size: 1.75rem;
            margin: 0;
        }

        /* Search Section */
        .search-section {
            margin-bottom: 2rem;
        }

        .search-form {
            display: flex;
            gap: 1rem;
            margin-bottom: 1rem;
        }

        .search-input {
            flex-grow: 1;
            padding: 0.75rem 1rem;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            font-size: 1rem;
        }

        .search-input:focus {
            border-color: #6a4cff;
            outline: none;
            box-shadow: 0 0 0 3px rgba(106, 76, 255, 0.1);
        }

        .search-button {
            padding: 0.75rem 1.5rem;
            background-color: #6a4cff;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .search-button:hover {
            background-color: #5a3ce6;
        }

        /* Video Preview */
        .video-preview {
            display: none;
            margin-bottom: 2rem;
        }

        .video-thumbnail {
            width: 50%;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            margin-bottom: 1rem;
        }

        .video-details {
            margin-bottom: 1.5rem;
        }

        .video-detail {
            display: flex;
            margin-bottom: 0.5rem;
        }

        .detail-label {
            font-weight: 600;
            color: #4a5568;
            min-width: 100px;
        }

        /* Language Selection */
        .language-selection {
            margin-bottom: 1.5rem;
        }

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
            margin: 1.5rem 0;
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

        /* Form Actions */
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
        }

        .btn-outline {
            border: 1px solid #e2e8f0;
            background-color: white;
            color: #4a5568;
        }

        .btn-outline:hover {
            background-color: #f8f9fa;
        }

        /* Status Messages */
        .status-message {
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 1rem;
            display: none;
        }

        .status-error {
            background-color: #fff5f5;
            border-left: 4px solid #e53e3e;
            color: #e53e3e;
        }

        .status-success {
            background-color: #f0fff4;
            border-left: 4px solid #38a169;
            color: #38a169;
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

    <div class="video-container">
        <div class="video-header">
            <h1 class="video-title">Add Video Material</h1>
        </div>

        <form id="videoForm" action="{{ route('video.store') }}" method="POST">
            @csrf
            <input type="hidden" name="type" value="video">
            <input type="hidden" name="video_id" id="videoId">
            <input type="hidden" name="photo" id="videoThumbnail">
            <input type="hidden" name="duration" id="videoDuration">
            <input type="hidden" name="name" id="videoTitle">

            <div class="search-section">
                <div class="search-form">
                    <input type="text" id="youtubeUrl" class="search-input"
                        placeholder="Enter YouTube video URL (e.g., https://www.youtube.com/watch?v=VIDEO_ID)" required>
                    <button type="button" id="searchButton" class="search-button">
                        <i class="fas fa-search"></i> Fetch Video
                    </button>
                </div>
                <div id="statusMessage" class="status-message"></div>
            </div>

            <div id="videoPreview" class="video-preview">
                <img id="thumbnailImage" class="video-thumbnail" src="" alt="Video thumbnail">

                <div class="video-details">
                    <div class="video-detail">
                        <span class="detail-label">Title:</span>
                        <span id="titleText"></span>
                    </div>
                    <div class="video-detail">
                        <span class="detail-label">Duration:</span>
                        <span id="durationText"></span>
                    </div>
                </div>
            </div>

            <div class="language-selection">
                <label class="form-label">Video Language</label>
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

            <div class="level-selection">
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

            <div class="form-actions">
                <a href="{{ route('videos') }}" class="btn btn-outline">Cancel</a>
                <button type="submit" id="submitButton" class="btn btn-primary" disabled>
                    <i class="fas fa-save"></i> Save Video
                </button>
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

        // YouTube URL processing
        document.getElementById('searchButton').addEventListener('click', function () {
            const url = document.getElementById('youtubeUrl').value.trim();
            const statusDiv = document.getElementById('statusMessage');
            const videoId = extractYouTubeId(url);

            if (!videoId) {
                showStatus('Please enter a valid YouTube URL', 'error');
                return;
            }

            // Show loading state
            this.disabled = true;
            this.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Processing...';

            // Replace with your actual API key
            const API_KEY = 'YOUR_API_KEY_HERE';

            // Using YouTube Data API v3
            fetch(`https://www.googleapis.com/youtube/v3/videos?id=${videoId}&key=${'AIzaSyDQqssQKpEz6hRl_Vx-UBXFTc55IvVdAI0'}&part=snippet,contentDetails,statistics`)
                .then(response => {
                    if (!response.ok) throw new Error('Failed to fetch video details');
                    return response.json();
                })
                .then(data => {
                    if (!data.items || data.items.length === 0) {
                        throw new Error('Video not found');
                    }

                    const video = data.items[0];
                    const snippet = video.snippet;
                    const contentDetails = video.contentDetails;

                    // Convert ISO 8601 duration to readable format
                    const duration = convertISO8601Duration(contentDetails.duration);

                    // Display video info
                    document.getElementById('videoPreview').style.display = 'block';
                    document.getElementById('thumbnailImage').src = snippet.thumbnails.high.url;
                    document.getElementById('titleText').textContent = snippet.title;
                    document.getElementById('durationText').textContent = duration;

                    // Set hidden form values
                    document.getElementById('videoId').value = videoId;
                    document.getElementById('videoThumbnail').value = snippet.thumbnails.high.url;
                    document.getElementById('videoTitle').value = snippet.title;
                    document.getElementById('videoDuration').value = contentDetails.duration; //

                    // Enable submit button
                    document.getElementById('submitButton').disabled = false;

                    showStatus('Video information fetched successfully', 'success');
                })
                .catch(error => {
                    showStatus('Error: ' + error.message, 'error');
                    console.error(error);
                })
                .finally(() => {
                    this.disabled = false;
                    this.innerHTML = '<i class="fas fa-search"></i> Fetch Video';
                });
        });

        // Helper function to convert ISO 8601 duration to readable format
        function convertISO8601Duration(duration) {
            const match = duration.match(/PT(\d+H)?(\d+M)?(\d+S)?/);
            if (!match) return 'N/A';

            const hours = (match[1] ? parseInt(match[1]) : 0);
            const minutes = (match[2] ? parseInt(match[2]) : 0);
            const seconds = (match[3] ? parseInt(match[3]) : 0);

            let result = [];
            if (hours > 0) result.push(`${hours}h`);
            if (minutes > 0) result.push(`${minutes}m`);
            if (seconds > 0 || result.length === 0) result.push(`${seconds}s`);

            return result.join(' ');
        }

        function extractYouTubeId(url) {
            const regExp = /^.*(youtu.be\/|v\/|u\/\w\/|embed\/|watch\?v=|&v=)([^#&?]*).*/;
            const match = url.match(regExp);
            return (match && match[2].length === 11) ? match[2] : null;
        }

        function showStatus(message, type) {
            const statusDiv = document.getElementById('statusMessage');
            statusDiv.textContent = message;
            statusDiv.className = `status-message status-${type}`;
            statusDiv.style.display = 'block';
        }
    </script>
@endsection