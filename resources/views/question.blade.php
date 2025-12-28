<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>List of Questions</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body>

<div class="container my-5">
    <h2>List of Questions</h2>
    <a class="btn btn-primary" href="{{ route('question.create') }}" role="button">Add Question</a>

    <br><br>
    
    <table class="table">
       <thead>
        <tr>
            <th>ID</th>
            <th>Question Body</th>
            <th>Quiz Title</th>
            <th>Answers Count</th>
            <th>Action</th>
        </tr>
        </thead>
        <tbody>

        @foreach ($listofQuestions as $question)
        <tr>
            <td>{{$question->id}}</td>
            <td>{{$question->body}}</td>
            <td>{{ $question->quiz->title ?? 'No Quiz' }}</td>
            <td>{{ $question->answers->count() }}</td> 

            <td>
                <a class='btn btn-success btn-sm' href="{{ route('question.show', ['id' => $question->id]) }}">Edit</a>
                
                <form action="{{ route('question.destroy', ['id' => $question->id]) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button class='btn btn-danger btn-sm' type="submit">Delete</button>
                </form>
            </td>
        </tr>
        @endforeach

        </tbody>
    </table>
    {{$listofQuestions->links()}}
</div>
</body>
</html>