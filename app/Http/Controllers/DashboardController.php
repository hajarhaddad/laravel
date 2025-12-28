<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Quiz;

class DashboardController extends Controller
{
    public function teacherDashboard()
    {
        // Check security
        if (Auth::user()->role !== 'teacher') {
            return redirect('/'); 
        }

        return view('dashboard.teacher');
    }

    public function studentDashboard()
    {
        // Check security
        if (Auth::user()->role !== 'student') {
            return redirect('/');
        }

        $student = Auth::user();

        // Show quizzes that belong to the Student's Group
        $myQuizzes = Quiz::where('group_id', $student->group_id)
                         ->with(['teacher', 'module']) // Eager load details
                         ->get();

        return view('dashboard.student', compact('myQuizzes'));
    }
}