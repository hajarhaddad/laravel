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
    <div class="container my-5 ">

        <h2>SIGN UP</h2>

        <br>
       <form method="post" action="{{ isset($user) ? route('user.update', $user->id) : route('user.store') }}">
    
    @csrf

   
    @if(isset($user))
        @method('PUT')
    @endif
            
            <div class="row mb-3">
                    <label class="col-form-label col-sm-1" for="name"> Name:</label>
                    <div class="col-sm-6">
                    <input class="form-control" type="text" id="name" name="name"  value="{{ isset($user) ? $user->name : '' }}">
                    </div>
            </div>
            
            <div class="row mb-3 ">
                    <label class="col-form-label col-sm-1" for="email">Email:</label>
                    <div class="col-sm-6">
                        <input class="form-control" type="email" id="email" name="email" value="{{ isset($user) ? $user->email : '' }}">
                    </div>
            </div>
            <div>
          
              <div class="row mb-3 ">
                  <label class="col-form-label col-sm-1" for="groups">Group:</label>
                  <div class="col-sm-6">
                  <select class="selectpicker" name="groups"> 
                  <option selected>select group</option>
                @foreach($listofGroups as $group)
                   <option value='{{$group->id}}'>{{$group->name}}</option>
            @endforeach
        </select>
    </div>
</div>
            
            
            <div class="row mb-3 ">
                    <label class="col-form-label col-sm-1" for="role">Role:</label>
                    <div class="col-sm-6">
                        
                    <select class="selectpicker" name="role">
                    <option selected>select role</option>
                      <option value='student'>Student</option>
                      <option value='teacher'>Teacher</option>
                      
                     
                    </select>
                    </div>

            </div>

           
          
            <div class="row mb-3 ">
                    <label class="col-form-label col-sm-1" for="password">Password:</label>
                    <div class="col-sm-6">
                        <input  class="form-control" type="password" id="password" name="password" >
                    </div>
            </div>

            <div class="row mb-3">
                    <div class="offset-sm-1 col-sm-3 d-grid">
                        <button name="submit" type="submit" class=" btn btn-primary">Signup</button>
                    </div>
        
            </div>
        </form>

    </div>

</body>
</html>
