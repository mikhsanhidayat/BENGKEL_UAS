<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Admin Bengkel Motor</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            /* Soft red/pink gradient for the background */
            background: linear-gradient(135deg, #ffcdd2 0%, #ef5350 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
            margin: 0;
        }
        
        /* Soft blob background elements */
        .blob-1 {
            position: absolute;
            top: -15%;
            left: -10%;
            width: 55vw;
            height: 55vw;
            background: radial-gradient(circle, rgba(255,255,255,0.4) 0%, rgba(255,255,255,0) 70%);
            z-index: 0;
            border-radius: 50%;
        }
        .blob-2 {
            position: absolute;
            bottom: -25%;
            right: -15%;
            width: 65vw;
            height: 65vw;
            background: radial-gradient(circle, rgba(229, 57, 53, 0.4) 0%, rgba(229, 57, 53, 0) 70%);
            z-index: 0;
            border-radius: 50%;
        }

        .bg-text {
            position: absolute;
            top: 8%;
            left: 50%;
            transform: translateX(-50%);
            font-size: 8rem;
            font-weight: 800;
            color: transparent;
            -webkit-text-stroke: 2px rgba(255,255,255,0.3);
            white-space: nowrap;
            z-index: 1;
            letter-spacing: 0.05em;
        }

        .glass-card {
            background: #ffffff;
            border-radius: 24px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
            z-index: 10;
            display: flex;
            overflow: hidden;
            width: 900px;
            max-width: 90%;
            min-height: 550px;
        }

        .left-panel {
            /* Red gradient matching the app theme */
            background: linear-gradient(135deg, #ef5350 0%, #c62828 100%);
            width: 45%;
            padding: 3.5rem;
            color: white;
            display: flex;
            flex-direction: column;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }
        
        .left-panel::before {
            content: '';
            position: absolute;
            top: -20%;
            left: -20%;
            width: 140%;
            height: 140%;
            background: radial-gradient(circle, rgba(255,255,255,0.15) 0%, rgba(255,255,255,0) 65%);
        }

        .right-panel {
            width: 55%;
            padding: 3rem 4rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
            background: #ffffff;
        }

        .custom-input {
            width: 100%;
            padding: 0.75rem 1.25rem;
            border: 1px solid #e2e8f0;
            border-radius: 0.5rem;
            outline: none;
            transition: all 0.2s;
            font-size: 0.875rem;
            color: #334155;
        }
        .custom-input::placeholder {
            color: #cbd5e1;
        }
        .custom-input:focus {
            border-color: #ef4444; /* Red focus */
            box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.1);
        }

        .custom-btn {
            background-color: #e53935; /* Red button */
            color: white;
            padding: 0.75rem 1rem;
            border-radius: 0.5rem;
            width: 100%;
            font-weight: 500;
            transition: background-color 0.2s;
            box-shadow: 0 4px 6px -1px rgba(229, 57, 53, 0.2);
        }
        .custom-btn:hover {
            background-color: #c62828;
        }

        /* Mobile responsiveness */
        @media (max-width: 768px) {
            .glass-card {
                flex-direction: column;
            }
            .left-panel, .right-panel {
                width: 100%;
            }
            .left-panel {
                padding: 2.5rem;
            }
            .right-panel {
                padding: 2.5rem;
            }
            .bg-text {
                font-size: 4rem;
                top: 2%;
            }
        }
    </style>
</head>
<body>
    <div class="blob-1"></div>
    <div class="blob-2"></div>
    
    <div class="bg-text">BENGKEL</div>

    <div class="glass-card relative z-10">
        <div class="left-panel">
            <div style="z-index: 10">
                <div class="text-xs font-semibold tracking-widest mb-10 text-red-200 uppercase">Sistem Bengkel Motor</div>
                <h1 class="text-4xl font-bold mb-4 leading-tight">Kelola bengkel<br>lebih mudah.</h1>
                <p class="text-red-100 text-sm leading-relaxed mt-4 opacity-90">
                    Selamat datang di Sistem Informasi Manajemen Bengkel. Platform cerdas untuk mengelola data master mekanik, antrean servis pelanggan, inventaris sparepart, dan laporan komisi secara real-time dan efisien.
                </p>
            </div>
        </div>
        <div class="right-panel">
            <div class="flex justify-center mb-6">
                <div class="w-16 h-16 bg-red-50 rounded-full flex items-center justify-center text-red-500 shadow-inner">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M11.49 3.17c-.38-1.56-2.6-1.56-2.98 0a1.532 1.532 0 01-2.286.948c-1.372-.836-2.942.734-2.106 2.106.54.886.061 2.042-.947 2.287-1.561.379-1.561 2.6 0 2.978a1.532 1.532 0 01.947 2.287c-.836 1.372.734 2.942 2.106 2.106a1.532 1.532 0 012.287.947c.379 1.561 2.6 1.561 2.978 0a1.533 1.533 0 012.287-.947c1.372.836 2.942-.734 2.106-2.106a1.533 1.533 0 01.947-2.287c1.561-.379 1.561-2.6 0-2.978a1.532 1.532 0 01-.947-2.287c.836-1.372-.734-2.942-2.106-2.106a1.532 1.532 0 01-2.287-.947zM10 13a3 3 0 100-6 3 3 0 000 6z" clip-rule="evenodd" />
                    </svg>
                </div>
            </div>
            
            <h2 class="text-2xl font-bold text-center text-gray-800 mb-2">Selamat Datang!</h2>
            <p class="text-center text-gray-400 text-xs mb-8 leading-relaxed">
                Silakan login menggunakan email dan kata sandi Anda untuk mengakses dashboard admin bengkel.
            </p>

            @if($errors->any())
                <div class="bg-red-50 border border-red-200 text-red-600 px-4 py-2 rounded-md mb-4 text-xs text-center">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf
                <div class="mb-4 relative">
                    <input type="email" name="email" class="custom-input" placeholder="Alamat Email" value="{{ old('email') }}" required autofocus>
                    <div class="absolute inset-y-0 right-0 pr-4 flex items-center pointer-events-none text-gray-300">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                           <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                    </div>
                </div>

                <div class="mb-4 relative">
                    <input type="password" name="password" class="custom-input" placeholder="Kata Sandi" required>
                    <div class="absolute inset-y-0 right-0 pr-4 flex items-center pointer-events-none text-gray-300">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                           <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                        </svg>
                    </div>
                </div>

                <div class="flex items-center justify-between mb-8">
                    <label class="flex items-center text-xs text-gray-500 cursor-pointer">
                        <input type="checkbox" name="remember" class="form-checkbox h-3.5 w-3.5 text-red-600 rounded border-gray-300 focus:ring-red-500">
                        <span class="ml-2">Ingat Saya</span>
                    </label>
                    <a href="#" class="text-xs text-red-500 hover:text-red-700 transition">Lupa Kata Sandi?</a>
                </div>

                <button type="submit" class="custom-btn mb-6">Masuk Sekarang</button>
                <div class="mt-4 text-center text-xs text-gray-400">
                    Belum memiliki akun? <a href="{{ route('register') }}" class="text-red-600 hover:text-red-800 hover:underline font-medium transition">Daftar di sini</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>

