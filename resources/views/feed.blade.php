@extends('layouts.app')

@section('title', 'QuesHub - Home')

@section('content')
    <div class="flex flex-col lg:flex-row gap-8">
        <!-- Main Feed -->
        <div class="lg:w-3/4">
            <div class="flex items-center justify-between mb-6">
                <h1 class="text-2xl font-bold text-gray-900">
                    {{ request('q') ? 'Search results for "'.request('q').'"' : 'Recent Questions' }}
                </h1>
                <div class="flex gap-2">
                    <a href="{{ route('feed', ['q' => request('q'), 'sort' => 'newest']) }}"
                        class="{{ request('sort', 'newest') === 'newest' ? 'bg-gray-200 text-gray-700' : 'bg-white text-gray-600 border border-gray-200 hover:bg-gray-50' }} px-4 py-2 rounded-md text-sm font-medium transition-colors">
                        Newest
                    </a>
                    <a href="{{ route('feed', ['q' => request('q'), 'sort' => 'votes']) }}"
                        class="{{ request('sort') === 'votes' ? 'bg-gray-200 text-gray-700' : 'bg-white text-gray-600 border border-gray-200 hover:bg-gray-50' }} px-4 py-2 rounded-md text-sm font-medium transition-colors">
                        Most Voted
                    </a>
                </div>
            </div>

            <div class="space-y-4">
                @if (session('success'))
                    <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-md mb-4 text-sm">
                        {{ session('success') }}
                    </div>
                @endif
                
                @forelse ($questions as $question)
                    <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200 hover:border-red-300 transition-colors">
                        <div class="flex gap-4">
                            <!-- Voting Column -->
                            <div class="flex flex-col items-center gap-1">
                                <form action="{{ route('questions.vote', $question) }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="type" value="1">
                                    <button type="submit" class="text-gray-400 hover:text-red-500">
                                        <img class="w-6 h-6" src="https://img.icons8.com/?size=100&id=p4GKpK6kR11d&format=png&color=FA5252" alt="">
                                    </button>
                                </form>
                                <span class="font-bold text-gray-700">{{ $question->votes_sum_type ?? 0 }}</span>
                                <form action="{{ route('questions.vote', $question) }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="type" value="-1">
                                    <button type="submit" class="text-gray-400 hover:text-blue-500">
                                        <img class="w-6 h-6" src="https://img.icons8.com/?size=100&id=wWIe68VyU6Qt&format=png&color=FA5252" alt="">
                                    </button>
                                </form>
                            </div>

                            <!-- Content -->
                            <div class="flex-1">
                                <div class="flex items-center gap-2 mb-2 text-xs text-gray-500">
                                    <a href="{{ route('users.show', $question->user) }}">
                                        <img src="https://ui-avatars.com/api/?name={{ urlencode($question->user->name) }}&background=random" alt="Avatar"
                                            class="w-6 h-6 rounded-full">
                                    </a>
                                    <a href="{{ route('users.show', $question->user) }}" class="font-medium text-gray-700 hover:text-red-600 transition-colors">{{ $question->user->name }}</a>
                                    <span>•</span>
                                    <span>{{ $question->created_at->diffForHumans() }}</span>
                                </div>
                                <a href="{{ route('questions.show', $question->id) }}" class="block text-xl font-bold text-gray-900 mb-2 hover:text-red-600">
                                    {{ $question->title }}
                                </a>
                                <p class="text-gray-600 text-sm mb-4 line-clamp-2">{{ Str::limit($question->body, 200) }}</p>

                                <div class="flex items-center justify-between">
                                    <div class="flex flex-wrap gap-2">
                                        @foreach ($question->tags as $tag)
                                            <span class="bg-gray-100 text-gray-600 px-2 py-1 rounded-md text-xs font-medium">{{ $tag->name }}</span>
                                        @endforeach
                                    </div>
                                    <div class="flex items-center gap-4 text-sm text-gray-500">
                                        <span class="flex items-center gap-1">
                                            <img class="w-4 h-4" src="https://img.icons8.com/?size=100&id=61637&format=png&color=FA5252" alt="">
                                            {{ $question->answers_count }} Answers
                                        </span>
                                        <span class="flex items-center gap-1">
                                            <img class="w-4 h-4" src="https://img.icons8.com/?size=100&id=85130&format=png&color=FA5252" alt="">
                                            {{ $question->views }} Views
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="bg-white p-8 rounded-lg shadow-sm border border-gray-200 text-center">
                        <p class="text-gray-500 mb-4">No questions have been asked yet.</p>
                        <a href="{{ route('questions.create') }}" class="inline-block bg-red-600 text-white px-4 py-2 rounded-md hover:bg-red-700 transition-colors">Be the first to ask!</a>
                    </div>
                @endforelse
            </div>

            <!-- Pagination -->
            <div class="mt-8 flex justify-center">
                {{ $questions->links() }}
            </div>
        </div>

        <!-- Sidebar -->
        <div class="lg:w-1/4">
            <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200 mb-6">
                <h3 class="text-lg font-bold text-gray-900 mb-4">Popular Topics</h3>
                <div class="flex flex-wrap gap-2">
                    @forelse ($popularTags as $tag)
                        <a href="{{ route('feed', ['q' => $tag->name]) }}"
                            class="bg-gray-100 hover:bg-red-50 hover:text-red-600 text-gray-700 px-3 py-1.5 rounded-full text-sm font-medium transition-colors">
                            {{ $tag->name }} ({{ $tag->questions_count }})
                        </a>
                    @empty
                        <span class="text-sm text-gray-500">No topics yet.</span>
                    @endforelse
                </div>
            </div>

            <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200">
                <h3 class="text-lg font-bold text-gray-900 mb-4">Top Contributors</h3>
                <div class="space-y-4">
                    @forelse ($topContributors as $contributor)
                        <div class="flex items-center gap-3">
                            <a href="{{ route('users.show', $contributor) }}">
                                <img src="https://ui-avatars.com/api/?name={{ urlencode($contributor->name) }}&background=random" alt="Avatar"
                                    class="w-10 h-10 rounded-full hover:opacity-80 transition-opacity">
                            </a>
                            <div>
                                <a href="{{ route('users.show', $contributor) }}" class="text-sm font-bold text-gray-900 hover:text-red-600 transition-colors">{{ $contributor->name }}</a>
                                <p class="text-xs text-gray-500">{{ $contributor->answers_count }} Answers</p>
                            </div>
                        </div>
                    @empty
                        <span class="text-sm text-gray-500">No contributors yet.</span>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
@endsection
