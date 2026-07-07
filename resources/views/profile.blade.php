@extends('layouts.app')

@section('title', 'User Profile - QuesHub')

@section('content')
    <div class="max-w-4xl mx-auto">
        <!-- Profile Header -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden mb-8">
            <div class="h-32 bg-gradient-to-r from-red-500 to-red-400"></div>
            <div class="px-8 pb-8 relative">
                <div class="flex justify-between items-end -mt-16 mb-4">
                    <img src="https://ui-avatars.com/api/?name=Taki+Tahmid&background=random" alt="Avatar"
                        class="w-32 h-32 rounded-full border-4 border-white shadow-md bg-white">
                    <div class="flex gap-3">
                        <button
                            class="bg-gray-100 hover:bg-gray-200 text-gray-800 px-4 py-2 rounded-md font-medium text-sm transition-colors border border-gray-300">
                            Edit Profile
                        </button>
                        <button
                            class="bg-red-600 hover:bg-red-700 text-white px-6 py-2 rounded-md font-medium text-sm transition-colors shadow-sm">
                            Follow
                        </button>
                    </div>
                </div>

                <h1 class="text-3xl font-extrabold text-gray-900">Taki Tahmid</h1>
                <p class="text-gray-500 text-sm mb-4">Web Developer Student @ University</p>

                <div class="prose text-gray-700 text-sm max-w-2xl mb-6">
                    <p>Passionate about web development, open source, and learning new technologies. Currently focusing on
                        mastering Laravel, Vue.js, and Tailwind CSS. Always happy to help others debug their code!</p>
                </div>

                <div class="flex flex-wrap items-center gap-6 text-sm">
                    <div class="flex items-center gap-2">
                        <img class="w-5 h-5 text-gray-400"
                            src="https://img.icons8.com/?size=100&id=59830&format=png&color=FA5252" alt="">
                        <span class="text-gray-600">Dhaka, Bangladesh</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <img class="w-5 h-5 text-gray-400"
                            src="https://img.icons8.com/?size=100&id=PRY8Qfs0hZs3&format=png&color=FA5252" alt="">
                        <span class="text-gray-600">Joined September 2023</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <img class="w-5 h-5" src="https://img.icons8.com/?size=100&id=enP6M_u0BXV3&format=png&color=FA5252"
                            alt="">

                        <span class="font-bold text-gray-900">4,250</span> <span class="text-gray-500">Reputation</span>
                    </div>
                </div>
            </div>

            <!-- Profile Navigation -->
            <div class="border-t border-gray-200 px-8 flex gap-8">
                <button class="py-4 text-red-600 font-bold border-b-2 border-red-600 text-sm">Questions (12)</button>
                <button
                    class="py-4 text-gray-500 hover:text-gray-700 font-medium border-b-2 border-transparent text-sm">Answers
                    (45)</button>
                <button
                    class="py-4 text-gray-500 hover:text-gray-700 font-medium border-b-2 border-transparent text-sm">Followers
                    (150)</button>
                <button
                    class="py-4 text-gray-500 hover:text-gray-700 font-medium border-b-2 border-transparent text-sm">Following
                    (23)</button>
            </div>
        </div>

        <!-- Content Feed -->
        <div class="space-y-4">
            <h2 class="text-xl font-bold text-gray-900 mb-4">Questions asked by Taki</h2>

            <!-- Question Item 1 -->
            <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200 hover:border-red-300 transition-colors">
                <div class="flex gap-4">
                    <div class="flex flex-col items-center gap-1 text-gray-500 min-w-[50px]">
                        <span class="font-bold text-gray-700 text-lg">42</span>
                        <span class="text-xs">votes</span>
                    </div>

                    <div class="flex-1">
                        <a href="/question" class="block text-lg font-bold text-gray-900 mb-2 hover:text-red-600">What are
                            the best practices for learning Laravel 11?</a>
                        <div class="flex items-center justify-between">
                            <div class="flex gap-2">
                                <span class="bg-red-50 text-red-600 px-2 py-1 rounded-md text-xs font-medium">Laravel</span>
                                <span class="bg-gray-100 text-gray-600 px-2 py-1 rounded-md text-xs font-medium">PHP</span>
                            </div>
                            <span class="text-xs text-gray-500">Asked 2 hours ago</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Question Item 2 -->
            <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200 hover:border-red-300 transition-colors">
                <div class="flex gap-4">
                    <div class="flex flex-col items-center gap-1 text-gray-500 min-w-[50px]">
                        <span class="font-bold text-gray-700 text-lg">15</span>
                        <span class="text-xs">votes</span>
                    </div>

                    <div class="flex-1">
                        <a href="/question" class="block text-lg font-bold text-gray-900 mb-2 hover:text-red-600">How to
                            handle authentication in a Vue SPA with Laravel API?</a>
                        <div class="flex items-center justify-between">
                            <div class="flex gap-2">
                                <span
                                    class="bg-green-50 text-green-600 px-2 py-1 rounded-md text-xs font-medium">Vue.js</span>
                                <span
                                    class="bg-gray-100 text-gray-600 px-2 py-1 rounded-md text-xs font-medium">Authentication</span>
                            </div>
                            <span class="text-xs text-gray-500">Asked 3 days ago</span>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
@endsection