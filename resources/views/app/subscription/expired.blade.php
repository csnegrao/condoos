<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Acesso suspenso — {{ $condo->name }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-gray-50 flex items-center justify-center p-4">

<div class="max-w-md w-full text-center">

    <div class="w-20 h-20 rounded-2xl flex items-center justify-center text-4xl mx-auto mb-6 bg-red-50">
        🔒
    </div>

    <h1 class="text-2xl font-bold text-gray-900 mb-2">Acesso suspenso</h1>
    <p class="text-gray-500 mb-8">
        O período de acesso de <strong>{{ $condo->name }}</strong> expirou.
        Entre em contato com o administrador do sistema para reativar.
    </p>

    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 mb-6 text-left space-y-3">
        <div class="flex justify-between text-sm">
            <span class="text-gray-500">Condomínio</span>
            <span class="font-medium text-gray-800">{{ $condo->name }}</span>
        </div>
        <div class="flex justify-between text-sm">
            <span class="text-gray-500">Status</span>
            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium {{ $condo->subscriptionStatusColor() }}">
                {{ $condo->subscriptionStatusLabel() }}
            </span>
        </div>
        @if($condo->trial_ends_at && $condo->subscription_status === 'trial')
        <div class="flex justify-between text-sm">
            <span class="text-gray-500">Trial expirou em</span>
            <span class="font-medium text-red-600">{{ $condo->trial_ends_at->format('d/m/Y') }}</span>
        </div>
        @elseif($condo->subscription_ends_at)
        <div class="flex justify-between text-sm">
            <span class="text-gray-500">Assinatura expirou em</span>
            <span class="font-medium text-red-600">{{ $condo->subscription_ends_at->format('d/m/Y') }}</span>
        </div>
        @endif
    </div>

    <div class="space-y-3">
        <a href="mailto:{{ config('mail.from.address', 'contato@condoos.sl20.com.br') }}"
           class="block w-full rounded-xl py-3 text-sm font-semibold text-white bg-indigo-600 hover:bg-indigo-700 transition-colors">
            📧 Contatar suporte
        </a>
        <form method="POST" action="{{ route('logout', $condo->slug) }}">
            @csrf
            <button type="submit" class="w-full rounded-xl py-3 text-sm font-medium text-gray-600 bg-white border border-gray-200 hover:bg-gray-50 transition-colors">
                Sair
            </button>
        </form>
    </div>
<footer class="sl20-credit" style="padding:14px 16px;font-size:12px;opacity:.75;text-align:center">Desenvolvido por <a href="https://sl20.com.br" target="_blank" rel="noopener" style="color:inherit;text-decoration:underline">SL20 Tecnologia</a> · <a data-sl20-credit href="https://sl20.com.br/#contato" target="_blank" rel="noopener" style="color:inherit;text-decoration:underline">Contato</a></footer>

</div>

</body>
</html>
