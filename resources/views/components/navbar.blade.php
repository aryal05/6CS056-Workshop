<nav class="bg-gray-900 text-white shadow-sm">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-3.5 flex flex-col md:flex-row items-center justify-between gap-4">
        <a href="{{ url('/') }}" class="text-lg font-semibold tracking-tight text-white hover:text-gray-200 transition-colors">
            Training Institute
        </a>

        <div class="flex flex-wrap items-center justify-center gap-2 sm:gap-3">
            @auth
                <a href="{{ route('students.index') }}"
                   class="px-3 py-2 rounded-md text-sm font-medium transition-colors {{ request()->routeIs('students.*') ? 'bg-gray-800 text-white' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}">
                    Students
                </a>

                <a href="{{ route('courses.index') }}"
                   class="px-3 py-2 rounded-md text-sm font-medium transition-colors {{ request()->routeIs('courses.*') ? 'bg-gray-800 text-white' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}">
                    Courses
                </a>

                <form action="{{ url('/logout') }}" method="POST" class="inline">
                    @csrf
                    <button type="submit"
                            class="px-3 py-2 rounded-md text-sm font-medium text-gray-300 hover:bg-gray-800 hover:text-white cursor-pointer transition-colors">
                        Logout
                    </button>
                </form>
            @endauth

            @guest
                <a href="{{ url('/register') }}"
                   class="px-3 py-2 rounded-md text-sm font-medium transition-colors {{ request()->is('register') ? 'bg-gray-800 text-white' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}">
                    Register
                </a>
                <a href="{{ route('login') }}"
                   class="px-3 py-2 rounded-md text-sm font-medium transition-colors {{ request()->routeIs('login') ? 'bg-gray-800 text-white' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}">
                    Login
                </a>
            @endguest
        </div>
    </div>
</nav>
