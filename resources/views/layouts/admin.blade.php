@extends('layouts.admin')

@section('content')

    <div class="flex">

        <!-- SIDEBAR -->
        <aside class="w-64 bg-gray-900 text-white min-h-screen p-4 flex flex-col justify-between">
            
            <!-- TOP MENU -->
            <div>
                <h2 class="text-xl font-bold mb-6">Admin</h2>

                <nav class="space-y-2">
                    <a href="/dashboard" class="block hover:bg-gray-700 p-2 rounded">Dashboard</a>
                    <a href="/admin/projects" class="block hover:bg-gray-700 p-2 rounded">Projects</a>
                </nav>
            </div>

            <!-- LOGOUT BUTTON 🔥 -->
            <div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                        class="w-full bg-red-500 hover:bg-red-600 text-white p-2 rounded">
                        Logout
                    </button>
                </form>
            </div>

        </aside>

        <!-- CONTENT -->
        <main class="flex-1 p-6">
            @yield('projects')
        </main>

    </div>

    @livewireScripts
@endsection
