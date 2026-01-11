@extends('layouts.dashboard')

@section('content')
    <div class="container mx-auto px-4 py-6">
        <h2 class="text-2xl font-bold mb-6">Roles & Permissions</h2>

        <a href="{{ route('assign-permission.create') }}"
            class="bg-indigo-600 text-white px-2 py-2 rounded hover:bg-indigo-700 transition">
            Assign Permissions
        </a>

        @if (session('success'))
            <div class="bg-green-100 text-green-700 px-4 py-2 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-white shadow rounded p-6 mt-5">
            <table class="min-w-full divide-y divide-gray-200">
                <thead>
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Role</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Permissions</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @foreach ($roles as $role)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap">{{ $role->name }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @foreach ($role->permissions as $perm)
                                    <span
                                        class="inline-block bg-gray-200 text-gray-700 px-2 py-1 rounded text-xs mr-1 mb-1">
                                        {{ $perm->name }}
                                    </span>
                                @endforeach
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <a href="{{ route('assign-permission.edit', $role->id) }}"
                                    class="text-indigo-600 bg-green-400 px-3 py-1 rounded hover:text-indigo-900 font-medium inline-block mr-2">
                                    Edit
                                </a>

                                @if ($role->permissions->count())
                                    <form action="{{ route('assign-permission.destroy', $role->id) }}" method="POST"
                                        class="inline-block ml-2">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            onclick="return confirm('Are you sure you want to remove ALL permissions from this role?')"
                                            class="bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600">
                                            Remove Permission
                                        </button>
                                    </form>
                                @endif




                            </td>


                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
