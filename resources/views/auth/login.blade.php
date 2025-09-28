<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - TBC Monitor</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap');
        * { font-family: 'Inter', sans-serif; }
        .brand-gradient { background: linear-gradient(135deg, #1e40af 0%, #3b82f6 50%, #60a5fa 100%); }
        .btn-blue { background: linear-gradient(135deg, #1e40af, #3b82f6); box-shadow: 0 10px 24px rgba(30,64,175,0.25); }
        .btn-blue:hover { filter: brightness(1.05); }
        .card-hover { transition: all 0.3s ease; }
        .card-hover:hover { transform: translateY(-3px); box-shadow: 0 14px 28px rgba(2,6,23,0.1); }
        .hero-side { background:
            linear-gradient(135deg, rgba(30, 64, 175, 0.75) 0%, rgba(59, 130, 246, 0.6) 50%, rgba(96, 165, 250, 0.6) 100%),
            url('https://upload.wikimedia.org/wikipedia/commons/thumb/d/d1/Kantor_Bupati_Aceh_Utara.jpg/1200px-Kantor_Bupati_Aceh_Utara.jpg');
            background-size: cover; background-position: center; }
        /* Floating center title */
        .center-float {
            position: absolute; inset: 0; display: flex; align-items: center; justify-content: center;
        }
        .glass-card {
            background: rgba(255,255,255,0.12);
            border: 1px solid rgba(255,255,255,0.3);
            box-shadow: 0 20px 60px rgba(2,6,23,0.2);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border-radius: 16px;
            padding: 1rem 1.25rem;
        }
        .float-anim { animation: floatY 6s ease-in-out infinite; }
        @keyframes floatY { 0%,100%{ transform: translateY(0)} 50%{ transform: translateY(-12px)} }
    </style>
    </head>
<body class="bg-gray-50 min-h-screen">
    <!-- Top Bar -->
    <nav class="brand-gradient shadow-md">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center gap-3 text-white">
                    <div class="w-10 h-10 rounded-xl bg-white/20 border border-white/30 flex items-center justify-center">
                        <!-- Lung logo -->
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" class="text-white">
                            <path d="M12 2C8.5 2 6 4.5 6 8c0 2.5 1.5 4.5 3 6l3 3 3-3c1.5-1.5 3-3.5 3-6 0-3.5-2.5-6-6-6z" fill="currentColor"/>
                            <path d="M9 8h6M12 5v6" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                        </svg>
                    </div>
                    <span class="font-extrabold text-lg tracking-wide">TBC Health Monitor</span>
                </div>
                <div class="hidden sm:flex items-center space-x-4 text-white/90">
                    
                    <a href="/dashboard" class="hover:text-white transition">Dashboard</a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Split Layout -->
    <section class="relative">
        <div class="grid grid-cols-1 lg:grid-cols-2 min-h-screen">
            <!-- Left: Form (full half) -->
            <div class="bg-white flex items-center p-8 lg:p-16">
                <div class="w-full max-w-xl">
                    <div class="flex items-center gap-3 mb-8">
                        <div class="w-10 h-10 rounded-xl brand-gradient flex items-center justify-center text-white">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M12 2C8.5 2 6 4.5 6 8c0 2.5 1.5 4.5 3 6l3 3 3-3c1.5-1.5 3-3.5 3-6 0-3.5-2.5-6-6-6z" fill="currentColor"/>
                                <path d="M9 8h6M12 5v6" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                            </svg>
                        </div>
                        <div>
                            <h2 class="text-3xl font-extrabold text-slate-900">Masuk ke Akun Anda</h2>
                            <p class="text-slate-500">Kelola data TBC dengan aman</p>
                        </div>
                    </div>

                    @if ($errors->any())
                        <div class="mb-5 p-3 bg-red-50 text-red-700 rounded-lg border border-red-100">
                            <ul class="list-disc list-inside text-sm">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('login.attempt') }}" class="space-y-6">
                        @csrf
                        <div>
                            <label class="block text-sm font-medium text-slate-700">Email</label>
                            <div class="relative mt-1">
                                <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-slate-400">
                                    <i class="fas fa-envelope"></i>
                                </span>
                                <input type="email" name="email" value="{{ old('email') }}" required
                                       class="w-full border border-slate-300 rounded-lg pl-10 pr-3 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                       placeholder="you@example.com">
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-700">Password</label>
                            <div class="relative mt-1">
                                <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-slate-400">
                                    <i class="fas fa-lock"></i>
                                </span>
                                <input id="password" type="password" name="password" required
                                       class="w-full border border-slate-300 rounded-lg pl-10 pr-10 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                       placeholder="••••••••">
                                <button type="button" aria-label="toggle password" onclick="togglePw()"
                                        class="absolute inset-y-0 right-0 pr-3 flex items-center text-slate-400 hover:text-slate-600">
                                    <i id="pwIcon" class="fas fa-eye"></i>
                                </button>
                            </div>
                        </div>

                        <button type="submit" class="w-full text-white py-3 rounded-lg transition-colors font-semibold btn-blue">
                            Masuk
                        </button>
                    </form>
                </div>
            </div>

            <!-- Right: Image with heading -->
            <div class="relative hero-side hidden lg:block">
                <!-- Center floating title -->
                <div class="center-float">
                    <div class="glass-card float-anim text-center text-white">
                        <h3 class="text-3xl font-extrabold tracking-wide drop-shadow">Admin Monitoring TBC</h3>
                        <p class="text-white/90">Kabupaten Aceh Utara</p>
                    </div>
                </div>
            </div>
        </div>

        <script>
            function togglePw() {
                const input = document.getElementById('password');
                const icon = document.getElementById('pwIcon');
                const isPassword = input.type === 'password';
                input.type = isPassword ? 'text' : 'password';
                icon.classList.toggle('fa-eye');
                icon.classList.toggle('fa-eye-slash');
            }
        </script>
    </section>
</body>
</html>


