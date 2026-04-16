@extends('admin.layouts.app')

@section('admin.content')
<div class="w-full px-4 py-6">
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-2xl font-bold">{{ $language->name }} Translations</h1>
            <p class="text-gray-600">Language Code: {{ $language->code }}</p>
        </div>
        <div>
            <a href="{{ route('admin.languages.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded mr-2">Back</a>
            <button onclick="document.getElementById('addTranslationModal').classList.remove('hidden')" 
                    class="w-[140px] h-[44px] text-sm font-semibold bg-primary hover:bg-primaryHover text-white rounded-lg">Add Translation</button>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow overflow-hidden">
        <table id="translationsTable" class="w-full table-auto">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Key</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Value</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @foreach($translations as $translation)
                <tr>
                    <td class="px-6 py-4 whitespace-nowrap font-mono text-sm">{{ $translation->key }}</td>
                    <td class="px-6 py-4 max-w-md">
                        <div class="prose prose-sm max-w-none">
                            {!! Str::limit(html_entity_decode($translation->value), 200) !!}
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                        <div class="flex gap-1 text-white justify-end">
                            <button onclick="editTranslation({{ $translation->id }}, '{{ $translation->key }}', `{{ addslashes($translation->value) }}`)" class="text-white">
                                <i class="bx bxs-pencil text-2xl bg-primary hover:bg-primaryHover p-2 rounded-lg"></i>
                            </button>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<!-- Add Translation Modal -->
<div id="addTranslationModal" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 flex items-center justify-center z-50">
    <div class="bg-white p-6 rounded-lg w-3/4 max-w-4xl max-h-[90vh] overflow-y-auto">
        <h3 class="text-lg font-medium mb-4">Add New Translation</h3>
        <form action="{{ route('admin.languages.translations.store', $language) }}" method="POST">
            @csrf
            <div class="mb-6">
                <label class="block text-sm font-semibold text-gray-800 mb-2">Translation Key</label>
                <input type="text" name="key" required class="w-full px-4 py-3 border-2 border-gray-200 rounded-lg focus:border-primary focus:outline-none font-mono text-sm" placeholder="translation.example">
            </div>
            <div class="mb-6">
                <label class="block text-sm font-semibold text-gray-800 mb-2">Translation Value</label>
                <div class="border-2 border-gray-200 rounded-lg overflow-hidden focus-within:border-primary">
                    <textarea name="value" id="addValue" required class="w-full px-4 py-3 border-0 focus:outline-none focus:ring-0" rows="15" placeholder="Enter translation content..."></textarea>
                </div>
            </div>
            <div class="flex justify-end mt-6 gap-3">
                <button type="button" onclick="closeAddModal()" 
                        class="w-[118px] h-[44px] text-sm font-semibold bg-gray-500 hover:bg-gray-600 text-white rounded-lg">Cancel</button>
                <button type="submit" class="w-[140px] h-[44px] text-sm font-semibold bg-primary hover:bg-primaryHover text-white rounded-lg">Add Translation</button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Translation Modal -->
<div id="editTranslationModal" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 flex items-center justify-center z-50">
    <div class="bg-white p-6 rounded-lg w-3/4 max-w-4xl max-h-[90vh] overflow-y-auto">
        <h3 class="text-lg font-medium mb-4">Edit Translation</h3>
        <form id="editTranslationForm" method="POST">
            @csrf @method('PUT')
            <div class="mb-6">
                <label class="block text-sm font-semibold text-gray-800 mb-2">Translation Key</label>
                <input type="text" id="editKey" readonly class="w-full px-4 py-3 border-2 border-gray-200 rounded-lg bg-gray-50 text-gray-600 font-mono text-sm focus:outline-none">
            </div>
            <div class="mb-6">
                <label class="block text-sm font-semibold text-gray-800 mb-2">Translation Value</label>
                <div class="border-2 border-gray-200 rounded-lg overflow-hidden">
                    <textarea name="value" id="editValue" required class="w-full px-4 py-3 border-0 focus:outline-none focus:ring-0" rows="15" placeholder="Enter translation content..."></textarea>
                </div>
            </div>
            <div class="flex justify-end mt-6 gap-3">
                <button type="button" onclick="closeEditModal()" 
                        class="w-[118px] h-[44px] text-sm font-semibold bg-gray-500 hover:bg-gray-600 text-white rounded-lg">Cancel</button>
                <button type="submit" class="w-[160px] h-[44px] text-sm font-semibold bg-primary hover:bg-primaryHover text-white rounded-lg">Update Translation</button>
            </div>
        </form>
    </div>
</div>

<style>
.ck-editor__editable {
    min-height: 500px !important;
}

#translationsTable {
    width: 100% !important;
}
.dataTables_wrapper {
    width: 100%;
}
.dataTables_filter input {
    width: 500px !important;
    padding: 20px 25px !important;
    font-size: 22px !important;
    border: 3px solid #ddd !important;
    border-radius: 12px !important;
    height: 65px !important;
    box-shadow: 0 4px 8px rgba(0,0,0,0.15) !important;
}
.dataTables_filter {
    text-align: right !important;
    float: right !important;
}
.dataTables_filter label {
    font-size: 16px !important;
    font-weight: 600 !important;
}
.prose {
    max-width: none;
    line-height: 1.5;
}
.prose p {
    margin: 0.5em 0;
}
.prose strong {
    font-weight: 600;
}
.prose em {
    font-style: italic;
}
td .prose {
    word-wrap: break-word;
    white-space: normal;
}
#translationsTable th:nth-child(1),
#translationsTable td:nth-child(1) {
    width: 20% !important;
    max-width: 20% !important;
}
#translationsTable th:nth-child(2),
#translationsTable td:nth-child(2) {
    width: 70% !important;
    max-width: 70% !important;
}
#translationsTable th:nth-child(3),
#translationsTable td:nth-child(3) {
    width: 10% !important;
    max-width: 10% !important;
}
.modal button {
    z-index: 9999 !important;
    position: relative !important;
    display: inline-block !important;
    visibility: visible !important;
}
.modal {
    z-index: 9998 !important;
}
.modal input:focus,
.modal textarea:focus {
    border-color: #3B82F6 !important;
    box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1) !important;
}
.modal label {
    color: #374151 !important;
}
.modal .border-2:focus-within {
    border-color: #3B82F6 !important;
    box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1) !important;
}

</style>
<script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script>
<script>
$(document).ready(function() {
    // Remove any existing duplicate headers first
    $('#translationsTable thead .filters').remove();
    
    $('#translationsTable').DataTable({
        pageLength: 50,
        responsive: true,
        order: [[0, 'asc']],
        scrollX: true,
        autoWidth: false,
        columnDefs: [
            { orderable: false, targets: [2] },
            { width: '20%', targets: 0 },
            { width: '70%', targets: 1 },
            { width: '10%', targets: 2 }
        ],
        dom: '<"top"<"row"<"col-sm-6"l><"col-sm-6 text-right"f>>>rt<"bottom"<"row"<"col-sm-5"i><"col-sm-7"p>>><"clear">'
    });
});

let addEditor, editEditor;

function initCKEditor(selector) {
    return ClassicEditor.create(document.querySelector(selector), {
        toolbar: ['heading', '|', 'bold', 'italic', 'link', 'bulletedList', 'numberedList', '|', 'outdent', 'indent', '|', 'blockQuote', 'insertTable', '|', 'undo', 'redo'],
        height: '500px'
    }).then(editor => {
        editor.editing.view.change(writer => {
            writer.setStyle('height', '500px', editor.editing.view.document.getRoot());
        });
        return editor;
    });
}

function editTranslation(id, key, value) {
    document.getElementById('editTranslationForm').action = `/admin/translations/${id}`;
    document.getElementById('editKey').value = key;
    document.getElementById('editValue').value = value;
    document.getElementById('editTranslationModal').classList.remove('hidden');
    setTimeout(() => {
        initCKEditor('#editValue').then(editor => {
            editEditor = editor;
            editor.setData(value);
        });
    }, 100);
}

function closeEditModal() {
    if (editEditor) {
        editEditor.destroy();
        editEditor = null;
    }
    document.getElementById('editTranslationModal').classList.add('hidden');
}

function closeAddModal() {
    if (addEditor) {
        addEditor.destroy();
        addEditor = null;
    }
    document.getElementById('addTranslationModal').classList.add('hidden');
}

document.querySelector('[onclick*="addTranslationModal"]').addEventListener('click', function() {
    setTimeout(() => {
        initCKEditor('#addValue').then(editor => {
            addEditor = editor;
        });
    }, 100);
});
</script>
@endsection