<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Quiz;
use App\Models\TrainingContent;
use Illuminate\Support\Facades\Validator;

class QuizController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Quiz::with(['trainingContent']);
        
        // Filter by training_content_id if provided
        if ($request->has('training_content_id')) {
            $query->where('training_content_id', $request->training_content_id);
        }
        
        return response()->json([
            'data' => $query->get()
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'training_content_id' => 'required|exists:training_contents,id',
            'question' => 'required|string',
            'options' => 'required|array|min:2',
            'correct_answer' => 'required|string',
            'explanation' => 'nullable|string',
            'points' => 'nullable|integer|min:1',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $quizData = $request->all();
        $quizData['points'] = $quizData['points'] ?? 10; // Default points

        $quiz = Quiz::create($quizData);

        return response()->json([
            'message' => 'Quiz created successfully',
            'data' => $quiz->load('trainingContent')
        ], 201);
    }

    /**
     * Store multiple quizzes at once.
     */
    public function storeMultiple(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'training_content_id' => 'required|exists:training_contents,id',
            'quizzes' => 'required|array|min:1',
            'quizzes.*.question' => 'required|string',
            'quizzes.*.options' => 'required|array|min:2',
            'quizzes.*.correct_answer' => 'required|string',
            'quizzes.*.explanation' => 'nullable|string',
            'quizzes.*.points' => 'nullable|integer|min:1',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $createdQuizzes = [];
        foreach ($request->quizzes as $quizData) {
            $quizData['training_content_id'] = $request->training_content_id;
            $quizData['points'] = $quizData['points'] ?? 10;
            $createdQuizzes[] = Quiz::create($quizData);
        }

        return response()->json([
            'message' => 'Quizzes created successfully',
            'data' => collect($createdQuizzes)->load('trainingContent'),
            'count' => count($createdQuizzes)
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Quiz $quiz)
    {
        return response()->json([
            'data' => $quiz->load('trainingContent')
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Quiz $quiz)
    {
        $validator = Validator::make($request->all(), [
            'training_content_id' => 'sometimes|exists:training_contents,id',
            'question' => 'sometimes|string',
            'options' => 'sometimes|array|min:2',
            'correct_answer' => 'sometimes|string',
            'explanation' => 'nullable|string',
            'points' => 'nullable|integer|min:1',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $quiz->update($request->all());

        return response()->json([
            'message' => 'Quiz updated successfully',
            'data' => $quiz->load('trainingContent')
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Quiz $quiz)
    {
        $quiz->delete();
        
        return response()->json([
            'message' => 'Quiz deleted successfully'
        ]);
    }
}
