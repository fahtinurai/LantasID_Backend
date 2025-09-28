<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\TrainingContent;
use App\Models\Training;
use Illuminate\Support\Facades\Validator;

class TrainingContentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = TrainingContent::with(['training', 'quizzes']);
        
        // Filter by training_id if provided
        if ($request->has('training_id')) {
            $query->where('training_id', $request->training_id);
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
            'training_id' => 'required|exists:trainings,id',
            'type' => 'required|in:video,text,quiz',
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'video_url' => 'nullable|url',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $trainingContent = TrainingContent::create($request->all());

        return response()->json([
            'message' => 'Training content created successfully',
            'data' => $trainingContent->load(['training', 'quizzes'])
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(TrainingContent $trainingContent)
    {
        return response()->json([
            'data' => $trainingContent->load(['training', 'quizzes'])
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, TrainingContent $trainingContent)
    {
        $validator = Validator::make($request->all(), [
            'training_id' => 'sometimes|exists:trainings,id',
            'type' => 'sometimes|in:video,text,quiz',
            'title' => 'sometimes|string|max:255',
            'content' => 'sometimes|string',
            'video_url' => 'nullable|url',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $trainingContent->update($request->all());

        return response()->json([
            'message' => 'Training content updated successfully',
            'data' => $trainingContent->load(['training', 'quizzes'])
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(TrainingContent $trainingContent)
    {
        $trainingContent->delete();
        
        return response()->json([
            'message' => 'Training content deleted successfully'
        ]);
    }
}
