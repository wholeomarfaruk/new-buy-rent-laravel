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
            <table class="w-full min-w-[1200px]" id="enquiries-table">
                <thead>
                    <tr>
                        <th class="text-left text-xs font-medium text-black opacity-50">
                            <input type="checkbox" class="w-3 h-3">
                        </th>

                        <th class="text-left text-xs font-medium text-black opacity-50">Name</th>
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
                    <!-- Repeat this block for each row -->
                    {{-- @foreach ($enquiries as $enquiry)
                        <tr>
                            <td class="pt-10 text-xs font-bold text-secondary">
                                <input type="checkbox" class="w-3 h-4 row-checkbox" id="chk-{{ $enquiry->id }}"
                                    name="selected[]" value="{{ $enquiry->id }}">
                            </td>
                            <td class="pt-10 text-xs font-bold text-secondary">{{ $enquiry->name }}</td>
                            <td class="pt-10  text-sm text-black font-bold">
                                @if ($enquiry->agency)
                                    <a href="{{ route('admin.agency.show', $enquiry->agency->id) }}"
                                        class="text-primary hover:underline">
                                        {{ $enquiry->agency->agency_name }}
                                    </a>
                                @else
                                    -
                                @endif
                            </td>
                            <td class="pt-10  text-sm text-black font-bold">
                                @if ($enquiry->agent)
                                    <a href="{{ route('admin.agency.agent.show', ['agency' => $enquiry->agent->agency_id, 'agent' => $enquiry->agent->id]) }}"
                                        class="text-primary hover:underline">
                                        {{ $enquiry->agent->name }}
                                    </a>
                                @else
                                    -
                                @endif
                            </td>
                            <td class="pt-10  text-sm text-black font-bold">
                                @if ($enquiry->property)
                                    <a href="{{ route('admin.listing.show', $enquiry->property->id) }}"
                                        class="text-primary hover:underline">
                                        {{ $enquiry->property->title }}
                                    </a>
                                @else
                                    -
                                @endif
                            </td>
                            <td class="pt-10  text-sm text-black font-bold">
                                {{ $enquiry->phone }}
                            </td>
                            <td class="pt-10 text-xs font-bold text-black">{{ $enquiry->email }}</td>
                            <td class="pt-10 text-xs font-bold text-primary">{{ $enquiry->subject }}</td>
                            <td class="pt-10  text-sm text-black font-bold w-[30%]">
                                {{ $enquiry->except }}
                            </td>
                            <td class="pt-10 text-xs font-bold text-primary">{{ $enquiry->created_at }}</td>
                            <td class="pt-10 flex justify-end gap-2">

                                <a href="{{ route('admin.enquiry.show', $enquiry->id) }}" class="text-white">
                                    <i class='bx bx-show-alt text-2xl bg-primary hover:bg-primaryHover p-2 rounded-lg'></i>
                                </a>
                                <a href="{{ route('admin.enquiry.delete', $enquiry->id) }}" class="text-white">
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
                    fetch("{{ route('agent.enquiries.bulk.delete') }}", {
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
            dom: 'Bfrtip', // Enable Buttons
                 buttons: [
                                {
                                    extend: 'csv',
                                    text: 'Export CSV',
                                    action: function (e, dt, button, config) {
                                        $.ajax({
                                            url: "{{ route('agent.enquiries.fetch') }}",
                                            type: 'POST',
                                            data: {
                                                export_all: true // flag for server to send ALL rows
                                            },
                                            success: function (response) {
                                                // Expecting `response.data` to be an array of objects
                                                let data = response.data;

                                                // Convert to CSV
                                                let csv = '';
                                                let headers = Object.keys(data[0]);
                                                csv += headers.join(',') + '\n';

                                                data.forEach(row => {
                                                    csv += headers.map(h => `"${(row[h] || '').toString().replace(/"/g, '""')}"`).join(',') + '\n';
                                                });

                                                // Trigger download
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
            url: "{{ route('agent.enquiries.fetch') }}",
            type: 'POST',
            data: {}
        },
        columns: [
            {
                data: 'check',
                name: 'check',
                searchable: false,
                orderable: false
            },

            {
                data: 'name',
                name: 'name'
            },

            {
                data: 'property',
                name: 'property'
            },
            {
                data: 'phone',
                name: 'phone'
            },
            {
                data: 'email',
                name: 'email'
            },
            {
                data: 'subject',
                name: 'subject'
            },
            {
                data: 'except',
                name: 'except'
            },
            {
                data: 'created_at',
                name: 'created_at'
            },
            {
                data: 'action',
                name: 'action',
                searchable: true,
                orderable: true
            }
        ],
        order: [
            [0, 'desc']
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
 </script>

@endpush
