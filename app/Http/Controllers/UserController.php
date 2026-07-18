<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function show(Request $request, User $user)
    {
        $user->loadCount(['questions', 'answers']);
        
        $tab = $request->input('tab', 'questions');
        $feed = null;

        if ($tab === 'answers') {
            $feed = $user->answers()
                ->with(['question', 'question.user', 'question.tags'])
                ->withSum('votes', 'type')
                ->latest()
                ->paginate(10);
        } else {
            $feed = $user->questions()
                ->with(['user', 'tags'])
                ->withCount('answers')
                ->withSum('votes', 'type')
                ->latest()
                ->paginate(10);
        }
            
        // Calculate total votes (reputation) simply for now
        $reputation = $user->questions()->withSum('votes', 'type')->get()->sum('votes_sum_type') 
                    + $user->answers()->withSum('votes', 'type')->get()->sum('votes_sum_type');

        return view('users.show', compact('user', 'feed', 'tab', 'reputation'));
    }
}
