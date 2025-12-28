<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Quiz</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body>
    <div class="container my-5">

        <h2>{{ isset($quiz) ? 'EDIT QUIZ' : 'CREATE QUIZ' }}</h2>

        <br>
        <form method="post" action="{{ isset($quiz) ? route('quiz.update', $quiz->id) : route('quiz.store') }}">
    
            @csrf

       
            @if(isset($quiz))
                @method('PUT')
            @endif
            
        
            <div class="row mb-3">
                <label class="col-form-label col-sm-1" for="title">Title:</label>
                <div class="col-sm-6">
                    <input class="form-control" type="text" id="title" name="title" 
                           value="{{ isset($quiz) ? $quiz->title : '' }}" required>
                </div>
            </div>
            
            
            <div class="row mb-3">
                <label class="col-form-label col-sm-1" for="duration">Duration (min):</label>
                <div class="col-sm-6">
                    <input class="form-control" type="number" id="duration" name="duration" 
                           value="{{ isset($quiz) ? $quiz->duration : '' }}" required>
                </div>
            </div>

          
            <div class="row mb-3">
                <label class="col-form-label col-sm-1" for="teacher_id">Teacher:</label>
                <div class="col-sm-6">
                    <select class="form-select" name="teacher_id">
                        <option selected disabled>Select Teacher</option>
                        @foreach($listofTeachers as $teacher)
                            <option value='{{$teacher->id}}' 
                                {{ (isset($quiz) && $quiz->teacher_id == $teacher->id) ? 'selected' : '' }}>
                                {{$teacher->name}}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

        
            <div class="row mb-3">
                <label class="col-form-label col-sm-1" for="module_id">Module:</label>
                <div class="col-sm-6">
                    <select class="form-select" name="module_id">
                        <option selected disabled>Select Module</option>
                        @foreach($listofModules as $module)
                            <option value='{{$module->id}}' 
                                {{ (isset($quiz) && $quiz->module_id == $module->id) ? 'selected' : '' }}>
                                {{$module->name}}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

    
            <div class="row mb-3">
                <label class="col-form-label col-sm-1" for="group_id">Group:</label>
                <div class="col-sm-6">
                    <select class="form-select" name="group_id">
                        <option selected disabled>Select Group</option>
                        @foreach($listofGroups as $group)
                            <option value='{{$group->id}}' 
                                {{ (isset($quiz) && $quiz->group_id == $group->id) ? 'selected' : '' }}>
                                {{$group->name}}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
            

            <div class="row mb-3">
                <div class="offset-sm-1 col-sm-3 d-grid">
                    <button name="submit" type="submit" class="btn btn-primary">
                        {{ isset($quiz) ? 'Update Quiz' : 'Save Quiz' }}
                    </button>
                </div>
            </div>
        </form>

    </div>
</body>
</html>