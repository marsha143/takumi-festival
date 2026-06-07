    <aside
        class="w-[280px] h-screen fixed left-0 top-0 flex flex-col bg-surface border-r border-outline-variant shadow-md overflow-y-auto z-50">
        <div class="p-6 flex items-center gap-3">
            <div class="w-10 h-10 bg-primary rounded-lg flex items-center justify-center text-on-primary">
                <span class="material-symbols-outlined" data-icon="analytics">analytics</span>
            </div>
            <div>
                <h1 class="text-title-lg font-title-lg text-primary font-bold">Takumi Admin</h1>
                <p class="text-label-md font-label-md text-secondary">Management Console</p>
            </div>
        </div>
        <nav class="flex-1 px-2 mt-4 space-y-1">
            <a class="flex items-center gap-3 bg-primary text-on-primary rounded-lg px-4 py-3 font-bold transition-all scale-98 active:scale-95 duration-150"
                href="{{ route('admin.dashboard') }}">
                <span class="material-symbols-outlined" data-icon="analytics">analytics</span>
                <span class="font-label-md text-label-md">Admin Dashboard</span>
            </a>
            <a class="flex items-center gap-3 text-on-surface-variant px-4 py-3 hover:bg-surface-container-highest transition-all rounded-lg"
                href="{{ route('admin.competitions.index') }}">
                <span class="material-symbols-outlined" data-icon="edit_calendar">edit_calendar</span>
                <span class="font-label-md text-label-md">Manage Competitions</span>
            </a>
            <a class="flex items-center gap-3 text-on-surface-variant px-4 py-3 hover:bg-surface-container-highest transition-all rounded-lg"
                href="{{ route('admin.participants.index') }}">
                <span class="material-symbols-outlined" data-icon="group_add">group_add</span>
                <span class="font-label-md text-label-md">Verify Participants</span>
            </a>
            <a class="flex items-center gap-3 text-on-surface-variant px-4 py-3 hover:bg-surface-container-highest transition-all rounded-lg"
                href="{{ route('admin.payment-settings.index') }}">
                <span class="material-symbols-outlined" data-icon="verified_user">verified_user</span>
                <span class="font-label-md text-label-md">Payment</span>
            </a>
            <a class="flex items-center gap-3 text-on-surface-variant px-4 py-3 hover:bg-surface-container-highest transition-all rounded-lg"
                href="#">
                <span class="material-symbols-outlined" data-icon="assessment">assessment</span>
                <span class="font-label-md text-label-md">System Reports</span>
            </a>
            <a class="flex items-center gap-3 text-on-surface-variant px-4 py-3 hover:bg-surface-container-highest transition-all rounded-lg"
                href="#">
                <span class="material-symbols-outlined" data-icon="admin_panel_settings">admin_panel_settings</span>
                <span class="font-label-md text-label-md">User Roles</span>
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
        <div class="p-4 border-t border-outline-variant">
            <div class="flex items-center gap-3 p-2 bg-surface-container-low rounded-xl">
                <img alt="Politeknik Takumi Admin" class="w-10 h-10 rounded-full object-cover"
                    data-alt="A professional headshot of a corporate administrator in a clean office setting. The lighting is bright and professional, following a modern academic aesthetic. The image uses soft blue tones in the background to match the Takumi brand identity, conveying authority and trust."
                    src="https://lh3.googleusercontent.com/aida-public/AB6AXuCcfgTMczzXSoXWNfzbK3KgYimfZVkZ8f9tF7D_uJjaeHjjy6T2Tb9ohub67674g3gqw-7KocdVCFshdLpNvezohd8uY6KriwfK2-AQG3MxFZ-Ms27OR76vbW_gn4ngsR1vwZt4JFBboFZ78h8_QCBFUE3pC4lvhuhNEEVf5hYDefVb-fXVaI5n53AvHKREarH1A774ZHvDrWN361nGVN7gJTBft6etSU-sPRq4XD4I1VedQA4A6l4qpv_26gCAAvTlWMeTsB44-3s" />
                <div class="overflow-hidden">
                    <p class="font-label-md text-label-md text-on-surface truncate">Admin Supervisor</p>
                    <p class="text-[10px] text-secondary truncate">admin@takumi.ac.id</p>
                </div>
            </div>
        </div>
    </aside>