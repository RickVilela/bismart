{{-- resources/views/admin/testimonials/form.blade.php --}}
@extends('layouts.admin')

@section('title', isset($testimonial) ? 'Editar Depoimento' : 'Novo Depoimento')

@section('content')

<div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">
    <div>
        <h1 class="text-2xl font-bold text-white">
            {{ isset($testimonial) ? '✏️ Editar Depoimento' : '💬 Novo Depoimento' }}
        </h1>
        <p class="text-sm text-gray-400">
            {{ isset($testimonial) ? 'Atualize o depoimento do cliente' : 'Adicione um case de sucesso ao site' }}
        </p>
    </div>

    <a href="{{ route('admin.testimonials.index') }}"
       class="px-4 py-2 border border-gray-600 rounded-lg text-gray-300 hover:bg-gray-800 transition">
        ← Voltar
    </a>
</div>

<div class="max-w-2xl">
    <div class="bg-gray-900 border border-gray-700 rounded-xl p-6">

        <form action="{{ isset($testimonial) ? route('admin.testimonials.update', $testimonial) : route('admin.testimonials.store') }}"
              method="POST"
              class="space-y-5">
            @csrf
            @if(isset($testimonial))
                @method('PUT')
            @endif

            {{-- Nome + Empresa --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                <div>
                    <label class="block text-sm text-gray-300 mb-1">
                        Nome do Cliente *
                    </label>
                    <input type="text" name="author_name"
                        value="{{ old('author_name', $testimonial->author_name ?? '') }}"
                        placeholder="João Silva"
                        class="w-full bg-gray-800 border border-gray-700 rounded-lg px-3 py-2 text-white focus:ring-2 focus:ring-purple-500 outline-none"
                        required>

                    @error('author_name')
                        <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm text-gray-300 mb-1">
                        Cargo / Empresa *
                    </label>
                    <input type="text" name="author_company"
                        value="{{ old('author_company', $testimonial->author_company ?? '') }}"
                        placeholder="Diretor Financeiro – Empresa XYZ"
                        class="w-full bg-gray-800 border border-gray-700 rounded-lg px-3 py-2 text-white focus:ring-2 focus:ring-purple-500 outline-none"
                        required>

                    @error('author_company')
                        <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

            </div>

            {{-- Depoimento --}}
            <div>
                <label class="block text-sm text-gray-300 mb-1">
                    Depoimento *
                </label>

                <textarea name="text"
                    placeholder="Descreva o resultado que o cliente obteve..."
                    class="w-full bg-gray-800 border border-gray-700 rounded-lg px-3 py-2 text-white min-h-[150px] focus:ring-2 focus:ring-purple-500 outline-none"
                    required>{{ old('text', $testimonial->text ?? '') }}</textarea>

                @error('text')
                    <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- BOTÃO --}}
            <button type="submit"
                class="w-full bg-purple-600 hover:bg-purple-700 transition text-white py-2 rounded-lg font-medium">
                {{ isset($testimonial) ? '💾 Salvar Alterações' : '✅ Adicionar Depoimento' }}
            </button>

        </form>

    </div>
</div>

@endsection