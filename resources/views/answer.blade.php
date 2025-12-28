<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>List of Answers</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body>

<div class="container my-5">
    <h2>List of Answers</h2>
    <a class="btn btn-primary" href="{{ route('answer.create') }}" role="button">Add Answer</a>

    <br><br>
    
    <table class="table">
       <thead>
        <tr>
            <th>ID</th>
            <th>Answer Text</th>
            <th>Question</th>
            <th>Is Correct</th>
            <th>Action</th>
        </tr>
        </thead>
        <tbody>

        @foreach ($listofAnswers as $ans)
        <tr>
            <td>{{$ans->id}}</td>
            <td>{{$ans->text}}</td>
            <td>{{ $ans->question->body ?? 'No Question' }}</td>
            <td>
                @if($ans->is_correct)
                    <span class="badge bg-success">Correct</span>
                @else
                    <span class="badge bg-secondary">Incorrect</span>
                @endif
            </td>

            <td>
                <a class='btn btn-success btn-sm' href="{{ route('answer.show', ['id' => $ans->id]) }}">Edit</a>
                
                <form action="{{ route('answer.destroy', ['id' => $ans->id]) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button class='btn btn-danger btn-sm' type="submit">Delete</button>
                </form>
            </td>
        </tr>
        @endforeach

        </tbody>
    </table>
    {{$listofAnswers->links()}}
</div>
</body>
</html>