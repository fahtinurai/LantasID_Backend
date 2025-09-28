<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Consultation;

class ConsultationController extends Controller
{
    public function index(Request $request)
    {
        return Consultation::with('mentor.user')
            ->where('user_id', $request->user()->id)->get();
    }

    public function store(Request $request)
    {
        return Consultation::create([
            'user_id' => $request->user()->id,
            'mentor_id' => $request->mentor_id,
            'schedule' => $request->schedule,
            'status' => 'pending'
        ]);
    }

    public function update(Request $request, Consultation $consultation)
    {
        $consultation->update($request->all());
        return $consultation;
    }
}


