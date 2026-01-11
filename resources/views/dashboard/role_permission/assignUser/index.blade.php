@extends('layouts.dashboard')

@section('page-title', 'User Roles List')

@section('content')
    <div class="bg-white shadow rounded p-6">

        @if (session('success'))
            <div class="bg-green-100 text-green-700 p-2 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif
        @if ($errors->any())
            <div class="mb-4 p-4 border border-red-400 bg-red-100 text-red-700 rounded">
                <ul class="list-disc list-inside space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif



        <h2 class="text-xl font-semibold mb-4">Assigned Roles</h2>
        <a href="{{ route('assign-user.create') }}" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">
            Assign New User
        </a>
        <table class="w-full border border-gray-200 rounded mt-4">
            <thead>
                <tr class="bg-gray-100">
                    <th class="border px-4 py-2">#</th>
                    <th class="border px-4 py-2">User</th>
                    <th class="border px-4 py-2">Role</th>
                    <th class="border px-4 py-2">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($users as $user)
                    <tr>
                        <td class="border px-4 py-2">{{ $loop->iteration }}</td>
                        <td class="border px-4 py-2">{{ $user->name }} ({{ $user->email }})</td>
                        <td class="border px-4 py-2">{{ $user->roles->implode('name', ', ') ?: '—' }}</td>
                        <td class="border px-4 py-2 space-x-2">
                            <a href="{{ route('assign-user.edit', $user->id) }}"
                                class="bg-yellow-500 text-white px-2 py-1 rounded hover:bg-yellow-600">Edit</a>

                            @foreach ($user->roles as $role)
                                <form
                                    action="{{ route('assign-user.destroy', ['user' => $user->id, 'role' => $role->id]) }}"
                                    method="POST" class="inline-block">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        onclick="return confirm('Remove role {{ $role->name }} from user?')"
                                        class="bg-red-500 text-white px-2 py-1 rounded hover:bg-red-600">
                                        Remove {{ $role->name }}
                                    </button>
                                </form>
                            @endforeach

                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="border px-4 py-2 text-center">No roles assigned yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

    </div>
@endsection
