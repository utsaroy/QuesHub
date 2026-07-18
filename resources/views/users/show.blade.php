@extends('layouts.app')

@section('title', 'User Profile - QuesHub')

@section('content')
    <div class="max-w-4xl mx-auto">
        <!-- Profile Header -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden mb-8">
            <div class="h-32 bg-gradient-to-r from-red-500 to-red-400"></div>
            <div class="px-8 pb-8 relative">
                <div class="flex justify-between items-end -mt-16 mb-4">
                    <img src="https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&background=random" alt="Avatar"
                        class="w-32 h-32 rounded-full border-4 border-white shadow-md bg-white">
                    <div class="flex gap-3">
                        @if (Auth::id() === $user->id)
                            <a href="{{ route('profile.edit') }}"
                                class="bg-gray-100 hover:bg-gray-200 text-gray-800 px-4 py-2 rounded-md font-medium text-sm transition-colors border border-gray-300">
                                Edit Profile
                            </a>
                        @endif
                    </div>
                </div>

                <h1 class="text-3xl font-extrabold text-gray-900">{{ $user->name }}</h1>

                <div class="flex flex-wrap items-center gap-6 text-sm mt-4">
                    <div class="flex items-center gap-2">
                        <img class="w-5 h-5 text-gray-400"
                            src="https://img.icons8.com/?size=100&id=PRY8Qfs0hZs3&format=png&color=FA5252" alt="">
                        <span class="text-gray-600">Joined {{ $user->created_at->format('F Y') }}</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <img class="w-5 h-5" src="https://img.icons8.com/?size=100&id=enP6M_u0BXV3&format=png&color=FA5252"
                            alt="">

                        <span class="font-bold text-gray-900">{{ $reputation }}</span> <span class="text-gray-500">Votes Received</span>
                    </div>
                </div>
            </div>

            <!-- Profile Navigation -->
            <div class="border-t border-gray-200 px-8 flex gap-8">
                <a href="{{ route('users.show', ['user' => $user->id, 'tab' => 'questions']) }}" 
                    class="py-4 font-bold text-sm border-b-2 {{ $tab === 'questions' ? 'text-red-600 border-red-600' : 'text-gray-500 hover:text-gray-700 border-transparent' }}">
                    Questions ({{ $user->questions_count }})
                </a>
                <a href="{{ route('users.show', ['user' => $user->id, 'tab' => 'answers']) }}" 
                    class="py-4 font-bold text-sm border-b-2 {{ $tab === 'answers' ? 'text-red-600 border-red-600' : 'text-gray-500 hover:text-gray-700 border-transparent' }}">
                    Answers ({{ $user->answers_count }})
                </a>
            </div>
        </div>

        <!-- Content Feed -->
        <div class="space-y-4">
            <h2 class="text-xl font-bold text-gray-900 mb-4">
                {{ $tab === 'questions' ? 'Questions asked by ' : 'Answers by ' }} {{ explode(' ', trim($user->name))[0] }}
            </h2>

            @forelse ($feed as $item)
                @if ($tab === 'questions')
                    <!-- Question Item -->
                    <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200 hover:border-red-300 transition-colors">
                        <div class="flex gap-4">
                            <div class="flex flex-col items-center gap-1 text-gray-500 min-w-[50px]">
                                <span class="font-bold text-gray-700 text-lg">{{ $item->votes_sum_type ?? 0 }}</span>
                                <span class="text-xs">votes</span>
                            </div>

                            <div class="flex-1">
                                <a href="{{ route('questions.show', $item) }}" class="block text-lg font-bold text-gray-900 mb-2 hover:text-red-600">{{ $item->title }}</a>
                                <div class="flex items-center justify-between">
                                    <div class="flex gap-2">
                                        @foreach ($item->tags as $tag)
                                            <span class="bg-gray-100 text-gray-600 px-2 py-1 rounded-md text-xs font-medium">{{ $tag->name }}</span>
                                        @endforeach
                                    </div>
                                    <span class="text-xs text-gray-500">Asked {{ $item->created_at->diffForHumans() }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                @else
                    <!-- Answer Item -->
                    <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200 hover:border-red-300 transition-colors">
                        <div class="flex gap-4">
                            <div class="flex flex-col items-center gap-1 text-gray-500 min-w-[50px]">
                                <span class="font-bold text-gray-700 text-lg">{{ $item->votes_sum_type ?? 0 }}</span>
                                <span class="text-xs">votes</span>
                            </div>

                            <div class="flex-1">
                                <p class="text-xs text-gray-500 mb-1">Answered to:</p>
                                <a href="{{ route('questions.show', $item->question) }}" class="block text-lg font-bold text-gray-900 mb-2 hover:text-red-600">{{ $item->question->title }}</a>
                                <div class="prose max-w-none text-gray-700 text-sm mb-4 line-clamp-3 whitespace-pre-wrap">{{ $item->body }}</div>
                                <div class="flex justify-between items-center text-xs text-gray-500">
                                    <a href="{{ route('questions.show', $item->question) }}" class="text-red-600 hover:underline">Read full answer</a>
                                    <span>Answered {{ $item->created_at->diffForHumans() }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif
            @empty
                <div class="bg-white p-8 rounded-lg shadow-sm border border-gray-200 text-center">
                    <p class="text-gray-500 mb-4">This user hasn't posted any {{ $tab }} yet.</p>
                </div>
            @endforelse

            <!-- Pagination -->
            <div class="mt-8 flex justify-center">
                {{ $feed->appends(['tab' => $tab])->links() }}
            </div>
        </div>
    </div>
@endsection