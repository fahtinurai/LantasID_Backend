<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\SuccessStory;

class SuccessStoryController extends Controller
{
    public function index()
    {
        return SuccessStory::with('user')->get();
    }

    public function store(Request $request)
    {
        return SuccessStory::create([
            'user_id' => $request->user()->id,
            'title' => $request->title,
            'content' => $request->content,
            'media_url' => $request->media_url
        ]);
    }
}
