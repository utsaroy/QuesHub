<?php

namespace App\Http\Controllers;

use App\Models\Question;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class QuestionController extends Controller
{
    public function index()
    {
        $questions = Question::with('user')->latest()->paginate(10);
        return view('feed', compact('questions'));
    }

    public function create()
    {
        return view('questions.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'body' => 'required|string',
        ]);

        $request->user()->questions()->create($validated);

        return redirect()->route('feed')->with('success', 'Question posted successfully!');
    }

    public function show(Question $question)
    {
        $question->load('user');
        // We will increment views later, or now
        $question->increment('views');
        
        return view('question', compact('question'));
    }
}
