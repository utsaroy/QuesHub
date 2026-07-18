<?php

namespace App\Http\Controllers;

use App\Models\Question;
use App\Models\Answer;
use Illuminate\Http\Request;

class VoteController extends Controller
{
    public function voteQuestion(Request $request, Question $question)
    {
        return $this->handleVote($request, $question);
    }

    public function voteAnswer(Request $request, Answer $answer)
    {
        return $this->handleVote($request, $answer);
    }

    private function handleVote(Request $request, $model)
    {
        $validated = $request->validate([
            'type' => 'required|in:1,-1',
        ]);

        $type = (int) $validated['type'];
        $user = $request->user();

        $existingVote = $model->votes()->where('user_id', $user->id)->first();

        if ($existingVote) {
            if ($existingVote->type === $type) {
                // If clicking the same vote again, remove it (toggle)
                $existingVote->delete();
            } else {
                // If changing vote, update it
                $existingVote->update(['type' => $type]);
            }
        } else {
            // New vote
            $model->votes()->create([
                'user_id' => $user->id,
                'type' => $type,
            ]);
        }

        return back();
    }
}
