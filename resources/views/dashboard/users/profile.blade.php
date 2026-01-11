@extends('layouts.dashboard')

@section('title', 'User Profile')

@section('page-title', 'User Profile')

@section('content')
<div class="max-w-4xl mx-auto bg-white shadow rounded-lg overflow-hidden">
    <!-- Profile Header -->
    <div class="bg-indigo-600 p-6 flex items-center space-x-6">
        <img src="https://i.pravatar.cc/100?u={{ auth()->user()->id }}" alt="Avatar"
             class="w-24 h-24 rounded-full border-4 border-white">
        <div>
            <h2 class="text-2xl font-bold text-white">{{ auth()->user()->name }}</h2>
            <p class="text-indigo-200">{{ auth()->user()->email }}</p>
        </div>
        <div class="ml-auto">
            <a href="{{ route('users.edit', auth()->user()->id) }}"
               class="bg-white text-indigo-600 px-4 py-2 rounded shadow hover:bg-indigo-50">
                Edit Profile
            </a>
        </div>
    </div>

    <!-- Profile Details -->
    <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-6">

        <!-- Stats -->
        <div class="space-y-3">
            <h3 class="text-lg font-semibold text-gray-700">Statistics</h3>
            <ul class="space-y-2 text-gray-600">
                <li><span class="font-semibold text-gray-800">Role:</span> {{ auth()->user()->roles->pluck('name')->join(', ') }}</li>
                <li><span class="font-semibold text-gray-800">Joined:</span> {{ auth()->user()->created_at->format('M d, Y') }}</li>
            </ul>
        </div>
    </div>


</div>
@endsection
