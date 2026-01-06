@extends('layouts.app')

@section('content')
    <div class="w-full max-w-2xl mx-auto">
        <div class="flex items-center justify-between mb-6">
            <h1 class="text-3xl font-bold text-gray-800">View Post</h1>
            <a href="{{ route('posts.index') }}" class="text-blue-500 hover:text-blue-700 font-bold">
                Back to List
            </a>
        </div>

        <div class="bg-white shadow-md rounded px-8 pt-6 pb-8 mb-4">
            
            @if($post->image)
            <div class="mb-6">
                <img src="/storage/posts/{{ $post->image }}" class="w-full rounded shadow">
            </div>
            @endif

            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">
                    Title
                </label>
                <div class="text-gray-900 text-lg">
                    {{ $post->title }}
                </div>
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">
                    Status
                </label>
                <div>
                     @if($post->status)
                        <span class="bg-green-200 text-green-600 py-1 px-3 rounded-full text-xs">Active</span>
                    @else
                        <span class="bg-red-200 text-red-600 py-1 px-3 rounded-full text-xs">Inactive</span>
                    @endif
                </div>
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">
                    Description
                </label>
                <div class="text-gray-700 whitespace-pre-line">
                    {{ $post->description }}
                </div>
            </div>
            
             <div class="flex items-center mt-6">
                 <a href="{{ route('posts.edit', $post->id) }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline mr-2">
                    Edit
                </a>
                <form action="{{ route('posts.destroy', $post->id) }}" method="POST" onsubmit="return confirm('Are you sure?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                        Delete
                    </button>
                </form>
            </div>
        </div>
    </div>
@endsection