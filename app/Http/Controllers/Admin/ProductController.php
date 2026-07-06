<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Product\StoreProductRequest;
use App\Http\Requests\Product\UpdateProductRequest;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $productos = Product::with('categoria')
            ->when(request('search'), function ($query) {
                $search = request('search');
                $query->where('nombre', 'like', "%{$search}%")
                    ->orWhere('slug', 'like', "%{$search}%")
                    ->orWhere('descripcion', 'like', "%{$search}%")
                    ->orWhereHas('categoria', function ($q) use ($search) {
                        $q->where('nombre', 'like', "%{$search}%");
                    });
            })
            ->orderBy('nombre')
            ->paginate(10)
            ->withQueryString();

        return view('admin.products.index', compact('productos'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $product = new Product(['activo' => true]);
        $category = Category::orderBy('nombre')->get();
        return view('admin.products.create', compact('product', 'category'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreProductRequest $request)
    {
        $data = $request->validated();

        // Buscar la categoría por ID (la categoría debe estar registrada)
        $category = Category::findOrFail($data['categoria_id']);

        // Si hay imagen, guardar en carpeta por categoría
        if ($request->hasFile('imagen')) {
            // Convertimos el nombre de la categoría a slug (sin espacios/acentos)
            $nombreCategoria = Str::slug($category->nombre);
            // Guardar en: storage/app/public/Products/{nombreCategoria}
            $path = $request->file('imagen')->store("Products/{$nombreCategoria}", 'public');
            $data['imagen'] = $path; // Guardamos la ruta relativa en la BD
        }

        Product::create($data);
        return redirect()->route('products.index')->with('success', 'Producto creado correctamente');
    }

    /**
     * Display the specified resource.
     */
    public function show(Product $product)
    {
        return view('admin.products.show', compact('product'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $product)
    {
        $category = Category::orderBy('nombre')->get();
        $destacadosCount = Product::where('destacado', true)->count();
        return view('admin.products.edit', compact('product', 'category', 'destacadosCount'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateProductRequest $request, Product $product)
    {
        $data = $request->validated();

        // Buscar la categoría del producto (podría cambiar en edición)
        $category = Category::findOrFail($data['categoria_id']);

        // Verificar el límite de destacados
        if ($request->filled('destacado') && !$product->destacado) {
            $destacadosCount = Product::where('destacado', true)->count();
            if ($destacadosCount >= 10) {
                return back()->withErrors(['destacado' => 'No puedes destacar más de 10 productos.']);
            }
        }

        if ($request->hasFile('imagen')) {
            // Eliminar imagen anterior si existe
            if ($product->imagen) {
                Storage::disk('public')->delete($product->imagen);
            }
            $nombreCategoria = Str::slug($category->nombre);
            $path = $request->file('imagen')->store("Products/{$nombreCategoria}", 'public');
            $data['imagen'] = $path;
        }

        $product->update($data);
        return redirect()->route('products.index')->with('success', 'Producto actualizado correctamente');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, Product $product)
    {
        // Verificar si el producto está asociado a algún detalle de orden
        if ($product->detallesOrden()->exists()) {
            $from = $request->input('from', 'index'); // Valor por defecto

            $redirectRoute = $from === 'show'
                ? route('products.show', $product->id)
                : route('products.index');

            return redirect($redirectRoute)
                ->with('error', 'No se puede eliminar el producto porque ya ha sido vendido o está asociado a una orden.');
        }

        // Eliminar imagen asociada si existe
        if ($product->imagen) {
            Storage::disk('public')->delete($product->imagen);
        }

        $product->delete();
        return redirect()->route('products.index')->with('success', 'Producto eliminado correctamente');
    }
}
