@extends('admin.layouts.app')

@section('admin.content')
<div class="container mx-auto px-4 py-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold">Languages Management</h1>
        <button onclick="document.getElementById('addLanguageModal').classList.remove('hidden')" 
                class="w-[130px] h-[44px] text-sm font-semibold bg-primary hover:bg-primaryHover text-white rounded-lg">Add Language</button>
    </div>

    <div class="bg-white rounded-lg shadow overflow-hidden">
        <table class="min-w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Name</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Code</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Default</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Translations</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @foreach($languages as $language)
                <tr>
                    <td class="px-6 py-4 whitespace-nowrap">{{ $language->name }}</td>
                    <td class="px-6 py-4 whitespace-nowrap">{{ $language->code }}</td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="px-2 py-1 text-xs rounded {{ $language->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                            {{ $language->is_active ? 'Active' : 'Inactive' }}
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        @if($language->is_default)
                            <span class="px-2 py-1 text-xs bg-blue-100 text-blue-800 rounded">Default</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">{{ $language->translations->count() }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                        <div class="flex gap-1 text-white justify-end">
                            <a href="{{ route('admin.languages.translations', $language) }}" class="text-white">
                                <i class="bx bx-cog text-2xl bg-blue-500 hover:bg-blue-600 p-2 rounded-lg"></i>
                            </a>
                            <button onclick="editLanguage({{ $language->id }}, '{{ $language->name }}', '{{ $language->code }}', {{ $language->is_active ? 'true' : 'false' }}, {{ $language->is_default ? 'true' : 'false' }})" class="text-white">
                                <i class="bx bxs-pencil text-2xl bg-primary hover:bg-primaryHover p-2 rounded-lg"></i>
                            </button>
                            {{-- <form action="{{ route('admin.languages.destroy', $language) }}" method="POST" class="inline">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-white" onclick="return confirm('Are you sure?')">
                                    <i class="bx bx-trash-alt text-2xl bg-red-500 hover:bg-red-600 p-2 rounded-lg"></i>
                                </button>
                            </form> --}}
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<!-- Add Language Modal -->
<div id="addLanguageModal" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 flex items-center justify-center">
    <div class="bg-white p-6 rounded-lg w-96">
        <h3 class="text-lg font-medium mb-4">Add New Language</h3>
        <form action="{{ route('admin.languages.store') }}" method="POST">
            @csrf
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700">Name</label>
                <input type="text" name="name" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
            </div>
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700">Code</label>
                <input type="text" name="code" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
            </div>
            <div class="flex justify-end mt-6 gap-3">
                <button type="button" onclick="document.getElementById('addLanguageModal').classList.add('hidden')" 
                        class="w-[118px] h-[44px] text-sm font-semibold bg-gray-500 hover:bg-gray-600 text-white rounded-lg">Cancel</button>
                <button type="submit" class="w-[130px] h-[44px] text-sm font-semibold bg-primary hover:bg-primaryHover text-white rounded-lg">Add Language</button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Language Modal -->
<div id="editLanguageModal" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 flex items-center justify-center">
    <div class="bg-white p-6 rounded-lg w-96">
        <h3 class="text-lg font-medium mb-4">Edit Language</h3>
        <form id="editLanguageForm" method="POST">
            @csrf @method('PUT')
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700">Name</label>
                <input type="text" name="name" id="editName" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
            </div>
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700">Code</label>
                <input type="text" name="code" id="editCode" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
            </div>
            <div class="mb-4">
                <label class="flex items-center">
                    <input type="checkbox" name="is_active" id="editActive" class="mr-2">
                    Active
                </label>
            </div>
            <div class="mb-4">
                <label class="flex items-center">
                    <input type="checkbox" name="is_default" id="editDefault" class="mr-2">
                    Default Language
                </label>
            </div>
            <div class="flex justify-end mt-6 gap-3">
                <button type="button" onclick="document.getElementById('editLanguageModal').classList.add('hidden')" 
                        class="w-[118px] h-[44px] text-sm font-semibold bg-gray-500 hover:bg-gray-600 text-white rounded-lg">Cancel</button>
                <button type="submit" class="w-[150px] h-[44px] text-sm font-semibold bg-primary hover:bg-primaryHover text-white rounded-lg">Update Language</button>
            </div>
        </form>
    </div>
</div>

<script>
function editLanguage(id, name, code, isActive, isDefault) {
    document.getElementById('editLanguageForm').action = `/admin/languages/${id}`;
    document.getElementById('editName').value = name;
    document.getElementById('editCode').value = code;
    document.getElementById('editActive').checked = isActive;
    document.getElementById('editDefault').checked = isDefault;
    document.getElementById('editLanguageModal').classList.remove('hidden');
}
</script>
@endsection