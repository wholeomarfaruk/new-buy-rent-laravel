@extends('admin.layouts.app')
@section('title', 'Admin - Listing Requests')
@section('admin.content')
    <section>

        <div class="flex justify-between items-center">
            <div>
                <h1 class="text-[#575757] text-4xl font-semibold">Listing Requests</h1>
            </div>
            <div class="flex">
                <div class="tab active text-center text-sm font-semibold cursor-pointer bg-primary text-white py-4 px-7"
                    id="all">All</div>
                <div class="tab text-center text-sm font-semibold cursor-pointer bg-primary text-white py-4 px-4"
                    id="approved">Approved</div>
                <div class="tab text-center text-sm font-semibold cursor-pointer bg-primary text-white py-4 px-4"
                    id="disapproved">Disapproved</div>
                <div class="tab text-center text-sm font-semibold cursor-pointer bg-primary text-white py-4 px-4"
                    id="pending">Pending</div>
                <div class="tab text-center text-sm font-semibold cursor-pointer bg-primary text-white py-4 px-4"
                    id="disabled">Disabled</div>
                <div class="tab text-center text-sm font-semibold cursor-pointer bg-primary text-white py-4 px-4"
                    id="completed">Completed</div>
            </div>
        </div>
        <div class="p-6 bg-white rounded-[6px] mt-12 mb-10">
            <div id="tab-all" class="tab-content-agency">
                <div class="flex justify-between">
                    <div class="flex gap-5 items-center">
                        <!-- <h1 class="text-[#575757] text-[20px] font-semibold">Requests</h1> -->
                        {{-- <div class="flex items-center justify-center">
                        <input type="text" id="search" placeholder="Search"
                        class="w-full text-black bg-[#f7f7f7] text-sm focus:outline-none h-[43px] sm:h-full p-2">
                        <i class='bx bx-search text-primary bg-[#f7f7f7] p-2'></i>
                   </div> --}}
                    </div>
                    <div class="flex gap-3">
                        <div class="flex gap-1">
                            <button
                                class="active w-[77px] h-[44px] text-base font-semibold border border-primary text-primary focus:outline-none rounded-lg hover:bg-[#EAEAFF]"
                                id="all">All</button>
                            <button
                                class="w-[90px] h-[44px] text-base font-semibold border border-primary text-primary focus:outline-none rounded-lg hover:bg-[#EAEAFF]"
                                id="for_sale">For Sale</button>
                            <button
                                class="w-[90px] h-[44px] text-base font-semibold border border-primary text-primary focus:outline-none rounded-lg hover:bg-[#EAEAFF]"
                                id="for_rent">For Rent</button>
                            <button
                                class="w-[90px] h-[44px] text-base font-semibold border border-primary text-primary focus:outline-none rounded-lg hover:bg-[#EAEAFF]"
                                id="featured">Featured</button>
                        </div>
                        <span id="listing_export"></span>
                        <button
                            class="w-[118px] h-[44px] text-sm font-semibold bg-primary hover:bg-primaryHover  text-white rounded-lg"
                            id="bulk-delete">Bulk Delete</button>
                        <!-- <button
                            class="w-[70px] h-[44px] text-sm font-semibold bg-primary hover:bg-primaryHover rounded-lg text-white">Reload</button> -->
                    </div>
                </div>
                <div class="xl:col-span-8 col-span-12 mt-7">
                    <div class="overflow-x-auto scroll-bar mt-14">
                        <table class="w-full min-w-[1150px]" id="listingTable">
                            <thead>
                                <tr>
                                    <th class="text-left text-xs font-medium text-black opacity-50">
                                        <input type="checkbox" class="w-3 h-3" id="check_all">
                                    </th>
                                    <th class="text-left text-xs font-medium text-black opacity-50">ID</th>
                                    <th class="text-left text-xs font-medium text-black opacity-50">IMAGE</th>
                                    <th class="text-left text-xs font-medium text-black opacity-50">NAME</th>
                                    <th class="text-left text-xs font-medium text-black opacity-50">AGENCY</th>
                                    <th class="text-left text-xs font-medium text-black opacity-50">PROMOTION</th>
                                    <th class="text-left text-xs font-medium text-black opacity-50">DATE</th>
                                    <th class="text-left text-xs font-medium text-black opacity-50">STATUS</th>
                                    <th class="text-left text-xs font-medium text-black opacity-50">CATEGORY</th>
                                    <th class="text-left text-xs font-medium text-black opacity-50">STATUS</th>
                                    <th class="text-right text-xs font-medium text-black opacity-50">ACTIONS</th>
                                </tr>
                            </thead>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script>
        function disapproved_resion(msg) {
            Swal.fire({
                title: "Reason of Rejection",
                text: msg,
                icon: "error"
            });
        }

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

                        url: "{{ route('admin.listing.destroy', ':id') }}".replace(':id', id),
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
                                location.reload();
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
                        fetch("{{ route('admin.listing.bulk.delete') }}", {
                                method: 'POST',
                                headers: {
                                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')
                                        .content,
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
                                        text: "Something wrong!. " + data.message,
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
                    "Please select at least one enquiry to delete."
                ); // **Show warning if no checkboxes are selected**
            }
        });
    </script>
    <script>
        function activateTab(event, tabId) {
            const tabs = document.querySelectorAll('.tab');
            const contents = document.querySelectorAll('.tab-content-agency');
            tabs.forEach(tab => {
                tab.classList.remove('bg-white', 'text-black', 'border-b-2', 'border-black');
                tab.classList.add('bg-primary', 'text-white');
            });
            contents.forEach(content => {
                content.classList.add('hidden');
            });
            event.currentTarget.classList.add('bg-white', 'text-black', 'border-b-2', 'border-black');
            event.currentTarget.classList.remove('bg-primary', 'text-white');
            document.getElementById(tabId).classList.remove('hidden');
        }
        document.addEventListener('DOMContentLoaded', () => {
            document.getElementById('tab-all-btn').click();
        });

        $(document).ready(function() {
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            var ajaxConfig = {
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
                                            url: "{{ route('admin.listings.fetch', ['filter1' => 'all', 'filter2' => 'all']) }}",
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
                    url: "{{ route('admin.listings.fetch', ['filter1' => 'all', 'filter2' => 'all']) }}",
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
                        data: 'image',
                        name: 'image'
                    },
                    {
                        data: 'name',
                        name: 'name'
                    },
                    {
                        data: 'agency',
                        name: 'agency'
                    },
                    {
                        data: 'promotion',
                        name: 'promotion'
                    },
                    {
                        data: 'date',
                        name: 'date'
                    },
                    {
                        data: 'type',
                        name: 'type'
                    },
                    {
                        data: 'category',
                        name: 'category'
                    },
                    {
                        data: 'status',
                        name: 'status'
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
                initComplete: function() {
                    var table = this.api(); // Get DataTable instance
                    table.columns().every(function() {
                        var that = this;
                        $('input', this.footer()).on('keyup change', function() {
                            that.search(this.value).draw();
                        });
                    });
                },
                drawCallback: function() {
                    // Reinitialize Tippy.js after each DataTable redraw
                    
                }
            };

            // Initialize DataTable
            var listingTable = $('#listingTable').DataTable(ajaxConfig);

            listingTable.buttons().container().appendTo('#listing_export');
            $('#listing_export button').attr('class',
                'w-[90px] h-[44px] text-sm font-semibold bg-primary hover:bg-primaryHover rounded-lg text-white'
            ); // Bootstrap style
            $('div.tab').on('click', (e) => {
                const buttonId = e.target.id;
                if (buttonId == 'all' || buttonId == 'approved' || buttonId == 'disapproved' || buttonId ==
                    'pending' || buttonId == 'disabled' || buttonId == 'completed') {
                    $(e.target).addClass('active').siblings().removeClass('active');
                    $('button#all').addClass('active').siblings().removeClass('active');
                    ajaxConfig.ajax =
                        "{{ route('admin.listings.fetch', ['filter1' => ':filter1', 'filter2' => 'all']) }}"
                        .replace(':filter1', buttonId);
                    $('#listingTable').DataTable().ajax.url(ajaxConfig.ajax).load();
                }
            });

            $('button').on('click', (e) => {
                const buttonId = e.target.id;
                if (buttonId == 'all' || buttonId == 'for_sale' || buttonId == 'for_rent' || buttonId ==
                    'featured') {
                    $(e.target).addClass('active').siblings().removeClass('active');
                    let tabId = $('div.tab.active').attr('id');
                    ajaxConfig.ajax =
                        "{{ route('admin.listings.fetch', ['filter1' => ':filter1', 'filter2' => ':filter2']) }}"
                        .replace(':filter1', tabId).replace(':filter2', buttonId);
                    $('#listingTable').DataTable().ajax.url(ajaxConfig.ajax).load();
                }
            });

            $("#check_all").on("click", function() {
                $(".checkbox").prop("checked", $(this).prop("checked"));
            });
        });
    </script>
@endsection
