@extends('layouts.dashboard')

@section('content')
    <div class="container mx-auto px-4 py-6">
        <h2 class="text-2xl font-bold mb-6">Assign Roles </h2>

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
            <div class="bg-green-100 text-green-700 px-4 py-2 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('assign-permission.store') }}" method="POST" class="bg-white shadow rounded p-6">
            @csrf

            <div class="mb-4">
                <label for="role" class="block mb-2 text-sm font-medium text-gray-700">
                    Select Role
                </label>

                <select name="role_id" id="role"
                    class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm
               shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-2
               focus:ring-indigo-500">
                    <option value="">Select A Role</option>
                    @foreach ($roles as $role)
                        <option value="{{ $role->id }}">
                            {{ $role->name }}
                        </option>
                    @endforeach
                </select>
            </div>


            <!-- Permissions Checkboxes -->
            <div class="mb-4">
                <label class="block text-gray-700 font-semibold mb-2">Select Permissions</label>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-2">
                    @foreach ($permissions as $permission)
                        <div class="flex items-center space-x-2">
                            <input type="checkbox" name="permissions[]" value="{{ $permission->id }}"
                                id="permission_{{ $permission->id }}"
                                class="h-4 w-4 text-indigo-600 border-gray-300 rounded" {{-- {{ $users->roles->contains($role->id) ? 'checked' : '' }} --}}>
                            <label for="permission_{{ $permission->id }}"
                                class="text-gray-700">{{ $permission->name }}</label>
                        </div>
                    @endforeach
                </div>
            </div>

            <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700 transition">
                Assign Permissions
            </button>
        </form>
    </div>
@endsection
