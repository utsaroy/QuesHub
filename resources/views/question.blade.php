@extends('layouts.app')

@section('title', 'Question Detail - QuesHub')

@section('content')
    <div class="flex flex-col lg:flex-row gap-8">
        <!-- Main Content -->
        <div class="lg:w-3/4">

            <!-- Question Section -->
            <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200 mb-6">
                <div class="flex gap-4">
                    <!-- Question Voting -->
                    <div class="flex flex-col items-center gap-1">
                        <form action="{{ route('questions.vote', $question) }}" method="POST">
                            @csrf
                            <input type="hidden" name="type" value="1">
                            <button type="submit" class="text-gray-400 hover:text-red-500 transition-colors">
                                <img class="w-8 h-8"
                                    src="https://img.icons8.com/?size=100&id=p4GKpK6kR11d&format=png&color=FA5252" alt="">
                            </button>
                        </form>
                        <span class="font-bold text-gray-700 text-lg">{{ $question->votes_sum_type ?? 0 }}</span>
                        <form action="{{ route('questions.vote', $question) }}" method="POST">
                            @csrf
                            <input type="hidden" name="type" value="-1">
                            <button type="submit" class="text-gray-400 hover:text-blue-500 transition-colors">
                                <img class="w-8 h-8"
                                    src="https://img.icons8.com/?size=100&id=wWIe68VyU6Qt&format=png&color=FA5252" alt="">
                            </button>
                        </form>
                    </div>

                    <!-- Question Content -->
                    <div class="flex-1">
                        <div class="flex items-center justify-between mb-4">
                            <div class="flex items-center gap-3">
                                <img src="https://ui-avatars.com/api/?name={{ urlencode($question->user->name) }}&background=random" alt="Avatar"
                                    class="w-10 h-10 rounded-full">
                                <div>
                                    <a href="{{ route('users.show', $question->user) }}" class="font-bold text-gray-900 hover:text-red-600">{{ $question->user->name }}</a>
                                    <p class="text-xs text-gray-500">Asked {{ $question->created_at->diffForHumans() }}</p>
                                </div>
                            </div>
                            <div class="text-gray-400">
                               
                            </div>
                        </div>

                        <h1 class="text-2xl font-bold text-gray-900 mb-4">{{ $question->title }}</h1>

                        <div class="prose max-w-none text-gray-700 mb-6 whitespace-pre-wrap">{{ $question->body }}</div>

                        <div class="flex flex-wrap gap-2 mb-6">
                            @foreach ($question->tags as $tag)
                                <span class="bg-gray-100 text-gray-600 px-3 py-1 rounded-md text-sm font-medium">{{ $tag->name }}</span>
                            @endforeach
                        </div>

                        <div class="flex items-center gap-6 text-sm text-gray-500 border-t border-gray-100 pt-4">
                            <span class="flex items-center gap-1">
                                <img class="w-5 h-5" src="https://img.icons8.com/?size=100&id=61637&format=png&color=FA5252"
                                    alt="">
                                {{ $question->answers->count() }} Answers
                            </span>
                            <span class="flex items-center gap-1">
                                <img class="w-5 h-5" src="https://img.icons8.com/?size=100&id=85130&format=png&color=FA5252"
                                    alt="">
                                {{ $question->views }} Views
                            </span>
                            @auth
                                <div class="ml-auto flex items-center gap-4">
                                    @if(Auth::id() !== $question->user_id)
                                        <div x-data="{ reportOpen: false }" class="relative">
                                            <button @click="reportOpen = !reportOpen" class="flex items-center gap-1 font-medium text-gray-500 hover:text-red-600 transition-colors">
                                                <img class="w-4 h-4 opacity-50 hover:opacity-100" src="https://img.icons8.com/?size=100&id=83281&format=png&color=000000" alt="">
                                                Report
                                            </button>
                                            
                                            <div x-show="reportOpen" @click.away="reportOpen = false" x-transition class="absolute right-0 mt-2 w-64 bg-white border border-gray-200 shadow-lg rounded-md p-4 z-10" style="display: none;">
                                                <h4 class="font-bold text-sm mb-2 text-gray-800">Report Question</h4>
                                                <form action="{{ route('reports.store') }}" method="POST">
                                                    @csrf
                                                    <input type="hidden" name="reportable_id" value="{{ $question->id }}">
                                                    <input type="hidden" name="reportable_type" value="App\Models\Question">
                                                    <select name="reason" class="w-full text-sm border-gray-300 rounded-md mb-3 focus:ring-red-500 focus:border-red-500">
                                                        <option value="Spam">Spam</option>
                                                        <option value="Inappropriate Content">Inappropriate Content</option>
                                                        <option value="Harassment">Harassment</option>
                                                    </select>
                                                    <button type="submit" class="w-full bg-red-600 text-white text-xs font-bold py-2 rounded-md hover:bg-red-700 transition-colors">Submit Report</button>
                                                </form>
                                            </div>
                                        </div>
                                    @endif

                                    @if(Auth::id() === $question->user_id)
                                        <a href="{{ route('questions.edit', $question) }}" class="flex items-center gap-1 font-medium text-red-500 hover:text-red-700 transition-colors">
                                            <img class="w-5 h-5" src="https://img.icons8.com/?size=100&id=W7UQ9QQsQFbF&format=png&color=FA5252" alt="">
                                            Edit
                                        </a>
                                        <form action="{{ route('questions.destroy', $question) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this question?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="flex items-center gap-1 font-medium text-red-500 hover:text-red-700 transition-colors">
                                                <img class="w-5 h-5" src="https://img.icons8.com/?size=100&id=67884&format=png&color=FA5252" alt="">
                                                Delete
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            @endauth
                        </div>
                    </div>
                </div>
            </div>

            <!-- Answers Section -->
            @if (session('success'))
                <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-md mb-6 text-sm">
                    {{ session('success') }}
                </div>
            @endif

            <h2 class="text-xl font-bold text-gray-900 mb-4">{{ $answers->total() }} Answers</h2>

            <div class="space-y-6 mb-8">
                @forelse ($answers as $answer)
                    <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200">
                        <div class="flex gap-4">
                            <div class="flex flex-col items-center gap-1">
                                <form action="{{ route('answers.vote', $answer) }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="type" value="1">
                                    <button type="submit" class="text-gray-400 hover:text-red-500 transition-colors">
                                        <img class="w-6 h-6" src="https://img.icons8.com/?size=100&id=p4GKpK6kR11d&format=png&color=FA5252" alt="">
                                    </button>
                                </form>
                                <span class="font-bold text-gray-700">{{ $answer->votes_sum_type ?? 0 }}</span>
                                <form action="{{ route('answers.vote', $answer) }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="type" value="-1">
                                    <button type="submit" class="text-gray-400 hover:text-blue-500 transition-colors">
                                        <img class="w-6 h-6" src="https://img.icons8.com/?size=100&id=wWIe68VyU6Qt&format=png&color=FA5252" alt="">
                                    </button>
                                </form>
                            </div>

                            <div class="flex-1">
                                <div class="flex items-center justify-between mb-3">
                                    <div class="flex items-center gap-2">
                                        <img src="https://ui-avatars.com/api/?name={{ urlencode($answer->user->name) }}&background=random"
                                            alt="Avatar" class="w-8 h-8 rounded-full">
                                        <div>
                                            <a href="{{ route('users.show', $answer->user) }}"
                                                class="font-bold text-sm text-gray-900 hover:text-red-600">{{ $answer->user->name }}</a>
                                            <p class="text-xs text-gray-500">Answered {{ $answer->created_at->diffForHumans() }}</p>
                                        </div>
                                    </div>
                                    @if ($answer->is_best_answer)
                                        <span class="bg-green-100 text-green-700 px-2 py-1 rounded-md text-xs font-bold flex items-center gap-1">
                                            <img class="w-4 h-4" src="https://img.icons8.com/?size=100&id=63262&format=png&color=16A34A" alt="">
                                            Best Answer
                                        </span>
                                    @else
                                        @auth
                                            @if(Auth::id() === $question->user_id)
                                                <form action="{{ route('answers.best', $answer) }}" method="POST">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit" class="text-xs font-bold text-gray-500 hover:text-green-600 transition-colors border border-gray-300 hover:border-green-600 px-2 py-1 rounded-md flex items-center gap-1">
                                                        <img class="w-4 h-4 opacity-50 hover:opacity-100" src="https://img.icons8.com/?size=100&id=63262&format=png&color=000000" alt="">
                                                        Mark as Best
                                                    </button>
                                                </form>
                                            @endif
                                        @endauth
                                    @endif
                                </div>

                                <div class="prose max-w-none text-gray-700 text-sm mb-4 whitespace-pre-wrap">{{ $answer->body }}</div>

                                <div class="flex gap-4 text-xs font-medium text-gray-500 mt-2">
                                    @auth
                                        @if(Auth::id() !== $answer->user_id)
                                            <div x-data="{ reportOpen: false }" class="relative">
                                                <button @click="reportOpen = !reportOpen" class="hover:text-red-600 transition-colors text-gray-500 flex items-center gap-1">
                                                    <img class="w-4 h-4 opacity-50 hover:opacity-100" src="https://img.icons8.com/?size=100&id=83281&format=png&color=000000" alt="">
                                                    Report
                                                </button>
                                                
                                                <div x-show="reportOpen" @click.away="reportOpen = false" x-transition class="absolute left-0 mt-2 w-64 bg-white border border-gray-200 shadow-lg rounded-md p-4 z-10" style="display: none;">
                                                    <h4 class="font-bold text-sm mb-2 text-gray-800">Report Answer</h4>
                                                    <form action="{{ route('reports.store') }}" method="POST">
                                                        @csrf
                                                        <input type="hidden" name="reportable_id" value="{{ $answer->id }}">
                                                        <input type="hidden" name="reportable_type" value="App\Models\Answer">
                                                        <select name="reason" class="w-full text-xs border-gray-300 rounded-md mb-3 focus:ring-red-500 focus:border-red-500">
                                                            <option value="Spam">Spam</option>
                                                            <option value="Inappropriate Content">Inappropriate Content</option>
                                                            <option value="Harassment">Harassment</option>
                                                        </select>
                                                        <button type="submit" class="w-full bg-red-600 text-white text-xs font-bold py-1.5 rounded-md hover:bg-red-700 transition-colors">Submit</button>
                                                    </form>
                                                </div>
                                            </div>
                                        @endif

                                        @if(Auth::id() === $answer->user_id)
                                            <a href="{{ route('answers.edit', $answer) }}" class="hover:text-red-600 transition-colors text-red-500 flex items-center gap-1">
                                                <img class="w-4 h-4" src="https://img.icons8.com/?size=100&id=W7UQ9QQsQFbF&format=png&color=FA5252" alt="">
                                                Edit
                                            </a>
                                            <form action="{{ route('answers.destroy', $answer) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this answer?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="hover:text-red-600 transition-colors text-red-500 flex items-center gap-1">
                                                    <img class="w-4 h-4" src="https://img.icons8.com/?size=100&id=67884&format=png&color=FA5252" alt="">
                                                    Delete
                                                </button>
                                            </form>
                                        @endif
                                    @endauth
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="bg-gray-50 p-6 rounded-lg border border-gray-100 text-center text-gray-500">
                        No answers yet. Be the first to answer!
                    </div>
                @endforelse
            </div>
            
            @if ($answers->hasPages())
                <div class="mb-8">
                    {{ $answers->links() }}
                </div>
            @endif

            <!-- Write Answer Form -->
            <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200">
                <h3 class="text-lg font-bold text-gray-900 mb-4">Your Answer</h3>
                <form action="{{ route('answers.store', $question) }}" method="POST">
                    @csrf
                    <textarea name="body" rows="6" required
                        class="w-full px-4 py-3 border border-gray-300 rounded-md focus:ring-red-500 focus:border-red-500 outline-none transition-colors mb-4 resize-none"
                        placeholder="Write your answer here... Be descriptive and helpful!">{{ old('body') }}</textarea>
                    @error('body')
                        <p class="text-red-500 text-xs mt-1 mb-4">{{ $message }}</p>
                    @enderror
                    <div class="flex justify-end">
                        <button type="submit"
                            class="bg-red-600 text-white px-6 py-2.5 rounded-md font-medium hover:bg-red-700 transition-colors shadow-sm">
                            Post Answer
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="lg:w-1/4">
            <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200 mb-6 text-center">
                <a href="{{ route('users.show', $question->user) }}">
                    <img src="https://ui-avatars.com/api/?name={{ urlencode($question->user->name) }}&background=random" alt="Avatar"
                        class="w-20 h-20 rounded-full mx-auto mb-3 hover:opacity-80 transition-opacity">
                </a>
                <h3 class="text-lg font-bold text-gray-900">
                    <a href="{{ route('users.show', $question->user) }}" class="hover:text-red-600 transition-colors">{{ $question->user->name }}</a>
                </h3>
                <p class="text-sm text-gray-500 mb-4">QuesHub Member</p>
                <div class="flex justify-center gap-4 text-sm font-medium mb-4">
                    <div class="text-center">
                        <span class="block text-gray-900">{{ $question->user->questions()->count() }}</span>
                        <span class="text-gray-500 text-xs">Questions</span>
                    </div>
                    <div class="text-center">
                        <span class="block text-gray-900">{{ $question->user->answers()->count() }}</span>
                        <span class="text-gray-500 text-xs">Answers</span>
                    </div>
                </div>
                <a href="{{ route('users.show', $question->user) }}"
                    class="block w-full py-2 bg-gray-100 hover:bg-gray-200 text-gray-800 rounded-md text-sm font-medium transition-colors">View
                    Profile</a>
            </div>

        </div>
    </div>
@endsection