<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PartnerProductController extends Controller
{
    public function index(Request $request)
    {
        $products = $request->user()->products()->latest()->get();

        return view('partner.products.index', compact('products'));
    }

    public function create()
    {
        return view('partner.products.form', ['product' => null]);
    }

    public function store(Request $request)
    {
        $data  = $request->validate($this->rules());
        $stock = (int) $data['stock'];

        $payload = [
            'name'         => $data['name'],
            'description'  => $data['description'] ?? null,
            'price'        => $data['price'],
            'stock'        => $stock,
            'is_available' => $request->boolean('is_available') && $stock > 0,
        ];

        if ($request->hasFile('image')) {
            $payload['image'] = $request->file('image')->store('products', 'public');
        }

        $request->user()->products()->create($payload);

        return redirect()->route('partner.products')
            ->with('status', "Produk {$data['name']} berhasil ditambahkan.");
    }

    public function edit(Request $request, int $id)
    {
        $product = $request->user()->products()->findOrFail($id);

        return view('partner.products.form', compact('product'));
    }

    public function update(Request $request, $id)
    {
        $product = $request->user()->products()->findOrFail($id);

        $data  = $request->validate($this->rules());
        $stock = (int) $data['stock'];

        $payload = [
            'name'         => $data['name'],
            'description'  => $data['description'] ?? null,
            'price'        => $data['price'],
            'stock'        => $stock,
            'is_available' => $request->boolean('is_available') && $stock > 0,
        ];

        if ($request->hasFile('image')) {
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }

            $payload['image'] = $request->file('image')->store('products', 'public');
        } elseif ($request->boolean('remove_image') && $product->image) {
            Storage::disk('public')->delete($product->image);
            $payload['image'] = null;
        }

        $product->update($payload);

        return redirect()->route('partner.products')
            ->with('status', "Produk {$product->name} berhasil diperbarui.");
    }

    public function destroy(Request $request, $id)
    {
        $product = $request->user()->products()->findOrFail($id);

        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }

        $name = $product->name;
        $product->delete();

        return redirect()->route('partner.products')
            ->with('status', "Produk {$name} dihapus.");
    }

    /** Simpan perubahan stok & status dari tabel sekaligus. */
    public function bulkUpdate(Request $request)
    {
        $request->validate([
            'items'          => ['required', 'array'],
            'items.*.stock'  => ['required', 'integer', 'min:0', 'max:1000000'],
        ], [
            'items.*.stock.required' => 'Jumlah stok tidak boleh kosong.',
            'items.*.stock.integer'  => 'Jumlah stok harus berupa angka.',
            'items.*.stock.min'      => 'Jumlah stok tidak boleh negatif.',
        ]);

        $products = $request->user()->products()
            ->whereIn('id', array_keys($request->input('items')))
            ->get()
            ->keyBy('id');

        foreach ($request->input('items') as $id => $row) {
            $product = $products->get($id);

            if (! $product) {
                continue;
            }

            $stock = (int) $row['stock'];

            $product->update([
                'stock'        => $stock,
                'is_available' => ! empty($row['is_available']) && $stock > 0,
            ]);
        }

        return redirect()->route('partner.products')
            ->with('status', 'Perubahan stok berhasil disimpan.');
    }

    private function rules(): array
    {
        return [
            'name'         => ['required', 'string', 'max:100'],
            'description'  => ['nullable', 'string', 'max:1000'],
            'price'        => ['required', 'integer', 'min:0', 'max:4000000000'],
            'stock'        => ['required', 'integer', 'min:0', 'max:1000000'],
            'image'        => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'is_available' => ['nullable', 'boolean'],
        ];
    }
}
