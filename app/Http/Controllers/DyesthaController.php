<?php

namespace App\Http\Controllers;

use App\Models\DyesthaItem;
use Illuminate\Http\Request;

class DyesthaController extends Controller
{
    public function index(Request $request)
    {
        $items = DyesthaItem::latest()->get();
        $editItem = $request->has('edit') ? DyesthaItem::find($request->edit) : null;

        return view('dyestha_view', compact('items', 'editItem'));
    }

    public function store(Request $request)
    {
        $request->validate(['judul' => 'required|string|max:255']);
        DyesthaItem::create($request->only('judul', 'keterangan'));

        return redirect('/dyestha');
    }

    public function update(Request $request, $id)
    {
        $request->validate(['judul' => 'required|string|max:255']);
        DyesthaItem::findOrFail($id)->update($request->only('judul', 'keterangan'));

        return redirect('/dyestha');
    }

    public function destroy($id)
    {
        DyesthaItem::findOrFail($id)->delete();

        return redirect('/dyestha');
    }
}