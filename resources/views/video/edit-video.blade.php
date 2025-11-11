@extends('layouts.dashboard')

@section('content')
    <style>
        /* Edit Form Container */
        .edit-container {
            padding: 2rem;
            background-color: white;
            border-radius: 12px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.12);
            width: 100%;
            max-width: 100%;
            margin: 0 auto;
        }

        .edit-header {
            margin-bottom: 2rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid #f0ebff;
        }

        .edit-title {
            color: #6a4cff;
            font-weight: 700;
            font-size: 1.75rem;
            margin: 0;
        }

        /* Form Styles */
        .edit-form {
            display: grid;
            gap: 1.5rem;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }

        .form-label {
            color: #4a5568;
            font-weight: 600;
            font-size: 0.875rem;
        }

        .form-select,
        .form-input {
            padding: 0.75rem 1rem;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            font-size: 0.875rem;
            width: 100%;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .form-select:focus,
        .form-input:focus {
            border-color: #6a4cff;
            box-shadow: 0 0 0 3px rgba(106, 76, 255, 0.1);
            outline: none;
        }

        /* Video Preview */
        .video-preview {
            margin-bottom: 1.5rem;
        }

        .video-thumbnail-container {
            display: flex;
            justify-content: center;
            margin-bottom: 1.5rem;
        }

        .video-thumbnail {
            position: relative;
            width: 100%;
            max-width: 500px;
            aspect-ratio: 16/9;
            background-color: #f8f5ff;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease;
        }

        .thumbnail-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        /* Responsive adjustments */
        @media (max-width: 768px) {
            .video-thumbnail {
                border-radius: 8px;
            }

            .play-icon {
                width: 50px;
                height: 50px;
                font-size: 1.2rem;
            }
        }

        .video-info {
            margin-bottom: 1rem;
        }

        .video-title {
            font-size: 1.25rem;
            font-weight: 600;
            color: #2d3748;
            margin-bottom: 0.5rem;
        }

        .video-meta {
            display: flex;
            gap: 1rem;
            color: #718096;
            font-size: 0.875rem;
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

        /* Buttons */
        .button-group {
            display: flex;
            gap: 1rem;
            margin-top: 1rem;
            justify-content: flex-end;
            /* Align buttons to the right */
        }

        .save-button {
            padding: 0.75rem 1.5rem;
            background-color: #6a4cff;
            color: white;
            border: none;
            border-radius: 8px;
            font-weight: 500;
            font-size: 0.875rem;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .save-button:hover {
            background-color: #5a3ce6;
        }

        .cancel-button {
            padding: 0.75rem 1.5rem;
            background-color: white;
            color: #4a5568;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            font-weight: 500;
            font-size: 0.875rem;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            text-decoration: none;
            display: inline-block;
            text-align: center;
        }

        .cancel-button:hover {
            border-color: #6a4cff;
            color: #6a4cff;
        }

        /* Current Selection Indicators */
        .current-selection {
            background-color: #f8f5ff;
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 1.5rem;
        }

        .selection-title {
            font-weight: 600;
            color: #6a4cff;
            margin-bottom: 0.5rem;
        }

        .selection-item {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            margin-bottom: 0.5rem;
        }

        .selection-flag {
            width: 20px;
            height: 15px;
            border-radius: 2px;
        }

        .selection-level {
            display: inline-block;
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
    </style>

    <div class="edit-container">
        <div class="edit-header">
            <h1 class="edit-title">Edit Video</h1>
        </div>

        <!-- Video Preview Section -->
        <div class="video-preview">
            <div class="video-thumbnail-container">
                <div class="video-thumbnail">
                    <img src="{{ $video->photo ? $video->photo : asset('images/video-placeholder.jpg') }}"
                        alt="{{ $video->name }}" class="thumbnail-image">
                    <div class="play-icon">
                        <i class="fas fa-play"></i>
                    </div>
                </div>
            </div>
            <div class="video-info">
                <h2 class="video-title">{{ $video->name }}</h2>
                <div class="video-meta">
                    <span><i class="far fa-clock"></i> {{ $video->duration }} min</span>
                    @if($video->rate)
                        <div class="material-rating">
                            @for($i = 1; $i <= 5; $i++)
                                @php
                                    if ($video->rate >= $i) {
                                        $iconClass = 'fas fa-star';
                                    } elseif ($video->rate >= ($i - 0.5)) {
                                        $iconClass = 'fas fa-star-half-alt';
                                    } else {
                                        $iconClass = 'far fa-star';
                                    }
                                @endphp
                                <i class="{{ $iconClass }} star"></i>
                            @endfor
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Current Selection -->
        <div class="current-selection">
            <h3 class="selection-title">Current Settings</h3>
            <div class="selection-item">
                <img src="{{ asset('storage/' . $video->foreignLanguage->image) }}" class="selection-flag">
                <span>Language: {{ $video->foreignLanguage->name }}</span>
            </div>
            <div class="selection-item">
                <span class="selection-level level-{{ $video->level }}">{{ ucfirst($video->level) }}</span>
                <span>Difficulty Level</span>
            </div>
        </div>

        <!-- Edit Form -->
        <form action="{{ route('video.update', $video->id) }}" method="POST" class="edit-form">
            @csrf
            @method('POST')

            <div class="form-group">
                <label for="language" class="form-label">Change Language</label>
                <select name="language_id" id="language" class="form-select" required>
                    @if (Auth::user()->role === 'super-admin')
                        @foreach($languages as $language)
                            <option value="{{ $language->id }}" {{ $video->flanguage_id == $language->id ? 'selected' : '' }}>
                                {{ $language->name }}
                            </option>
                        @endforeach
                    @else
                        @foreach(Auth::user()->spokenLanguages as $language)
                            <option value="{{ $language->id }}" {{ $video->flanguage_id == $language->id ? 'selected' : '' }}>
                                {{ $language->name }}
                            </option>
                        @endforeach
                        <option value="{{ Auth::user()->primaryLanguage->id }}" {{ $video->flanguage_id == Auth::user()->primaryLanguage->id ? 'selected' : '' }}>
                            {{ Auth::user()->primaryLanguage->name }}
                        </option>
                    @endif
                </select>
            </div>

            <div class="form-group">
                <label for="level" class="form-label">Change Difficulty Level</label>
                <select name="level" id="level" class="form-select" required>
                    <option value="easy" {{ $video->level == 'easy' ? 'selected' : '' }}>Easy</option>
                    <option value="medium" {{ $video->level == 'medium' ? 'selected' : '' }}>Medium</option>
                    <option value="hard" {{ $video->level == 'hard' ? 'selected' : '' }}>Hard</option>
                </select>
            </div>

            <div class="button-group">
                <a href="{{ route('videos') }}" class="cancel-button">Cancel</a>
                <button type="submit" class="save-button">Save Changes</button>
            </div>
        </form>
    </div>
@endsection