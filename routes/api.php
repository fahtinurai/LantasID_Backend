<?php
use App\Http\Controllers\Api\{
    AuthController, TrainingController, EnrollmentController,
    ConsultationController, SuccessStoryController, FeedbackController,
    TrainingContentController, QuizController
};

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    // Training Routes
    Route::apiResource('trainings', TrainingController::class);
    
    // Training Content Routes
    Route::apiResource('training-contents', TrainingContentController::class);
    
    // Quiz Routes
    Route::apiResource('quizzes', QuizController::class);
    Route::post('quizzes/multiple', [QuizController::class, 'storeMultiple']);
    
    // Other existing routes
    Route::get('enrollments', [EnrollmentController::class, 'index']);
    Route::post('enrollments', [EnrollmentController::class, 'store']);
    Route::apiResource('consultations', ConsultationController::class)->only(['index','store','update']);
    Route::apiResource('success-stories', SuccessStoryController::class)->only(['index','store']);
    Route::get('trainings/{training}/feedbacks', [FeedbackController::class, 'index']);
    Route::post('feedbacks', [FeedbackController::class, 'store']);
});
