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
                    <button
                        class="bg-gray-200 text-gray-700 px-4 py-2 rounded-md text-sm font-medium hover:bg-gray-300">Newest</button>
                    <button
                        class="bg-white text-gray-600 px-4 py-2 rounded-md border border-gray-200 text-sm font-medium hover:bg-gray-50">Most
                        Voted</button>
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
                                    <img src="https://ui-avatars.com/api/?name={{ urlencode($question->user->name) }}&background=random" alt="Avatar"
                                        class="w-6 h-6 rounded-full">
                                    <span class="font-medium text-gray-700">{{ $question->user->name }}</span>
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
                                            0 Answers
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
                    <a href="#"
                        class="bg-gray-100 hover:bg-red-50 hover:text-red-600 text-gray-700 px-3 py-1.5 rounded-full text-sm font-medium transition-colors">Technology
                        (120)</a>
                    <a href="#"
                        class="bg-gray-100 hover:bg-red-50 hover:text-red-600 text-gray-700 px-3 py-1.5 rounded-full text-sm font-medium transition-colors">Programming
                        (85)</a>
                    <a href="#"
                        class="bg-gray-100 hover:bg-red-50 hover:text-red-600 text-gray-700 px-3 py-1.5 rounded-full text-sm font-medium transition-colors">Science
                        (64)</a>
                    <a href="#"
                        class="bg-gray-100 hover:bg-red-50 hover:text-red-600 text-gray-700 px-3 py-1.5 rounded-full text-sm font-medium transition-colors">Mathematics
                        (42)</a>
                    <a href="#"
                        class="bg-gray-100 hover:bg-red-50 hover:text-red-600 text-gray-700 px-3 py-1.5 rounded-full text-sm font-medium transition-colors">History
                        (30)</a>
                </div>
            </div>

            <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200">
                <h3 class="text-lg font-bold text-gray-900 mb-4">Top Contributors</h3>
                <div class="space-y-4">
                    <div class="flex items-center gap-3">
                        <img src="https://ui-avatars.com/api/?name=Rupam+Bose&background=random" alt="Avatar"
                            class="w-10 h-10 rounded-full">
                        <div>
                            <p class="text-sm font-bold text-gray-900">Rupom Bose</p>
                            <p class="text-xs text-gray-500">2.5k Reputation</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-3">
                        <img src="https://ui-avatars.com/api/?name=Mehedi+Hasan&background=random" alt="Avatar"
                            class="w-10 h-10 rounded-full">
                        <div>
                            <p class="text-sm font-bold text-gray-900">Mehedi Hasan</p>
                            <p class="text-xs text-gray-500">1.8k Reputation</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
