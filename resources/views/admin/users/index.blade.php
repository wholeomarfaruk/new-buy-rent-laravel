@extends('admin.layouts.app')
@section('title', 'Admin - User Roles Management')
@section('admin.content')
    <section>
        <div class="flex justify-between items-center">
            <div>
                <h1 class="text-[#575757] text-4xl font-semibold">Users</h1>
            </div>
        
        </div>

        <div class="p-6 bg-white rounded-[6px] mt-12 mb-10">
            @if(session('success'))
                <div class="alert alert-success mb-4">{{ session('success') }}</div>
            @endif
            <div class="flex justify-between items-center">
                <div class="flex gap-5 items-center">
                        <!-- <h1 class="text-[#575757] text-[20px] font-semibold">Manage Roles</h1> -->
                        
                    </div>
                <div class="flex gap-3">
                    <a href="{{ url('/admin/users/create') }}" style="border: 2px solid;color: #3F51B5 !important;border-radius: 5px;display: flex;font-size: 14px;font-weight: 700;">
                            <button class="w-[120px]" style="width:190px">
                                + Add User
                            </button>
                    </a>
                    <button
                    class="w-[118px] h-[44px] text-sm font-semibold bg-primary hover:bg-primaryHover  text-white rounded-lg"
                    id="bulk-delete">Bulk Delete</button>
                </div>
            </div>
            <div class="overflow-x-auto scroll-bar mt-5">
                <table class="w-full min-w-[1050px]" id="userRolesTable">
                    <thead>
                        <tr>
                            <th class="text-left text-xs font-medium text-black opacity-50">
                            <input id="check_all" type="checkbox" class="w-3 h-3">
                        </th>
                            <th class="p-3 text-left text-xs font-medium text-black opacity-50">ID</th>
                            <th class="p-3 text-left text-xs font-medium text-black opacity-50">NAME</th>
                            <th class="p-3 text-left text-xs font-medium text-black opacity-50">EMAIL</th>
                            <th class="p-3 text-left text-xs font-medium text-black opacity-50">CURRENT ROLE</th>
                            <th class="p-3 text-left text-xs font-medium text-black opacity-50">CHANGE ROLE</th>
                            <th class="p-3 text-left text-xs font-medium text-black opacity-50">STATUS</th>
                            <th class="p-3 text-right text-xs font-medium text-black opacity-50">ACTION</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($users as $user)
                            <tr class="even:bg-gray-50 dark:even:bg-gray-900/50">
                                <td class="pt-10 text-xs font-bold text-secondary">
                                <input type="checkbox" class="w-3 h-4 row-checkbox" id="chk-{{ $user->id }}"
                                    name="selected[]" value="{{ $user->id }}">
                            </td>
                                <td class="p-3">
                                    <span class="text-xs font-bold text-secondary">{{ $user->id }}</span>
                                </td>
                                <td class="p-3">
                                    <span class="text-xs font-bold text-secondary">{{ $user->name }}</span>
                                </td>
                                <td class="p-3">
                                    <span class="text-xs font-bold text-primary">{{ $user->email }}</span>
                                </td>
                                <td class="p-3">
                                    <span class="text-xs font-bold text-primary">{{ isset($user->permissions['name']) ? ucfirst($user->permissions['name']) : 'No role' }}</span>
                                </td>
                                <td class="p-3">
                                    <form method="POST" action="{{ route('admin.user-roles.update', ['user_role' => $user->id]) }}">
                                        @csrf
                                        <input type="hidden" name="user_id" value="{{ $user->id }}">
                                        <select name="permission_id" class="form-control text-sm p-2 border rounded w-auto" onchange="this.form.submit()">
                                            <option value="">Select Role</option>
                                            @foreach($roles as $role)
                                                <option value="{{ $role->id }}">
                                                    {{ ucfirst($role->name) }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </form>
                                </td>
                                <td class="p-3">
                                    <span class="inline-block px-7 py-1 text-xs text-green-500 font-normal bg-green-100 rounded-2xl">Active</span>
                                </td>
                                <td class="p-3">
                                    <div class="flex gap-1 text-white justify-end">
                                        <a href="{{ route('admin.users.edit', ['id' => $user->id]) }}" class="text-white"><i class="bx bxs-pencil text-2xl bg-primary hover:bg-primaryHover p-2 rounded-lg"></i></a>
                                        <button type="button" onclick="deleteItem('{{ $user->id }}')" class="  text-white delete"><i class="bx bx-trash-alt text-2xl bg-primary hover:bg-primaryHover p-2 rounded-lg"></i></button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    <script>


    function deleteItem(id) {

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

                    var url = "{{ route('admin.user.delete', ':id') }}".replace(':id', id);
                    var form = document.createElement('form');
                    form.action = url;
                    form.method = 'GET';

                    document.body.appendChild(form);
                    form.submit();

                }
            });

        };



    $(document).ready(function () {
        const table = $('#userRolesTable').DataTable({
            dom: '<"flex justify-between items-center mb-4"<"dt-search"f>>t<"mt-4 flex justify-end"p>',
            paging: true,
            lengthChange: false, // removes "Show X entries"
            info: false,         // removes "Showing 1 to X of Y entries"
            language: {
                search: "Search:",
            }
        });

        // Apply your specific styles to the search input
        const searchWrapper = $('.dataTables_filter');
        searchWrapper.addClass('dt-search'); // Ensure your wrapper class
        searchWrapper.find('label').addClass('flex items-center gap-2');
        searchWrapper.find('input')
            .attr('id', 'dt-search-0')
            .addClass('border placeholder-gray-500 ml-2 px-3 py-2 rounded-lg border-gray-200 focus:border-blue-500 focus:ring focus:ring-blue-500 focus:ring-opacity-50 dark:bg-gray-800 dark:border-gray-600 dark:focus:border-blue-500 dark:placeholder-gray-400');

        // Check All functionality
        $("#check_all").on("click", function() {
            $(".row-checkbox").prop("checked", $(this).prop("checked"));
        });

        // Bulk Delete
        $('#bulk-delete').on('click', function() {
            var selected = $('input.row-checkbox:checked');
            const ids = selected.map((i, el) => $(el).val()).get();
             

            if(ids.length > 0){
                Swal.fire({
                    title: "Are you sure?",
                    text: "You won't be able to revert this!",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#3085d6",
                    cancelButtonColor: "#d33",
                    confirmButtonText: "Yes, delete it!"
                }).then((result) => {
                    if(result.isConfirmed){
                        fetch("{{ route('admin.roles.bulk.delete') }}", {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                                'Content-Type': 'application/json',
                            },
                            body: JSON.stringify({ids: ids})
                        })
                        .then(res => res.json())
                        .then(data => {
                            if(data.success){
                                Swal.fire("Deleted!", "Your files have been deleted.", "success");
                                setTimeout(() => location.reload(), 1500);
                            } else {
                                Swal.fire("Error", "Something went wrong! " + data.message, "error");
                            }
                        })
                        .catch(err => console.error("Error:", err));
                    }
                });
            } else {
                alert("Please select at least one media to delete.");
            }
        });
    });






</script>


@endsection
