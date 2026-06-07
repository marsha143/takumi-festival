    <aside id="sidebar"
        class="w-[280px] h-screen fixed left-0 top-0 bg-white flex flex-col overflow-hidden transition-all duration-300">
        <div class="p-stack-lg">
            <button id="toggleSidebar">
                <span class="material-symbols-outlined">
                    menu
                </span>
            </button>
            <div class="flex items-center gap-5">
                <div class="w-10 h-10 rounded-lg bg-primary flex items-center justify-center text-on-primary">
                    <span class="material-symbols-outlined" data-icon="school">school</span>
                </div>
                <div class="menu-text">
                    <h1 class="text-title-lg font-title-lg text-primary">Takumi Competition</h1>
                    <p class="font-label-md text-label-md text-secondary">Participant Portal</p>
                </div>
            </div>
        </div>
        <nav class="flex-1 px-4 mt-4 space-y-1">
            <!-- Dashboard Active -->
            <a class="bg-secondary-container text-primary font-bold rounded-lg flex items-center gap-3 px-4 py-3 scale-98 active:scale-95 transition-transform"
                href="{{ route('participant.dashboard') }}">
                <span class="material-symbols-outlined" data-icon="dashboard">dashboard</span>
                <span class="menu-text font-label-md text-label-md">Dashboard</span>
            </a>
            <a class="text-secondary hover:bg-surface-container-low transition-colors duration-200 flex items-center gap-3 px-4 py-3 rounded-lg"
                href="{{ route('participant.competitions.index') }}">
                <span class="material-symbols-outlined" data-icon="emoji_events">emoji_events</span>
                <span class="menu-text font-label-md text-label-md">Competitions</span>
            </a>
            <a class="text-secondary hover:bg-surface-container-low transition-colors duration-200 flex items-center gap-3 px-4 py-3 rounded-lg"
                href="#">
                <span class="material-symbols-outlined" data-icon="assignment_ind">assignment_ind</span>
                <span class="menu-text font-label-md text-label-md">My Registrations</span>
            </a>
            <a class="text-secondary hover:bg-surface-container-low transition-colors duration-200 flex items-center gap-3 px-4 py-3 rounded-lg"
                href="#">
                <span class="material-symbols-outlined" data-icon="payments">payments</span>
                <span class="menu-text font-label-md text-label-md">Payments</span>
            </a>
            <a class="text-secondary hover:bg-surface-container-low transition-colors duration-200 flex items-center gap-3 px-4 py-3 rounded-lg"
                href="#">
                <span class="material-symbols-outlined" data-icon="person">person</span>
                <span class="menu-text font-label-md text-label-md">Profile</span>
            </a>
            <form action="{{ route('logout') }}" method="POST">
                @csrf

                <button type="submit"
                    class="w-full flex items-center gap-3 px-4 py-3 rounded-lg text-secondary hover:bg-red-50 hover:text-red-600 transition data-icon=logout">

                    <span class="material-symbols-outlined">
                        logout
                    </span>

                    <span class="menu-text text-xs font-medium">
                        Logout
                    </span>

                </button>
            </form>
        </nav>
        <div class="p-6 border-t border-outline-variant">
            <div class="flex items-center gap-3">
                <img alt="User Avatar" class="w-10 h-10 rounded-full object-cover"
                    data-alt="A professional headshot of a young adult student with a friendly expression, captured with soft, natural lighting. The background is a clean, out-of-focus academic setting, maintaining the corporate and minimalist aesthetic of the Takumi Blue brand identity. High-key lighting emphasizes clarity and openness."
                    src="https://lh3.googleusercontent.com/aida-public/AB6AXuAJvUbhngXKaPgS1NjawEuJZY9iNa8PLrmUsNYAWsYM26sRnBIfOhWW9P9VSEJEZpiufEM4sBjXFQtLTeRbRjZyy5_Dewji6gAQ7b1Ogfd07lcR_QVLg-nA4P1nC8HiwmSR7ConnxdTkOx7dTtYqZrw47pIrefH8-14nYTP4_kJ0EysdhoefwUhFDYgv-TeqK-MkwkUeqvpuOhP9ZCgykhsbvXVgAq_u3337M8owDyq4wAjUwnuVAdq6CU2eswmrr2yjD9TlZCrSUw" />
                <div class="menu-text">
                    <p class="font-label-md text-label-md font-bold">Alex Rivera</p>
                    <p class="text-[10px] text-secondary uppercase tracking-wider">ID: TAK-2024-8821</p>
                </div>
            </div>
        </div>
    </aside>
