<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kape Carreto — Sign In & Create Account</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #EFE8DF;
            color: #2A1E17;
        }
        .card-surface {
            background-color: #F8F4EE;
            border: 1px solid #E5DDD2;
            border-radius: 1.5rem;
        }
        .btn-espresso {
            background-color: #6B442A;
            color: #FFFFFF;
        }
        .btn-espresso:hover {
            background-color: #54341F;
        }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-6">
    @php
        $showRegister = $errors->has('name') || $errors->has('email') && old('name') !== null || $errors->has('password') && old('name') !== null;
    @endphp

    <div class="w-full max-w-5xl grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch">
        <!-- Left Brand Panel -->
        <div class="lg:col-span-5 rounded-3xl bg-gradient-to-br from-[#6B442A] via-[#7E5235] to-[#9B7053] text-white p-8 flex flex-col justify-between shadow-sm">
            <div>
                <div class="flex items-center gap-3 mb-8">
                    <div class="w-11 h-11 rounded-2xl bg-white/15 border border-white/20 flex items-center justify-center font-extrabold text-sm">
                        KC
                    </div>
                    <div>
                        <h1 class="font-extrabold text-lg leading-tight">Kape Carreto</h1>
                        <p class="text-xs text-white/75">Smart Mobile Cart POS</p>
                    </div>
                </div>

                <span class="inline-block text-xs bg-white/15 border border-white/20 px-3 py-1 rounded-full">
                    {{ $setting->cart_location ?? 'Calapan City, Oriental Mindoro' }}
                </span>

                <h2 class="text-3xl font-extrabold mt-5 leading-tight">
                    Small cart.<br>Serious coffee.
                </h2>
                <p class="text-sm text-white/85 mt-3 leading-relaxed">
                    Sign in to access your Kape Carreto workspace or create a customer account to order ahead.
                </p>
            </div>

            <div class="mt-8 pt-5 border-t border-white/15 text-xs text-white/75">
                Kape Carreto Operations &amp; Ordering Portal
            </div>
        </div>

        <!-- Right Auth Card -->
        <div class="lg:col-span-7 card-surface p-8 flex flex-col justify-center">
            <div class="mb-6">
                <h3 id="auth-title" class="text-xl font-extrabold text-[#2A1E17]">
                    {{ $showRegister ? 'Create a Kape Carreto account' : 'Sign in to your account' }}
                </h3>
            </div>

            @if(session('success'))
                <div class="mb-4 p-3.5 rounded-xl bg-emerald-100 border border-emerald-300 text-emerald-900 text-xs font-semibold">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="mb-4 p-3.5 rounded-xl bg-red-100 border border-red-300 text-red-900 text-xs font-semibold">
                    {{ session('error') }}
                </div>
            @endif

            @if($errors->any())
                <div class="mb-4 p-3.5 rounded-xl bg-red-100 border border-red-300 text-red-900 text-xs font-semibold">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- LOGIN FORM -->
            <form id="login-form" method="POST" action="{{ route('kc.login.submit') }}" class="space-y-4 {{ $showRegister ? 'hidden' : '' }}">
                @csrf

                <div>
                    <label for="login-email" class="block text-xs font-bold mb-1.5 text-[#3D2C1E]">Email Address</label>
                    <input id="login-email" type="email" name="email" value="{{ old('email') }}" required autofocus
                        class="w-full rounded-xl border border-[#DCD2C4] bg-white px-3.5 py-2.5 text-sm focus:outline-none focus:border-[#6B442A]">
                </div>

                <div>
                    <label for="login-password" class="block text-xs font-bold mb-1.5 text-[#3D2C1E]">Password</label>
                    <input id="login-password" type="password" name="password" required
                        class="w-full rounded-xl border border-[#DCD2C4] bg-white px-3.5 py-2.5 text-sm focus:outline-none focus:border-[#6B442A]">
                </div>

                <button type="submit" class="w-full py-3 rounded-xl btn-espresso font-bold text-sm transition">
                    Sign In
                </button>

                <p class="text-center text-xs text-[#7D6B5D] pt-2">
                    Don't have an account yet?
                    <button type="button" onclick="switchAuthMode('register')" class="font-bold text-[#6B442A] underline hover:text-[#54341F]">
                        Create an account
                    </button>
                </p>
            </form>

            <!-- REGISTER FORM (NO ROLE SELECTOR) -->
            <form id="register-form" method="POST" action="{{ route('kc.register.submit') }}" class="space-y-4 {{ $showRegister ? '' : 'hidden' }}">
                @csrf
                <input type="hidden" name="role" value="customer">

                <div>
                    <label for="reg-name" class="block text-xs font-bold mb-1.5 text-[#3D2C1E]">Full Name</label>
                    <input id="reg-name" type="text" name="name" value="{{ old('name') }}" required
                        class="w-full rounded-xl border border-[#DCD2C4] bg-white px-3.5 py-2.5 text-sm focus:outline-none focus:border-[#6B442A]">
                </div>

                <div>
                    <label for="reg-email" class="block text-xs font-bold mb-1.5 text-[#3D2C1E]">Email Address</label>
                    <input id="reg-email" type="email" name="email" value="{{ old('email') }}" required
                        class="w-full rounded-xl border border-[#DCD2C4] bg-white px-3.5 py-2.5 text-sm focus:outline-none focus:border-[#6B442A]">
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                    <div>
                        <label for="reg-password" class="block text-xs font-bold mb-1.5 text-[#3D2C1E]">Password</label>
                        <input id="reg-password" type="password" name="password" required
                            class="w-full rounded-xl border border-[#DCD2C4] bg-white px-3.5 py-2.5 text-sm focus:outline-none focus:border-[#6B442A]">
                    </div>
                    <div>
                        <label for="reg-password-confirm" class="block text-xs font-bold mb-1.5 text-[#3D2C1E]">Confirm Password</label>
                        <input id="reg-password-confirm" type="password" name="password_confirmation" required
                            class="w-full rounded-xl border border-[#DCD2C4] bg-white px-3.5 py-2.5 text-sm focus:outline-none focus:border-[#6B442A]">
                    </div>
                </div>

                <button type="submit" class="w-full py-3 rounded-xl btn-espresso font-bold text-sm transition">
                    Create Account &amp; Continue
                </button>

                <p class="text-center text-xs text-[#7D6B5D] pt-2">
                    Already have an account?
                    <button type="button" onclick="switchAuthMode('login')" class="font-bold text-[#6B442A] underline hover:text-[#54341F]">
                        Back to Sign In
                    </button>
                </p>
            </form>
        </div>
    </div>

    <script>
        function switchAuthMode(mode) {
            const loginForm = document.getElementById('login-form');
            const registerForm = document.getElementById('register-form');
            const title = document.getElementById('auth-title');

            if (mode === 'register') {
                loginForm.classList.add('hidden');
                registerForm.classList.remove('hidden');
                title.innerText = 'Create a Kape Carreto account';
            } else {
                registerForm.classList.add('hidden');
                loginForm.classList.remove('hidden');
                title.innerText = 'Sign in to your account';
            }
        }
    </script>
</body>
</html>