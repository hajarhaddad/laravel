<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\QuizController;
use App\Http\Controllers\StudentQuizController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\GroupController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ResultController;
use App\Http\Controllers\QuestionController;
use App\Http\Controllers\AnswerController;
use App\Http\Controllers\ModuleController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
/*
|--------------------------------------------------------------------------
| Authentication & Dashboard Routes
|--------------------------------------------------------------------------
*/

// Login Page
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard/teacher', [DashboardController::class, 'teacherDashboard'])->name('dashboard.teacher');
    Route::get('/dashboard/student', [DashboardController::class, 'studentDashboard'])->name('dashboard.student');
});
/*|--------------------------------------------------------------------------
| User Routes
|--------------------------------------------------------------------------*/
Route::get('/users', [UserController::class, 'showallusers'])->name('users.showall');
Route::post('/Userstore', [UserController::class, 'store'])->name('user.store');
Route::get('/usercreate', [UserController::class, 'show'])->name('user.create');
Route::get('/group', [GroupController::class, 'index'])->name('group.index');
Route::get('/user/edit/{id}', [UserController::class, 'edit'])->name('user.show');
Route::delete('/user/delete/{id}', [UserController::class, 'destroy'])->name('user.destroy');
Route::put('/user/update/{id}', [UserController::class, 'update'])->name('user.update');
Route::get('/', function () {
    return view('welcome');
});
/*
|--------------------------------------------------------------------------
| Result Routes
|--------------------------------------------------------------------------
*/

Route::get('/results', [ResultController::class, 'showallresults'])->name('results.showall');

// enreg dial res
Route::post('/Resultstore', [ResultController::class, 'store'])->name('result.store');

// show dial form creation
Route::get('/resultcreate', [ResultController::class, 'show'])->name('result.create');

// Edit form (GET)
Route::get('/result/edit/{id}', [ResultController::class, 'edit'])->name('result.show');

// Update result
Route::put('/result/update/{id}', [ResultController::class, 'update'])->name('result.update');


Route::delete('/result/delete/{id}', [ResultController::class, 'destroy'])->name('result.destroy');

/*
|--------------------------------------------------------------------------
| Question Routes
|--------------------------------------------------------------------------
*/
Route::get('/questions', [QuestionController::class, 'showallquestions'])->name('questions.showall');
Route::post('/Questionstore', [QuestionController::class, 'store'])->name('question.store');
Route::get('/questioncreate', [QuestionController::class, 'show'])->name('question.create');
Route::get('/question/edit/{id}', [QuestionController::class, 'edit'])->name('question.show');
Route::put('/question/update/{id}', [QuestionController::class, 'update'])->name('question.update');
Route::delete('/question/delete/{id}', [QuestionController::class, 'destroy'])->name('question.destroy');

/*
|--------------------------------------------------------------------------
| Answer Routes
|--------------------------------------------------------------------------
*/
Route::get('/answers', [AnswerController::class, 'showallanswers'])->name('answers.showall');
Route::post('/Answerstore', [AnswerController::class, 'store'])->name('answer.store');
Route::get('/answercreate', [AnswerController::class, 'show'])->name('answer.create');
Route::get('/answer/edit/{id}', [AnswerController::class, 'edit'])->name('answer.show');
Route::put('/answer/update/{id}', [AnswerController::class, 'update'])->name('answer.update');
Route::delete('/answer/delete/{id}', [AnswerController::class, 'destroy'])->name('answer.destroy');
/*
|--------------------------------------------------------------------------
| Quiz Routes
|--------------------------------------------------------------------------
*/
// List all quizzes
Route::get('/quizzes', [QuizController::class, 'showallquizzes'])->name('quizzes.showall');

// Store new quiz (POST)
Route::post('/Quizstore', [QuizController::class, 'store'])->name('quiz.store');

// Show create form (GET)
Route::get('/quizcreate', [QuizController::class, 'show'])->name('quiz.create');

// Edit form (GET) - Using 'quiz.show' to match your naming convention
Route::get('/quiz/edit/{id}', [QuizController::class, 'edit'])->name('quiz.show');

// Update quiz (PUT)
Route::put('/quiz/update/{id}', [QuizController::class, 'update'])->name('quiz.update');

// Delete quiz (DELETE)
Route::delete('/quiz/delete/{id}', [QuizController::class, 'destroy'])->name('quiz.destroy');/*
|--------------------------------------------------------------------------
| Module Routes
|--------------------------------------------------------------------------
*/
// Liste
Route::get('/modules', [ModuleController::class, 'showallmodules'])->name('modules.showall');

// Enregi
Route::post('/Modulestore', [ModuleController::class, 'store'])->name('module.store');

// Afficher le form
Route::get('/modulecreate', [ModuleController::class, 'show'])->name('module.create');

// Formulaire d'édition 
Route::get('/module/edit/{id}', [ModuleController::class, 'edit'])->name('module.show');


Route::put('/module/update/{id}', [ModuleController::class, 'update'])->name('module.update');


Route::delete('/module/delete/{id}', [ModuleController::class, 'destroy'])->name('module.destroy');