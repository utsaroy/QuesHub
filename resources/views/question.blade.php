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
                    <div class="flex flex-col items-center gap-2">
                        <button class="text-gray-400 hover:text-red-500">
                            <img class="w-8 h-8"
                                src="https://img.icons8.com/?size=100&id=p4GKpK6kR11d&format=png&color=FA5252" alt="">
                        </button>
                        <span class="font-bold text-gray-700 text-lg">0</span>
                        <button class="text-gray-400 hover:text-blue-500">
                            <img class="w-8 h-8"
                                src="https://img.icons8.com/?size=100&id=wWIe68VyU6Qt&format=png&color=FA5252" alt="">
                        </button>
                    </div>

                    <!-- Question Content -->
                    <div class="flex-1">
                        <div class="flex items-center justify-between mb-4">
                            <div class="flex items-center gap-3">
                                <img src="https://ui-avatars.com/api/?name={{ urlencode($question->user->name) }}&background=random" alt="Avatar"
                                    class="w-10 h-10 rounded-full">
                                <div>
                                    <a href="/profile" class="font-bold text-gray-900 hover:text-red-600">{{ $question->user->name }}</a>
                                    <p class="text-xs text-gray-500">Asked {{ $question->created_at->diffForHumans() }}</p>
                                </div>
                            </div>
                            <div class="text-gray-400">
                                <button class="hover:text-gray-600 p-1">
                                    <img class="w-5 h-5"
                                        src="https://img.icons8.com/?size=100&id=102729&format=png&color=FA5252" alt="">
                                </button>
                            </div>
                        </div>

                        <h1 class="text-2xl font-bold text-gray-900 mb-4">{{ $question->title }}</h1>

                        <div class="prose max-w-none text-gray-700 mb-6 whitespace-pre-wrap">{{ $question->body }}</div>

                        <div class="flex flex-wrap gap-2 mb-6">
                            <!-- Tags will go here later -->
                        </div>

                        <div class="flex items-center gap-6 text-sm text-gray-500 border-t border-gray-100 pt-4">
                            <span class="flex items-center gap-1">
                                <img class="w-5 h-5" src="https://img.icons8.com/?size=100&id=61637&format=png&color=FA5252"
                                    alt="">
                                0 Answers
                            </span>
                            <span class="flex items-center gap-1">
                                <img class="w-5 h-5" src="https://img.icons8.com/?size=100&id=85130&format=png&color=FA5252"
                                    alt="">
                                {{ $question->views }} Views
                            </span>
                            <button
                                class="flex items-center gap-1 hover:text-red-600 ml-auto font-medium text-red-500 transition-colors">
                                <img class="w-5 h-5"
                                    src="https://img.icons8.com/?size=100&id=100038&format=png&color=FA5252" alt="">
                                Share
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Answers Section (Hidden for now) -->
            {{--
            <h2 class="text-xl font-bold text-gray-900 mb-4">5 Answers</h2>
            ...
            --}}
            <div class="mt-8 text-center text-gray-500 bg-gray-50 py-8 rounded-lg border border-gray-100">
                <p>Answers are currently disabled for this phase of development.</p>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="lg:w-1/4">
            <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200 mb-6 text-center">
                <img src="https://ui-avatars.com/api/?name=Taki+Tahmid&background=random" alt="Avatar"
                    class="w-20 h-20 rounded-full mx-auto mb-3">
                <h3 class="text-lg font-bold text-gray-900">Taki Tahmid</h3>
                <p class="text-sm text-gray-500 mb-4">Web Developer Student</p>
                <div class="flex justify-center gap-4 text-sm font-medium mb-4">
                    <div class="text-center">
                        <span class="block text-gray-900">12</span>
                        <span class="text-gray-500 text-xs">Questions</span>
                    </div>
                    <div class="text-center">
                        <span class="block text-gray-900">45</span>
                        <span class="text-gray-500 text-xs">Answers</span>
                    </div>
                </div>
                <a href="/profile"
                    class="block w-full py-2 bg-gray-100 hover:bg-gray-200 text-gray-800 rounded-md text-sm font-medium transition-colors">View
                    Profile</a>
            </div>

            <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200">
                <h3 class="text-lg font-bold text-gray-900 mb-4">Related Questions</h3>
                <div class="space-y-4">
                    <a href="#" class="block group">
                        <h4 class="text-sm font-bold text-gray-800 group-hover:text-red-600 mb-1">How to setup Vue with
                            Laravel Breeze?</h4>
                        <p class="text-xs text-gray-500">15 Answers • 342 Views</p>
                    </a>
                    <a href="#" class="block group">
                        <h4 class="text-sm font-bold text-gray-800 group-hover:text-red-600 mb-1">Understanding Middleware
                            in Laravel</h4>
                        <p class="text-xs text-gray-500">8 Answers • 120 Views</p>
                    </a>
                    <a href="#" class="block group">
                        <h4 class="text-sm font-bold text-gray-800 group-hover:text-red-600 mb-1">Best way to structure
                            controllers?</h4>
                        <p class="text-xs text-gray-500">22 Answers • 560 Views</p>
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection