<nav class="bg-slate-900 text-slate-100 shadow-sm">
    <div class="mx-auto flex max-w-6xl flex-col gap-3 px-4 py-3 sm:px-6 md:flex-row md:items-center md:justify-between lg:px-8">
        <a href="{{ url('/') }}" class="text-lg font-bold tracking-tight text-white hover:text-blue-300 transition-colors">
            Training Institute
        </a>
        <div class="flex flex-wrap items-center gap-2 md:gap-3">
            @auth
                <a href="{{ route('students.index') }}"
                   class="rounded-md px-3 py-2 text-sm font-medium transition-colors {{ request()->routeIs('students.*') ? 'bg-slate-800 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                    Students
                </a>
                <a href="{{ route('courses.index') }}"
                   class="rounded-md px-3 py-2 text-sm font-medium transition-colors {{ request()->routeIs('courses.*') ? 'bg-slate-800 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                    Courses
                </a>
                <span class="px-2 py-1 text-sm text-slate-400">{{ auth()->user()->name }}</span>
                <form action="{{ route('logout') }}" method="POST" class="inline">
                    @csrf
                    <button type="submit"
                            class="cursor-pointer rounded-md px-3 py-2 text-sm font-medium text-slate-300 transition-colors hover:bg-slate-800 hover:text-white"
                            onclick="return confirm('Are you sure you want to log out?')">
                        Logout
                    </button>
                </form>
            @endauth

            @guest
                <a href="{{ route('login') }}"
                   class="rounded-md px-3 py-2 text-sm font-medium transition-colors {{ request()->routeIs('login') ? 'bg-slate-800 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                    Login
                </a>
                <a href="{{ route('register') }}"
                   class="rounded-md px-3 py-2 text-sm font-medium transition-colors {{ request()->routeIs('register') ? 'bg-slate-800 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                    Register
                </a>
            @endguest
        </div>
    </div>
</nav>