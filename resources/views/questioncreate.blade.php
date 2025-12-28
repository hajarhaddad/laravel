<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Question</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body>
    <div class="container my-5">

        <h2>{{ isset($question) ? 'EDIT QUESTION' : 'ADD QUESTION' }}</h2>

        <br>
        <form method="post" action="{{ isset($question) ? route('question.update', $question->id) : route('question.store') }}">
    
            @csrf

            @if(isset($question))
                @method('PUT')
            @endif
            
            
            <div class="row mb-3">
                <label class="col-form-label col-sm-1" for="quiz_id">Quiz:</label>
                <div class="col-sm-6">
                    <select class="form-select" name="quiz_id">
                        <option selected disabled>Select Quiz</option>
                        @foreach($listofQuizzes as $quiz)
                            <option value='{{$quiz->id}}' 
                                {{ (isset($question) && $question->quiz_id == $quiz->id) ? 'selected' : '' }}>
                                {{$quiz->title}}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

           
            <div class="row mb-3">
                <label class="col-form-label col-sm-1" for="body">Question:</label>
                <div class="col-sm-6">
                    <textarea class="form-control" id="body" name="body" rows="3" required>{{ isset($question) ? $question->body : '' }}</textarea>
                </div>
            </div>

            <div class="row mb-3">
                <div class="offset-sm-1 col-sm-3 d-grid">
                    <button name="submit" type="submit" class="btn btn-primary">
                        {{ isset($question) ? 'Update' : 'Save' }}
                    </button>
                </div>
            </div>
        </form>

    </div>
</body>
</html>