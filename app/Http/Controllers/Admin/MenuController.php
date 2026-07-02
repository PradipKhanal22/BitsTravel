<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use App\Models\MenuItem;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    public function index()
    {
        $menus = Menu::withCount('allItems')->latest()->paginate(15);
        return view('admin.menus.index', compact('menus'));
    }

    public function create()
    {
        return view('admin.menus.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'location' => 'required|in:main,footer,quick_links,social',
            'status' => 'boolean',
        ]);

        Menu::create($request->only('name', 'location', 'status'));

        return redirect()->route('admin.menus.index')
            ->with('success', 'Menu created successfully.');
    }

    public function show(Menu $menu)
    {
        $menu->load('allItems.parent');
        $menuItems = MenuItem::where('menu_id', $menu->id)->with('children')->topLevel()->orderBy('sort_order')->get();
        return view('admin.menus.show', compact('menu', 'menuItems'));
    }

    public function edit(Menu $menu)
    {
        return view('admin.menus.edit', compact('menu'));
    }

    public function update(Request $request, Menu $menu)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'location' => 'required|in:main,footer,quick_links,social',
            'status' => 'boolean',
        ]);

        $menu->update($request->only('name', 'location', 'status'));

        return redirect()->route('admin.menus.index')
            ->with('success', 'Menu updated successfully.');
    }

    public function destroy(Menu $menu)
    {
        $menu->delete();
        return redirect()->route('admin.menus.index')
            ->with('success', 'Menu deleted successfully.');
    }

    public function addItem(Request $request, Menu $menu)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'url' => 'nullable|string|max:255',
            'parent_id' => 'nullable|exists:menu_items,id',
            'target' => 'nullable|in:_self,_blank',
            'icon' => 'nullable|string|max:255',
            'sort_order' => 'nullable|integer',
        ]);

        $data = $request->only('title', 'url', 'parent_id', 'target', 'icon', 'sort_order');
        $data['menu_id'] = $menu->id;

        MenuItem::create($data);

        return redirect()->route('admin.menus.show', $menu)
            ->with('success', 'Menu item added successfully.');
    }

    public function updateItem(Request $request, MenuItem $item)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'url' => 'nullable|string|max:255',
            'target' => 'nullable|in:_self,_blank',
            'icon' => 'nullable|string|max:255',
            'sort_order' => 'nullable|integer',
            'status' => 'boolean',
        ]);

        $item->update($request->only('title', 'url', 'target', 'icon', 'sort_order', 'status'));

        return redirect()->back()
            ->with('success', 'Menu item updated successfully.');
    }

    public function destroyItem(MenuItem $item)
    {
        $item->delete();
        return redirect()->back()
            ->with('success', 'Menu item deleted successfully.');
    }
}
