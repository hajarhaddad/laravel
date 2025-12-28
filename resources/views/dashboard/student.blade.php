<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Dashboard</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body>
<nav class="navbar navbar-dark bg-primary p-3">
    <span class="navbar-brand mb-0 h1">Student Area - {{ Auth::user()->name }}</span>
    <a href="{{ route('logout') }}" class="btn btn-light btn-sm">Logout</a>
</nav>

<div class="container my-5">
    <h3>Available Quizzes</h3>
    <p class="text-muted">These quizzes are assigned to your group: <strong>{{ Auth::user()->group->name ?? 'No Group' }}</strong></p>
    
    <div class="row mt-4">
        @if($myQuizzes->isEmpty())
            <div class="alert alert-warning">No quizzes available for your group at the moment.</div>
        @else
            @foreach($myQuizzes as $quiz)
            <div class="col-md-6 mb-4">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title">{{ $quiz->title }}</h5>
                        <h6 class="card-subtitle mb-2 text-muted">{{ $quiz->module->name ?? 'General' }}</h6>
                        <p class="card-text">
                            <strong>Teacher:</strong> {{ $quiz->teacher->name ?? 'N/A' }} <br>
                            <strong>Duration:</strong> {{ $quiz->duration }} mins
                        </p>
                        <!-- Future: Add link to take quiz -->
                        <a href="#" class="btn btn-success">Start Quiz</a>
                    </div>
                </div>
            </div>
            @endforeach
        @endif
    </div>
</div>
</body>
</html>