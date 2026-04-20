<?php

namespace App\Http\Controllers;

use App\Models\Item;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use App\Http\Requests\ItemStoreRequest;
use App\Http\Requests\ItemUpdateRequest;

class ItemsController extends Controller
{
    public function index(): View
    {
        $items = Item::with('categoryRel')->paginate(5);
        return view('items.index', compact('items'))
                    ->with('i', (request()->input('page', 1) - 1) * 5);
    }

    public function create(): View
    {
        return view('items.create');
    }

    public function store(ItemStoreRequest $request): RedirectResponse
    {
        Item::create($request->validated());
        return redirect()->route('items.index')
                         ->with('success', 'Vehicle added successfully.');
    }

    public function show(Item $item): View
    {
        return view('items.show', compact('item'));
    }

    public function edit(Item $item): View
    {
        return view('items.edit', compact('item'));
    }

    public function update(ItemUpdateRequest $request, Item $item): RedirectResponse
    {
        $item->update($request->validated());
        return redirect()->route('items.index')
                         ->with('success', 'Vehicle updated successfully.');
    }

    public function destroy(Item $item): RedirectResponse
    {
        $item->delete();
        return redirect()->route('items.index')
                         ->with('success', 'Vehicle deleted successfully.');
    }

    public function lowStock(int $threshold): View
    {
        $items = Item::query()
            ->where('quantity', '<', $threshold)
            ->orderBy('quantity')
            ->orderBy('product')
            ->paginate(5);
        return view('items.index', compact('items'))
            ->with('success', "Showing vehicles with quantity less than {$threshold}");
    }
}