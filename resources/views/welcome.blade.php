@extends('layouts.app')

@section('title', 'Welcome to QuesHub')

@section('content')
    <div class="max-w-5xl mx-auto mt-8">
        <div class="hero-container border border-red-100">
            <div class="floating-shape shape-1"></div>
            <div class="floating-shape shape-2"></div>

            <div class="hero-content text-center py-20 px-4">
                <h1 class="text-5xl font-extrabold text-gray-900 mb-6 tracking-tight">
                    Welcome to <span class="text-red-600">QuesHub</span>
                </h1>
                <p class="text-xl text-gray-600 mb-8 max-w-2xl mx-auto h-12">
                    The best place to Ask<span id="typewriter" class="font-semibold text-red-500 typewriter-text"></span>
                </p>

                <div class="flex flex-col sm:flex-row justify-center gap-4 mt-8">
                    <a href="/register"
                        class="bg-red-600 text-white px-8 py-3 rounded-full text-lg font-medium hover:bg-red-700 hover:shadow-lg transition-all transform hover:-translate-y-1">
                        Join the Community
                    </a>
                    <a href="/feed"
                        class="bg-white text-gray-800 border border-gray-200 px-8 py-3 rounded-full text-lg font-medium hover:bg-gray-50 hover:shadow-md transition-all transform hover:-translate-y-1">
                        Explore Questions
                    </a>
                </div>
            </div>
        </div>

        <div class="grid md:grid-cols-3 gap-8 mt-16">
            <div class="bg-white p-6 rounded-xl border border-gray-100 shadow-sm text-center">
                <div class="w-12 h-12 bg-red-100 text-red-600 rounded-full flex items-center justify-center mx-auto mb-4">
                    <img class="w-6 h-6" src="https://img.icons8.com/?size=100&id=7857&format=png&color=FA5252" alt="">
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-2">Ask Anything</h3>
                <p class="text-gray-600">Got a question? Our community of experts and peers is here to help you out.</p>
            </div>
            <div class="bg-white p-6 rounded-xl border border-gray-100 shadow-sm text-center">
                <div class="w-12 h-12 bg-red-100 text-red-600 rounded-full flex items-center justify-center mx-auto mb-4">
                    <img class="w-6 h-6" src="https://img.icons8.com/?size=100&id=9480&format=png&color=FA5252" alt="">
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-2">Share Knowledge</h3>
                <p class="text-gray-600">Answer questions and share your expertise to build your reputation.</p>
            </div>
            <div class="bg-white p-6 rounded-xl border border-gray-100 shadow-sm text-center">
                <div class="w-12 h-12 bg-red-100 text-red-600 rounded-full flex items-center justify-center mx-auto mb-4">
                    <img class="w-6 h-6" src="https://img.icons8.com/?size=100&id=8444&format=png&color=FA5252" alt="">
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-2">Earn Upvotes</h3>
                <p class="text-gray-600">The best answers float to the top thanks to our community voting system.</p>
            </div>
        </div>
    </div>
@endsection