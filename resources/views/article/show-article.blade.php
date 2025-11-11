@extends('layouts.dashboard')

@section('content')
    <style>
        /* Article Container */
        .article-detail-container {
            padding: 2rem;
            background-color: white;
            border-radius: 12px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.12);
            width: 100%;
            max-width: none;
        }

        /* Header Section */
        .article-header {
            margin-bottom: 2rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid #f0ebff;
        }

        .article-title {
            color: #6a4cff;
            font-weight: 700;
            font-size: 2rem;
            margin-bottom: 1rem;
        }

        .article-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 1.5rem;
            margin-bottom: 1rem;
            color: #718096;
        }

        .meta-item {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        /* Language Display */
        .language-display {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-bottom: 1.5rem;
        }

        .language-flag {
            width: 40px;
            height: 30px;
            border-radius: 4px;
            object-fit: cover;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.1);
        }

        /* Featured Image - Updated Styles */
        .featured-image-container {
            margin-bottom: 2rem;
            text-align: center;
        }

        .featured-image {
            max-width: 80%;
            max-height: 400px;
            object-fit: contain;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            border: 1px solid #f0ebff;
        }

        /* Content Section */
        .article-content {
            line-height: 1.6;
            font-size: 1.1rem;
            color: #4a5568;
            max-width: 900px;
            margin: 0 auto;
        }

        .article-content p {
            margin-bottom: 1.5rem;
        }

        .article-content img {
            max-width: 100%;
            height: auto;
            border-radius: 8px;
            margin: 1rem 0;
            border: 1px solid #f0ebff;
        }

        /* Difficulty Level */
        .level-badge {
            display: inline-block;
            padding: 0.25rem 0.75rem;
            border-radius: 20px;
            font-weight: 600;
            font-size: 0.875rem;
            margin-left: 0.5rem;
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

        /* Action Buttons - Updated Alignment */
        .article-actions {
            display: flex;
            justify-content: flex-end;
            gap: 1rem;
            margin-top: 2rem;
            padding-top: 2rem;
            border-top: 1px solid #f0ebff;
        }

        .btn {
            padding: 0.75rem 1.5rem;
            border-radius: 8px;
            font-weight: 500;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .btn-primary {
            background-color: #6a4cff;
            color: white;
            border: none;
        }

        .btn-primary:hover {
            background-color: #5a3ce6;
            transform: translateY(-1px);
        }

        .btn-outline {
            border: 1px solid #e2e8f0;
            background-color: white;
            color: #4a5568;
        }

        .btn-outline:hover {
            background-color: #f8f9fa;
            transform: translateY(-1px);
        }
    </style>

    <div class="article-detail-container">
        <div class="article-header">
            <h1 class="article-title">
                {{ $material->name }}
                <span class="level-badge level-{{ $material->level }}">
                    {{ ucfirst($material->level) }}
                </span>
            </h1>

            <div class="article-meta">
                <div class="meta-item">
                    <i class="far fa-user"></i>
                    {{ $material->user->name }}
                </div>
                <div class="meta-item">
                    <i class="far fa-calendar-alt"></i>
                    {{ $material->created_at->format('M d, Y') }}
                </div>
                <div class="meta-item">
                    <i class="far fa-clock"></i>
                    {{ $material->duration }} min read
                </div>
            </div>

            <div class="language-display">
                <div>
                    <img src="{{ $material->foreignLanguage->image }}"
                        alt="{{ $material->foreignLanguage->name }}" class="language-flag">
                    <span>{{ $material->foreignLanguage->name }}</span>
                </div>
            </div>
        </div>

        @if($material->photo)
            <div class="featured-image-container">
                <img src="{{ asset('storage/' . $material->photo) }}" alt="{{ $material->name }}" class="featured-image">
            </div>
        @endif

        <div class="article-content">
            {!! $material->text !!}
        </div>

        <div class="article-actions">
            <a href="{{ route('articles') }}" class="btn btn-outline">
                <i class="fas fa-arrow-left"></i> Back to Articles
            </a>
            <a href="{{route('article.edit', $material->id)}}" class="btn btn-primary">
                <i class="fas fa-edit"></i> Edit Article
            </a>
        </div>
    </div>
@endsection