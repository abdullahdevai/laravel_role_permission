@extends('layouts.dashboard')

@section('page-title', 'Edit Assigned Role')

@section('content')
    <div class="bg-white shadow rounded p-6 max-w-lg mx-auto mt-10">

        @if ($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                <strong class="font-bold">Whoops!</strong>
                <span class="block">There were some problems with your input:</span>
                <ul class="mt-2 list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if (session('success'))
            <div class="bg-green-100 text-green-700 p-3 rounded mb-6">
                {{ session('success') }}
            </div>
        @endif


        <form action="{{ route('assign-user.update', $user->id) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-gray-700 font-semibold mb-2">User</label>

                <input type="hidden" name="user_id" value="{{ $user->id }}">
                <input type="text" value="{{ $user->name }} ({{ $user->email }})" disabled
                    class="w-full border border-gray-300 rounded px-3 py-2 bg-gray-100 cursor-not-allowed">
            </div>

            <div>
                <label for="role_id" class="block text-gray-700 font-semibold mb-2">Select Role</label>
                <select name="role_id" id="role_id"
                    class="w-full border border-gray-300 rounded px-3 py-2 focus:ring focus:ring-indigo-200" required>
                    <option value="">-- Choose Role --</option>
                    @foreach ($roles as $role)
                        <option value="{{ $role->id }}" {{ $user->roles->contains($role->id) ? 'selected' : '' }}>
                            {{ $role->name }}
                        </option>
                    @endforeach
                </select>

                <!-- Validation Error -->
                @error('role_id')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Buttons -->
            <div class="flex items-center space-x-4">
                <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700 transition">
                    Update Role
                </button>

                <a href="{{ route('assign-user.index') }}"
                    class="bg-gray-300 text-gray-700 px-4 py-2 rounded hover:bg-gray-400 transition">
                    Cancel
                </a>
            </div>
        </form>
    </div>
@endsection
