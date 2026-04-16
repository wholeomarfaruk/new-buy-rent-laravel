@extends('admin.layouts.app')

@section('admin.content')
<div class="container mx-auto px-4 py-6">
    <h1 class="text-2xl font-bold mb-6">All Translations</h1>

    <div class="bg-white rounded-lg shadow overflow-hidden">
        @foreach($languages as $language)
        <div class="border-b border-gray-200 p-6">
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-lg font-semibold">{{ $language->name }} ({{ $language->code }})</h2>
                <a href="{{ route('admin.languages.translations', $language) }}" 
                   class="w-[160px] h-[44px] text-sm font-semibold bg-primary hover:bg-primaryHover text-white rounded-lg flex items-center justify-center">Manage Translations</a>
            </div>
            <p class="text-gray-600">{{ $language->translations->count() }} translations</p>
        </div>
        @endforeach
    </div>
</div>
@endsection