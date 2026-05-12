<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Partner;

class PartnerController extends Controller
{
    public function index()
    {
        $partners = Partner::all();

        return view('admin.partners.index', compact('partners'));
    }

    public function create()
    {
        return view('admin.partners.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'logo_url' => 'required|image'
        ]);

        $file = $request->file('logo_url');

        $filename = time().'.'.$file->getClientOriginalExtension();

        $file->move(public_path('uploads'), $filename);

        Partner::create([
            'name' => $request->name,
            'logo_url' => $filename
        ]);

        return redirect('/admin/partners');
    }

    public function edit($id)
    {
        $partner = Partner::findOrFail($id);

        return view('admin.partners.edit', compact('partner'));
    }

    public function update(Request $request, $id)
    {
        $partner = Partner::findOrFail($id);

        $partner->name = $request->name;

        if($request->hasFile('logo_url')){

            $file = $request->file('logo_url');

            $filename = time().'.'.$file->getClientOriginalExtension();

            $file->move(public_path('uploads'), $filename);

            $partner->logo_url = $filename;
        }

        $partner->save();

        return redirect('/admin/partners');
    }

    public function destroy($id)
    {
        $partner = Partner::findOrFail($id);

        $partner->delete();

        return redirect('/admin/partners');
    }
}