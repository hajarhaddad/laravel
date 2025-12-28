<?php

namespace App\Http\Controllers;

use App\Models\Result;
use App\Models\User;
use App\Models\Quiz; 
use Illuminate\Http\Request;

class ResultController extends Controller
{
    
    public function store(Request $request)
    {
        $result = new Result();
        
        $result->user_id = $request->input('student_id'); 
        $result->quiz_id = $request->input('quiz_id');    
        $result->score = $request->input('score');
        $result->total_questions = $request->input('total_questions');
        
        $result->save();
        
        return redirect()->route('results.showall')->with('success', 'Result created successfully.');
    }

    
    public function show()
    {
        
        $listofStudents = User::where('role', 'student')->get();
        $listofQuizzes = Quiz::all(); 
        
        return view('resultcreate', compact('listofStudents', 'listofQuizzes'));
    }

  
    public function showallresults()
    {
        $listofResults = Result::with(['user', 'quiz'])->paginate(10);
        
        return view('result', compact('listofResults'));
    }

  
    public function edit($id)
    {
        $result = Result::findOrFail($id);
        $listofStudents = User::where('role', 'student')->get();
        $listofQuizzes = Quiz::all();
        return view('resultcreate', compact('result', 'listofStudents', 'listofQuizzes'));
    }

    
    public function update(Request $request, $id)
    {
        $request->validate([
            'student_id' => 'required',
            'quiz_id' => 'required',
            'score' => 'required|numeric',
            'total_questions' => 'required|numeric'
        ]);

        $result = Result::findOrFail($id);
        
        $result->user_id = $request->input('student_id');
        $result->quiz_id = $request->input('quiz_id');
        $result->score = $request->input('score');
        $result->total_questions = $request->input('total_questions');
        
        $result->save();

        return redirect()->route('results.showall')->with('success', 'Result updated successfully.');
    }

    //  Delete the Result
    public function destroy($id)
    {
        $result = Result::findOrFail($id);
        $result->delete();
        
        return redirect()->route('results.showall')->with('success', 'Result deleted successfully.');
    }
}