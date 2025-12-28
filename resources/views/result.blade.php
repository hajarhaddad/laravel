<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Results List</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</head>
<body>

<div class="container my-5">
    <h2>List of Results</h2>
    <a class="btn btn-primary" href="{{ route('result.create') }}" role="button">Add Result</a>

    <br>
    <br>
    <table class="table">
       <thead>
        <tr>
            <th>ID</th>
            <th>Student Name</th>
            <th>Quiz Title</th>
            <th>Score</th>
            <th>Total Questions</th>
            <th>Percentage</th>
            <th>Action</th>
        </tr>
        </thead>
        <tbody>

        @foreach ($listofResults as $result)
        <tr>
            <td>{{$result->id}}</td>
            
            <td>{{ $result->user->name ?? 'Unknown Student' }}</td>
            <td>{{ $result->quiz->title ?? ($result->quiz->name ?? 'Unknown Quiz') }}</td>
            <td>{{$result->score}}</td>
            <td>{{$result->total_questions}}</td>
            <td>
                @if($result->total_questions > 0)
                    {{ round(($result->score / $result->total_questions) * 100) }}%
                @else
                    N/A
                @endif
            </td>

            <td>
                
                <a class='btn btn-success btn-sm' href="{{ route('result.show', ['id' => $result->id]) }}">Edit</a>
                
                <form action="{{ route('result.destroy', ['id' => $result->id]) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button class='btn btn-danger btn-sm' type="submit">Delete</button>
                </form>
            </td>
        </tr>
        @endforeach

        </tbody>
        
    </table>
    
    {{$listofResults->links()}}
    </div>
</body>
</html>