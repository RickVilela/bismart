{{-- resources/views/public/sobre.blade.php --}}
@extends('layouts.app')

@section('title', 'Sobre a Consultoria – BI Smart Lab')

@section('content')

{{-- HERO --}}
<section class="min-h-[60vh] pt-36 pb-16 text-center">
    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-purple-500/10 border border-purple-500/20 text-purple-400 text-xs">
        <span class="w-2 h-2 bg-purple-500 rounded-full"></span>
        Sobre a BI Smart Lab
    </div>

    <h1 class="text-4xl md:text-5xl font-bold text-white mt-6">
        Dados que <br>
        <span class="bg-gradient-to-r from-purple-500 to-pink-500 text-transparent bg-clip-text">
            fazem sentido.
        </span>
    </h1>

    <p class="text-gray-400 mt-6 max-w-2xl mx-auto">
        Somos uma consultoria especializada em Business Intelligence com foco em Power BI.
        Nossa missão é democratizar o acesso a dados de qualidade.
    </p>
</section>

{{-- QUEM SOMOS --}}
<section class="py-16">
    <div class="max-w-6xl mx-auto px-4 grid md:grid-cols-2 gap-12 items-center">

        <div>
            <span class="text-purple-400 text-xs">Quem somos</span>

            <h2 class="text-3xl font-bold text-white mt-2 mb-4">
                Especialistas em transformar dados em decisões
            </h2>

            <p class="text-gray-400 mb-4">
                Empresas possuem dados valiosos espalhados em ERPs, planilhas e sistemas isolados.
                Nosso trabalho é transformar isso em inteligência estratégica.
            </p>

            <p class="text-gray-400 mb-4">
                Trabalhamos com Power BI e integração com sistemas como TOTVS, SAP, Omie e outros.
            </p>

            <p class="text-gray-400">
                Unimos <span class="text-white font-semibold">expertise técnica</span> com
                <span class="text-white font-semibold">visão de negócio</span>.
            </p>
        </div>

        <div class="grid grid-cols-2 gap-4">
            @php
            $pillars = [
                ['icon'=>'🎯','title'=>'Resultados','desc'=>'Dashboards que geram impacto real.'],
                ['icon'=>'🔒','title'=>'Segurança','desc'=>'Controle e proteção de dados.'],
                ['icon'=>'⚡','title'=>'Agilidade','desc'=>'Entrega rápida em semanas.'],
                ['icon'=>'📞','title'=>'Suporte','desc'=>'Contato direto com especialistas.'],
            ];
            @endphp

            @foreach($pillars as $p)
            <div class="bg-gray-900 border border-gray-700 rounded-xl p-4">
                <div class="text-2xl mb-2">{{ $p['icon'] }}</div>
                <div class="text-white font-semibold text-sm mb-1">{{ $p['title'] }}</div>
                <p class="text-gray-400 text-xs">{{ $p['desc'] }}</p>
            </div>
            @endforeach
        </div>

    </div>
</section>

<hr class="border-gray-800">

{{-- SERVIÇOS --}}
<section class="py-16">
    <div class="max-w-6xl mx-auto px-4">

        <div class="text-center mb-10">
            <span class="text-purple-400 text-xs">Serviços</span>
            <h2 class="text-3xl font-bold text-white mt-2">O que entregamos</h2>
            <p class="text-gray-400 mt-2">Soluções completas em BI</p>
        </div>

        @php
        $detailedServices = [
            [
                'icon' => '🔗',
                'title' => 'Integração com ERP e Sistemas',
                'desc' => 'Conectamos o Power BI diretamente ao banco ou APIs do seu ERP com atualização automática.',
                'tags' => ['TOTVS', 'SAP', 'Omie', 'SQL', 'API'],
            ],
            [
                'icon' => '📊',
                'title' => 'Dashboards Power BI',
                'desc' => 'Dashboards profissionais com KPIs, filtros e visual moderno.',
                'tags' => ['Financeiro', 'Comercial', 'RH'],
            ],
            [
                'icon' => '🧮',
                'title' => 'Modelagem de Dados',
                'desc' => 'Criamos modelos otimizados com DAX e performance alta.',
                'tags' => ['DAX', 'ETL', 'Star Schema'],
            ],
            [
                'icon' => '☁️',
                'title' => 'Publicação e Segurança',
                'desc' => 'Configuração completa no Power BI Service com controle de acesso.',
                'tags' => ['RLS', 'Gateway', 'Microsoft'],
            ],
            [
                'icon' => '🎓',
                'title' => 'Treinamento',
                'desc' => 'Capacitação da sua equipe para usar e evoluir os dashboards.',
                'tags' => ['Treinamento', 'Equipes'],
            ],
        ];
        @endphp

        <div class="space-y-6">
            @foreach($detailedServices as $srv)
            <div class="bg-gray-900 border border-gray-700 rounded-xl p-6 flex gap-6">
                <div class="text-3xl">{{ $srv['icon'] }}</div>

                <div>
                    <h3 class="text-white font-semibold mb-2">{{ $srv['title'] }}</h3>
                    <p class="text-gray-400 text-sm mb-3">{{ $srv['desc'] }}</p>

                    <div class="flex flex-wrap gap-2">
                        @foreach($srv['tags'] as $tag)
                        <span class="text-xs px-2 py-1 rounded bg-purple-500/10 text-purple-400 border border-purple-500/20">
                            {{ $tag }}
                        </span>
                        @endforeach
                    </div>
                </div>
            </div>
            @endforeach
        </div>

    </div>
</section>

<hr class="border-gray-800">

{{-- DEPOIMENTOS --}}
@if($testimonials->count())
<section class="py-16">
    <div class="max-w-6xl mx-auto px-4 text-center">

        <h2 class="text-3xl font-bold text-white mb-6">
            O que nossos clientes dizem
        </h2>

        <div class="grid md:grid-cols-3 gap-6">
            @foreach($testimonials as $t)
            <div class="bg-gray-900 border border-gray-700 rounded-xl p-5 text-left">
                <div class="text-yellow-400 mb-2">★★★★★</div>

                <p class="text-gray-400 text-sm mb-4">
                    {{ $t->text }}
                </p>

                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-full bg-purple-600 flex items-center justify-center text-white text-sm font-bold">
                        {{ strtoupper(substr($t->author_name, 0, 1)) }}
                    </div>
                    <div>
                        <div class="text-white text-sm font-semibold">{{ $t->author_name }}</div>
                        <div class="text-gray-400 text-xs">{{ $t->author_company }}</div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

    </div>
</section>

<hr class="border-gray-800">
@endif

{{-- FAQ --}}
<section class="py-16">
    <div class="max-w-3xl mx-auto px-4">

        <div class="text-center mb-8">
            <h2 class="text-3xl font-bold text-white">FAQ</h2>
            <p class="text-gray-400 mt-2">Dúvidas comuns</p>
        </div>

        @php
        $faqs = [
            [
                'q' => 'Quanto tempo leva para ter o primeiro dashboard?',
                'a' => 'Normalmente entre 1 a 2 semanas em projetos padrão.',
            ],
            [
                'q' => 'Preciso pagar Power BI?',
                'a' => 'Depende do uso. Para compartilhamento, sim (Power BI Pro).',
            ],
            [
                'q' => 'Integra com meu ERP?',
                'a' => 'Quase sempre sim. Trabalhamos com banco de dados e APIs.',
            ],
            [
                'q' => 'Os dados ficam seguros?',
                'a' => 'Sim. Usamos padrões de segurança da Microsoft e controle de acesso.',
            ],
            [
                'q' => 'Tem suporte depois?',
                'a' => 'Sim, oferecemos planos mensais de suporte e evolução.',
            ],
        ];
        @endphp

        <div class="space-y-3">
            @foreach($faqs as $faq)
            <div class="border border-gray-700 rounded-lg overflow-hidden">
                <button class="w-full text-left px-4 py-3 text-white flex justify-between items-center faq-btn">
                    {{ $faq['q'] }}
                    <span>+</span>
                </button>
                <div class="hidden px-4 pb-3 text-gray-400 text-sm faq-content">
                    {{ $faq['a'] }}
                </div>
            </div>
            @endforeach
        </div>

        <div class="text-center mt-10">
            <a href="{{ route('contato') }}"
               class="px-6 py-3 bg-purple-600 hover:bg-purple-700 text-white rounded-lg">
                💬 Falar com Especialista
            </a>
        </div>

    </div>
</section>

@endsection

@push('scripts')
<script>
document.querySelectorAll('.faq-btn').forEach(btn => {
    btn.addEventListener('click', () => {
        const content = btn.nextElementSibling;
        content.classList.toggle('hidden');
    });
});
</script>
@endpush