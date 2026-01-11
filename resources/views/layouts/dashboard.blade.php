<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Dashboard')</title>

    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 font-sans">

    <div class="flex min-h-screen">

        <!-- Sidebar -->
        <aside class="w-64 bg-gray-900 text-gray-100 hidden md:flex flex-col">
            <div class="px-6 py-4 text-xl font-bold border-b border-gray-800">
                <a href="{{ route('dashboard.index') }}" class="hover:text-indigo-500 transition">
                    Dashboard
                </a>
            </div>


            <nav class="flex-1 px-4 py-6 space-y-2">
                @if (auth()->user()->role === 'admin')
                    <a href="{{ route('users.index') }}" class="block px-4 py-2 rounded hover:bg-gray-800">
                        Users
                    </a>
                @endif


                @if (auth()->user()->role === 'admin')
                    <a href="{{ route('roles.index') }}" class="block px-4 py-2 rounded hover:bg-gray-800">
                        Roles
                    </a>
                @endif

                @if (auth()->user()->role === 'admin')
                    <a href="{{ route('permissions.index') }}" class="block px-4 py-2 rounded hover:bg-gray-800">
                        Permissions
                    </a>
                @endif

                @if (auth()->user()->role === 'admin')
                    <a href="{{ route('assign-permission.index') }}" class="block px-4 py-2 rounded hover:bg-gray-800">
                        Assign Permission To Role
                    </a>
                @endif

                 @if (auth()->user()->role === 'admin')
                <a href="{{ route('assign-user.index') }}" class="block px-4 py-2 rounded hover:bg-gray-800">
                    Assign User Role
                </a>
                 @endif


                <a href="{{ route('users.profile') }}" class="block px-4 py-2 rounded hover:bg-gray-800">
                    Settings
                </a>
            </nav>

            <div class="px-6 py-4 border-t border-gray-800 text-sm text-gray-400">
                © {{ date('Y') }} Admin UI
            </div>
        </aside>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col">

            <!-- Topbar -->
            <header class="bg-white shadow px-6 py-4 flex justify-between items-center">
                <h1 class="text-xl font-semibold text-gray-800">
                    @yield('page-title', 'Dashboard')
                </h1>

                <div class="flex items-center space-x-3">
                    @auth
                        <span class="text-xs px-3 py-1 rounded-full bg-indigo-100 text-indigo-700">
                            {{ auth()->user()->name }}
                        </span>

                        <div>
                            <a href="{{ route('users.profile') }}">
                                <img src="https://i.pravatar.cc/40?u={{ auth()->user()->id }}"
                                    class="w-8 h-8 rounded-full border hover:ring-2 hover:ring-indigo-500 transition"
                                    alt="{{ auth()->user()->name }}">
                            </a>
                        </div>


                        <!-- Logout Form -->
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="text-sm text-red-500 hover:text-red-700 ml-2">
                                Logout
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="text-sm text-blue-500 hover:text-blue-700">
                            Login
                        </a>
                        <a href="{{ route('register') }}" class="text-sm text-green-500 hover:text-green-700 ml-2">
                            Register
                        </a>
                    @endauth
                </div>
            </header>

            <!-- Page Content -->
            <main class="flex-1 p-6">
                @yield('content')
            </main>

        </div>
    </div>

</body>

</html>
