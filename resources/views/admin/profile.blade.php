@extends('layouts.dashboard')

@section('content')
    <style>
        /* Profile Container */
        .profile-container {
            padding: 2rem;
            background-color: white;
            border-radius: 12px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.12);
            width: 100%;
            max-width: 100%;
            margin: 0 auto;
        }

        .profile-header {
            margin-bottom: 2rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid #f0ebff;
        }

        .profile-title {
            color: #6a4cff;
            font-weight: 700;
            font-size: 1.75rem;
            margin: 0;
        }

        /* Profile Sections */
        .profile-section {
            margin-bottom: 2.5rem;
        }

        .section-title {
            color: #6a4cff;
            font-weight: 600;
            font-size: 1.25rem;
            margin-bottom: 1.5rem;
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

        /* Profile Photo */
        .photo-container {
            display: flex;
            align-items: center;
            gap: 2rem;
            margin-bottom: 2rem;
        }

        .profile-photo {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid #f0ebff;
        }

        .user-photo {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            border: 3px solid #f0ebff;
            font-size: 40px;
            background: #6a4cff;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
        }

        .photo-upload {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }

        .photo-upload-btn {
            padding: 0.5rem 1rem;
            background-color: #f8f5ff;
            color: #6a4cff;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            width: fit-content;
        }

        .photo-upload-btn:hover {
            background-color: #f0ebff;
        }

        .photo-upload input {
            display: none;
        }

        /* Form Styles */
        .profile-form {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1.5rem;
        }

        @media (max-width: 768px) {
            .profile-form {
                grid-template-columns: 1fr;
            }
        }

        .form-group {
            margin-bottom: 1.5rem;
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

        /* Password Section */
        .password-form {
            background-color: #f8f9fa;
            padding: 1.5rem;
            border-radius: 8px;
            margin-top: 1rem;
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
        .alert {
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 1.5rem;
        }

        .alert-success {
            background-color: #f0fff4;
            border-left: 4px solid #38a169;
            color: #38a169;
        }

        .alert-danger {
            background-color: #fff5f5;
            border-left: 4px solid #e53e3e;
            color: #e53e3e;
        }

        .language-selection-section {
            margin-top: 1.5rem;
            width: 100%;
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
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            text-align: center;
            width: 100%;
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

        /* Doughnut Chart Styles */
        .chart-container {
            margin-top: 2rem;
            display: flex;
            justify-content: center;
            align-items: center;
            flex-direction: column;
            margin-left: auto;
        }

        .chart-wrapper {
            position: relative;
            width: 240px;
            height: 240px;
        }
    </style>

    <div class="profile-container">
        <div class="profile-header">
            <h1 class="profile-title">Profile</h1>
        </div>

        @if(session('success'))
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i> {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger">
                <i class="fas fa-exclamation-circle"></i> Please fix the following errors:
                <ul class="mt-2">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('POST')

            <div class="profile-section">
                <h3 class="section-title">Profile Information</h3>

                <div class="photo-container">
                    @if (is_null(Auth::user()->photo))
                        <div class="user-photo">
                            {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                        </div>
                    @else
                        <img src="{{asset('storage/' . Auth::user()->photo) }}" alt="Profile Photo" class="profile-photo"
                            id="profilePhotoPreview">
                    @endif

                    <div class="photo-upload">
                        <label for="photo" class="photo-upload-btn">
                            <i class="fas fa-camera"></i> Change Photo
                        </label>
                        <input type="file" id="photo" name="photo" accept="image/*" onchange="previewImage(this)">
                        <small class="text-muted">JPG, PNG up to 2MB</small>
                    </div>

                    <div class="chart-container">
                        <div class="chart-wrapper">
                            <canvas id="languageChart"></canvas>
                        </div>
                    </div>
                </div>

                <div class="profile-form">
                    <div class="form-group">
                        <label for="name" class="form-label">Full Name</label>
                        <input type="text" id="name" name="name" class="form-control"
                            value="{{ old('name', Auth::user()->name) }}" disabled>
                    </div>

                    <div class="form-group">
                        <label for="email" class="form-label">Email Address</label>
                        <input type="email" id="email" name="email" class="form-control"
                            value="{{ old('email', Auth::user()->email) }}" disabled>
                    </div>
                </div>

                <div class="language-selection-section">
                    <h3 class="section-title">Spoken Languages</h3>
                    <div class="language-grid">
                        <div class="language-option">
                            <img src=" {{ Auth::user()->primaryLanguage->image }}"
                                alt="{{ Auth::user()->primaryLanguage->name }}" class="language-flag">
                            <span class="language-name">{{ Auth::user()->primaryLanguage->name }}</span>
                        </div>
                        @foreach(Auth::user()->spokenLanguages as $language)
                            <div class="language-option">
                                <img src=" {{ $language->image }}" alt="{{ $language->name }}"
                                    class="language-flag">
                                <span class="language-name">{{ $language->name }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="profile-section">
                <h3 class="section-title">Change Password</h3>
                <p>Leave blank to keep current password</p>

                <div class="password-form">
                    <div class="form-group">
                        <label for="current_password" class="form-label">Current Password</label>
                        <input type="password" id="current_password" name="current_password" class="form-control">
                    </div>

                    <div class="form-group">
                        <label for="new_password" class="form-label">New Password</label>
                        <input type="password" id="new_password" name="new_password" class="form-control">
                    </div>

                    <div class="form-group">
                        <label for="new_password_confirmation" class="form-label">Confirm New Password</label>
                        <input type="password" id="new_password_confirmation" name="new_password_confirmation"
                            class="form-control">
                    </div>
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Save Changes</button>
            </div>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        // Profile photo preview
        function previewImage(input) {
            const preview = document.getElementById('profilePhotoPreview');
            const file = input.files[0];
            const reader = new FileReader();

            reader.onload = function (e) {
                preview.src = e.target.result;
            }

            if (file) {
                reader.readAsDataURL(file);
            }
        }

        // Simple Doughnut Chart
        document.addEventListener('DOMContentLoaded', function () {
            const ctx = document.getElementById('languageChart').getContext('2d');
            const totalVideos = {{ $totalVideos }};
            const totalArticles = {{ $totalArticles }};
            const totalDecks = {{ $totalDecks }};

            // Sample data - replace these with your actual values
            const data = {
                labels: ['Videos', 'Decks', 'Articles'],
                datasets: [{
                    data: [totalVideos, totalDecks, totalArticles], // Your three values here
                    backgroundColor: [
                        'rgba(106, 76, 255, 0.7)',
                        'rgba(255, 99, 132, 0.7)',
                        'rgba(54, 162, 235, 0.7)'
                    ],
                    borderColor: [
                        'rgba(106, 76, 255, 1)',
                        'rgba(255, 99, 132, 1)',
                        'rgba(54, 162, 235, 1)'
                    ],
                    borderWidth: 0.5
                }]
            };

            const config = {
                type: 'doughnut',
                data: data,
                options: {
                    responsive: true,
                    maintainAspectRatio: true,
                    cutout: '70%',
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                usePointStyle: true,
                                padding: 20
                            }
                        }
                    }
                }
            };

            new Chart(ctx, config);
        });
    </script>
@endsection