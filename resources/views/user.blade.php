<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRUD</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</head>
<body>

<div class="container my-5">
    <h2>List of users from database</h2>
    <a  class="btn btn-primary" href="{{ route('user.create') }}" role="button">Signup</a>

    <br>
    <br>
    <table class="table">
       <thead>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>groupe</th>
            <th>role</th>
            <th>Action</th>
        </tr>
        </thead>
        <tbody>

@foreach ($listofUsers as $user)
<tr>

    <td>{{$user->id}}</td>
    <td>{{$user->name}}</td>
    <td>{{$user->email}}</td>
    <td>{{ $user->group->name ?? 'No Group' }}</td>
    <td>{{$user->role}}</td>

    <td>
<a class='btn btn-success btn-sm' href="{{ route('user.show', ['id' => $user->id]) }}"  >edit</a>
<form action="{{ route('user.destroy', ['id' => $user->id]) }}" method="POST" style="display:inline;">
        @csrf
        @method('DELETE')
        <button class='btn btn-danger btn-sm' type="submit">Delete</button>
    </form>

</td>
</tr>
@endforeach


        </tbody>
        
    </table>
        {{$listofUsers->links()}}
    </div>
</body>
</html>
