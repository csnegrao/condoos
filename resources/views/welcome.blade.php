<!DOCTYPE html>
<html lang="pt-BR" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CondoOS — Gestão de Condomínios Simplificada</title>
    <meta name="description" content="Sistema completo para gestão de condomínios: financeiro, reservas, comunicados, portaria e portal do morador — tudo em um só lugar.">
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap');
        * { font-family: 'Inter', sans-serif; }
        .gradient-hero { background: linear-gradient(135deg, #1e1b4b 0%, #312e81 40%, #4338ca 100%); }
        .feature-card:hover { transform: translateY(-4px); box-shadow: 0 20px 40px rgba(0,0,0,.08); }
        .feature-card { transition: all .3s ease; }
        .floating { animation: float 6s ease-in-out infinite; }
        @keyframes float { 0%,100% { transform: translateY(0); } 50% { transform: translateY(-12px); } }
        .pulse-dot { animation: pulse 2.5s ease-in-out infinite; }
        @keyframes pulse { 0%,100% { opacity:1; } 50% { opacity:.4; } }
    </style>
<!-- Google Tag Manager -->
<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
})(window,document,'script','dataLayer','GTM-WHQSCTJW');</script>
<!-- End Google Tag Manager -->
</head>
<body class="bg-white text-gray-900 antialiased">
<!-- Google Tag Manager (noscript) -->
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-WHQSCTJW"
height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
<!-- End Google Tag Manager (noscript) -->

{{-- NAV --}}
<nav class="fixed top-0 w-full z-50 bg-white/80 backdrop-blur-md border-b border-gray-100">
    <div class="max-w-6xl mx-auto px-6 h-16 flex items-center justify-between">
        <div class="flex items-center gap-2">
            <div class="h-8 w-8 rounded-lg bg-indigo-600 flex items-center justify-center">
                <svg class="h-4 w-4 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                </svg>
            </div>
            <span class="font-bold text-lg text-gray-900">CondoOS</span>
        </div>
        <div class="hidden md:flex items-center gap-8 text-sm font-medium text-gray-600">
            <a href="#features" class="hover:text-indigo-600 transition-colors">Funcionalidades</a>
            <a href="#roles" class="hover:text-indigo-600 transition-colors">Para quem</a>
            <a href="#pricing" class="hover:text-indigo-600 transition-colors">Planos</a>
        </div>
        <a href="#demo" class="px-4 py-2 rounded-lg bg-indigo-600 text-white text-sm font-semibold hover:bg-indigo-700 transition-colors">
            Acessar sistema →
        </a>
    </div>
</nav>

{{-- HERO --}}
<section class="gradient-hero min-h-screen flex items-center pt-16 relative overflow-hidden">
    <div class="max-w-6xl mx-auto px-6 py-24 grid lg:grid-cols-2 gap-16 items-center relative z-10">
        <div>
            <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-white/10 border border-white/20 text-indigo-200 text-xs font-medium mb-8">
                <span class="h-1.5 w-1.5 rounded-full bg-green-400 pulse-dot inline-block"></span>
                Sistema online · Multi-tenant SaaS
            </div>
            <h1 class="text-4xl md:text-5xl lg:text-6xl font-extrabold text-white leading-tight mb-6">
                Gerencie seu<br>
                <span class="text-indigo-300">condomínio</span><br>
                com facilidade
            </h1>
            <p class="text-lg text-indigo-100 leading-relaxed mb-10 max-w-lg">
                Financeiro, reservas, comunicados, portaria e portal do morador — tudo em uma plataforma moderna, simples e acessível.
            </p>
            <div class="flex flex-col sm:flex-row gap-4">
                <a href="#demo"
                   class="px-8 py-4 rounded-xl bg-white text-indigo-700 font-bold text-sm hover:bg-indigo-50 transition-colors text-center shadow-xl"
                   onclick="(window.dataLayer=window.dataLayer||[]).push({event:'cta_click',product:'CondoOS',cta_type:'acessar_sistema'})">
                    Acessar o sistema
                </a>
                <a href="#features"
                   class="px-8 py-4 rounded-xl border border-white/30 text-white font-semibold text-sm hover:bg-white/10 transition-colors text-center"
                   onclick="(window.dataLayer=window.dataLayer||[]).push({event:'cta_click',product:'CondoOS',cta_type:'funcionalidades'})">
                    Ver funcionalidades →
                </a>
            </div>
            <p class="mt-6 text-xs text-indigo-300/70">Setup em minutos · Suporte incluso · Multi-condomínio</p>
        </div>

        {{-- Mock dashboard --}}
        <div class="relative hidden lg:block">
            <div class="floating">
                <div class="bg-white rounded-2xl shadow-2xl p-5 transform rotate-1">
                    <div class="flex items-center gap-3 mb-4 pb-3 border-b border-gray-50">
                        <div class="h-8 w-8 rounded-lg bg-indigo-600 flex items-center justify-center text-white text-xs font-bold">VR</div>
                        <div>
                            <p class="text-xs font-bold text-gray-900">Vila Rosa</p>
                            <p class="text-xs text-gray-400">Painel do Síndico</p>
                        </div>
                        <div class="ml-auto flex gap-1">
                            <div class="h-2 w-2 rounded-full bg-green-400"></div>
                            <div class="h-2 w-2 rounded-full bg-amber-400"></div>
                            <div class="h-2 w-2 rounded-full bg-red-400"></div>
                        </div>
                    </div>
                    <div class="grid grid-cols-3 gap-2 mb-4">
                        <div class="bg-indigo-50 rounded-xl p-3 text-center">
                            <p class="text-sm font-bold text-indigo-700">32</p>
                            <p class="text-xs text-indigo-400">Unidades</p>
                        </div>
                        <div class="bg-green-50 rounded-xl p-3 text-center">
                            <p class="text-sm font-bold text-green-700">94%</p>
                            <p class="text-xs text-green-400">Ocupação</p>
                        </div>
                        <div class="bg-amber-50 rounded-xl p-3 text-center">
                            <p class="text-sm font-bold text-amber-700">R$12k</p>
                            <p class="text-xs text-amber-400">Arrecadado</p>
                        </div>
                    </div>
                    <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-2">Reservas recentes</p>
                    <div class="space-y-2">
                        <div class="flex items-center justify-between py-1 border-b border-gray-50">
                            <div class="flex items-center gap-2">
                                <span class="text-sm">🏊</span>
                                <p class="text-xs text-gray-700">Piscina · Sáb 14:00</p>
                            </div>
                            <span class="text-xs px-2 py-0.5 rounded-full bg-green-100 text-green-700 font-medium">Aprovado</span>
                        </div>
                        <div class="flex items-center justify-between py-1 border-b border-gray-50">
                            <div class="flex items-center gap-2">
                                <span class="text-sm">🎉</span>
                                <p class="text-xs text-gray-700">Salão · Dom 18:00</p>
                            </div>
                            <span class="text-xs px-2 py-0.5 rounded-full bg-amber-100 text-amber-700 font-medium">Pendente</span>
                        </div>
                        <div class="flex items-center justify-between py-1">
                            <div class="flex items-center gap-2">
                                <span class="text-sm">💪</span>
                                <p class="text-xs text-gray-700">Academia · Seg 07:00</p>
                            </div>
                            <span class="text-xs px-2 py-0.5 rounded-full bg-green-100 text-green-700 font-medium">Aprovado</span>
                        </div>
                    </div>
                </div>

                <div class="absolute -bottom-5 -right-8 bg-white rounded-xl shadow-xl p-3 transform -rotate-2 border border-gray-100">
                    <div class="flex items-center gap-2">
                        <span class="text-base">💰</span>
                        <div>
                            <p class="text-xs font-bold text-gray-900">Taxa paga</p>
                            <p class="text-xs text-gray-400">Apto 302 · R$ 480</p>
                        </div>
                    </div>
                </div>

                <div class="absolute -top-5 -left-8 bg-green-500 rounded-xl shadow-xl p-3 transform rotate-2">
                    <p class="text-xs font-bold text-white">✓ Visitante registrado</p>
                    <p class="text-xs text-green-100">João Silva · Apto 101</p>
                </div>
            </div>
        </div>
    </div>

    <div class="absolute bottom-0 left-0 right-0">
        <svg viewBox="0 0 1440 60" fill="none" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none">
            <path d="M0 60L1440 60L1440 20C1200 55 960 5 720 25C480 45 240 5 0 25L0 60Z" fill="white"/>
        </svg>
    </div>
</section>

{{-- STATS --}}
<section class="py-16 bg-white">
    <div class="max-w-4xl mx-auto px-6">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-8 text-center">
            <div>
                <p class="text-3xl font-extrabold text-indigo-600 mb-1">Multi</p>
                <p class="text-sm text-gray-500">Condomínios por instância</p>
            </div>
            <div>
                <p class="text-3xl font-extrabold text-indigo-600 mb-1">4</p>
                <p class="text-sm text-gray-500">Perfis de acesso</p>
            </div>
            <div>
                <p class="text-3xl font-extrabold text-indigo-600 mb-1">∞</p>
                <p class="text-sm text-gray-500">Unidades por condomínio</p>
            </div>
            <div>
                <p class="text-3xl font-extrabold text-indigo-600 mb-1">6+</p>
                <p class="text-sm text-gray-500">Módulos integrados</p>
            </div>
        </div>
    </div>
</section>

{{-- FEATURES --}}
<section id="features" class="py-24 bg-gray-50">
    <div class="max-w-6xl mx-auto px-6">
        <div class="text-center mb-16">
            <span class="text-xs font-semibold text-indigo-600 uppercase tracking-widest">Funcionalidades</span>
            <h2 class="mt-3 text-3xl md:text-4xl font-extrabold text-gray-900">Tudo que seu condomínio precisa</h2>
            <p class="mt-4 text-gray-500 max-w-xl mx-auto">Uma plataforma completa, sem planilhas, sem papel, sem complicação.</p>
        </div>

        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
            <div class="feature-card bg-white rounded-2xl border border-gray-100 p-7">
                <div class="h-12 w-12 rounded-xl bg-indigo-50 flex items-center justify-center text-2xl mb-5">💰</div>
                <h3 class="text-base font-bold text-gray-900 mb-2">Financeiro</h3>
                <p class="text-sm text-gray-500 leading-relaxed">Taxas mensais, cobranças por unidade, controle de inadimplência e despesas. Relatórios automáticos de arrecadação.</p>
            </div>
            <div class="feature-card bg-white rounded-2xl border border-gray-100 p-7">
                <div class="h-12 w-12 rounded-xl bg-violet-50 flex items-center justify-center text-2xl mb-5">📅</div>
                <h3 class="text-base font-bold text-gray-900 mb-2">Reservas</h3>
                <p class="text-sm text-gray-500 leading-relaxed">Calendário de áreas comuns com aprovação pelo síndico. Controle de horários, disponibilidade e conflitos automático.</p>
            </div>
            <div class="feature-card bg-white rounded-2xl border border-gray-100 p-7">
                <div class="h-12 w-12 rounded-xl bg-blue-50 flex items-center justify-center text-2xl mb-5">📢</div>
                <h3 class="text-base font-bold text-gray-900 mb-2">Comunicados</h3>
                <p class="text-sm text-gray-500 leading-relaxed">Publique avisos com prioridade, categorias e fixação. Todos os moradores visualizam em tempo real no portal.</p>
            </div>
            <div class="feature-card bg-white rounded-2xl border border-gray-100 p-7">
                <div class="h-12 w-12 rounded-xl bg-emerald-50 flex items-center justify-center text-2xl mb-5">🏠</div>
                <h3 class="text-base font-bold text-gray-900 mb-2">Portal do Morador</h3>
                <p class="text-sm text-gray-500 leading-relaxed">Login próprio para cada morador: acompanhe cobranças, faça reservas, abra ocorrências e gerencie seu perfil.</p>
            </div>
            <div class="feature-card bg-white rounded-2xl border border-gray-100 p-7">
                <div class="h-12 w-12 rounded-xl bg-amber-50 flex items-center justify-center text-2xl mb-5">🚪</div>
                <h3 class="text-base font-bold text-gray-900 mb-2">Portaria Digital</h3>
                <p class="text-sm text-gray-500 leading-relaxed">Controle de entrada e saída de visitantes com registro digital, histórico e tempo de permanência calculado.</p>
            </div>
            <div class="feature-card bg-white rounded-2xl border border-gray-100 p-7">
                <div class="h-12 w-12 rounded-xl bg-rose-50 flex items-center justify-center text-2xl mb-5">📋</div>
                <h3 class="text-base font-bold text-gray-900 mb-2">Ocorrências</h3>
                <p class="text-sm text-gray-500 leading-relaxed">Sistema de chamados: moradores abrem, síndico e zelador gerenciam com status, responsável e resolução documentada.</p>
            </div>
        </div>
    </div>
</section>

{{-- ROLES --}}
<section id="roles" class="py-24 bg-white">
    <div class="max-w-6xl mx-auto px-6">
        <div class="text-center mb-16">
            <span class="text-xs font-semibold text-indigo-600 uppercase tracking-widest">Para quem</span>
            <h2 class="mt-3 text-3xl md:text-4xl font-extrabold text-gray-900">Um sistema, quatro perfis</h2>
            <p class="mt-4 text-gray-500">Cada usuário vê apenas o que importa para sua função.</p>
        </div>

        <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6">
            <div class="rounded-2xl border border-gray-100 p-6 text-center hover:border-indigo-200 hover:shadow-md transition-all">
                <div class="text-4xl mb-4">👑</div>
                <h3 class="text-base font-bold text-gray-900 mb-1">Síndico</h3>
                <span class="inline-block text-xs px-2.5 py-1 rounded-full bg-indigo-50 text-indigo-600 font-medium mb-3">Acesso total</span>
                <p class="text-sm text-gray-500 leading-relaxed">Visão completa: financeiro, moradores, reservas, comunicados e todas as configurações do condomínio.</p>
            </div>
            <div class="rounded-2xl border border-gray-100 p-6 text-center hover:border-indigo-200 hover:shadow-md transition-all">
                <div class="text-4xl mb-4">🔧</div>
                <h3 class="text-base font-bold text-gray-900 mb-1">Zelador</h3>
                <span class="inline-block text-xs px-2.5 py-1 rounded-full bg-indigo-50 text-indigo-600 font-medium mb-3">Acesso administrativo</span>
                <p class="text-sm text-gray-500 leading-relaxed">Gestão operacional: unidades, moradores, ocorrências, áreas comuns e comunicados.</p>
            </div>
            <div class="rounded-2xl border border-gray-100 p-6 text-center hover:border-indigo-200 hover:shadow-md transition-all">
                <div class="text-4xl mb-4">🏡</div>
                <h3 class="text-base font-bold text-gray-900 mb-1">Morador</h3>
                <span class="inline-block text-xs px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-600 font-medium mb-3">Portal exclusivo</span>
                <p class="text-sm text-gray-500 leading-relaxed">Portal próprio: cobranças, reservas de áreas, comunicados e abertura de ocorrências.</p>
            </div>
            <div class="rounded-2xl border border-gray-100 p-6 text-center hover:border-indigo-200 hover:shadow-md transition-all">
                <div class="text-4xl mb-4">🚪</div>
                <h3 class="text-base font-bold text-gray-900 mb-1">Porteiro</h3>
                <span class="inline-block text-xs px-2.5 py-1 rounded-full bg-amber-50 text-amber-600 font-medium mb-3">Portaria digital</span>
                <p class="text-sm text-gray-500 leading-relaxed">Controle de acesso: registro de visitantes, entradas, saídas e histórico de visitas.</p>
            </div>
        </div>
    </div>
</section>

{{-- HOW IT WORKS --}}
<section class="py-24 bg-indigo-600">
    <div class="max-w-4xl mx-auto px-6 text-center">
        <span class="text-xs font-semibold text-indigo-200 uppercase tracking-widest">Como funciona</span>
        <h2 class="mt-3 text-3xl md:text-4xl font-extrabold text-white mb-16">Simples de configurar</h2>
        <div class="grid md:grid-cols-3 gap-10">
            <div>
                <div class="h-12 w-12 rounded-full bg-white/20 flex items-center justify-center text-white font-black text-base mx-auto mb-4">01</div>
                <h3 class="text-base font-bold text-white mb-2">Configure o condomínio</h3>
                <p class="text-sm text-indigo-200 leading-relaxed">Adicione informações, blocos e unidades. Personalize a cor e logotipo.</p>
            </div>
            <div>
                <div class="h-12 w-12 rounded-full bg-white/20 flex items-center justify-center text-white font-black text-base mx-auto mb-4">02</div>
                <h3 class="text-base font-bold text-white mb-2">Cadastre os moradores</h3>
                <p class="text-sm text-indigo-200 leading-relaxed">Importe moradores, atribua unidades e defina os perfis de acesso.</p>
            </div>
            <div>
                <div class="h-12 w-12 rounded-full bg-white/20 flex items-center justify-center text-white font-black text-base mx-auto mb-4">03</div>
                <h3 class="text-base font-bold text-white mb-2">Gerencie tudo</h3>
                <p class="text-sm text-indigo-200 leading-relaxed">Lance taxas, aprove reservas, publique comunicados e acompanhe em tempo real.</p>
            </div>
        </div>
    </div>
</section>

{{-- PRICING --}}
<section id="pricing" class="py-24 bg-white">
    <div class="max-w-5xl mx-auto px-6">
        <div class="text-center mb-16">
            <span class="text-xs font-semibold text-indigo-600 uppercase tracking-widest">Planos</span>
            <h2 class="mt-3 text-3xl md:text-4xl font-extrabold text-gray-900">Preço justo para todo tamanho</h2>
            <p class="mt-4 text-gray-500">Sem surpresas, sem taxa de setup. Cancele quando quiser.</p>
        </div>

        <div class="grid md:grid-cols-3 gap-6">
            {{-- Básico --}}
            <div class="rounded-2xl border-2 border-gray-100 p-7">
                <h3 class="text-base font-bold text-gray-900 mb-0.5">Básico</h3>
                <p class="text-xs text-gray-400 mb-5">Para condomínios menores</p>
                <div class="flex items-end gap-1 mb-6">
                    <span class="text-4xl font-extrabold text-gray-900">R$89</span>
                    <span class="text-sm text-gray-400 mb-1">/mês</span>
                </div>
                <ul class="space-y-2.5 mb-7">
                    @foreach(['Até 30 unidades', 'Financeiro completo', 'Portaria digital', 'Comunicados', 'Suporte por e-mail'] as $f)
                    <li class="flex items-center gap-2 text-sm text-gray-600">
                        <svg class="h-4 w-4 text-green-500 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                        {{ $f }}
                    </li>
                    @endforeach
                </ul>
                <a href="#demo" class="block w-full py-2.5 rounded-lg text-sm font-semibold text-center border border-gray-200 text-gray-700 hover:bg-gray-50 transition-colors">Acessar</a>
            </div>

            {{-- Profissional --}}
            <div class="rounded-2xl border-2 border-indigo-600 p-7 relative">
                <div class="absolute -top-3.5 left-1/2 -translate-x-1/2">
                    <span class="px-4 py-1 rounded-full bg-indigo-600 text-white text-xs font-bold">Mais popular</span>
                </div>
                <h3 class="text-base font-bold text-gray-900 mb-0.5">Profissional</h3>
                <p class="text-xs text-gray-400 mb-5">Para a maioria dos condomínios</p>
                <div class="flex items-end gap-1 mb-6">
                    <span class="text-4xl font-extrabold text-indigo-600">R$189</span>
                    <span class="text-sm text-gray-400 mb-1">/mês</span>
                </div>
                <ul class="space-y-2.5 mb-7">
                    @foreach(['Até 100 unidades', 'Tudo do Básico', 'Reservas de áreas comuns', 'Portal do Morador', 'Ocorrências', 'Suporte prioritário'] as $f)
                    <li class="flex items-center gap-2 text-sm text-gray-600">
                        <svg class="h-4 w-4 text-green-500 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                        {{ $f }}
                    </li>
                    @endforeach
                </ul>
                <a href="#demo" class="block w-full py-2.5 rounded-lg text-sm font-semibold text-center bg-indigo-600 text-white hover:bg-indigo-700 transition-colors">Acessar</a>
            </div>

            {{-- Enterprise --}}
            <div class="rounded-2xl border-2 border-gray-100 p-7">
                <h3 class="text-base font-bold text-gray-900 mb-0.5">Enterprise</h3>
                <p class="text-xs text-gray-400 mb-5">Para grandes condomínios</p>
                <div class="flex items-end gap-1 mb-6">
                    <span class="text-4xl font-extrabold text-gray-900">Consulte</span>
                </div>
                <ul class="space-y-2.5 mb-7">
                    @foreach(['Unidades ilimitadas', 'Tudo do Profissional', 'Multi-blocos avançado', 'Relatórios exportáveis', 'Suporte dedicado'] as $f)
                    <li class="flex items-center gap-2 text-sm text-gray-600">
                        <svg class="h-4 w-4 text-green-500 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                        {{ $f }}
                    </li>
                    @endforeach
                </ul>
                <a href="#demo" class="block w-full py-2.5 rounded-lg text-sm font-semibold text-center border border-gray-200 text-gray-700 hover:bg-gray-50 transition-colors">Falar com vendas</a>
            </div>
        </div>
    </div>
</section>

{{-- CTA / DEMO --}}
<section id="demo" class="py-24 bg-gray-50">
    <div class="max-w-2xl mx-auto px-6 text-center">
        <span class="text-5xl block mb-5">🏢</span>
        <h2 class="text-3xl md:text-4xl font-extrabold text-gray-900 mb-4">Acesse o sistema</h2>
        <p class="text-gray-500 mb-8 leading-relaxed">
            Digite o slug do seu condomínio para acessar o painel.<br>
            Cada condomínio tem sua URL exclusiva.
        </p>

        <div x-data="{ slug: '' }" class="flex flex-col sm:flex-row gap-3 max-w-md mx-auto">
            <div class="flex-1 flex items-center rounded-xl border-2 border-gray-200 bg-white px-4 overflow-hidden focus-within:border-indigo-400 transition-colors">
                <span class="text-sm text-gray-400 shrink-0 select-none">condoos.sl20.com.br/</span>
                <input type="text" x-model="slug" placeholder="meu-condo"
                       @keydown.enter="if(slug) window.location.href = '/' + slug + '/login'"
                       class="flex-1 py-3 text-sm text-gray-900 placeholder-gray-300 outline-none min-w-0">
            </div>
            <button @click="if(slug) { window.dataLayer = window.dataLayer || []; window.dataLayer.push({event:'cta_click',product:'CondoOS',cta_type:'acessar_sistema'}); window.location.href = '/' + slug + '/login' }"
                    class="px-6 py-3 rounded-xl bg-indigo-600 text-white text-sm font-bold hover:bg-indigo-700 transition-colors whitespace-nowrap shadow-lg shadow-indigo-200">
                Entrar →
            </button>
        </div>

        <div class="mt-8 p-4 bg-white rounded-xl border border-gray-100 inline-block text-left">
            <p class="text-xs font-semibold text-gray-500 mb-2">Acesso demo:</p>
            <p class="text-sm text-gray-700">
                Slug: <code class="font-mono bg-gray-100 px-1.5 py-0.5 rounded text-indigo-600">vilarosa</code>
            </p>
            <p class="text-sm text-gray-700 mt-1">
                Login: <code class="font-mono bg-gray-100 px-1.5 py-0.5 rounded">admin@vilarosa.com.br</code>
            </p>
            <p class="text-sm text-gray-700 mt-1">
                Senha: <code class="font-mono bg-gray-100 px-1.5 py-0.5 rounded">condo@2026</code>
            </p>
            <a href="/vilarosa/login"
               class="mt-3 inline-block text-xs font-semibold text-indigo-600 hover:underline"
               onclick="(window.dataLayer=window.dataLayer||[]).push({event:'cta_click',product:'CondoOS',cta_type:'demo'})">
                Ir para o demo →
            </a>
        </div>
    </div>
</section>

{{-- FOOTER --}}
<footer class="bg-gray-900 text-gray-400 py-12">
    <div class="max-w-6xl mx-auto px-6">
        <div class="flex flex-col md:flex-row items-center justify-between gap-6">
            <div class="flex items-center gap-2">
                <div class="h-8 w-8 rounded-lg bg-indigo-600 flex items-center justify-center">
                    <svg class="h-4 w-4 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                    </svg>
                </div>
                <span class="font-bold text-white text-sm">CondoOS</span>
            </div>
            <p class="text-sm">Gestão de condomínios simplificada · SaaS multi-tenant</p>
            <p class="text-xs">© {{ date('Y') }} CondoOS · Todos os direitos reservados<br>Desenvolvido por <a href="https://sl20.com.br" target="_blank" rel="noopener" style="color:inherit;text-decoration:underline">SL20 Tecnologia</a> · <a data-sl20-credit href="https://sl20.com.br/#contato" target="_blank" rel="noopener" style="color:inherit;text-decoration:underline">Contato</a></p>
        </div>
    </div>
</footer>

</body>
</html>
