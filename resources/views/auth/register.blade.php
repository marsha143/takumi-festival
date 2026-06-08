    @extends('layouts.auth')

    @section('title', 'Register')

    @section('content')
    <div class="bg-background font-sans text-on-background min-h-screen flex items-center justify-center">

        <main class="w-full max-w-[1440px] mx-auto px-[16px] md:px-[40px] py-[32px] flex flex-col md:flex-row gap-[24px] items-center min-h-screen">

            {{-- Left Side --}}
            <div class="hidden lg:flex flex-1 flex-col justify-center space-y-[32px] max-w-xl">
                <div class="space-y-[8px]">
                    <span class="inline-flex items-center px-3 py-1 rounded-full bg-primary-fixed text-on-primary-fixed text-[12px] font-medium uppercase tracking-wider">
                        <span class="material-symbols-outlined text-[16px]">emoji_events</span>
                        Takumi Festival 2024
                    </span>
                    <h1 class="text-[48px] font-bold leading-[56px] tracking-[-0.02em] text-primary">
                        Bergabunglah <br/>
                        <span class="text-on-background">Takumi Circle.</span>
                    </h1>
                    <p class="text-[16px] leading-[24px] text-secondary max-w-md">
                        Mendorong generasi mendatang untuk menjadi inovator melalui kompetisi yang ketat dan pembelajaran kolaboratif.  
                    </p>
                </div>
                <div class="relative w-full aspect-square max-w-[400px]">
                    <div class="absolute inset-0 bg-primary/5 rounded-[40px] rotate-6 scale-95"></div>
                    <div class="absolute inset-0 bg-primary/10 rounded-[40px] -rotate-3 scale-105"></div>
                    <img class="relative z-10 w-full h-full object-cover rounded-[40px] shadow-2xl animate-float"
                        src="https://lh3.googleusercontent.com/aida-public/AB6AXuDGFfuVwWPKTzqOYumu37ChiLd8T4uLCZkha47OkQJQRekFZu8jwrAgDi20BZce3tuLMqE1dCi3JEiRgdHz-V-2I_CH4WWJwZBnizwIPV8HmcAw1V2A7PCrDdF1l-ZwfV4T7TD_7dwT0udejMEfk56ysybayMDJmcg0ND9D814ArsDKtXNPJVqh81K6keu2_mgeKjmdNTzdQ3dd4ifDERAtn7S6uh-zuYKs-tCNUK5cNtsjN8nQ3jse6m8rE1ns-irc_fa4L6GAc9Q"
                        alt="Students collaborating"/>
                    <div class="absolute -bottom-6 -right-6 z-20 glass-card p-[16px] rounded-xl shadow-lg border border-outline-variant flex items-center gap-3">
                        <div class="w-12 h-12 rounded-full bg-primary flex items-center justify-center text-on-primary">
                            <span class="material-symbols-outlined">emoji_events</span>
                        </div>
                        <div>
                            <p class="text-[12px] font-medium text-secondary">Kompetisi Aktif</p>
                            <p class="text-[20px] font-semibold text-on-surface">12 Perlombaan Baru</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Right Side: Register Form --}}
            <div class="w-full lg:w-[500px] flex flex-col gap-[16px]">

                {{-- Mobile Branding --}}
                <div class="lg:hidden text-center mb-[16px]">
                    <h2 class="text-[24px] font-semibold text-primary">Takumi Festival</h2>
                    <p class="text-[14px] text-secondary">Pendaftaran Peserta</p>
                </div>

                <div class="bg-surface-container-lowest p-[32px] md:p-12 rounded-[24px] shadow-sm border border-outline-variant/30 relative overflow-hidden">
                    <div class="absolute top-0 right-0 w-32 h-32 bg-primary/5 rounded-full -mr-16 -mt-16"></div>

                    <header class="relative mb-[32px]">
                        <h2 class="text-[32px] font-semibold leading-[40px] text-on-surface">Buat Akun</h2>
                        <p class="text-[14px] text-secondary mt-1">Silakan isi detail Anda untuk mendaftar sebagai peserta.</p>
                    </header>

                    <form action="{{ route('register.store') }}" method="POST" class="space-y-[16px] relative">
                        @csrf

                        {{-- Full Name --}}
                        <div class="space-y-1">
                            <label class="text-[12px] font-medium tracking-[0.05em] text-on-surface-variant" for="name">Nama Lengkap</label>
                            <div class="relative group">
                                <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline group-focus-within:text-primary transition-colors">person</span>
                                <input class="w-full pl-10 pr-4 py-3 bg-surface border rounded-lg text-[14px] focus:ring-2 focus:ring-primary focus:border-primary outline-none transition-all placeholder:text-outline-variant {{ $errors->has('name') ? 'border-error' : 'border-outline-variant' }}"
                                    id="name" name="name" type="text"
                                    value="{{ old('name') }}"
                                    placeholder="John Doe"/>
                            </div>
                            @error('name')
                                <p class="text-sm text-error">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Email & Phone --}}
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-[16px]">
                            <div class="space-y-1">
                                <label class="text-[12px] font-medium tracking-[0.05em] text-on-surface-variant" for="email">Email</label>
                                <div class="relative group">
                                    <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline group-focus-within:text-primary transition-colors">mail</span>
                                    <input class="w-full pl-10 pr-4 py-3 bg-surface border rounded-lg text-[14px] focus:ring-2 focus:ring-primary focus:border-primary outline-none transition-all placeholder:text-outline-variant {{ $errors->has('email') ? 'border-error' : 'border-outline-variant' }}"
                                        id="email" name="email" type="email"
                                        value="{{ old('email') }}"
                                        placeholder="john@university.edu"/>
                                </div>
                                @error('email')
                                    <p class="text-sm text-error">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="space-y-1">
                                <label class="text-[12px] font-medium tracking-[0.05em] text-on-surface-variant" for="phone">Nomor Telepon</label>
                                <div class="relative group">
                                    <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline group-focus-within:text-primary transition-colors">call</span>
                                    <input class="w-full pl-10 pr-4 py-3 bg-surface border rounded-lg text-[14px] focus:ring-2 focus:ring-primary focus:border-primary outline-none transition-all placeholder:text-outline-variant {{ $errors->has('phone') ? 'border-error' : 'border-outline-variant' }}"
                                        id="phone" name="phone" type="tel"
                                        value="{{ old('phone') }}"
                                        placeholder="+62 812..."/>
                                </div>
                                @error('phone')
                                    <p class="text-sm text-error">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        {{-- Institution --}}
                        <div class="space-y-1">
                            <label class="text-[12px] font-medium tracking-[0.05em] text-on-surface-variant" for="institution">Institusi / Universitas</label>
                            <div class="relative group">
                                <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline group-focus-within:text-primary transition-colors">school</span>
                                <input class="w-full pl-10 pr-4 py-3 bg-surface border rounded-lg text-[14px] focus:ring-2 focus:ring-primary focus:border-primary outline-none transition-all placeholder:text-outline-variant {{ $errors->has('institution') ? 'border-error' : 'border-outline-variant' }}"
                                    id="institution" name="institution" type="text"
                                    value="{{ old('institution') }}"
                                    placeholder="Politeknik Takumi"/>
                            </div>
                            @error('institution')
                                <p class="text-sm text-error">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Password --}}
                        <div class="space-y-1">
                            <label class="text-[12px] font-medium tracking-[0.05em] text-on-surface-variant" for="password">Kata Sandi</label>
                            <div class="relative group">
                                <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline group-focus-within:text-primary transition-colors">lock</span>
                                <input class="w-full pl-10 pr-12 py-3 bg-surface border rounded-lg text-[14px] focus:ring-2 focus:ring-primary focus:border-primary outline-none transition-all placeholder:text-outline-variant {{ $errors->has('password') ? 'border-error' : 'border-outline-variant' }}"
                                    id="password" name="password" type="password"
                                    placeholder="Min. 8 characters"/>
                                <button class="absolute right-3 top-1/2 -translate-y-1/2 text-outline hover:text-primary" type="button" id="togglePassword">
                                    <span class="material-symbols-outlined" id="visibilityIcon">visibility</span>
                                </button>
                            </div>
                            @error('password')
                                <p class="text-sm text-error">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Confirm Password --}}
                        <div class="space-y-1">
                            <label class="text-[12px] font-medium tracking-[0.05em] text-on-surface-variant" for="password_confirmation">Konfirmasi Kata Sandi</label>
                            <div class="relative group">
                                <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline group-focus-within:text-primary transition-colors">verified_user</span>
                                <input class="w-full pl-10 pr-4 py-3 bg-surface border border-outline-variant rounded-lg text-[14px] focus:ring-2 focus:ring-primary focus:border-primary outline-none transition-all placeholder:text-outline-variant"
                                    id="password_confirmation" name="password_confirmation" type="password"
                                    placeholder="Repeat password"/>
                            </div>
                        </div>

                        {{-- Terms --}}
                        <div class="flex items-start gap-3 py-2">
                            <input class="mt-1 rounded border-outline-variant text-primary focus:ring-primary cursor-pointer"
                                id="terms" type="checkbox" required/>
                            <label class="text-[14px] text-secondary leading-tight cursor-pointer" for="terms">
                                Saya setuju dengan
                                <a class="text-primary hover:underline font-medium" href="#">Syarat dan Ketentuan</a>
                                and
                                <a class="text-primary hover:underline font-medium" href="#">Kebijakan Privasi</a>.
                            </label>
                        </div>

                        {{-- Submit --}}
                        <button class="w-full bg-primary hover:bg-primary-container text-on-primary text-[18px] font-semibold py-4 rounded-xl shadow-lg transition-all duration-300 active:scale-[0.98] mt-4 flex items-center justify-center gap-2 group" type="submit">
                                Daftar
                                <span class="material-symbols-outlined group-hover:translate-x-1 transition-transform">arrow_forward</span>
                            <span class="material-symbols-outlined group-hover:translate-x-1 transition-transform">arrow_forward</span>
                        </button>
                    </form>

                    <div class="mt-[32px] pt-[16px] border-t border-outline-variant/30 text-center">
                        <p class="text-[14px] text-secondary">
                            Sudah punya akun?
                            <a class="text-primary font-bold hover:underline" href="{{ route('login') }}">Login di sini</a>
                        </p>
                    </div>
                </div>

                <footer class="flex justify-center gap-6 mt-[16px]">
                    <a class="text-outline hover:text-primary transition-colors" href="#"><span class="material-symbols-outlined">language</span></a>
                    <a class="text-outline hover:text-primary transition-colors" href="#"><span class="material-symbols-outlined">help</span></a>
                    <a class="text-outline hover:text-primary transition-colors" href="#"><span class="material-symbols-outlined">mail</span></a>
                </footer>
            </div>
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
    </script>
    @endpush
    @endsection