<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    // MENÚ PÚBLICO: categorías disponibles
    public function categories()
    {
        $categories = Category::withCount([
            'products' => function ($query) {
                $query->where('available', true);
            }
        ])->orderBy('id')->get();

        $categorias = $categories;

        return view('products.categories', compact(
            'categories',
            'categorias'
        ));
    }

    // MENÚ PÚBLICO: productos por categoría
    public function menu(Category $category)
    {
        $products = $category->products()
            ->where('available', true)
            ->orderBy('name')
            ->get();

        $categoria = $category;
        $productos = $products;

        return view('products.menu', compact(
            'category',
            'products',
            'categoria',
            'productos'
        ));
    }

    // ADMINISTRACIÓN: todos los productos se editan
    // desde el panel principal
    public function index()
    {
        return redirect()->to(
            route('admin.categories.index') . '#productos'
        );
    }

    public function create()
    {
        return redirect()->to(
            route('admin.categories.index') . '#nuevo-producto'
        );
    }

    public function edit(Product $product)
    {
        return redirect()->to(
            route('admin.categories.index') . '#producto-' . $product->id
        );
    }

    // ADMINISTRACIÓN: crear producto
    public function store(Request $request)
    {
        $datos = $request->validate([
            'category_id' => [
                'required',
                'integer',
                'exists:categories,id'
            ],
            'name' => ['required', 'string', 'max:255'],
            'price' => [
                'required',
                'numeric',
                'min:0',
                'max:99999999.99',
                'decimal:0,2'
            ],
            'description' => ['nullable', 'string', 'max:2000'],
            'image' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048'
            ],
            'available' => ['required', 'boolean'],
        ]);

        unset($datos['image']);

        if ($request->hasFile('image')) {
            File::ensureDirectoryExists(public_path('img'));

            $archivo = $request->file('image');
            $nombre = Str::uuid() . '.' . $archivo->extension();

            $archivo->move(public_path('img'), $nombre);

            $datos['image'] = $nombre;
        }

        $datos['available'] = $request->boolean('available');

        Product::create($datos);

        return redirect()
            ->to(route('admin.categories.index') . '#productos')
            ->with('success', 'Producto agregado correctamente.');
    }

    // ADMINISTRACIÓN: actualizar producto
    public function update(Request $request, Product $product)
    {
        $datos = $request->validate([
            'category_id' => [
                'required',
                'integer',
                'exists:categories,id'
            ],
            'name' => ['required', 'string', 'max:255'],
            'price' => [
                'required',
                'numeric',
                'min:0',
                'max:99999999.99',
                'decimal:0,2'
            ],
            'description' => ['nullable', 'string', 'max:2000'],
            'image' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048'
            ],
            'available' => ['required', 'boolean'],
        ]);

        // Mantener la imagen anterior si no se carga otra
        unset($datos['image']);

        if ($request->hasFile('image')) {
            File::ensureDirectoryExists(public_path('img'));

            $archivo = $request->file('image');
            $nombre = Str::uuid() . '.' . $archivo->extension();

            $archivo->move(public_path('img'), $nombre);

            $datos['image'] = $nombre;
        }

        $datos['available'] = $request->boolean('available');

        $product->update($datos);

        return redirect()
            ->to(route('admin.categories.index') . '#productos')
            ->with('success', 'Producto actualizado correctamente.');
    }

    // ADMINISTRACIÓN: eliminar producto
    public function destroy(Product $product)
    {
        $product->delete();

        return redirect()
            ->to(route('admin.categories.index') . '#productos')
            ->with('success', 'Producto eliminado correctamente.');
    }
}
