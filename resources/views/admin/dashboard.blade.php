{{-- resources/views/admin/dashboard.blade.php --}}
@extends('layouts.admin')
@section('title', 'Dashboard')
@section('content')

<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 mb-8">
    <div>
        <h1 class="font-display font-extrabold text-white text-2xl tracking-tight">
            👋 Olá, {{ Auth::user()->name ?? 'Admin' }}!
        </h1>
        <p class="text-sm mt-1" style="color:rgba(226,213,255,.5);">Bem-vindo ao painel da BI Smart Lab</p>
    </div>
    <div class="text-xs" style="color:rgba(226,213,255,.4);">{{ now()->format('d/m/Y H:i') }}</div>
</div>

{{-- Stats --}}
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
    @php $cards = [
        ['icon'=>'📊','num'=>$totalModels,       'label'=>'Modelos de BI'],
        ['icon'=>'💬','num'=>$totalTestimonials,  'label'=>'Depoimentos'],
        ['icon'=>'📩','num'=>$totalContacts,      'label'=>'Mensagens'],
        ['icon'=>'🆕','num'=>$newContacts,        'label'=>'Novas (7 dias)'],
    ]; @endphp
    @foreach($cards as $c)
    <div class="rounded-3xl p-6 card-glow" style="background:rgba(79,13,158,.13); border:1px solid rgba(139,92,246,.2);">
        <div class="text-3xl mb-3">{{ $c['icon'] }}</div>
        <div class="font-display font-extrabold text-white text-3xl tracking-tight">{{ $c['num'] }}</div>
        <div class="text-xs mt-1" style="color:rgba(226,213,255,.5);">{{ $c['label'] }}</div>
    </div>
    @endforeach
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

    {{-- Últimas mensagens --}}
    <div class="rounded-3xl overflow-hidden" style="background:rgba(79,13,158,.1); border:1px solid rgba(139,92,246,.2);">
        <div class="flex items-center justify-between px-6 py-5 border-b" style="border-color:rgba(139,92,246,.15);">
            <div class="font-display font-bold text-white text-[15px] tracking-tight">📩 Últimas Mensagens</div>
            <a href="{{ route('admin.contacts.index') }}"
               class="text-xs no-underline transition px-3 py-1.5 rounded-lg hover:bg-white/8"
               style="color:rgba(226,213,255,.5); border:1px solid rgba(139,92,246,.18);">
               Ver todas
            </a>
        </div>
        <div class="divide-y" style="--tw-divide-opacity:1; border-color:rgba(139,92,246,.08);">
            @forelse($latestContacts as $c)
            <div class="flex items-start justify-between gap-3 px-6 py-4">
                <div class="min-w-0">
                    <div class="font-semibold text-white text-sm truncate">{{ $c->name }}</div>
                    <div class="text-xs mt-0.5 truncate" style="color:rgba(226,213,255,.45);">
                        {{ $c->email }} · {{ $c->subject }}
                    </div>
                </div>
                <div class="text-xs flex-shrink-0" style="color:rgba(226,213,255,.4);">
                    {{ $c->created_at->diffForHumans() }}
                </div>
            </div>
            @empty
            <div class="px-6 py-10 text-center text-sm" style="color:rgba(226,213,255,.4);">
                Nenhuma mensagem ainda.
            </div>
            @endforelse
        </div>
    </div>

    {{-- Modelos recentes --}}
    <div class="rounded-3xl overflow-hidden" style="background:rgba(79,13,158,.1); border:1px solid rgba(139,92,246,.2);">
        <div class="flex items-center justify-between px-6 py-5 border-b" style="border-color:rgba(139,92,246,.15);">
            <div class="font-display font-bold text-white text-[15px] tracking-tight">📊 Modelos Cadastrados</div>
            <a href="{{ route('admin.models.create') }}"
               class="text-xs no-underline transition px-3 py-1.5 rounded-lg text-white font-semibold"
               style="background:linear-gradient(135deg,#4f0d9e,#c026d3);">
               + Novo
            </a>
        </div>
        <div class="divide-y" style="border-color:rgba(139,92,246,.08);">
            @forelse($latestModels as $m)
            <div class="flex items-center gap-3 px-6 py-4">
                <div class="text-2xl flex-shrink-0">{{ $m->icon ?? '📊' }}</div>
                <div class="flex-1 min-w-0">
                    <div class="font-semibold text-white text-sm truncate">{{ $m->name }}</div>
                    <div class="text-xs mt-0.5" style="color:rgba(226,213,255,.45);">{{ $m->category }}</div>
                </div>
                <span class="inline-block px-2.5 py-1 rounded-full text-[10px] font-semibold tracking-wider uppercase flex-shrink-0"
                      style="background:rgba(139,92,246,.18); border:1px solid rgba(139,92,246,.28); color:#a78bfa;">
                    {{ $m->category }}
                </span>
            </div>
            @empty
            <div class="px-6 py-10 text-center text-sm" style="color:rgba(226,213,255,.4);">
                Nenhum modelo cadastrado.
                <a href="{{ route('admin.models.create') }}" style="color:#a78bfa;" class="no-underline ml-1">Adicionar →</a>
            </div>
            @endforelse
        </div>
    </div>

</div>

@endsection
