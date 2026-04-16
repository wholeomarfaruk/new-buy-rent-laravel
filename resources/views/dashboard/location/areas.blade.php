@extends('dashboard.layouts.app')
@section('title', 'Admin - Enquiries')
@section('dashboard.content')
    <h1 class="text-4xl font-semibold text-[#575757]">Areas</h1>
    <section class="mt-12 bg-white p-7 mb-9 rounded-[10px]">
        <div class="flex justify-between">
            <div class="flex gap-11 items-center">
                <!-- <h1 class="text-[#575757] text-[20px] font-semibold">Areas</h1> -->
                <div class="flex items-center justify-center">




                </div>
            </div>
            <div class="flex gap-6">
                <button
                    class="w-[118px] h-[44px] text-sm font-semibold bg-primary hover:bg-primaryHover  text-white rounded-lg"
                    id="add-country">Add Area</button>
                <button
                    class="w-[118px] h-[44px] text-sm font-semibold bg-primary hover:bg-primaryHover  text-white rounded-lg"
                    id="bulk-delete">Bulk Delete</button>
                <!-- <button
                    class="w-[107px] h-[44px] text-sm font-semibold bg-primary hover:bg-primaryHover  text-white rounded-lg"
                    onclick="location.reload();">Reload</button> -->
            </div>
        </div>
        <div class="overflow-x-auto scroll-bar mt-14">
            <table class="w-full min-w-[1200px]" id="areas-table">
                <thead>
                    <tr>
                        <th class="text-left text-xs font-medium text-black opacity-50">
                            <input type="checkbox" class="w-3 h-3" onclick="toggleCheckbox(this)">
                        </th>
                        <th class="text-left text-xs font-medium text-black opacity-50">ID</th>
                        <th class="text-left text-xs font-medium text-black opacity-50">COUNTRY</th>
                        <th class="text-left text-xs font-medium text-black opacity-50">CITY</th>
                        <th class="text-left text-xs font-medium text-black opacity-50">AREA</th>
                        <th class="text-left text-xs font-medium text-black opacity-50">STATUS</th>
                        <th class="text-right text-xs font-medium text-black opacity-50">ACTIONS</th>
                    </tr>
                </thead>
                <tbody>
                    <!-- Repeat this block for each row -->
                    {{-- @foreach ($countries as $country)
                        <tr>
                            <td class="pt-10 text-lg font-bold text-secondary">
                                <input type="checkbox" class="w-3 h-4 row-checkbox" id="chk-{{ $country->id }}"
                                    name="selected[]" value="{{ $country->id }}">
                            </td>
                            <td class="pt-10 text-lg font-bold text-secondary">{{ $country->id }}</td>
                            <td class="pt-10 text-lg font-bold text-primary">{{ $country->name }}</td>
                            <td class="pt-10 text-lg font-bold ">{{ $country->status }}</td>



                            <td class="pt-10 text-lg font-bold ">{{ $country->created_at }}</td>
                            <td class="pt-10 flex justify-end gap-2">

                                <a href="{{ route('rolesPerm.country.edit', $country->id) }}" class="text-white">
                                    <i class='bx bx-edit-alt text-2xl bg-primary hover:bg-primaryHover p-2 rounded-lg'></i>
                                </a>
                                <a href="javascript:void(0);" onclick="deleteItem({{ $country->id }})"
                                    class="text-white delete-item'" data-id="{{ $country->id }}">
                                    <i class='bx bx-trash-alt text-2xl bg-primary hover:bg-primaryHover p-2 rounded-lg'></i>
                                </a>
                            </td>
                        </tr>
                    @endforeach --}}
                </tbody>
            </table>
        </div>

        <div class="flex justify-between items-center mt-16">
            {{-- Pagination --}}
            {{-- {{ $countries->links('pagination::tailwind') }} --}}
            {{-- <div>
            <h1 class="text-[#575757] text-base font-normal">Showing <span class="text-base font-bold"> 10 record of 50</span></h1>
        </div>
        <div class="flex gap-3">
            <button class="w-[107px] h-[44px] text-sm font-semibold bg-primary text-white rounded-lg hover:bg-primaryHover">Previous</button>
            <button class="w-[107px] h-[44px] text-sm font-semibold bg-primary text-white rounded-lg hover:bg-primaryHover">Next</button>
        </div> --}}
        </div>



    </section>
    <script></script>
@endsection
@push('scripts')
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
                    $.ajax({
                        url: "{{ route('rolesPerm.area.destroy', ':id') }}".replace(':id', id),
                        method: "DELETE",
                        data: {
                            _token: "{{ csrf_token() }}"
                        },
                        success: function(response) {
                            if (response.success) {
                                Swal.fire({
                                    title: "Deleted!",
                                    text: response.success,
                                    icon: "success"
                                });
                                dataTableFetch.ajax.reload();
                            } else {
                                Swal.fire({
                                    title: "Error!",
                                    text: "Something went wrong",
                                    icon: "error"
                                });;
                            }
                        },
                        error: function(xhr, status, error) {
                            console.log(xhr.responseText);
                            Swal.fire({
                                title: "Error!",
                                text: "Something went wrong",
                                icon: "error"
                            });
                        }
                    });
                }
            });

        };

        function toggleCheckbox(e) {
            if (e.checked) {
                $('input.row-checkbox').prop('checked', true);
            } else {
                $('input.row-checkbox').prop('checked', false);
            }
        }
    </script>
    <script>
        if ($('#add-country')) {
            $('#add-country').click(function() {
                window.location.href = "{{ route('rolesPerm.area.add') }}";
            });
        }
        document.getElementById('bulk-delete').addEventListener('click', () => {
            console.log('clicked');

            var selected = document.querySelectorAll('input.row-checkbox:checked');
            const ids = selected ? [...selected].map(el => el.value) : [];

            if (ids.length > 0) {
                Swal.fire({
                    title: "Are you sure?",
                    text: "You won't be able to revert this!",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#3085d6",
                    cancelButtonColor: "#d33",
                    confirmButtonText: "Yes, delete all!"
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: '{{ route('rolesPerm.areas.bulk.destroy') }}',
                            method: "DELETE",
                            data: {
                                _token: "{{ csrf_token() }}",
                                ids: ids,
                            },
                            success: function(response) {
                                if (response.success) {
                                    Swal.fire({
                                        title: "Deleted!",
                                        text: response.success,
                                        icon: "success"
                                    });
                                    dataTableFetch.ajax.reload();
                                } else {
                                    Swal.fire({
                                        title: "Error!",
                                        text: "Something went wrong",
                                        icon: "error"
                                    });;
                                }
                            },
                            error: function(xhr, status, error) {
                                console.log(xhr.responseText);
                                Swal.fire({
                                    title: "Error!",
                                    text: "Something went wrong",
                                    icon: "error"
                                });
                            }
                        });
                    }
                });



            } else {
                Swal.fire({
                    title: "Warning!",
                    text: "Please select at least one item",
                    icon: "warning",
                    showCloseButton: true
                });
            }


        });
    </script>


    {{-- DataTable --}}

    <script>
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });




        var dataTableFetch = $('#areas-table').DataTable({
             dom: 'ftrip',
            processing: true,
            serverSide: true,
            ajax: {
                url: "{{ route('rolesPerm.areas.fetch') }}",
                type: 'POST',
                data: {}
            },
            columns: [{
                    data: 'check',
                    name: 'check',
                    searchable: false,
                    orderable: false
                },
                {
                    data: 'id',
                    name: 'id'
                },
                {
                    data: 'country',
                    name: 'country'
                },
                {
                    data: 'city',
                    name: 'city'
                },
                {
                    data: 'name',
                    name: 'name'
                },
                {
                    data: 'status',
                    name: 'status'
                },
               
                {
                    data: 'action',
                    name: 'action',
                    searchable: false,
                    orderable: false
                }
            ],
            order: [
                [1, 'asc']
            ],
            "initComplete": function() {
                table.columns().every(function() {
                    var that = this;
                    $('input', this.footer()).on('keyup change', function() {
                        that.search(this.value).draw();
                    });
                });
            },
        });


   </script>
@endpush
