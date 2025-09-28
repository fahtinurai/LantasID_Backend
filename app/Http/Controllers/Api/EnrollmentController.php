<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Enrollment;
class EnrollmentController extends Controller
{
    public function index(Request $request)
    {
        return Enrollment::with('training')->where('user_id', $request->user()->id)->get();
    }

    public function store(Request $request)
    {
        return Enrollment::create([
            'user_id' => $request->user()->id,
            'training_id' => $request->training_id
        ]);
    }
}

