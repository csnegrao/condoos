<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Acesso — {{ $condo->name }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen flex items-center justify-center bg-gray-50">

<div class="w-full max-w-sm mx-4">

    {{-- Logo / condo name --}}
    <div class="text-center mb-8">
        <div class="inline-flex items-center justify-center w-14 h-14 rounded-2xl text-white text-2xl font-bold mb-4 shadow-lg"
             style="background: {{ $condo->primary_color }}">
            🏢
        </div>
        <h1 class="text-xl font-bold text-gray-900">{{ $condo->name }}</h1>
        <p class="text-sm text-gray-500 mt-1">Portal do Condomínio</p>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8">
        <h2 class="text-base font-semibold text-gray-800 mb-6">Entrar na sua conta</h2>

        @if($errors->any())
            <div class="mb-4 bg-red-50 border border-red-200 rounded-lg px-4 py-3 text-sm text-red-700">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('login.post', $condo->slug) }}" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-medium text-gray-600 mb-1.5">E-mail</label>
                <input type="email" name="email" value="{{ old('email') }}" required autofocus
                       class="w-full rounded-xl border border-gray-200 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-opacity-30"
                       style="focus:ring-color: {{ $condo->primary_color }}">
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-600 mb-1.5">Senha</label>
                <input type="password" name="password" required
                       class="w-full rounded-xl border border-gray-200 px-4 py-2.5 text-sm focus:outline-none focus:ring-2">
            </div>
            <div class="flex items-center justify-between">
                <label class="flex items-center gap-2 text-xs text-gray-500 cursor-pointer">
                    <input type="checkbox" name="remember" class="rounded">
                    Lembrar acesso
                </label>
            </div>
            <button type="submit"
                    class="w-full rounded-xl py-2.5 text-sm font-semibold text-white mt-2 hover:opacity-90 transition-opacity"
                    style="background: {{ $condo->primary_color }}">
                Entrar
            </button>
        </form>
    </div>

    <p class="text-center text-xs text-gray-400 mt-6">
        CondoOS · Gestão de Condomínios<br>Desenvolvido por <a href="https://sl20.com.br" target="_blank" rel="noopener" style="color:inherit;text-decoration:underline">SL20 Tecnologia</a> · <a data-sl20-credit href="https://sl20.com.br/#contato" target="_blank" rel="noopener" style="color:inherit;text-decoration:underline">Contato</a>
    </p>
</div>

</body>
</html>
