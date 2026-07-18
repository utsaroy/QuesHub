<?php

namespace App\Http\Controllers;

use App\Models\Question;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class QuestionController extends Controller
{
    public function index(Request $request)
    {
        $query = Question::with(['user', 'tags'])->withCount('answers')->withSum('votes', 'type');

        if ($search = $request->input('q')) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('body', 'like', "%{$search}%")
                  ->orWhereHas('tags', function ($q) use ($search) {
                      $q->where('name', 'like', "%{$search}%");
                  });
            });
        }

        $sort = $request->input('sort', 'newest');
        if ($sort === 'votes') {
            $query->orderByDesc('votes_sum_type')->latest();
        } else {
            $query->latest();
        }

        $questions = $query->paginate(10)->appends(['q' => $search, 'sort' => $sort]);
        
        // Fetch Sidebar Data
        $popularTags = \App\Models\Tag::withCount('questions')
            ->orderByDesc('questions_count')
            ->take(5)
            ->get();
            
        $topContributors = \App\Models\User::withCount('answers')
            ->orderByDesc('answers_count')
            ->take(5)
            ->get();

        return view('feed', compact('questions', 'popularTags', 'topContributors'));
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
            'tags' => 'nullable|string',
        ]);

        $question = $request->user()->questions()->create([
            'title' => $validated['title'],
            'body' => $validated['body'],
        ]);

        if (!empty($validated['tags'])) {
            $tagNames = explode(',', $validated['tags']);
            $tagIds = [];
            foreach ($tagNames as $tagName) {
                $name = trim($tagName);
                if (empty($name))
                    continue;

                $tag = \App\Models\Tag::firstOrCreate(
                    ['slug' => \Illuminate\Support\Str::slug($name)],
                    ['name' => $name]
                );
                $tagIds[] = $tag->id;
            }
            $question->tags()->attach($tagIds);
        }

        return redirect()->route('feed')->with('success', 'Question posted successfully!');
    }

    public function show(Question $question)
    {
        $question->load([
            'user',
            'tags',
            'answers' => function ($query) {
                $query->orderByDesc('is_best_answer')
                      ->withSum('votes', 'type');
            },
            'answers.user'
        ]);

        $question->loadSum('votes', 'type');

        $question->increment('views');

        return view('question', compact('question'));
    }

    public function destroy(Question $question)
    {
        if (\Illuminate\Support\Facades\Auth::id() !== $question->user_id) {
            abort(403, 'Unauthorized action.');
        }

        // Delete associated votes manually since polymorphic relations don't cascade natively
        $question->votes()->delete();
        
        $question->delete();

        return redirect()->route('feed')->with('success', 'Question deleted successfully.');
    }
}
