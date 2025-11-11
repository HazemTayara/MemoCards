@extends('layouts.dashboard')

@section('content')
    <style>
        /* Deck Edit Styles */
        .deck-container {
            padding: 2rem;
            background-color: white;
            border-radius: 12px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.12);
            border: 1px solid #f0ebff;
            margin-bottom: 2rem;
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

        .card-container {
            margin-top: 2rem;
            border-top: 1px solid #f0ebff;
            padding-top: 2rem;
        }

        /* Table Styles */
        .cards-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 1.5rem;
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
        }

        .cards-table th {
            background-color: #f8f5ff;
            padding: 1rem;
            text-align: left;
            font-weight: 600;
            color: #6a4cff;
            border-bottom: 2px solid #f0ebff;
        }

        .cards-table td {
            padding: 1rem;
            border-bottom: 1px solid #f0ebff;
            vertical-align: top;
        }

        .cards-table tr:last-child td {
            border-bottom: none;
        }

        .cards-table tr:hover {
            background-color: #faf9ff;
        }

        .table-input {
            width: 100%;
            padding: 0.5rem;
            border: 1px solid #e2e8f0;
            border-radius: 4px;
            font-size: 0.875rem;
            transition: all 0.2s ease;
        }

        .table-input:focus {
            border-color: #6a4cff;
            box-shadow: 0 0 0 2px rgba(106, 76, 255, 0.1);
            outline: none;
        }

        .action-cell {
            width: 120px;
            text-align: center;
        }

        /* Form Styles */
        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-label {
            display: block;
            margin-bottom: 0.5rem;
            color: #4a5568;
            font-weight: 600;
            font-size: 0.875rem;
        }

        .form-control {
            width: 100%;
            padding: 0.75rem 1rem;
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

        .form-row {
            display: flex;
            gap: 1.5rem;
            margin-bottom: 1.5rem;
        }

        .form-col {
            flex: 1;
        }

        /* Button Styles */
        .btn {
            padding: 0.75rem 1.5rem;
            border-radius: 8px;
            font-weight: 500;
            font-size: 1rem;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .btn-primary {
            background-color: #6a4cff;
            color: white;
            border: none;
        }

        .btn-primary:hover {
            background-color: #5a3ce6;
            transform: translateY(-2px);
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .btn-secondary {
            background-color: white;
            color: #4a5568;
            border: 1px solid #e2e8f0;
        }

        .btn-secondary:hover {
            background-color: #f8f9fa;
            border-color: black;
            color: black;
            transform: translateY(-2px);
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .btn-danger {
            background-color: #ff4c4c;
            color: white;
            border: none;
            padding: 0.5rem 1rem;
            font-size: 0.875rem;
        }

        .btn-danger:hover {
            background-color: #e63c3c;
            transform: translateY(-2px);
        }

        .btn-sm {
            padding: 0.4rem 0.8rem;
            font-size: 0.875rem;
        }

        /* Image preview styles */
        .image-preview-container {
            position: relative;
            max-width: 300px;
            margin-bottom: 1.5rem;
        }

        .deck-image {
            max-width: 100%;
            border-radius: 8px;
            border: 1px solid #e2e8f0;
        }

        /* Language flag styles */
        .language-flag {
            width: 24px;
            height: 18px;
            border-radius: 2px;
            object-fit: cover;
            margin-right: 8px;
            box-shadow: 0 0 1px rgba(0, 0, 0, 0.2);
            vertical-align: middle;
        }

        .language-option {
            display: flex;
            align-items: center;
        }

        /* New card form styles */
        .new-card-form {
            background-color: #f8f5ff;
            border-radius: 8px;
            padding: 1.5rem;
            margin-bottom: 1.5rem;
            border: 1px dashed #6a4cff;
        }

        .new-card-fields {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr auto;
            gap: 1rem;
            align-items: end;
        }

        @media (max-width: 968px) {
            .new-card-fields {
                grid-template-columns: 1fr 1fr;
            }
        }

        @media (max-width: 576px) {
            .new-card-fields {
                grid-template-columns: 1fr;
                gap: 1rem;
                align-items: stretch;
                flex-direction: column;
            }

            .cards-table {
                display: block;
                overflow-x: auto;
            }

            .cards-table th,
            .cards-table td {
                min-width: 150px;
            }

            .action-cell {
                min-width: 120px;
            }
        }
    </style>

    <div class="deck-container">
        <div class="deck-header">
            <h1 class="deck-title">Edit Deck: {{ $deck->name }}</h1>
        </div>

        <form method="POST" action="{{ route('deck.update', $deck->id) }}" enctype="multipart/form-data" id="deckForm">
            @csrf
            @method('POST')

            <!-- Deck Properties -->
            <div class="form-group">
                <label class="form-label">Deck Name</label>
                <input type="text" name="name" class="form-control" value="{{ old('name', $deck->name) }}" required>
            </div>

            <div class="form-row">
                <div class="form-col">
                    <div class="form-group">
                        <label class="form-label">Mother Language</label>
                        <select id="motherLanguage" name="mlanguage_id" class="form-control" required>
                            @foreach($languages as $language)
                                <option value="{{ $language->id }}" {{ $deck->mlanguage_id == $language->id ? 'selected' : '' }}>
                                    {{ $language->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="form-col">
                    <div class="form-group">
                        <label class="form-label">Foreign Language</label>
                        <select id="foreignLanguage" name="flanguage_id" class="form-control" required>
                            @foreach($languages as $language)
                                <option value="{{ $language->id }}" {{ $deck->flanguage_id == $language->id ? 'selected' : '' }}>
                                    {{ $language->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Difficulty Level</label>
                <select name="level" class="form-control" required>
                    <option value="easy" {{ $deck->level == 'easy' ? 'selected' : '' }}>Easy</option>
                    <option value="medium" {{ $deck->level == 'medium' ? 'selected' : '' }}>Medium</option>
                    <option value="hard" {{ $deck->level == 'hard' ? 'selected' : '' }}>Hard</option>
                </select>
            </div>

            <!-- Deck Image -->
            <div class="form-group">
                <label class="form-label">Deck Image</label>
                @if($deck->photo)
                    <div class="image-preview-container">
                        <img src="{{ asset('storage/' . $deck->photo) }}" class="deck-image">
                    </div>
                @endif
                <input type="file" name="photo" class="form-control">
            </div>

            <!-- Cards Section -->
            <div class="card-container">
                <h3 style="color: #6a4cff; margin-bottom: 1.5rem;">Cards</h3>

                <!-- New Card Form -->
                <div class="new-card-form">
                    <h4 style="margin-top: 0; color: #6a4cff;">Add New Card</h4>
                    <div class="new-card-fields">
                        <div class="form-group">
                            <label class="form-label">Foreign Word</label>
                            <input type="text" id="new-flanguage-word" class="form-control"
                                placeholder="Enter foreign word">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Mother Language Word</label>
                            <input type="text" id="new-mlanguage-word" class="form-control" placeholder="Enter translation">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Example Sentence (Optional)</label>
                            <input type="text" id="new-example" class="form-control" placeholder="Enter example sentence">
                        </div>
                        <div class="form-group">
                            <button type="button" id="add-card" class="btn btn-primary" style="height: fit-content;">
                                <i class="fas fa-plus"></i> Add Card
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Cards Table -->
                <table class="cards-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Foreign Word</th>
                            <th>Mother Language Word</th>
                            <th>Example Sentence</th>
                            <th class="action-cell">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="cards-table-body">
                        @foreach($deck->material_cards as $index => $card)
                            <tr data-card-id="{{ $card->id }}">
                                <td>{{ $index + 1 }}</td>
                                <td>
                                    <input type="text" name="cards[{{ $index }}][flanguage_word]" class="table-input"
                                        value="{{ $card->flanguage_word }}" required>
                                    <input type="hidden" name="cards[{{ $index }}][id]" value="{{ $card->id }}">
                                </td>
                                <td>
                                    <input type="text" name="cards[{{ $index }}][mlanguage_word]" class="table-input"
                                        value="{{ $card->mlanguage_word }}" required>
                                </td>
                                <td>
                                    <input type="text" name="cards[{{ $index }}][example]" class="table-input"
                                        value="{{ $card->example }}">
                                </td>
                                <td class="action-cell">
                                    <button type="button" class="btn btn-danger btn-sm remove-card"
                                        data-card-id="{{ $card->id }}">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="form-group" style="margin-top: 2rem; display: flex; gap: 1rem;">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Update Deck
                </button>
                <a href="{{ route('decks') }}" class="btn btn-secondary">
                    Cancel
                </a>
            </div>
        </form>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const mlanguageSelect = document.getElementById('motherLanguage');
            const flanguageSelect = document.getElementById('foreignLanguage');

            // Store original options
            const mlanguageOptions = Array.from(mlanguageSelect.options);
            const flanguageOptions = Array.from(flanguageSelect.options);

            function updateOptions() {
                const selectedMLanguage = mlanguageSelect.value;
                const selectedFLanguage = flanguageSelect.value;

                // Clear current options
                mlanguageSelect.innerHTML = '';
                flanguageSelect.innerHTML = '';

                // Populate options for Mother Language
                mlanguageOptions.forEach(option => {
                    // Exclude the language selected in Foreign Language
                    if (option.value !== selectedFLanguage) {
                        mlanguageSelect.appendChild(option.cloneNode(true));
                    }
                });

                // Populate options for Foreign Language
                flanguageOptions.forEach(option => {
                    // Exclude the language selected in Mother Language
                    if (option.value !== selectedMLanguage) {
                        flanguageSelect.appendChild(option.cloneNode(true));
                    }
                });

                // Re-select previous selections if still available
                if (Array.from(mlanguageSelect.options).some(opt => opt.value === selectedMLanguage)) {
                    mlanguageSelect.value = selectedMLanguage;
                }
                if (Array.from(flanguageSelect.options).some(opt => opt.value === selectedFLanguage)) {
                    flanguageSelect.value = selectedFLanguage;
                }
            }

            // Add event listeners
            mlanguageSelect.addEventListener('change', updateOptions);
            flanguageSelect.addEventListener('change', updateOptions);

            // Initialize options on page load
            updateOptions();

            // Card management
            let cardIndex = {{ count($deck->material_cards) }};
            const cardsTableBody = document.getElementById('cards-table-body');

            // Add new card
            document.getElementById('add-card').addEventListener('click', function () {
                const foreignWord = document.getElementById('new-flanguage-word').value.trim();
                const motherWord = document.getElementById('new-mlanguage-word').value.trim();
                const example = document.getElementById('new-example').value.trim();

                if (!foreignWord || !motherWord) {
                    alert('Please enter both foreign word and mother language word');
                    return;
                }

                const newRow = document.createElement('tr');
                newRow.innerHTML = `
                        <td>${cardIndex + 1}</td>
                        <td>
                            <input type="text" name="cards[${cardIndex}][flanguage_word]" 
                                   class="table-input" value="${foreignWord}" required>
                        </td>
                        <td>
                            <input type="text" name="cards[${cardIndex}][mlanguage_word]" 
                                   class="table-input" value="${motherWord}" required>
                        </td>
                        <td>
                            <input type="text" name="cards[${cardIndex}][example]" 
                                   class="table-input" value="${example}">
                        </td>
                        <td class="action-cell">
                            <button type="button" class="btn btn-danger btn-sm remove-card">
                                <i class="fas fa-trash"></i>
                            </button>
                        </td>
                    `;

                cardsTableBody.appendChild(newRow);
                cardIndex++;

                // Clear the form
                document.getElementById('new-flanguage-word').value = '';
                document.getElementById('new-mlanguage-word').value = '';
                document.getElementById('new-example').value = '';

                // Focus back to the first input
                document.getElementById('new-flanguage-word').focus();
            });

            // Remove card
            document.addEventListener('click', function (e) {
                if (e.target.closest('.remove-card')) {
                    const button = e.target.closest('.remove-card');
                    const row = button.closest('tr');

                    if (confirm('Are you sure you want to remove this card?')) {
                        // If it's an existing card, add a hidden input to mark it for deletion
                        const cardId = row.getAttribute('data-card-id');
                        if (cardId && cardId !== 'new') {
                            const deleteInput = document.createElement('input');
                            deleteInput.type = 'hidden';
                            deleteInput.name = `deleted_cards[]`;
                            deleteInput.value = cardId;
                            document.getElementById('deckForm').appendChild(deleteInput);
                        }

                        row.remove();

                        // Renumber the rows
                        const rows = cardsTableBody.querySelectorAll('tr');
                        rows.forEach((row, index) => {
                            row.cells[0].textContent = index + 1;

                            // Update the input names to maintain proper indexing
                            const inputs = row.querySelectorAll('input');
                            inputs.forEach(input => {
                                const name = input.name.replace(/cards\[\d+\]/, `cards[${index}]`);
                                input.name = name;
                            });
                        });

                        cardIndex = rows.length;
                    }
                }
            });

            // Allow pressing Enter in the new card form to add the card
            document.getElementById('new-flanguage-word').addEventListener('keypress', function (e) {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    document.getElementById('add-card').click();
                }
            });

            document.getElementById('new-mlanguage-word').addEventListener('keypress', function (e) {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    document.getElementById('add-card').click();
                }
            });

            document.getElementById('new-example').addEventListener('keypress', function (e) {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    document.getElementById('add-card').click();
                }
            });
        });
    </script>
@endsection