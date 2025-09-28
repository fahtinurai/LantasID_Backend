<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Feedback;

class FeedbackController extends Controller
{
    public function store(Request $request)
    {
        return Feedback::create([
            'user_id' => $request->user()->id,
            'training_id' => $request->training_id,
            'comment' => $request->comment,
            'rating' => $request->rating
        ]);
    }

    public function index(Training $training)
    {
        return $training->feedbacks()->with('user')->get();
    }
}
