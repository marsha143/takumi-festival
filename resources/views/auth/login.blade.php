@extends('layouts.auth')

@section('title', 'Login')

@section('content')
<div class="bg-background font-sans text-on-background min-h-screen flex items-center justify-center relative overflow-hidden">

    {{-- Background --}}
    <div class="absolute inset-0 z-0 overflow-hidden pointer-events-none">
        <div class="absolute -top-[10%] -left-[10%] w-[40%] h-[40%] rounded-full bg-primary-fixed opacity-20 blur-[120px]"></div>
        <div class="absolute -bottom-[10%] -right-[10%] w-[50%] h-[50%] rounded-full bg-secondary-fixed opacity-30 blur-[100px]"></div>
    </div>

    <main class="relative z-10 w-full max-w-[1200px] grid grid-cols-1 lg:grid-cols-2 gap-[32px] p-[16px] md:p-[40px] items-center">

        {{-- Left Side --}}
        <section class="hidden lg:flex flex-col justify-center space-y-[32px]">
            <div class="space-y-[16px]">
                <div class="flex items-center space-x-3 mb-[32px]">
                    <div class="w-12 h-12 bg-primary rounded-xl flex items-center justify-center">
                        <span class="material-symbols-outlined text-on-primary">school</span>
                    </div>
                    <span class="text-[24px] font-semibold text-primary tracking-tight">Takumi Festival</span>
                </div>
                <h1 class="text-[48px] font-bold leading-[56px] tracking-[-0.02em] text-on-background">
                    Ignite Your <br/>
                    <span class="text-primary">Academic Journey</span>
                </h1>
                <p class="text-[16px] leading-[24px] text-on-surface-variant max-w-[440px]">
                    Join the elite circle of innovators. Access your dashboard to manage registrations, track progress, and showcase your skills to the world.
                </p>
            </div>
            <div class="relative w-full aspect-video rounded-xl overflow-hidden shadow-sm border border-outline-variant">
                <img alt="Students working together" class="w-full h-full object-cover"
                     src="https://lh3.googleusercontent.com/aida-public/AB6AXuCZfwMk5IF-jjpi-wLLKtpB0aEAnooLWbmfaPoIj3QroXKFBnGQQm7rphIYTRJiTqPB3d16yktpYO1X5Y-VWIl-OzpUnsc9hht-aPNsi4U9EBtH9rO6u49o3Q3nBdFebrVd0h9ToIYENsBPftN-9RwckY-MsaYcH_SJKIgXkAzY09nP4pvvncNicOWq5V4m8-GObJ5eiR08fRadNxPhISbkMG-Hp3fmgMsv_skZ57VtRVTDQblR9jGKvAztVgz0SHhPfyV9SLHCMKU"/>
                <div class="absolute inset-0 bg-gradient-to-t from-black/40 to-transparent"></div>
                <div class="absolute bottom-6 left-6 text-white">
                    <p class="text-[12px] font-medium uppercase tracking-widest opacity-80">Next Competition</p>
                    <p class="text-[20px] font-semibold">Robotics Innovation 2024</p>
                </div>
            </div>
        </section>

        {{-- Right Side: Login Form --}}
        <section class="flex justify-center lg:justify-end">
            <div class="w-full max-w-[480px] glass-card p-[32px] rounded-xl shadow-sm space-y-[32px]">

                {{-- Mobile Branding --}}
                <div class="lg:hidden flex items-center space-x-3">
                    <div class="w-10 h-10 bg-primary rounded-lg flex items-center justify-center">
                        <span class="material-symbols-outlined text-on-primary">school</span>
                    </div>
                    <span class="text-[24px] font-semibold text-primary tracking-tight">Takumi Festival</span>
                </div>

                <header class="space-y-[8px]">
                    <h2 class="text-[24px] font-semibold text-on-surface">Participant Login</h2>
                    <p class="text-[14px] text-on-surface-variant">Enter your credentials to access the portal.</p>
                </header>

                {{-- Session Status --}}
                @if (session('status'))
                    <div class="text-sm font-medium text-green-600 bg-green-50 px-4 py-2 rounded-lg">
                        {{ session('status') }}
                    </div>
                @endif

                {{-- Form --}}
                <form action="{{ route('login.process') }}" method="POST" class="space-y-[16px]">
                    @csrf

                    {{-- Email --}}
                    <div class="space-y-1.5">
                        <label class="text-[12px] font-medium tracking-[0.05em] text-on-surface-variant ml-1" for="email">Email</label>
                        <div class="relative">
                            <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline">mail</span>
                            <input
                                class="w-full pl-10 pr-4 py-3 bg-white border rounded-lg text-[14px] text-on-surface focus:ring-2 focus:ring-primary focus:border-primary transition-all outline-none {{ $errors->has('email') ? 'border-error' : 'border-outline-variant' }}"
                                id="email" name="email" type="email"
                                value="{{ old('email') }}"
                                placeholder="name@example.com"
                                required autofocus autocomplete="username"
                            />
                        </div>
                        @error('email')
                            <p class="text-sm text-error ml-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Password --}}
                    <div class="space-y-1.5">
                        <div class="flex justify-between items-center px-1">
                            <label class="text-[12px] font-medium tracking-[0.05em] text-on-surface-variant" for="password">Password</label>
                            <a class="text-[12px] font-medium text-primary hover:underline" href="#">Forgot password?</a>
                        </div>
                        <div class="relative">
                            <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline">lock</span>
                            <input
                                class="w-full pl-10 pr-12 py-3 bg-white border rounded-lg text-[14px] text-on-surface focus:ring-2 focus:ring-primary focus:border-primary transition-all outline-none {{ $errors->has('password') ? 'border-error' : 'border-outline-variant' }}"
                                id="password" name="password" type="password"
                                placeholder="••••••••"
                                required autocomplete="current-password"
                            />
                            <button class="absolute right-3 top-1/2 -translate-y-1/2 text-outline hover:text-primary transition-colors" type="button" id="togglePassword">
                                <span class="material-symbols-outlined" id="visibilityIcon">visibility</span>
                            </button>
                        </div>
                        @error('password')
                            <p class="text-sm text-error ml-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Remember Me --}}
                    <div class="flex items-center space-x-2 px-1">
                        <input class="w-4 h-4 text-primary border-outline-variant rounded focus:ring-primary"
                               id="remember" name="remember" type="checkbox"/>
                        <label class="text-[14px] text-on-surface-variant cursor-pointer" for="remember">Remember Me</label>
                    </div>

                    {{-- Submit --}}
                    <button class="w-full py-4 bg-primary text-on-primary text-[20px] font-semibold rounded-xl hover:bg-primary-container active-scale transition-all shadow-sm flex items-center justify-center space-x-2 group" type="submit">
                        <span>Login</span>
                        <span class="material-symbols-outlined transition-transform group-hover:translate-x-1">arrow_forward</span>
                    </button>
                </form>

                {{-- Register Link --}}
                <div class="pt-[16px] border-t border-outline-variant text-center">
                    <p class="text-[14px] text-on-surface-variant">
                        Don't have an account?
                        <a class="text-primary font-bold hover:underline" href="{{ route('register') }}">Register now</a>
                    </p>
                </div>

                {{-- Support Icons --}}
                <div class="flex justify-center space-x-[24px] opacity-60">
                    <a class="text-secondary hover:text-primary transition-colors" href="#">
                        <span class="material-symbols-outlined">help_center</span>
                    </a>
                    <a class="text-secondary hover:text-primary transition-colors" href="#">
                        <span class="material-symbols-outlined">language</span>
                    </a>
                    <a class="text-secondary hover:text-primary transition-colors" href="#">
                        <span class="material-symbols-outlined">chat</span>
                    </a>
                </div>
            </div>
        </section>
    </main>
</div>

@push('scripts')
<script>
    const toggleBtn = document.getElementById('togglePassword');
    const passwordInput = document.getElementById('password');
    const visibilityIcon = document.getElementById('visibilityIcon');

    toggleBtn.addEventListener('click', () => {
        const isPassword = passwordInput.getAttribute('type') === 'password';
        passwordInput.setAttribute('type', isPassword ? 'text' : 'password');
        visibilityIcon.textContent = isPassword ? 'visibility_off' : 'visibility';
    });

    document.addEventListener('mousemove', (e) => {
        const x = e.clientX / window.innerWidth;
        const y = e.clientY / window.innerHeight;
        const bubbles = document.querySelectorAll('.absolute.rounded-full');
        if (bubbles[0]) bubbles[0].style.transform = `translate(${x * 30}px, ${y * 30}px)`;
        if (bubbles[1]) bubbles[1].style.transform = `translate(${-x * 40}px, ${-y * 40}px)`;
    });
</script>
@endpush
@endsection