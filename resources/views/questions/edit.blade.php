@extends('layouts.app')

@section('title', 'Edit Question - QuesHub')

@section('content')
    <div class="max-w-3xl mx-auto">
        <div class="bg-white p-8 rounded-lg shadow-sm border border-gray-200">
            <h1 class="text-2xl font-bold text-gray-900 mb-6">Edit Question</h1>

            <form action="{{ route('questions.update', $question) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="mb-6">
                    <label for="title" class="block text-sm font-bold text-gray-700 mb-2">Title</label>
                    <input type="text" name="title" id="title" value="{{ old('title', $question->title) }}"
                        class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-red-500 focus:border-red-500 transition-colors"
                        required>
                    @error('title')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-6">
                    <label for="body" class="block text-sm font-bold text-gray-700 mb-2">Body</label>
                    <textarea name="body" id="body" rows="10"
                        class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-red-500 focus:border-red-500 transition-colors resize-none"
                        required>{{ old('body', $question->body) }}</textarea>
                    @error('body')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-6">
                    <label for="tags" class="block text-sm font-bold text-gray-700 mb-2">Tags</label>
                    <input type="text" name="tags" id="tags" value="{{ old('tags', $question->tags->pluck('name')->implode(', ')) }}"
                        class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-red-500 focus:border-red-500 transition-colors">
                    @error('tags')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex justify-end gap-4">
                    <a href="{{ route('questions.show', $question) }}" class="px-6 py-2 border border-gray-300 text-gray-700 rounded-md hover:bg-gray-50 transition-colors font-medium">Cancel</a>
                    <button type="submit"
                        class="px-6 py-2 bg-red-600 text-white rounded-md hover:bg-red-700 transition-colors font-medium shadow-sm">
                        Update Question
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
