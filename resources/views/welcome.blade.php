@extends('layouts.app')

@section('title', 'Welcome to QuesHub')

@section('content')
    <div class="max-w-3xl mx-auto">
        <div class="bg-white shadow-sm rounded-lg overflow-hidden border border-gray-200 p-8 text-center mt-12">
            <h1 class="text-4xl font-bold text-gray-900 mb-6">Welcome to QuesHub</h1>
            <p class="text-lg text-gray-600 mb-10">A question asking and answering platform</p>

            <div class="flex flex-col sm:flex-row justify-center gap-4">
                <a href="#"
                    class="bg-red-600 text-white px-8 py-3 rounded-full font-medium hover:bg-red-700 transition-colors shadow-sm">Ask
                    a Question</a>
                <a href="#"
                    class="bg-gray-100 text-gray-700 px-8 py-3 rounded-full font-medium hover:bg-gray-200 transition-colors">Explore
                    Topics</a>
            </div>
        </div>
    </div>
@endsection