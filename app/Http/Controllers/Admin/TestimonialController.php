<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Testimonial;
use Illuminate\Http\Request;

class TestimonialController extends Controller
{
    public function index()
    {
        $testimonials = Testimonial::latest()->get();
        return view('admin.testimonials.index', compact('testimonials'));
    }

    public function create()
    {
        return view('admin.testimonials.form');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'author_name'    => 'required|string|max:120',
            'author_company' => 'required|string|max:120',
            'text'           => 'required|string|min:20|max:1000',
        ], [
            'author_name.required'    => 'Informe o nome do cliente.',
            'author_company.required' => 'Informe o cargo e empresa.',
            'text.required'           => 'Escreva o depoimento.',
            'text.min'                => 'O depoimento deve ter pelo menos 20 caracteres.',
        ]);

        Testimonial::create($validated);

        return redirect()
            ->route('admin.testimonials.index')
            ->with('success', 'Depoimento de "' . $validated['author_name'] . '" adicionado!');
    }

    public function edit(Testimonial $testimonial)
    {
        return view('admin.testimonials.form', compact('testimonial'));
    }

    public function update(Request $request, Testimonial $testimonial)
    {
        $validated = $request->validate([
            'author_name'    => 'required|string|max:120',
            'author_company' => 'required|string|max:120',
            'text'           => 'required|string|min:20|max:1000',
        ]);

        $testimonial->update($validated);

        return redirect()
            ->route('admin.testimonials.index')
            ->with('success', 'Depoimento atualizado com sucesso!');
    }

    public function destroy(Testimonial $testimonial)
    {
        $name = $testimonial->author_name;
        $testimonial->delete();

        return redirect()
            ->route('admin.testimonials.index')
            ->with('success', 'Depoimento de "' . $name . '" removido.');
    }
}
