<?php

namespace App\Http\Controllers;

use App\Models\Question;
use App\Models\Answer;
use Illuminate\Http\Request;

class AnswerController extends Controller
{
    public function store(Request $request, Question $question)
    {
        $validated = $request->validate([
            'body' => 'required|string',
        ]);

        $question->answers()->create([
            'body' => $validated['body'],
            'user_id' => $request->user()->id,
        ]);

        return redirect()->route('questions.show', $question)->with('success', 'Answer posted successfully!');
    }

    public function edit(Answer $answer)
    {
        if (\Illuminate\Support\Facades\Auth::id() !== $answer->user_id) {
            abort(403, 'Unauthorized action.');
        }

        return view('answers.edit', compact('answer'));
    }

    public function update(Request $request, Answer $answer)
    {
        if (\Illuminate\Support\Facades\Auth::id() !== $answer->user_id) {
            abort(403, 'Unauthorized action.');
        }

        $validated = $request->validate([
            'body' => 'required|string',
        ]);

        $answer->update([
            'body' => $validated['body'],
        ]);

        return redirect()->route('questions.show', $answer->question_id)->with('success', 'Answer updated successfully!');
    }

    public function destroy(Answer $answer)
    {
        if (\Illuminate\Support\Facades\Auth::id() !== $answer->user_id) {
            abort(403, 'Unauthorized action.');
        }

        // Delete associated votes manually
        $answer->votes()->delete();
        
        $answer->delete();

        return redirect()->back()->with('success', 'Answer deleted successfully.');
    }

    public function markBest(Answer $answer)
    {
        if (\Illuminate\Support\Facades\Auth::id() !== $answer->question->user_id) {
            abort(403, 'Unauthorized action.');
        }

        \Illuminate\Support\Facades\DB::transaction(function () use ($answer) {
            // Remove best answer flag from all other answers on this question
            $answer->question->answers()->update(['is_best_answer' => false]);
            
            // Set this answer as best
            $answer->update(['is_best_answer' => true]);
        });

        return redirect()->back()->with('success', 'Answer marked as best successfully.');
    }
}
