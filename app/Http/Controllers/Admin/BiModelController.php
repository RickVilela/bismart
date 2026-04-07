<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BiModel;
use Illuminate\Http\Request;

class BiModelController extends Controller
{
    public function index()
    {
        $models = BiModel::latest()->paginate(15);
        return view('admin.models.index', compact('models'));
    }

    public function create()
    {
        return view('admin.models.form');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:120',
            'category'    => 'required|string|max:60',
            'description' => 'nullable|string|max:500',
            'embed_url'   => 'required|url|max:1000',
            'icon'        => 'nullable|string|max:10',
        ], [
            'name.required'      => 'Informe o nome do modelo.',
            'category.required'  => 'Selecione uma categoria.',
            'embed_url.required' => 'Informe a URL de embed.',
            'embed_url.url'      => 'A URL informada não é válida.',
        ]);

        BiModel::create($validated);

        return redirect()
            ->route('admin.models.index')
            ->with('success', 'Modelo "' . $validated['name'] . '" cadastrado com sucesso!');
    }

    public function edit(BiModel $model)
    {
        return view('admin.models.form', compact('model'));
    }

    public function update(Request $request, BiModel $model)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:120',
            'category'    => 'required|string|max:60',
            'description' => 'nullable|string|max:500',
            'embed_url'   => 'required|url|max:1000',
            'icon'        => 'nullable|string|max:10',
        ]);

        $model->update($validated);

        return redirect()
            ->route('admin.models.index')
            ->with('success', 'Modelo atualizado com sucesso!');
    }

    public function destroy(BiModel $model)
    {
        $name = $model->name;
        $model->delete();

        return redirect()
            ->route('admin.models.index')
            ->with('success', 'Modelo "' . $name . '" removido.');
    }
}
