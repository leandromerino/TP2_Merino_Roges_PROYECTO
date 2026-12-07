<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    // Panel de administración
    public function index()
    {
        $categories = Category::withCount('products')
            ->orderBy('name')
            ->paginate(10, ['*'], 'pagina_categorias')
            ->withQueryString();

        $products = Product::with('category')
            ->orderBy('id', 'desc')
            ->paginate(8, ['*'], 'pagina_productos')
            ->withQueryString();

        $categoriesForProducts = Category::orderBy('name')->get();

        return view('categories.index', compact(
            'categories',
            'products',
            'categoriesForProducts'
        ));
    }

    // Mostrar formulario para crear categoría
    public function create()
    {
        return view('categories.create');
    }

    // Guardar categoría
    public function store(Request $request)
    {
        $datos = $request->validate([
            'name' => [
                'required',
                'string',
                'max:100',
                'unique:categories,name'
            ],
            'description' => [
                'nullable',
                'string',
                'max:1000'
            ],
        ]);

        Category::create($datos);

        return redirect()
            ->route('admin.categories.index')
            ->with('success', 'Categoría creada correctamente.');
    }

    // Mostrar formulario para editar categoría
    public function edit(Category $category)
    {
        return view('categories.edit', compact('category'));
    }

    // Actualizar categoría
    public function update(Request $request, Category $category)
    {
        $datos = $request->validate([
            'name' => [
                'required',
                'string',
                'max:100',
                Rule::unique('categories', 'name')
                    ->ignore($category->id),
            ],
            'description' => [
                'nullable',
                'string',
                'max:1000'
            ],
        ]);

        $category->update($datos);

        return redirect()
            ->route('admin.categories.index')
            ->with('success', 'Categoría actualizada correctamente.');
    }

    // Eliminar categoría
    public function destroy(Category $category)
    {
        if ($category->products()->exists()) {
            return redirect()
                ->route('admin.categories.index')
                ->with(
                    'error',
                    'No podés eliminar una categoría que tiene productos.'
                );
        }

        $category->delete();

        return redirect()
            ->route('admin.categories.index')
            ->with('success', 'Categoría eliminada correctamente.');
    }
}
