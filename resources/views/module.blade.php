<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Module List</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body>

<div class="container my-5">
    <h2>List of Modules</h2>
    <a class="btn btn-primary" href="{{ route('module.create') }}" role="button">Add Module</a>

    <br>
    <br>
    <table class="table">
       <thead>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Number of Quizzes</th> 
            <th>Created At</th>
            <th>Action</th>
        </tr>
        </thead>
        <tbody>

        @foreach ($listofModules as $module)
        <tr>
            <td>{{$module->id}}</td>
            <td>{{$module->name}}</td>
            <td>{{$module->quizzes_count}}</td> 
            <td>{{$module->created_at->format('Y-m-d')}}</td>

            <td>
               
                <a class='btn btn-success btn-sm' href="{{ route('module.show', ['id' => $module->id]) }}">Edit</a>
                
                <form action="{{ route('module.destroy', ['id' => $module->id]) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button class='btn btn-danger btn-sm' type="submit">Delete</button>
                </form>
            </td>
        </tr>
        @endforeach

        </tbody>
        
    </table>
    {{$listofModules->links()}}
    </div>
</body>
</html>