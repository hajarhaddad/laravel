<?php

namespace App\Http\Controllers;

use App\Models\Question;
use App\Models\Quiz;
use Illuminate\Http\Request;

class QuestionController extends Controller
{

    public function store(Request $request)
    {
        $question = new Question();
        $question->body = $request->input('body');
        $question->quiz_id = $request->input('quiz_id');
        
        $question->save();
        
        return redirect()->route('questions.showall')->with('success', 'Question created successfully.');
    }


    public function show()
    {

        $listofQuizzes = Quiz::all(); 
        
        return view('questioncreate', compact('listofQuizzes'));
    }

    
    public function showallquestions()
    {
        
        $listofQuestions = Question::with('quiz')->paginate(10);
        
        return view('question', compact('listofQuestions'));
    }

    
    public function edit($id)
    {
        $question = Question::findOrFail($id);
        $listofQuizzes = Quiz::all();
        
        return view('questioncreate', compact('question', 'listofQuizzes'));
    }

    
    public function update(Request $request, $id)
    {
        $request->validate([
            'body' => 'required',
            'quiz_id' => 'required'
        ]);

        $question = Question::findOrFail($id);
        $question->body = $request->input('body');
        $question->quiz_id = $request->input('quiz_id');
        
        $question->save();

        return redirect()->route('questions.showall')->with('success', 'Question updated successfully.');
    }

    
    public function destroy($id)
    {
        $question = Question::findOrFail($id);
        $question->delete();
        
        return redirect()->route('questions.showall')->with('success', 'Question deleted successfully.');
    }
}