<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Language;
use App\Models\Translation;
use Illuminate\Http\Request;

class LanguageController extends Controller
{
    public function index()
    {
        $languages = Language::with('translations')->get();
        return view('admin.languages.index', compact('languages'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:5|unique:languages',
            'flag' => 'nullable|string'
        ]);

        Language::create($request->all());
        return redirect()->back()->with('success', 'Language added successfully');
    }

    public function update(Request $request, Language $language)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:5|unique:languages,code,' . $language->id,
            'is_active' => 'boolean',
            'is_default' => 'boolean'
        ]);

        if ($request->is_default) {
            Language::where('is_default', true)->update(['is_default' => false]);
        }

        $language->update($request->all());
        return redirect()->back()->with('success', 'Language updated successfully');
    }

    public function destroy(Language $language)
    {
        $language->delete();
        return redirect()->back()->with('success', 'Language deleted successfully');
    }

    public function translationsIndex()
    {
        $languages = Language::with('translations')->get();
        return view('admin.translations.index', compact('languages'));
    }

    public function translations(Language $language)
    {
        $translations = $language->translations()->get();
        return view('admin.languages.translations', compact('language', 'translations'));
    }

    public function storeTranslation(Request $request, Language $language)
    {
        $request->validate([
            'key' => 'required|string',
            'value' => 'required|string'
        ]);

        Translation::updateOrCreate(
            ['key' => $request->key, 'language_id' => $language->id],
            ['value' => $request->value]
        );

        return redirect()->back()->with('success', 'Translation saved successfully');
    }

    public function updateTranslation(Request $request, Translation $translation)
    {
        $request->validate(['value' => 'required|string']);
        $translation->update(['value' => $request->value]);
        return redirect()->back()->with('success', 'Translation updated successfully');
    }
}