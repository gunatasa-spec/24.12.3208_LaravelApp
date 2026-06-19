<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - AmikomEventHub</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-slate-100 flex items-center justify-center py-10">
    <div class="w-full max-w-md bg-white rounded-3xl shadow-xl p-8">
        <h1 class="text-3xl font-extrabold text-slate-900 mb-4">Masuk ke Akun</h1>
        <p class="text-slate-500 mb-4">Silakan masukkan email dan kata sandi Anda untuk melanjutkan.</p>

        @if ($errors->any())
            <div class="mb-6 rounded-2xl bg-red-50 border border-red-200 p-4 text-sm text-red-700">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('admin.login.post') }}" method="POST" class="space-y-6">
            @csrf
            <div>
                <label for="email" class="block text-sm font-semibold text-slate-700 mb-2">Email</label>
                <input id="email" name="email" type="email" placeholder="you@example.com"
                    class="w-full rounded-2xl border border-slate-300 px-4 py-3 text-slate-900 focus:outline-none focus:ring-2 focus:ring-indigo-500"
                    required>
            </div>

            <div>
                <label for="password" class="block text-sm font-semibold text-slate-700 mb-2">Password</label>
                <input id="password" name="password" type="password" placeholder="••••••••"
                    class="w-full rounded-2xl border border-slate-300 px-4 py-3 text-slate-900 focus:outline-none focus:ring-2 focus:ring-indigo-500"
                    required>
            </div>

            <button type="submit" class="w-full rounded-2xl bg-indigo-600 text-white font-bold px-4 py-3 hover:bg-indigo-700 transition">Masuk</button>
        </form>
    </div>
</body>
</html>
