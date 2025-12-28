<?php

namespace App\Http\Controllers;

use App\Models\Answer;
use App\Models\Question;
use Illuminate\Http\Request;

class AnswerController extends Controller
{
    
    public function store(Request $request)
    {
        $answer = new Answer();
        $answer->text = $request->input('text');
        $answer->question_id = $request->input('question_id');
        $answer->is_correct = $request->input('is_correct'); 
        
        $answer->save();
        
        return redirect()->route('answers.showall')->with('success', 'Answer created successfully.');
    }


    public function show()
    {
        $listofQuestions = Question::all(); 
        return view('answercreate', compact('listofQuestions'));
    }


    public function showallanswers()
    {
        $listofAnswers = Answer::with('question')->paginate(10);
        return view('answer', compact('listofAnswers'));
    }


    public function edit($id)
    {
        $answer = Answer::findOrFail($id);
        $listofQuestions = Question::all();
        
        return view('answercreate', compact('answer', 'listofQuestions'));
    }


    public function update(Request $request, $id)
    {
        $request->validate([
            'text' => 'required',
            'question_id' => 'required',
            'is_correct' => 'required|boolean'
        ]);

        $answer = Answer::findOrFail($id);
        $answer->text = $request->input('text');
        $answer->question_id = $request->input('question_id');
        $answer->is_correct = $request->input('is_correct');
        
        $answer->save();

        return redirect()->route('answers.showall')->with('success', 'Answer updated successfully.');
    }


    public function destroy($id)
    {
        $answer = Answer::findOrFail($id);
        $answer->delete();
        
        return redirect()->route('answers.showall')->with('success', 'Answer deleted successfully.');
    }
}