@extends('layouts.dashboard')

@section('content')
    <style>
        :root {
            --primary: #6a4cff;
            --primary-light: #7d62ff;
            --primary-dark: #5a3ee0;
            --secondary: #f8f9fa;
            --dark: #212529;
            --gray: #6c757d;
            --light-gray: #dee2e6;
            --success: #28a745;
            --warning: #ffc107;
            --danger: #dc3545;
            --white: #ffffff;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background-color: #f5f7fb;
            color: var(--dark);
            line-height: 1.6;
        }

        .container {
            padding: 2rem;
            background-color: white;
            border-radius: 12px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.12);
            width: 100%;
            margin: 0;
        }

        .user-header {
            display: flex;
            align-items: center;
            gap: 20px;
            margin-bottom: 30px;
            background: var(--white);
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        }

        .user-avatar {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            background-color: var(--primary);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 32px;
        }

        .user-info h1 {
            font-size: 32px;
            margin-bottom: 5px;
            color: var(--dark);
        }

        .user-info p {
            color: var(--gray);
            font-size: 16px;
        }

        .widgets-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 1.5rem;
            margin-bottom: 1rem;
        }

        .widget {
            background: white;
            border-radius: 12px;
            padding: 1.5rem;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.07);
            border: 1px solid #f0ebff;
            display: flex;
            align-items: center;
            gap: 1rem;
            transition: all 0.3s ease;
        }

        .widget:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(106, 76, 255, 0.15);
        }

        .widget-icon {
            width: 60px;
            height: 60px;
            border-radius: 12px;
            background: #f8f5ff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            color: #6a4cff;
        }

        .widget-content {
            flex: 1;
        }

        .widget-number {
            font-size: 1.75rem;
            font-weight: 700;
            color: #6a4cff;
            line-height: 1.2;
        }

        .widget-text {
            color: #718096;
            font-size: 0.9rem;
            font-weight: 500;
        }

        .languages-section {
            margin-bottom: 30px;
        }

        .section-title {
            font-size: 20px;
            margin-bottom: 20px;
            color: var(--dark);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .section-title i {
            color: var(--primary);
        }

        .languages-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 20px;
        }

        .language-card {
            background: var(--white);
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
            overflow: hidden;
            transition: transform 0.3s ease;
        }

        .language-card:hover {
            transform: translateY(-5px);
        }

        .language-header {
            padding: 15px 20px;
            background: var(--primary);
            color: white;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .language-flag {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            object-fit: cover;
        }

        .language-body {
            padding: 20px;
        }

        .progress-container {
            margin-bottom: 15px;
        }

        .progress-info {
            display: flex;
            justify-content: space-between;
            margin-bottom: 5px;
        }

        .progress-bar {
            height: 8px;
            background-color: #e9ecef;
            border-radius: 4px;
            overflow: hidden;
        }

        .progress-fill {
            height: 100%;
            background-color: var(--primary);
            border-radius: 4px;
        }

        .cards-stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 10px;
            margin-top: 15px;
        }

        .card-stat {
            text-align: center;
            padding: 10px;
            border-radius: 8px;
        }

        .card-stat.learning {
            background-color: rgba(255, 193, 7, 0.1);
            color: var(--warning);
        }

        .card-stat.review {
            background-color: rgba(0, 123, 255, 0.1);
            color: #007bff;
        }

        .card-stat.mastered {
            background-color: rgba(40, 167, 69, 0.1);
            color: var(--success);
        }

        .card-stat h4 {
            font-size: 18px;
            margin-bottom: 5px;
        }

        .card-stat p {
            font-size: 12px;
        }

        .view-cards-btn {
            display: block;
            width: 100%;
            padding: 10px;
            background-color: var(--primary);
            color: white;
            border: none;
            border-radius: 6px;
            text-align: center;
            cursor: pointer;
            transition: background-color 0.3s;
            margin-top: 15px;
            text-decoration: none;
        }

        .view-cards-btn:hover {
            background-color: var(--primary-dark);
        }

        .cards-section {
            display: none;
            margin-top: 30px;
        }

        .cards-section.active {
            display: block;
        }

        .cards-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 20px;
            margin-top: 20px;
        }

        .vocab-card {
            background: var(--white);
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
            padding: 20px;
            position: relative;
            transition: transform 0.3s ease;
        }

        .vocab-card:hover {
            transform: translateY(-5px);
        }

        .card-status {
            position: absolute;
            top: 10px;
            right: 10px;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        .status-learning {
            background-color: rgba(255, 193, 7, 0.1);
            color: var(--warning);
        }

        .status-review {
            background-color: rgba(0, 123, 255, 0.1);
            color: #007bff;
        }

        .status-mastered {
            background-color: rgba(40, 167, 69, 0.1);
            color: var(--success);
        }

        .vocab-word {
            font-size: 20px;
            font-weight: 600;
            margin-bottom: 5px;
        }

        .vocab-translation {
            font-size: 16px;
            color: var(--gray);
            margin-bottom: 10px;
        }

        .vocab-example {
            font-size: 14px;
            font-style: italic;
            color: var(--gray);
            border-left: 3px solid var(--primary);
            padding-left: 10px;
            margin-top: 10px;
        }

        .card-meta {
            display: flex;
            justify-content: space-between;
            margin-top: 15px;
            font-size: 12px;
            color: var(--gray);
        }

        .back-btn {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 8px 15px;
            background-color: var(--light-gray);
            color: var(--dark);
            border: none;
            border-radius: 6px;
            cursor: pointer;
            margin-bottom: 20px;
            text-decoration: none;
        }

        .back-btn:hover {
            background-color: #d1d5db;
        }

        @media (max-width: 768px) {

            .languages-grid,
            .cards-grid {
                grid-template-columns: 1fr;
            }

            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }
    </style>

    <div class="container">
        <div class="user-header">
            <div class="user-avatar">{{$admin->name[0]}}</div>
            <div class="user-info">
                <h1>{{ $admin->name }}</h1>
            </div>
        </div>

        <div class="widgets-grid">
            <div class="widget">
                <div class="widget-icon">
                    <i class="fas fa-users"></i>
                </div>
                <div class="widget-content">
                    <div class="widget-number">{{ $totalMaterials }}</div>
                    <div class="widget-text">Total Materials</div>
                </div>
            </div>

            <div class="widget">
                <div class="widget-icon">
                    <i class="fas fa-box"></i>
                </div>
                <div class="widget-content">
                    <div class="widget-number">{{ $totalVideos }}</div>
                    <div class="widget-text">Total Videos</div>
                </div>
            </div>

            <div class="widget">
                <div class="widget-icon">
                    <i class="fas fa-file-alt"></i>
                </div>
                <div class="widget-content">
                    <div class="widget-number">{{ $totalDecks }}</div>
                    <div class="widget-text">Total Decks</div>
                </div>
            </div>

            <div class="widget">
                <div class="widget-icon">
                    <i class="fas fa-file-alt"></i>
                </div>
                <div class="widget-content">
                    <div class="widget-number">{{ $totalArticles }}</div>
                    <div class="widget-text">Total Articles</div>
                </div>
            </div>
        </div>

        <div class="languages-section">
            <h2 class="section-title"><i class="fas fa-globe"></i>Spoken Languages</h2>
            <div class="languages-grid">
                @foreach($languageStats as $language)
                    <div class="language-card">
                        <div class="language-header">
                            <img src={{ $language->image }} class="language-flag"
                                alt="{{ $language->name }} Flag">
                            <h3>{{ $language->name }}</h3>
                        </div>
                        <div class="language-body">
                            <div class="cards-stats">
                                <div class="card-stat learning">
                                    <h4>{{ $language->videos_count }}</h4>
                                    <p>Videos</p>
                                </div>
                                <div class="card-stat review">
                                    <h4>{{ $language->decks_count }}</h4>
                                    <p>Decks</p>
                                </div>
                                <div class="card-stat mastered">
                                    <h4>{{ $language->articles_count }}</h4>
                                    <p>Articles</p>
                                </div>
                            </div>

                            <form action="{{ route('admin.language.materials', [$admin->id, $language->id]) }}"
                                method="get">
                                <button type="submit" class="view-cards-btn">View Materials</button>
                            </form>
                        </div>
                    </div>
                @endforeach

            </div>
        </div>
    </div>
@endsection