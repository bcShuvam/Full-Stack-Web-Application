<nav class="bg-gray-900 text-white shadow-md">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="flex flex-col md:flex-row md:items-center md:justify-between py-4 gap-4">

            {{-- Application Brand --}}
            <a href="{{ route('courses.index') }}"
               class="text-xl font-bold tracking-wide">
                Training Institute
            </a>

            {{-- Navigation Links --}}
            <div class="flex flex-col md:flex-row md:items-center gap-2 md:gap-4">

                @guest
                    <a href="{{ route('register') }}"
                       class="px-3 py-2 rounded-md hover:bg-gray-700 transition
                       {{ request()->routeIs('register') ? 'bg-gray-700' : '' }}">
                        Register
                    </a>

                    <a href="{{ route('login') }}"
                       class="px-3 py-2 rounded-md hover:bg-gray-700 transition
                       {{ request()->routeIs('login') ? 'bg-gray-700' : '' }}">
                        Login
                    </a>
                @endguest

                @auth
                    <a href="{{ route('courses.index') }}"
                       class="px-3 py-2 rounded-md hover:bg-gray-700 transition
                       {{ request()->routeIs('courses.*') ? 'bg-gray-700' : '' }}">
                        Courses
                    </a>

                    <a href="{{ route('students.index') }}"
                       class="px-3 py-2 rounded-md hover:bg-gray-700 transition
                       {{ request()->routeIs('students.*') ? 'bg-gray-700' : '' }}">
                        Students
                    </a>

                    {{-- Logout Form --}}
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf

                        <button type="submit"
                                class="w-full px-3 py-2 rounded-md bg-red-600
                                hover:bg-red-700 text-white cursor-pointer transition">
                            Log Out
                        </button>
                    </form>
                @endauth

            </div>
        </div>
    </div>
</nav>
