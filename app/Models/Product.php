<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'name',
        'price',
        'image',
        'description',
        'available',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'available' => 'boolean',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    // Obtener la imagen correspondiente a cada producto
    public function imageUrl(): string
    {
        // Primero, utilizar una imagen personalizada subida por el admin
        if ($this->image) {
            $archivo = basename($this->image);

            if (is_file(public_path('img/' . $archivo))) {
                return asset('img/' . $archivo);
            }
        }

        // Imágenes de los productos de CaféMR
        $imagenes = [
            'cafe-americano' => 'producto_americano.jpg.avif',
            'cafe-espresso' => 'producto_espresso.jpg.avif',
            'cafe-latte' => 'producto_latte.jpg.avif',
            'cafe-helado' => 'producto_helado.jpg.avif',
            'frappuccino' => 'producto_frappuccino.jpg.avif',
            'croissant' => 'producto_croissant.jpg.avif',
            'medialunas' => 'producto_medialunas.jpg.avif',
            'torta-red-velvet' => 'producto_redvelvet.jpg.avif',
            'sanguche-de-pollo' => 'producto_pollo.jpg.avif',
            'tostado-jamon-queso' => 'producto_tostado.jpg.avif',
            'tostado-de-jamon-y-queso' => 'producto_tostado.jpg.avif',
        ];

        $nombreProducto = Str::slug($this->name);

        if (isset($imagenes[$nombreProducto])) {
            $archivo = $imagenes[$nombreProducto];

            if (is_file(public_path('img/' . $archivo))) {
                return asset('img/' . $archivo);
            }
        }

        // Imagen alternativa según la categoría
        $categoria = Str::slug($this->category?->name ?? '');

        if (Str::contains($categoria, ['helado', 'frio'])) {
            $imagen = 'categoria_helado.jpg.avif';
        } elseif (Str::contains($categoria, ['bakery', 'dulce', 'pasteleria'])) {
            $imagen = 'categoria_bakery.jpg.avif';
        } elseif (Str::contains($categoria, ['sanguche', 'sandwich', 'preparado'])) {
            $imagen = 'categoria_sanguches.jpg.avif';
        } else {
            $imagen = 'categoria_caliente.jpg.avif';
        }

        return asset('img/' . $imagen);
    }
}
