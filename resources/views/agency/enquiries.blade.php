@extends('admin.layouts.app')
@section('title', 'Agency - Enquiries')
@section('admin.content')
    <h1 class="text-4xl font-semibold text-[#575757]">Enquiries</h1>
    <section class="mt-12 bg-white p-7 mb-9 rounded-[10px]">
        <div class="flex justify-between">
            <div class="flex gap-11 items-center">
                <h1 class="text-[#575757] text-[20px] font-semibold">Enquiries</h1>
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
            <table class="w-full min-w-[1200px]" id="enquiries-table">
                <thead>
                    <tr>
                        <th class="text-left text-xs font-medium text-black opacity-50">
                            <input type="checkbox" class="w-3 h-3">
                        </th>

                        <th class="text-left text-xs font-medium text-black opacity-50">ID</th>
                        <th class="text-left text-xs font-medium text-black opacity-50">Name</th>
                        <th class="text-left text-xs font-medium text-black opacity-50">Agent</th>
                        <th class="text-left text-xs font-medium text-black opacity-50">Property</th>
                        <th class="text-left text-xs font-medium text-black opacity-50">PHONE</th>
                        <th class="text-left text-xs font-medium text-black opacity-50">EMAIL</th>
                        <th class="text-left text-xs font-medium text-black opacity-50">SUBJECT</th>
                        <th class="text-left text-xs font-medium text-black opacity-50">MESSAGE</th>
                        <th class="text-left text-xs font-medium text-black opacity-50">DATE</th>
                        <th class="text-right text-xs font-medium text-black opacity-50">ACTIONS</th>
                    </tr>
                </thead>
                <tbody>
                    
                </tbody>
            </table>
        </div>

        <div class="flex justify-between items-center mt-16">
            {{-- Pagination --}}
            {{ $enquiries->links('pagination::tailwind') }}
            {{-- <div>
            <h1 class="text-[#575757] text-base font-normal">Showing <span class="text-base font-bold"> 10 record of 50</span></h1>
        </div>
        <div class="flex gap-3">
            <button class="w-[107px] h-[44px] text-sm font-semibold bg-primary text-white rounded-lg hover:bg-primaryHover">Previous</button>
            <button class="w-[107px] h-[44px] text-sm font-semibold bg-primary text-white rounded-lg hover:bg-primaryHover">Next</button>
        </div> --}}
        </div>



    </section>

@endsection
@push('scripts')
    <script>
        document.getElementById('bulk-delete').addEventListener('click', () => {
            console.log('clicked');

            var selected = document.querySelectorAll('input.row-checkbox:checked');
            const ids = selected ? [...selected].map(el => el.value) : [];

            if (ids.length > 0) {
                if (confirm('Are you sure you want to delete these enquiries?')) {
                    fetch("{{ route('agency.enquiries.bulk.delete') }}", {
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
                                alert('Enquiries deleted successfully');
                                location.reload();
                            } else {
                                alert(data.message ||
                                'Something went wrong'); // **Show meaningful error message**
                            }
                        })
                        .catch(error => {
                            console.error("Error:", error);
                        });
                }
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

    var ajaxtable = $('#enquiries-table').DataTable({
        layout: {
            topStart: {
                buttons: ['csv']
            }
        },
        dom: 'Bfrtip',
         buttons: [
                                {
                                    extend: 'csv',
                                    text: 'Export CSV',
                                    action: function (e, dt, button, config) {
                                        $.ajax({
                                            url: "{{ route('agency.enquiries.fetch') }}",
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
            url: "{{ route('agency.enquiries.fetch') }}",
            type: 'POST',
            data: {}
        },
        columns: [
            { data: 'check', name: 'check', searchable: false, orderable: false },
            { data: 'id', name: 'id' },
            { data: 'name', name: 'name' },
            { data: 'agent', name: 'agent' },
            { data: 'property', name: 'property' },
            { data: 'phone', name: 'phone' },
            { data: 'email', name: 'email' },
            { data: 'subject', name: 'subject' },
            { data: 'except', name: 'except' },
            { data: 'created_at', name: 'created_at' },
            { data: 'action', name: 'action', searchable: false, orderable: false }
        ],
        order: [[0, 'desc']],
        initComplete: function () {
            table.columns().every(function () {
                var that = this;
                $('input', this.footer()).on('keyup change', function () {
                    that.search(this.value).draw();
                });
            });
        }
    });

    ajaxtable.buttons().container().appendTo('#listing_export');
    $('#listing_export button').attr('class', 'w-[90px] h-[44px] text-sm font-semibold bg-primary hover:bg-primaryHover rounded-lg text-white');
</script>


@endpush
