@foreach($materials as $material)
    <a href="{{ route('deck.show', $material) }}" class="material-card-link" style="">
        <div class="material-card">
            <div class="material-thumbnail">
                <img src="{{ $material->photo ? 'storage/' . $material->photo : asset('images/deck-placeholder.jpg') }}"
                    alt="{{ $material->name }}">
                <div class="material-play-icon">
                    <i class="fas fa-layer-group"></i>
                </div>
            </div>
            <div class="material-body">
                @if (Auth::user()->role === 'super-admin' || Auth::user()->id == $material->user_id)
                    <form action="{{route('deck.edit', $material->id)}}" method="get">
                        <div class="material-actions">
                            <button type="submit" class="edit-button">
                                <i class="fas fa-edit"></i> Edit
                            </button>
                        </div>
                    </form>
                @endif
                <h3 class="material-title">{{ $material->name }}</h3>

                <div class="material-languages">
                    <img src="{{ $material->motherlanguage->image }}" alt="{{ $material->motherlanguage->name }}"
                        class="language-flag">
                    ➡️
                    <img src="{{ $material->foreignLanguage->image }}" alt="{{ $material->foreignLanguage->name }}"
                        class="language-flag">
                </div>

                <div class="material-meta">
                    <span class="meta-item">
                        <i class="far fa-clock"></i> {{ count($material->material_cards) }} cards
                    </span>
                </div>

                <div class="material-footer">
                    @if($material->rate)
                        <div class="material-rating">
                            @for($i = 1; $i <= 5; $i++)
                                @php
                                    if ($material->rate >= $i) {
                                        $iconClass = 'fas fa-star'; // full star
                                    } elseif ($material->rate >= ($i - 0.5)) {
                                        $iconClass = 'fas fa-star-half-alt'; // half star
                                    } else {
                                        $iconClass = 'far fa-star'; // empty star
                                    }
                                @endphp
                                <i class="{{ $iconClass }} star"></i>
                            @endfor
                        </div>
                    @endif

                    <span class="material-level level-{{ $material->level }}">
                        {{ ucfirst($material->level) }}
                    </span>
                </div>
            </div>
        </div>
    </a>
@endforeach