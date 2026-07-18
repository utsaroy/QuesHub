@extends('layouts.app')

@section('title', 'Ask a Question - QuesHub')

@section('content')
    <div class="max-w-3xl mx-auto">
        <div class="bg-white p-8 rounded-lg shadow-sm border border-gray-200">
            <h1 class="text-2xl font-bold text-gray-900 mb-6">Ask a Public Question</h1>

            <form action="{{ route('questions.store') }}" method="POST">
                @csrf
                <div class="mb-6">
                    <label for="title" class="block text-sm font-bold text-gray-700 mb-2">Title</label>
                    <p class="text-xs text-gray-500 mb-2">Be specific and imagine you're asking a question to another person.</p>
                    <input type="text" name="title" id="title" value="{{ old('title') }}"
                        class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-red-500 focus:border-red-500 transition-colors"
                        placeholder="e.g. How do I install Laravel on Windows?" required>
                    @error('title')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-6">
                    <label for="body" class="block text-sm font-bold text-gray-700 mb-2">Body</label>
                    <p class="text-xs text-gray-500 mb-2">Include all the information someone would need to answer your question.</p>
                    <textarea name="body" id="body" rows="10"
                        class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-red-500 focus:border-red-500 transition-colors resize-none"
                        placeholder="Explain your problem, what you have tried, and what you expect..." required>{{ old('body') }}</textarea>
                    @error('body')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-6">
                    <label for="tags" class="block text-sm font-bold text-gray-700 mb-2">Tags</label>
                    <p class="text-xs text-gray-500 mb-2">Add up to 5 tags to describe what your question is about (comma separated).</p>
                    <input type="text" name="tags" id="tags" value="{{ old('tags') }}"
                        class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-red-500 focus:border-red-500 transition-colors"
                        placeholder="e.g. laravel, php, web development">
                    @error('tags')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex justify-end gap-4">
                    <a href="{{ route('feed') }}" class="px-6 py-2 border border-gray-300 text-gray-700 rounded-md hover:bg-gray-50 transition-colors font-medium">Cancel</a>
                    <button type="submit"
                        class="px-6 py-2 bg-red-600 text-white rounded-md hover:bg-red-700 transition-colors font-medium shadow-sm">
                        Post Question
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
