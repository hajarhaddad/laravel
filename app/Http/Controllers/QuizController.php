<?php

namespace App\Http\Controllers;

use App\Models\Quiz;
use App\Models\Module;
use App\Models\Group;
use App\Models\User;
use Illuminate\Http\Request;

class QuizController extends Controller
{
    
    public function store(Request $request)
    {
        $quiz = new Quiz();
        $quiz->title = $request->input('title');
        $quiz->duration = $request->input('duration');
        
        
        $quiz->teacher_id = $request->input('teacher_id');
        $quiz->module_id = $request->input('module_id');
        $quiz->group_id = $request->input('group_id');
        
        $quiz->save();
        
        return redirect()->route('quizzes.showall')->with('success', 'Quiz created successfully.');
    }

    
    public function show()
    {
        
        $listofModules = Module::all();
        $listofGroups = Group::all();
        
        $listofTeachers = User::where('role', 'teacher')->get();

        return view('quizcreate', compact('listofModules', 'listofGroups', 'listofTeachers'));
    }

    
    public function showallquizzes()
    {
        
        $listofQuizzes = Quiz::with(['teacher', 'module', 'group'])->paginate(10);
        
        return view('quiz', compact('listofQuizzes'));
    }

    
    public function edit($id)
    {
        $quiz = Quiz::findOrFail($id);
        
        
        $listofModules = Module::all();
        $listofGroups = Group::all();
        $listofTeachers = User::where('role', 'teacher')->get();
        
        
        return view('quizcreate', compact('quiz', 'listofModules', 'listofGroups', 'listofTeachers'));
    }

    
    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required',
            'duration' => 'required|numeric',
            'teacher_id' => 'required',
            'module_id' => 'required',
            'group_id' => 'required',
        ]);

        $quiz = Quiz::findOrFail($id);
        
        $quiz->title = $request->input('title');
        $quiz->duration = $request->input('duration');
        $quiz->teacher_id = $request->input('teacher_id');
        $quiz->module_id = $request->input('module_id');
        $quiz->group_id = $request->input('group_id');
        
        $quiz->save();

        return redirect()->route('quizzes.showall')->with('success', 'Quiz updated successfully.');
    }

    
    public function destroy($id)
    {
        $quiz = Quiz::findOrFail($id);
        $quiz->delete();
        
        return redirect()->route('quizzes.showall')->with('success', 'Quiz deleted successfully.');
    }
}