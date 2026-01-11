@extends('layouts.dashboard')

@section('page-title', 'Assign Roles to User')

@section('content')
    <div class="bg-white shadow rounded p-6">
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
            <div class="bg-green-100 text-green-700 p-2 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('assign-user.store') }}" method="POST">
            @csrf

            <!-- Select User -->
            <div class="mb-4">
                <label for="user_id" class="block text-gray-700 font-semibold mb-2">
                    Select User
                </label>
                <select name="user_id" id="user_id" class="w-full border border-black  rounded px-3 py-2" required>
                    <option value="">Choose User</option>
                    @foreach ($users as $user)
                        <option value="{{ $user->id }}">
                            {{ $user->name }} ({{ $user->email }})
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Select One Role -->
            <div class="mb-4">
                <label for="role_id" class="block text-gray-700 font-semibold mb-2">
                    Select Role
                </label>
                <select name="role_id" id="role_id" class="w-full border border-black rounded px-3 py-2" required>
                    <option value="">Choose Role</option>
                    @foreach ($roles as $role)
                        <option value="{{ $role->id }}">
                            {{ $role->name }}
                        </option>
                    @endforeach
                </select>
            </div>


            <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700 transition">
                Assign Roles
            </button>
        </form>
    </div>
@endsection
