<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Super Admin · CondoOS</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-950 min-h-screen flex items-center justify-center p-4">

<div class="w-full max-w-sm">
    <div class="text-center mb-8">
        <div class="h-14 w-14 rounded-2xl bg-indigo-600 flex items-center justify-center mx-auto mb-4">
            <svg class="h-7 w-7 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
            </svg>
        </div>
        <h1 class="text-xl font-bold text-white">CondoOS</h1>
        <p class="text-sm text-slate-400 mt-1">Painel de Super Admin</p>
    </div>

    <div class="bg-slate-900 rounded-2xl border border-slate-800 p-6">
        @if($errors->any())
        <div class="mb-5 rounded-xl bg-red-500/10 border border-red-500/20 px-4 py-3">
            <p class="text-sm text-red-400">{{ $errors->first() }}</p>
        </div>
        @endif

        <form method="POST" action="{{ route('admin.login.post') }}" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-medium text-slate-400 mb-1.5">E-mail</label>
                <input type="email" name="email" value="{{ old('email') }}" required autofocus
                       class="w-full rounded-lg bg-slate-800 border border-slate-700 px-3 py-2.5 text-sm text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-400 mb-1.5">Senha</label>
                <input type="password" name="password" required
                       class="w-full rounded-lg bg-slate-800 border border-slate-700 px-3 py-2.5 text-sm text-white focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
            </div>
            <button type="submit"
                    class="w-full rounded-lg bg-indigo-600 hover:bg-indigo-700 py-2.5 text-sm font-semibold text-white transition-colors mt-2">
                Entrar
            </button>
        </form>
    </div>

    <p class="text-center text-xs text-slate-600 mt-6">
        <a href="{{ url('/') }}" class="hover:text-slate-400 transition-colors">← Voltar ao site</a><br>Desenvolvido por <a href="https://sl20.com.br" target="_blank" rel="noopener" style="color:inherit;text-decoration:underline">SL20 Tecnologia</a> · <a data-sl20-credit href="https://sl20.com.br/#contato" target="_blank" rel="noopener" style="color:inherit;text-decoration:underline">Contato</a>
    </p>
</div>

</body>
</html>
