@extends('layouts.dashboard')

@section('content')
    <style>
        /* Deck Container */
        .deck-container {
            padding: 2rem;
            background-color: white;
            border-radius: 12px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.12);
            width: 100%;
        }

        /* Header Section */
        .deck-header {
            margin-bottom: 2rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid #f0ebff;
        }

        .deck-title {
            color: #6a4cff;
            font-weight: 700;
            font-size: 2rem;
            margin-bottom: 1rem;
        }

        .deck-meta {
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
            gap: 1.5rem;
            margin-bottom: 1.5rem;
        }

        .language-flag {
            width: 40px;
            height: 30px;
            border-radius: 4px;
            object-fit: cover;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.1);
        }

        .language-label {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        /* Deck Cover Image */
        .deck-cover {
            width: 100%;
            max-width: 400px;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            margin-bottom: 2rem;
            border: 1px solid #f0ebff;
        }

        /* Difficulty Level */
        .level-badge {
            display: inline-block;
            padding: 0.25rem 0.75rem;
            border-radius: 20px;
            font-weight: 600;
            font-size: 0.875rem;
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

        /* Cards Section */
        .cards-section {
            margin-top: 2rem;
        }

        .cards-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
        }

        .cards-title {
            color: #6a4cff;
            font-weight: 600;
            font-size: 1.5rem;
        }

        .cards-count {
            background-color: #f0ebff;
            color: #6a4cff;
            padding: 0.25rem 0.75rem;
            border-radius: 20px;
            font-size: 0.875rem;
        }

        .cards-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 1.5rem;
        }

        .card-item {
            padding: 1.5rem;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            background-color: white;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .card-item:hover {
            transform: translateY(-3px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            border-color: #6a4cff;
        }

        .card-content {
            margin-bottom: 1rem;
        }

        .card-word {
            font-size: 1.25rem;
            font-weight: 600;
            color: #2d3748;
            margin-bottom: 0.5rem;
        }

        .card-translation {
            font-size: 1rem;
            color: #4a5568;
            padding-left: 1rem;
            border-left: 3px solid #6a4cff;
        }

        .card-example {
            margin-top: 1rem;
            padding: 0.75rem;
            background-color: #f8f5ff;
            border-radius: 6px;
            font-size: 0.875rem;
            color: #4a5568;
            border-left: 3px solid #a78bfa;
        }

        /* Action Buttons */
        .deck-actions {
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

        /* Empty State */
        .empty-state {
            grid-column: 1 / -1;
            text-align: center;
            padding: 3rem;
            color: #718096;
        }

        /* Responsive Adjustments */
        @media (max-width: 768px) {
            .cards-grid {
                grid-template-columns: 1fr;
            }

            .deck-actions {
                flex-direction: column;
            }

            .btn {
                width: 100%;
                justify-content: center;
            }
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
    </style>

    <div class="deck-container">
        <div class="deck-header">
            <h1 class="deck-title">
                {{ $material->name }}
                <span class="level-badge level-{{ $material->level }}">
                    {{ ucfirst($material->level) }}
                </span>
            </h1>

            <div class="deck-meta">
                <div class="meta-item">
                    <i class="far fa-user"></i>
                    {{ $material->user->name }}
                </div>
                <div class="meta-item">
                    <i class="far fa-calendar-alt"></i>
                    {{ $material->created_at->format('M d, Y') }}
                </div>
                <div class="meta-item">
                    <i class="far fa-copy"></i>
                    {{ $material->material_cards->count() }} cards
                </div>
            </div>

            <div class="language-display">
                <div class="language-label">
                    <img src="{{ $material->motherLanguage->image }}"
                        alt="{{ $material->motherLanguage->name }}" class="language-flag">
                </div>
                ➡️
                <div class="language-label">
                    <img src="{{ $material->foreignLanguage->image }}"
                        alt="{{ $material->foreignLanguage->name }}" class="language-flag">
                </div>
            </div>
        </div>

        @if($material->photo)
            <img src="{{ asset('storage/' . $material->photo) }}" alt="{{ $material->name }}" class="deck-cover">
        @endif

        <div class="cards-section">
            <div class="cards-header">
                <h2 class="cards-title">Deck Cards</h2>
                <span class="cards-count">{{ $material->material_cards->count() }} cards</span>
            </div>

            @if($material->material_cards->count() > 0)
                <table class="user-table">
                    <thead>
                        <tr>
                            <th style="border-top-left-radius: 8px">Foreign Language</th>
                            <th>Mother Language</th>
                            <th style="border-top-right-radius: 8px">Example</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($material->material_cards as $card)
                            <tr>
                                <td>{{ $card->flanguage_word }}</td>
                                <td>{{ $card->mlanguage_word }}</td>
                                <td>{{ $card->example }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <div class="empty-state">
                    <i class="fas fa-cards-blank fa-3x mb-3" style="color: #e2e8f0;"></i>
                    <h3>No Cards in This Deck</h3>
                    <p>This deck doesn't contain any cards yet.</p>
                </div>
            @endif
        </div>

        <div class="deck-actions">
            <a href="{{ route('decks') }}" class="btn btn-outline">
                <i class="fas fa-arrow-left"></i> Back to Decks
            </a>
            <form action="{{route('deck.edit', $material->id)}}" method="get">
                <button type="submit" class="btn btn-primary">Edit Deck</button>
            </form>
        </div>
    </div>
@endsection