<x-guest-layout>

    @include('auth.partials._login_styles')


    {{-- =====================================================
    MAIN LOGIN PAGE
    ====================================================== --}}

    <div class="nto-login-page">


        {{-- =====================================================
        LEFT PANEL
        BRANDING + SCHOOL PHOTO + VISI MISI
        ====================================================== --}}

        <section class="nto-left">


            {{-- Background Photo & Decorative Layers --}}

            <div class="nto-left-bg">

                {{-- FOTO SEKOLAH --}}
                <div class="nto-school-photo-bg"></div>

                {{-- RED OVERLAY --}}
                <div class="nto-red-gradient-overlay"></div>

                {{-- DECORATIVE CIRCLES --}}
                <div class="nto-circle-mesh nto-circle-mesh-1"></div>

                <div class="nto-circle-mesh nto-circle-mesh-2"></div>

                <div class="nto-glow-red"></div>

            </div>


            {{-- =================================================
            TOP BADGE
            ================================================== --}}

            <div class="nto-top-badge">

                <span class="nto-top-badge-dot"></span>

                <span class="nto-top-badge-text">
                    NTO National Plus Primary School
                </span>

            </div>


            {{-- =================================================
            HERO ROW
            ================================================== --}}

            <div class="nto-hero-row">


                {{-- LOGO CARD --}}

                <div class="nto-logo-card">

                    <div class="nto-logo-image-wrapper">

                        <img src="{{ asset('images/logo.png') }}?v={{ time() }}" alt="Logo NTO National Plus Primary School"
                            class="nto-logo-image" onerror="this.onerror=null;this.src='{{ asset('logo.png') }}?v={{ time() }}';">

                    </div>


                    <div class="nto-school-name">
                        NTO NATIONAL PLUS
                    </div>


                    <div class="nto-school-level">
                        PRIMARY SCHOOL
                    </div>


                    <div class="nto-school-motto">
                        "Nurtured in God • Observed in Humanity • Taught in Knowledge"
                    </div>

                </div>


                {{-- PORTAL INFORMATION --}}

                <div class="nto-hero-info">

                    <h1 class="nto-portal-title">
                        Sistem Presensi &amp;<br>
                        Management Sekolah
                    </h1>


                    <p class="nto-portal-desc">
                        Platform digital terintegrasi untuk pengelolaan absensi,
                        data siswa, serta rekapitulasi sekolah secara real-time.
                    </p>


                    <div class="nto-portal-loc-badge">

                        <svg fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z"
                                clip-rule="evenodd" />
                        </svg>

                        <span>
                            Kupang, Nusa Tenggara Timur
                        </span>

                    </div>

                </div>

            </div>


            {{-- =================================================
            VISI & MISI
            ================================================== --}}

            <div class="nto-vision-mission-grid">


                {{-- =================================================
                VISI
                ================================================== --}}

                <div class="nto-card-vm">

                    <div class="nto-card-vm-header">

                        <div class="nto-card-vm-icon">

                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">

                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />

                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />

                            </svg>

                        </div>

                        <h2 class="nto-card-vm-title">
                            Visi
                        </h2>

                    </div>


                    <div class="nto-vision-content">
                        "Menjadi lembaga pendidikan dasar yang unggul dalam membentuk generasi bertakwa (Nurture in
                        God), berwawasan luas (Teach with Knowledge), dan berkarakter nasionalis dengan kesiapan global
                        serta kepedulian sesama (Observe in Humanity)."
                    </div>

                    <span class="nto-card-quote-watermark">
                        ”
                    </span>

                </div>


                {{-- =================================================
                MISI
                ================================================== --}}

                <div class="nto-card-vm">

                    <div class="nto-card-vm-header">

                        <div class="nto-card-vm-icon">

                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">

                                <circle cx="12" cy="12" r="9" stroke-width="2" />

                                <circle cx="12" cy="12" r="5" stroke-width="2" />

                                <circle cx="12" cy="12" r="1" fill="currentColor" />

                            </svg>

                        </div>

                        <h2 class="nto-card-vm-title">
                            Misi
                        </h2>

                    </div>


                    <ul class="nto-mission-list">

                        <li class="nto-mission-item">

                            <span class="nto-mission-badge">
                                1
                            </span>

                            <span class="nto-mission-text">
                                Menumbuhkembangkan iman, ketakwaan, akhlak mulia, dan karakter peserta didik melalui
                                pendidikan yang penuh kasih, pembiasaan nilai-nilai spiritualitas, serta keteladanan
                                dalam lingkungan sekolah yang aman dan inklusif.
                            </span>

                        </li>


                        <li class="nto-mission-item">

                            <span class="nto-mission-badge">
                                2
                            </span>

                            <span class="nto-mission-text">
                                Menyelenggarakan pembelajaran berkualitas tinggi yang berpusat pada murid melalui
                                penguatan literasi, numerasi, dan dasar-dasar ilmu pengetahuan untuk mengembangkan
                                kemampuan berpikir kritis, kreatif, inovatif, kolaboratif, dan adaptif.
                            </span>

                        </li>


                        <li class="nto-mission-item">

                            <span class="nto-mission-badge">
                                3
                            </span>

                            <span class="nto-mission-text">
                                Menumbuhkan kepekaan sosial, kepedulian terhadap lingkungan, toleransi, empati, dan rasa
                                hormat terhadap keberagaman melalui pengalaman belajar yang kolaboratif dan kontekstual.
                            </span>

                        </li>


                        <li class="nto-mission-item">

                            <span class="nto-mission-badge">
                                4
                            </span>

                            <span class="nto-mission-text">
                                Menanamkan patriotisme, cinta tanah air, kebanggaan terhadap budaya bangsa, serta
                                penghayatan dan pengamalan nilai-nilai Pancasila dalam kehidupan sehari-hari.
                            </span>

                        </li>


                        <li class="nto-mission-item">

                            <span class="nto-mission-badge">
                                5
                            </span>

                            <span class="nto-mission-text">
                                Memberdayakan peserta didik dengan keterampilan abad ke-21, literasi digital, kecakapan
                                komunikasi, kemampuan berbahasa asing secara kontekstual, serta wawasan global agar
                                mampu beradaptasi dan berkontribusi secara positif dalam masyarakat global.
                            </span>

                        </li>

                    </ul>

                    <span class="nto-card-quote-watermark">
                        ”
                    </span>

                </div>

            </div>


            {{-- =================================================
            LEFT FOOTER
            ================================================== --}}

            <div class="nto-left-footer-row">


                {{-- DOTS --}}

                <div class="nto-dots-grid">

                    @for ($i = 0; $i < 18; $i++)

                        <span></span>

                    @endfor

                </div>


                {{-- LOCATION --}}

                <div class="nto-bottom-location">

                    <svg fill="currentColor" viewBox="0 0 20 20">

                        <path fill-rule="evenodd"
                            d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z"
                            clip-rule="evenodd" />

                    </svg>


                    </span>

                </div>

            </div>


            {{-- =================================================
            ORGANIC CURVED DIVIDER
            ================================================== --}}

            <div class="nto-divider">

                <svg viewBox="0 0 58 800" preserveAspectRatio="none" fill="none" xmlns="http://www.w3.org/2000/svg">

                    <path class="nto-divider-path" d="M58 0 C12 250 12 550 58 800 L58 0 Z" />

                </svg>

            </div>

        </section>



        {{-- =====================================================
        RIGHT PANEL
        LOGIN FORM
        ====================================================== --}}

        <section class="nto-right">


            {{-- =================================================
            RIGHT BACKGROUND DECORATION
            ================================================== --}}

            <div class="nto-right-decoration">

                <div class="nto-right-circle-1"></div>

                <div class="nto-right-circle-2"></div>

                <div class="nto-right-arc">

                    <svg viewBox="0 0 300 800" fill="none" xmlns="http://www.w3.org/2000/svg">

                        <path d="M170 -30 C310 170 310 630 170 830" stroke="rgba(254, 202, 202, 0.45)"
                            stroke-width="45" />

                        <path d="M235 -30 C350 180 350 620 235 830" stroke="rgba(254, 226, 226, 0.35)"
                            stroke-width="18" />

                    </svg>

                </div>

            </div>


            {{-- =================================================
            LOGIN CARD
            ================================================== --}}

            <div class="nto-login-area">

                <div class="nto-login-card">


                    {{-- RED ACCENT --}}

                    <div class="nto-login-accent"></div>


                    <div class="nto-login-inner">


                        {{-- =================================================
                        USER ICON
                        ================================================== --}}

                        <div class="nto-user-icon-wrapper">

                            <div class="nto-user-icon">

                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">

                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                        d="M16 7a4 4 0 11-8 0 4 4 0 018 0z M12 14a7 7 0 00-7 7h14 a7 7 0 00-7-7z" />

                                </svg>

                            </div>

                        </div>


                        {{-- =================================================
                        LOGIN HEADER
                        ================================================== --}}

                        <div class="nto-login-header">

                            <h2>
                                Selamat Datang Kembali!
                            </h2>

                            <p>
                                Silakan masuk untuk melanjutkan ke portal presensi.
                            </p>

                            <div class="nto-login-header-line"></div>

                        </div>


                        {{-- =================================================
                        SESSION STATUS
                        ================================================== --}}

                        <x-auth-session-status class="mb-3 text-xs" :status="session('status')" />


                        {{-- =================================================
                        LOGIN FORM
                        ================================================== --}}

                        <form method="POST" action="{{ route('login') }}" class="nto-form">

                            @csrf


                            {{-- =================================================
                            EMAIL
                            ================================================== --}}

                            <div class="nto-field">

                                <label for="email">
                                    Alamat Email
                                </label>

                                <div class="nto-input-wrapper">

                                    <svg class="nto-input-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">

                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                            d="M3 8l7.89 5.26 a2 2 0 002.22 0L21 8 M5 19h14a2 2 0 002-2V7 a2 2 0 00-2-2H5 a2 2 0 00-2 2v10 a2 2 0 002 2z" />

                                    </svg>


                                    <input id="email" type="text" inputmode="email" name="email" value="{{ old('email') }}" required
                                        autofocus autocomplete="username" placeholder="Masukkan alamat email akun"
                                        class="nto-input">

                                </div>


                                <x-input-error :messages="$errors->get('email')"
                                    class="mt-1 text-xs text-rose-600 font-semibold" />

                            </div>


                            {{-- =================================================
                            PASSWORD
                            ================================================== --}}

                            <div class="nto-field" x-data="{ showPassword: false }">

                                <div class="nto-password-label">

                                    <label for="password">
                                        Kata Sandi
                                    </label>


                                    @if (Route::has('password.request'))

                                        <a href="{{ route('password.request') }}" class="nto-forgot">
                                            Lupa kata sandi?
                                        </a>

                                    @endif

                                </div>


                                <div class="nto-input-wrapper">


                                    {{-- PASSWORD ICON --}}

                                    <svg class="nto-input-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">

                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                            d="M12 15v2m-6 4h12 a2 2 0 002-2v-6 a2 2 0 00-2-2H6 a2 2 0 00-2 2v6 a2 2 0 002 2zm10-10V7 a4 4 0 00-8 0v4h8z" />

                                    </svg>


                                    {{-- PASSWORD INPUT --}}

                                    <input id="password" x-bind:type="showPassword ? 'text' : 'password'"
                                        type="password" name="password" required autocomplete="current-password"
                                        placeholder="••••••••" class="nto-input password">


                                    {{-- PASSWORD TOGGLE --}}

                                    <button type="button" id="togglePasswordBtn" class="nto-eye-button"
                                        title="Tampilkan / Sembunyikan Kata Sandi"
                                        @click="showPassword = !showPassword">


                                        {{-- EYE --}}

                                        <svg x-show="!showPassword" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">

                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                                d="M15 12a3 3 0 11-6 0 3 3 0 016 0z M2.458 12C3.732 7.943 7.523 5 12 5 c4.478 0 8.268 2.943 9.542 7 -1.274 4.057 -5.064 7 -9.542 7 -4.477 0 -8.268-2.943 -9.542-7z" />

                                        </svg>


                                        {{-- EYE OFF --}}

                                        <svg x-show="showPassword" x-cloak fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">

                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                                d="M13.875 18.825 A10.05 10.05 0 0112 19 c-4.478 0-8.268-2.943 -9.543-7 a9.97 9.97 0 011.563-3.029 m5.858-5.908 a10.02 10.02 0 013.122-.563 c4.478 0 8.268 2.943 9.542 7 a9.97 9.97 0 01-2.43 3.978 m-3.83-3.83 a3 3 0 00-4.243-4.243 M9.878 9.878l4.242 4.242 M9.88 9.88l-3.29-3.29 m7.532 7.532l3.29 3.29 M3 3l18 18" />

                                        </svg>

                                    </button>

                                </div>


                                <x-input-error :messages="$errors->get('password')"
                                    class="mt-1 text-xs text-rose-600 font-semibold" />

                            </div>


                            {{-- =================================================
                            REMEMBER ME
                            ================================================== --}}

                            <div>

                                <label for="remember_me" class="nto-remember">

                                    <input id="remember_me" type="checkbox" name="remember">

                                    <span>
                                        Ingat saya di perangkat ini
                                    </span>

                                </label>

                            </div>


                            {{-- =================================================
                            LOGIN BUTTON
                            ================================================== --}}

                            <div>

                                <button type="submit" class="nto-login-button">

                                    <span>
                                        Masuk Sekarang
                                    </span>


                                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">

                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M14 5l7 7m0 0l-7 7m7-7H3" />

                                    </svg>

                                </button>

                            </div>

                        </form>


                        {{-- =================================================
                        SECURITY NOTICE
                        ================================================== --}}

                        <div class="nto-security">

                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">

                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                    d="M9 12l2 2 4-4 m5.618-4.016 A11.955 11.955 0 0112 2.944 a11.955 11.955 0 01-8.618 3.04 A12.02 12.02 0 003 9 c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />

                            </svg>


                            <span>
                                Keamanan data kami terjamin dan terenkripsi.
                            </span>

                        </div>

                    </div>

                </div>

            </div>


            {{-- =================================================
            FOOTER
            ================================================== --}}

            <footer class="nto-footer">

                <p>
                    &copy; {{ date('Y') }}
                    <strong>
                        NTO National Plus Primary School
                    </strong>.
                    Hak Cipta Dilindungi.
                </p>

            </footer>

        </section>

    </div>


    {{-- =====================================================
    FALLBACK PASSWORD TOGGLE
    ====================================================== --}}

    @include('auth.partials._login_scripts')

</x-guest-layout>
