<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quiz List</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body>

<div class="container my-5">
    <h2>List of Quizzes</h2>
    <a class="btn btn-primary" href="{{ route('quiz.create') }}" role="button">Add Quiz</a>

    <br>
    <br>
    <table class="table">
       <thead>
        <tr>
            <th>ID</th>
            <th>Title</th>
            <th>Duration</th>
            <th>Teacher</th>
            <th>Module</th>
            <th>Group</th>
            <th>Questions</th>
            <th>Action</th>
        </tr>
        </thead>
        <tbody>

        @foreach ($listofQuizzes as $quiz)
        <tr>
            <td>{{$quiz->id}}</td>
            <td>{{$quiz->title}}</td>
            <td>{{$quiz->duration}} min</td>
            
            
            <td>{{ $quiz->teacher->name ?? 'Unknown' }}</td>
            <td>{{ $quiz->module->name ?? 'Unknown' }}</td>
            <td>{{ $quiz->group->name ?? 'Unknown' }}</td>
            
            
            <td>{{ $quiz->questions->count() }}</td>

            <td>
               *
                <a class='btn btn-success btn-sm' href="{{ route('quiz.show', ['id' => $quiz->id]) }}">Edit</a>
                
                <form action="{{ route('quiz.destroy', ['id' => $quiz->id]) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button class='btn btn-danger btn-sm' type="submit">Delete</button>
                </form>
            </td>
        </tr>
        @endforeach

        </tbody>
        
    </table>
    {{$listofQuizzes->links()}}
    </div>
</body>
</html>