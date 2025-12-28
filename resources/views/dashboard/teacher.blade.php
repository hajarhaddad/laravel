<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Teacher Dashboard</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body>
<nav class="navbar navbar-dark bg-dark p-3">
    <span class="navbar-brand mb-0 h1">Teacher Panel - {{ Auth::user()->name }}</span>
    <a href="{{ route('logout') }}" class="btn btn-danger btn-sm">Logout</a>
</nav>

<div class="container my-5">
    <h2>Management Menu</h2>
    <div class="row mt-4">
        <!-- Users -->
        <div class="col-md-4 mb-3">
            <div class="card text-center">
                <div class="card-body">
                    <h5 class="card-title">Manage Users</h5>
                    <p class="card-text">Add students and teachers.</p>
                    <a href="{{ route('users.showall') }}" class="btn btn-primary">Go to Users</a>
                </div>
            </div>
        </div>

        <!-- Groups -->
        <div class="col-md-4 mb-3">
            <div class="card text-center">
                <div class="card-body">
                    <h5 class="card-title">Manage Groups</h5>
                    <p class="card-text">Create class groups.</p>
                    <a href="{{ route('group.index') }}" class="btn btn-primary">Go to Groups</a>
                </div>
            </div>
        </div>

        <!-- Modules -->
        <div class="col-md-4 mb-3">
            <div class="card text-center">
                <div class="card-body">
                    <h5 class="card-title">Manage Modules</h5>
                    <p class="card-text">Create subjects.</p>
                    <a href="{{ route('modules.showall') }}" class="btn btn-primary">Go to Modules</a>
                </div>
            </div>
        </div>

        <!-- Quizzes -->
        <div class="col-md-4 mb-3">
            <div class="card text-center">
                <div class="card-body">
                    <h5 class="card-title">Manage Quizzes</h5>
                    <p class="card-text">Create quizzes for groups.</p>
                    <a href="{{ route('quizzes.showall') }}" class="btn btn-primary">Go to Quizzes</a>
                </div>
            </div>
        </div>

        <!-- Questions -->
        <div class="col-md-4 mb-3">
            <div class="card text-center">
                <div class="card-body">
                    <h5 class="card-title">Manage Questions</h5>
                    <p class="card-text">Add questions to quizzes.</p>
                    <a href="{{ route('questions.showall') }}" class="btn btn-primary">Go to Questions</a>
                </div>
            </div>
        </div>

        <!-- Answers -->
        <div class="col-md-4 mb-3">
            <div class="card text-center">
                <div class="card-body">
                    <h5 class="card-title">Manage Answers</h5>
                    <p class="card-text">Set correct answers.</p>
                    <a href="{{ route('answers.showall') }}" class="btn btn-primary">Go to Answers</a>
                </div>
            </div>
        </div>
        
        <!-- Results -->
        <div class="col-md-4 mb-3">
            <div class="card text-center">
                <div class="card-body">
                    <h5 class="card-title">View Results</h5>
                    <p class="card-text">Check student scores.</p>
                    <a href="{{ route('results.showall') }}" class="btn btn-primary">Go to Results</a>
                </div>
            </div>
        </div>

    </div>
</div>
</body>
</html>