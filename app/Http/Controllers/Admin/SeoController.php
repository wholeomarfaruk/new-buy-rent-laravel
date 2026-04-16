<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SeoPage;
use Illuminate\Http\Request;

class SeoController extends Controller
{
    public function index()
    {
        $seoPages = SeoPage::all();
        return view('admin.seo.index', compact('seoPages'));
    }

    public function edit($id)
    {
        $seoPage = SeoPage::findOrFail($id);
        return view('admin.seo.edit', compact('seoPage'));
    }

    public function create()
    {
        return view('admin.seo.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'page_key' => 'required|string|unique:seo_pages,page_key|max:255',
            'page_name' => 'required|string|max:255',
            'seo_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:500',
        ]);

        SeoPage::create($request->all());

        return redirect()->route('admin.seo.index')->with('success', 'SEO page created successfully.');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'seo_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:500',
        ]);

        $seoPage = SeoPage::findOrFail($id);
        $seoPage->update([
            'seo_title' => $request->seo_title,
            'meta_description' => $request->meta_description,
        ]);

        return redirect()->route('admin.seo.index')->with('success', 'SEO updated successfully.');
    }

    public function destroy($id)
    {
        $seoPage = SeoPage::findOrFail($id);
        $seoPage->delete();
        return redirect()->route('admin.seo.index')->with('success', 'SEO page deleted successfully.');
    }
}