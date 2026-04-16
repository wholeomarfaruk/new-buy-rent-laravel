@extends('admin.layouts.app')
@section('title', 'Admin - Roles')
@section('admin.content')

<section class="flex justify-between items-center">
    <h1 class="text-4xl font-semibold text-[#575757]">Roles</h1>

    
</section>
<section class="mt-12 bg-white p-7 mb-9 rounded-[10px]">

<div class="flex justify-between items-center">
                <div class="flex gap-5 items-center">
                        <!-- <h1 class="text-[#575757] text-[20px] font-semibold">Manage Roles</h1> -->
                        
                    </div>
                <div class="flex gap-3">
                    <a href="{{ route('admin.roles.create') }}" style="border: 2px solid;color: #3F51B5 !important;border-radius: 5px;display: flex;font-size: 14px;font-weight: 700;">
                            <button class="w-[120px]" style="width:190px">
                                + Add Role
                            </button>
                    </a>
                    <button
                    class="w-[118px] h-[44px] text-sm font-semibold bg-primary hover:bg-primaryHover  text-white rounded-lg"
                    id="bulk-delete">Bulk Delete</button>
                </div>
            </div>

    <div class="overflow-x-auto scroll-bar">
        <table class="w-full" id="roles-table">
            <thead>
                <tr>
                    <th class="text-left text-xs font-medium text-black opacity-50">
                        <input type="checkbox" class="w-3 h-3" id="check_all">
                    </th>
                    <th class="text-left text-xs font-medium text-black opacity-50">ID</th>
                     <th class="text-left text-xs font-medium text-black opacity-50">NAME</th>
                    <th class="text-left text-xs font-medium text-black opacity-50">GUARD</th>
                    <th class="text-right text-xs font-medium text-black opacity-50">ACTIONS</th>
                </tr>
            </thead>
            <tbody>
            </tbody>
        </table>
    </div>
</section>
<script>
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    const table = $('#roles-table').DataTable({
        dom: 'ftrip',
        processing: true,
        serverSide: true,
        ajax: {
            url: "{{ route('admin.roles.fetch') }}",
            type: 'POST',
            data: {}
        },
        columns: [
            {
                data: 'check',
                name: 'check',
                searchable: true,
                orderable: false,
                render: function(data, type, row) {
                    return '<input type="checkbox" class="row-checkbox" value="' + row.id + '">';
                }
            },
            { data: 'id', name: 'id' },
            { data: 'name', name: 'name' },
            { data: 'guard_name', name: 'guard_name' },
            { data: 'action', name: 'action', searchable: false, orderable: false }
        ],
        order: [[1, 'desc']]
    });

    $(document).on("click", "#check_all", function() {
        $(".row-checkbox").prop("checked", $(this).prop("checked"));
    });

    document.getElementById('bulk-delete').addEventListener('click', () => {
        const selected = document.querySelectorAll('input.row-checkbox:checked');
        const ids = selected ? [...selected].map(el => el.value) : [];

        if (ids.length > 0) {
            Swal.fire({
                title: "Are you sure?",
                text: "You won't be able to revert this!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#d33",
                confirmButtonText: "Yes, delete it!"
            }).then((result) => {
                if (result.isConfirmed) {
                    fetch("{{ route('admin.roles.bulk.delete') }}", {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                            'Content-Type': 'application/json',
                        },
                        body: JSON.stringify({ ids })
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            Swal.fire({ title: "Deleted!", text: data.success, icon: "success" });
                            setTimeout(() => { table.ajax.reload(null, false); }, 1000);
                        } else {
                            Swal.fire({ title: "Error", text: data.message || 'Something went wrong', icon: "error" });
                        }
                    })
                    .catch(error => {
                        console.error("Error:", error);
                        Swal.fire({ title: "Error", text: 'Request failed', icon: "error" });
                    });
                }
            });
        } else {
            alert("Please select at least one role to delete.");
        }
    });
</script>

@endsection


