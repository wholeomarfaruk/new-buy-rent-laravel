@extends('admin.layouts.app')
@section('title', 'Admin - Agencies Requests')
@section('admin.content')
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
            <div class="overflow-x-auto scroll-bar mt-14">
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
        </tbody>
    </table>
</div>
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
                fetch("{{ route('admin.agencies.requests.destroy') }}", {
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
                                    text: 'Export CSV',
                                    action: function (e, dt, button, config) {
                                        $.ajax({
                                            url: "{{ route('admin.agencies.requests.fetch') }}",
                                            type: 'POST',
                                            data: {
                                                length: -1, // Tell server to return ALL rows
                                                start: 0
                                            },
                                            success: function (response) {
                                                let data = response.data;
                                                if (!data.length) return;

                                                // Get visible headers from DataTable
                                                let headers = dt.columns({ visible: true }).header().toArray()
                                                    .map(h => $(h).text().trim());

                                                let csv = headers.join(',') + '\n';

                                                // Loop over each row
                                                data.forEach(row => {
                                                    let rowData = dt.columns({ visible: true }).indexes().toArray().map(i => {
                                                        let val = row[dt.column(i).dataSrc()] || '';
                                                        val = $('<div>').html(val).text(); // Remove HTML
                                                        val = val.replace(/"/g, '""');     // Escape quotes
                                                        return `"${val}"`;
                                                    }).join(',');
                                                    csv += rowData + '\n';
                                                });

                                                // Trigger CSV download
                                                let blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
                                                let link = document.createElement("a");
                                                if (link.download !== undefined) {
                                                    let url = URL.createObjectURL(blob);
                                                    link.setAttribute("href", url);
                                                    link.setAttribute("download", "export.csv");
                                                    document.body.appendChild(link);
                                                    link.click();
                                                    document.body.removeChild(link);
                                                }
                                            }
                                        });
                                    }
                                }

        ],
        processing: true,
        serverSide: true,
        ajax: {
        url: "{{ route('admin.agencies.requests.fetch') }}",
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
                searchable: true,
                orderable: true
            }
        ],
        order: [
            [1, 'desc']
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

            url: "{{ route('admin.agency.delete', ':id') }}".replace(':id', id),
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
