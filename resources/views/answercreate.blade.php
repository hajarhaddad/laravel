<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Answer</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body>
    <div class="container my-5">

        <h2>{{ isset($answer) ? 'EDIT ANSWER' : 'ADD ANSWER' }}</h2>

        <br>
        <form method="post" action="{{ isset($answer) ? route('answer.update', $answer->id) : route('answer.store') }}">
    
            @csrf
            @if(isset($answer))
                @method('PUT')
            @endif
            
            
            <div class="row mb-3">
                <label class="col-form-label col-sm-1" for="question_id">Question:</label>
                <div class="col-sm-6">
                    <select class="form-select" name="question_id">
                        <option selected disabled>Select Question</option>
                        @foreach($listofQuestions as $question)
                            <option value='{{$question->id}}' 
                                {{ (isset($answer) && $answer->question_id == $question->id) ? 'selected' : '' }}>
                                {{$question->body}}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            
            <div class="row mb-3">
                <label class="col-form-label col-sm-1" for="text">Answer:</label>
                <div class="col-sm-6">
                    <input class="form-control" type="text" id="text" name="text" 
                           value="{{ isset($answer) ? $answer->text : '' }}" required>
                </div>
            </div>
            
            
            <div class="row mb-3">
                <label class="col-form-label col-sm-1" for="is_correct">Correct?</label>
                <div class="col-sm-6">
                    <select class="form-select" name="is_correct">
                        <option value="0" {{ (isset($answer) && $answer->is_correct == 0) ? 'selected' : '' }}>False (Incorrect)</option>
                        <option value="1" {{ (isset($answer) && $answer->is_correct == 1) ? 'selected' : '' }}>True (Correct)</option>
                    </select>
                </div>
            </div>

            <div class="row mb-3">
                <div class="offset-sm-1 col-sm-3 d-grid">
                    <button name="submit" type="submit" class="btn btn-primary">
                        {{ isset($answer) ? 'Update' : 'Save' }}
                    </button>
                </div>
            </div>
        </form>

    </div>
</body>
</html>