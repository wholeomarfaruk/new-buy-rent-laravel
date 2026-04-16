@extends('dashboard.layouts.app')
@section('title', 'Admin - Agencies Requests')
@section('dashboard.content')
<h1 class="text-4xl font-semibold text-[#575757]">New Agencies Requests</h1>

<section class="mt-12 bg-white p-7 mb-9 rounded-[10px]">
    <div class="flex justify-between">
        <div class="flex gap-11 items-center">
            <!-- <h1 class="text-[#575757] text-[20px] font-semibold">Agencies</h1> -->
            {{-- <div class="flex items-center justify-center">
                <input type="text" id="search" placeholder="Search"
                class="w-full text-black bg-[#f7f7f7] text-sm focus:outline-none h-[43px] sm:h-full p-2">
                <i class='bx bx-search text-primary bg-[#f7f7f7] p-2'></i>
           </div> --}}
        </div>
        <div class="flex gap-6">
            <span id="listing_export"></span>
            <button
            class="w-[118px] h-[44px] text-sm font-semibold bg-primary hover:bg-primaryHover  text-white rounded-lg"
            id="bulk-delete">Bulk Delete</button>
            <!-- <button class="w-[107px] h-[44px] text-sm font-semibold bg-primary hover:bg-primaryHover  text-white rounded-lg">Reload</button> -->
        </div>
    </div>
    <table class="w-full overflow-x-auto scroll-bar mt-14" id="new-agencies-requests-table">
        <thead>
            <tr>
                <th class="text-left text-xs font-medium text-black opacity-50">
                    <input type="checkbox" class="w-3 h-3" id="check_all">
                </th>
                <th class="text-left text-xs font-medium text-black opacity-50">ID</th>
                <th class="text-left text-xs font-medium text-black opacity-50">NAME</th>
                <th class="text-left text-xs font-medium text-black opacity-50">PHONE</th>
                <th class="text-left text-xs font-medium text-black opacity-50">EMAIL</th>
                <th class="text-left text-xs font-medium text-black opacity-50">LOCATION</th>
                <th class="text-left text-xs font-medium text-black opacity-50">DATE</th>
                <th class="text-left text-xs font-medium text-black opacity-50">LISTINGS</th>
                <th class="text-right text-xs font-medium text-black opacity-50">ACTIONS</th>
            </tr>
        </thead>
        <tbody>
            {{--<tr>
                <td class="pt-10 text-xs font-bold text-secondary">
                    <input type="checkbox" class="w-3 h-4">
                </td>
                <td class="pt-10 text-xs font-bold text-secondary">121</td>
                <td class="pt-10 text-xs font-bold text-primary">Ultimate Real state</td>
                <td class="pt-10  text-sm text-black font-bold">
                    +971 123 1122 12
                </td>
                <td class="pt-10 text-xs font-bold text-black">example@mail.com</td>
                <td class="pt-10 text-xs font-bold text-primary">Dubai, UAE</td>
                <td class="pt-10  text-sm text-black font-bold">
                    21-05-2024
                </td>
                <td class="pt-10 text-xs font-bold text-black">15</td>
                <td class="pt-10 text-sm">
                    <i class='bx bx-trash-alt text-2xl bg-primary hover:bg-primaryHover  p-2 rounded-lg'></i>
                    <a href="{{route('rolesPerm.agency.request.detail', ['request' => 1])}}" class="text-xs font-semibold text-white px-7 py-2 flex items-center justify-center rounded-lg bg-primary hover:bg-primaryHover ">View</a>
                </td>
            </tr>--}}
        </tbody>
    </table>
    {{--<div class="flex justify-between items-center mt-16">
        <div>
            <h1 class="text-[#575757] text-base font-normal">Showing <span class="text-base font-bold"> 10 record of 50</span></h1>
        </div>
        <div class="flex gap-3">
            <button class="w-[107px] h-[44px] text-sm font-semibold bg-primary hover:bg-primaryHover  text-white rounded-lg">Previous</button>
            <button class="w-[107px] h-[44px] text-sm font-semibold bg-primary hover:bg-primaryHover  text-white rounded-lg">Next</button>
        </div>
    </div>--}}
</section>
<script>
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
            confirmButtonText: "Yes, delete it!"
            }).then((result) => {
            if (result.isConfirmed) {
                fetch("{{ route('rolesPerm.agencies.requests.destroy') }}", {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                            'Content-Type': 'application/json', // **Added Content-Type**
                        },
                        body: JSON.stringify({
                            ids: ids
                        })
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            Swal.fire({
                            title: "Deleted!",
                            text: "Your file has been deleted.",
                            icon: "success"
                            });
                            setInterval(() => {
                                location.reload();

                            }, 2000);

                        } else {

                            Swal.fire({
                            title: "Error",
                            text: "Something wrong!. "+data.message,
                            icon: "error"
                            })
                        }
                    })
                    .catch(error => {
                        console.error("Error:", error);
                    });

            }
            });

        } else {
            alert(
            "Please select at least one enquiry to delete."); // **Show warning if no checkboxes are selected**
        }
    });
</script>
<script>
    $.ajaxSetup({
        headers: {
          'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });
   var ajaxtable =  $('#new-agencies-requests-table').DataTable({
        layout: {
                topStart: {
                    buttons: ['csv']
                }
            },
            dom: 'Bfrtip', // Enable Buttons
                buttons: [
                    {
                        extend: 'csv',
                        text: 'Export CSV'
                    }
                ],
        processing: true,
        serverSide: true,
        ajax: {
        url: "{{ route('rolesPerm.agencies.requests.fetch') }}",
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
                data: 'counter',
                name: 'counter'
            },
            {
                data: 'agency_name',
                name: 'agency_name'
            },
            {
                data: 'phone_number',
                name: 'phone_number'
            },
            {
                data: 'email',
                name: 'email'
            },
            {
                data: 'location',
                name: 'location'
            },
            {
                data: 'date',
                name: 'date'
            },
            {
                data: 'number_of_listing',
                name: 'number_of_listing'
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
    ajaxtable.buttons().container().appendTo('#listing_export');
    $('#listing_export button').attr('class', 'w-[90px] h-[44px] text-sm font-semibold bg-primary hover:bg-primaryHover rounded-lg text-white'); // Bootstrap style

    $("#check_all").on("click", function() {
        $(".checkbox").prop("checked", $(this).prop("checked"));
    });
    $("#check_all").on("click", function() {
        $(".checkbox").prop("checked", $(this).prop("checked"));
    });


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

            url: "{{ route('rolesPerm.agency.delete', ':id') }}".replace(':id', id),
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
                    ajaxtable.ajax.reload();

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

</script>
@endsection
