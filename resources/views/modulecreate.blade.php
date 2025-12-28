<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Module</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body>
    <div class="container my-5">

        <h2>{{ isset($module) ? 'EDIT MODULE' : 'CREATE MODULE' }}</h2>

        <br>
        <form method="post" action="{{ isset($module) ? route('module.update', $module->id) : route('module.store') }}">
    
            @csrf

            @if(isset($module))
                @method('PUT')
            @endif
            
        
            <div class="row mb-3">
                <label class="col-form-label col-sm-1" for="name">Name:</label>
                <div class="col-sm-6">
                    <input class="form-control" type="text" id="name" name="name" 
                           value="{{ isset($module) ? $module->name : '' }}" required>
                </div>
            </div>

            <div class="row mb-3">
                <div class="offset-sm-1 col-sm-3 d-grid">
                    <button name="submit" type="submit" class="btn btn-primary">
                        {{ isset($module) ? 'Update Module' : 'Save Module' }}
                    </button>
                </div>
            </div>
        </form>

    </div>
</body>
</html>