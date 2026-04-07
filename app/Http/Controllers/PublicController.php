<?php

namespace App\Http\Controllers;

use App\Models\BiModel;
use App\Models\Testimonial;
use App\Models\Contact;
use Illuminate\Http\Request;

class PublicController extends Controller
{
    public function home()
    {
        $featuredModels = BiModel::latest()->take(3)->get();
        $testimonials   = Testimonial::latest()->take(3)->get();
        return view('public.home', compact('featuredModels', 'testimonials'));
    }

    public function sobre()
    {
        $testimonials = Testimonial::latest()->get();
        return view('public.sobre', compact('testimonials'));
    }

    public function modelos()
    {
        $models     = BiModel::latest()->get();
        $categories = BiModel::distinct()->pluck('category')->sort()->values();
        return view('public.modelos', compact('models', 'categories'));
    }

    public function contato()
    {
        return view('public.contato');
    }

    public function contatoStore(Request $request)
    {
        $validated = $request->validate([
            'name'    => 'required|string|max:120',
            'email'   => 'required|email|max:180',
            'phone'   => 'nullable|string|max:30',
            'company' => 'nullable|string|max:120',
            'erp'     => 'nullable|string|max:80',
            'subject' => 'required|string|max:80',
            'message' => 'required|string|min:10|max:2000',
        ], [
            'name.required'    => 'Informe seu nome completo.',
            'email.required'   => 'Informe um e-mail válido.',
            'email.email'      => 'O e-mail informado não é válido.',
            'subject.required' => 'Selecione o assunto.',
            'message.required' => 'Escreva uma mensagem.',
            'message.min'      => 'A mensagem deve ter pelo menos 10 caracteres.',
        ]);

        Contact::create($validated);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json(['success' => true]);
        }

        return redirect()
            ->route('contato')
            ->with('success', 'Mensagem enviada! Retornaremos em até 1 dia útil.');
    }
}
