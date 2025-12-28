<?php

namespace App\Http\Controllers;
use App\Models\Group;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function store(Request $request)
{
    $users = new User();
    $users->name = $request->input('name');
    $users->email = $request->input('email');
    $users->password = bcrypt($request->input('password'));
    $users->group_id = $request->input('groups'); 
     $users->role = $request->input('role'); 
    $users->save();
    return redirect()->route('users.showall')->with('success', 'User created successfully.');
}
   public function show()
{

    $listofGroups = Group::all(); 
    
    return view('usercreate', compact('listofGroups'));
}
public function showallusers()
{
   
    $listofUsers = User::with('group')->paginate(10);
    return view('user', compact('listofUsers'));
}
    //  Afficher le form
    public function edit($id)
    {
        $user = User::findOrFail($id);
        $listofGroups = Group::all();
        return view('usercreate', compact('user', 'listofGroups'));
    }

   
    public function update(Request $request, $id)
    {
        
        $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'groups' => 'required',
            'role' => 'required'
        ]);

        $user = User::findOrFail($id);
        $user->name = $request->input('name');
        $user->email = $request->input('email');
         if ($request->filled('password')) {
            $user->password = bcrypt($request->input('password'));
        }

        $user->group_id = $request->input('groups');
        $user->role = $request->input('role');
        
        $user->save();

        return redirect()->route('users.showall')->with('success', 'User updated successfully.');
    }

   
    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $user->delete();
        
        return redirect()->route('users.showall')->with('success', 'User deleted successfully.');
    }
}
