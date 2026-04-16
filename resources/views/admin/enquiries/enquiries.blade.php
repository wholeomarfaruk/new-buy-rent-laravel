@extends('admin.layouts.app')
@section('title', 'Admin - Enquiries')
@section('admin.content')
    <h1 class="text-4xl font-semibold text-[#575757]">Enquiries</h1>
    <section class="mt-12 bg-white p-7 mb-9 rounded-[10px]">
        <div class="flex justify-between">
            <div class="flex gap-11 items-center">
                <!-- <h1 class="text-[#575757] text-[20px] font-semibold">Enquiries</h1> -->
                <div class="flex items-center justify-center">




                </div>
            </div>
            <div class="flex gap-6">
                <span id="listing_export"></span>
                <button
                    class="w-[118px] h-[44px] text-sm font-semibold bg-primary hover:bg-primaryHover  text-white rounded-lg"
                    id="bulk-delete">Bulk Delete</button>
                <!-- <button
                    class="w-[107px] h-[44px] text-sm font-semibold bg-primary hover:bg-primaryHover  text-white rounded-lg"
                    onclick="location.reload();">Reload</button> -->
            </div>
        </div>
        <div class="overflow-x-auto scroll-bar mt-14">
            <table class="w-full min-w-[1200px]" id="enquiries-table22">
                <thead>
                    <tr>
                        <th class="text-left text-xs font-medium text-black opacity-50">
                            <input type="checkbox" id="check_all" class="w-3 h-3">
                        </th>
                        <th class="text-left text-xs font-medium text-black opacity-50">ID</th>
                        <th class="text-left text-xs font-medium text-black opacity-50">Name</th>
                        <!-- <th class="text-left text-xs font-medium text-black opacity-50">Agency</th>
                        <th class="text-left text-xs font-medium text-black opacity-50">Agent</th>
                        <th class="text-left text-xs font-medium text-black opacity-50">Property</th> -->
                        <th class="text-left text-xs font-medium text-black opacity-50">PHONE</th> 
                        <th class="text-left text-xs font-medium text-black opacity-50">EMAIL</th>
                        <th class="text-left text-xs font-medium text-black opacity-50">SUBJECT</th>
                        <th class="text-left text-xs font-medium text-black opacity-50">MESSAGE</th>
                        <th class="text-left text-xs font-medium text-black opacity-50">DATE</th>
                        <th class="text-right text-xs font-medium text-black opacity-50">ACTIONS</th>
                    </tr>
                </thead>
                
            </table>
        </div>




    </section>

@endsection
@push('scripts')




<script type="text/javascript">
    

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
                        fetch("{{ route('admin.enquiries.bulk.delete') }}", {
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
                                Swal.fire("Deleted!", "Enquiries have been deleted.", "success");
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



</script>

    <script>
        $.ajaxSetup({
                         headers: {
                           'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                         }
                     });
                        var ajaxtable = $('#enquiries-table22').DataTable({
                             dom: 'ftrip',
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
                                            url: "{{ route('admin.enquiries.fetch') }}",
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
        url: "{{ route('admin.enquiries.fetch') }}",
        type: 'POST',
        data: function (d) {
            d._token = "{{ csrf_token() }}"; // 👈 CSRF token zaroor bhejna Laravel me POST ke liye
        }
    },
    columns: [
        { data: 'check', name: 'check', searchable: false, orderable: false },
        { data: 'id', name: 'id' },
        { data: 'name', name: 'name' },
        { data: 'phone', name: 'phone' },
        { data: 'email', name: 'email' },
        { data: 'subject', name: 'subject' },
        { data: 'except', name: 'except' },
        { data: 'created_at', name: 'created_at' },
        { data: 'action', name: 'action', searchable: false, orderable: false }
    ],
    order: [[1, 'desc']],
    "initComplete": function() {
        var table = this.api(); // 👈 small fix: define table
       
    },
});

    ajaxtable.buttons().container().appendTo('#listing_export');
    $('#listing_export button').attr('class', 'w-[90px] h-[44px] text-sm font-semibold bg-primary hover:bg-primaryHover rounded-lg text-white'); // Bootstrap style
  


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

                    var url = "{{ route('admin.enquiry.delete', ':id') }}".replace(':id', id);
                    var form = document.createElement('form');
                    form.action = url;
                    form.method = 'GET';

                    document.body.appendChild(form);
                    form.submit();

                }
            });

        };



 </script>

@endpush
