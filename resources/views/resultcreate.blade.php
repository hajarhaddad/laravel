<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Results</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body>
    <div class="container my-5">

        <h2>{{ isset($result) ? 'EDIT RESULT' : 'ADD RESULT' }}</h2>

        <br>
        <form method="post" action="{{ isset($result) ? route('result.update', $result->id) : route('result.store') }}">
    
            @csrf

            <!-- ila kna kan mdif-->
            @if(isset($result))
                @method('PUT')
            @endif
            
            
            <div class="row mb-3">
                <label class="col-form-label col-sm-1" for="student_id">Student:</label>
                <div class="col-sm-6">
                    <select class="form-select" name="student_id">
                        <option selected disabled>Select Student</option>
                        @foreach($listofStudents as $student)
                            <option value='{{$student->id}}' 
                                {{ (isset($result) && $result->user_id == $student->id) ? 'selected' : '' }}>
                                {{$student->name}} ({{$student->email}})
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
            
          
            <div class="row mb-3">
                <label class="col-form-label col-sm-1" for="quiz_id">Quiz:</label>
                <div class="col-sm-6">
                    <select class="form-select" name="quiz_id">
                        <option selected disabled>Select Quiz</option>
                        @foreach($listofQuizzes as $quiz)
                            
                            <option value='{{$quiz->id}}'
                                {{ (isset($result) && $result->quiz_id == $quiz->id) ? 'selected' : '' }}>
                                {{$quiz->title ?? $quiz->name}}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

           
            <div class="row mb-3">
                <label class="col-form-label col-sm-1" for="score">Score:</label>
                <div class="col-sm-6">
                    <input class="form-control" type="number" id="score" name="score" 
                           value="{{ isset($result) ? $result->score : '' }}" required>
                </div>
            </div>

          
            <div class="row mb-3">
                <label class="col-form-label col-sm-1" for="total_questions">Total Qs:</label>
                <div class="col-sm-6">
                    <input class="form-control" type="number" id="total_questions" name="total_questions" 
                           value="{{ isset($result) ? $result->total_questions : '' }}" required>
                </div>
            </div>

            <div class="row mb-3">
                <div class="offset-sm-1 col-sm-3 d-grid">
                    <button name="submit" type="submit" class="btn btn-primary">
                        {{ isset($result) ? 'Update Result' : 'Save Result' }}
                    </button>
                </div>
            </div>
        </form>

    </div>
</body>
</html>