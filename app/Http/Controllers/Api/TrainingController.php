<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Training;
use App\Models\TrainingContent;
use App\Models\Quiz;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class TrainingController extends Controller
{
    public function index()
    {
        return Training::with('location')->get();
    }

    public function store(Request $request)
    {
        // Validate the request
        $validator = Validator::make($request->all(), [
            'location_id' => 'required|exists:locations,id',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'duration' => 'required|integer|min:1', // Changed to integer (hours)
            'level' => 'required|in:beginner,intermediate,advanced',
            'contents' => 'sometimes|array',
            'contents.*.type' => 'required_with:contents|in:video,text,quiz',
            'contents.*.title' => 'required_with:contents|string|max:255',
            'contents.*.content' => 'required_with:contents|string',
            'contents.*.video_url' => 'nullable|url',
            // Quiz validation - now separate from content
            'contents.*.quizzes' => 'sometimes|array',
            'contents.*.quizzes.*.question' => 'required_with:contents.*.quizzes|string',
            'contents.*.quizzes.*.options' => 'required_with:contents.*.quizzes|array|min:2',
            'contents.*.quizzes.*.correct_answer' => 'required_with:contents.*.quizzes|string',
            'contents.*.quizzes.*.explanation' => 'nullable|string',
            'contents.*.quizzes.*.points' => 'nullable|integer|min:1',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            DB::beginTransaction();

            // Create the training
            $training = Training::create([
                'location_id' => $request->location_id,
                'title' => $request->title,
                'description' => $request->description,
                'duration' => $request->duration,
                'level' => $request->level,
            ]);

            // Create training contents if provided
            if ($request->has('contents') && is_array($request->contents)) {
                foreach ($request->contents as $contentData) {
                    $trainingContent = TrainingContent::create([
                        'training_id' => $training->id,
                        'type' => $contentData['type'],
                        'title' => $contentData['title'],
                        'content' => $contentData['content'],
                        'video_url' => $contentData['video_url'] ?? null,
                    ]);

                    // Create quizzes if provided for this content
                    if (isset($contentData['quizzes']) && is_array($contentData['quizzes'])) {
                        foreach ($contentData['quizzes'] as $quizData) {
                            Quiz::create([
                                'training_content_id' => $trainingContent->id,
                                'question' => $quizData['question'],
                                'options' => $quizData['options'],
                                'correct_answer' => $quizData['correct_answer'],
                                'explanation' => $quizData['explanation'] ?? null,
                                'points' => $quizData['points'] ?? 10,
                            ]);
                        }
                    }
                }
            }

            DB::commit();

            // Return the created training with its contents
            return response()->json([
                'message' => 'Training created successfully',
                'data' => $training->load(['location', 'contents.quizzes'])
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'message' => 'Failed to create training',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function show(Training $training)
    {
        return $training->load('contents.quizzes');
    }

    public function update(Request $request, Training $training)
    {
        $training->update($request->all());
        return $training;
    }

    public function destroy(Training $training)
    {
        $training->delete();
        return response()->noContent();
    }
}
