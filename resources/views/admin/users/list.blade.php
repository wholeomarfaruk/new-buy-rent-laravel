@extends('admin.layouts.app')
@section('title', 'Admin - Listing Requests')
@section('admin.content')
    <section>

        <div class="flex justify-between items-center">
            <div>
                <h1 class="text-[#575757] text-4xl font-semibold">Subsrciber Users</h1>
            </div>
            <div class="flex">
               
            </div>
        </div>
        <div class="p-6 bg-white rounded-[6px] mt-12 mb-10">
            <div id="tab-all" class="tab-content-agency">
                <div class="flex justify-between">
                    <div class="flex gap-5 items-center">
                        <!-- <h1 class="text-[#575757] text-[20px] font-semibold">Subscriber Users</h1> -->
                        {{-- <div class="flex items-center justify-center">
                        <input type="text" id="search" placeholder="Search"
                        class="w-full text-black bg-[#f7f7f7] text-sm focus:outline-none h-[43px] sm:h-full p-2">
                        <i class='bx bx-search text-primary bg-[#f7f7f7] p-2'></i>
                   </div> --}}
                    </div>
                    <div class="flex gap-3">
                       <!--  <a href="{{ url('/admin/users/create') }}" style="border: 2px solid;color: #3F51B5 !important;border-radius: 5px;display: flex;font-size: 14px;font-weight: 700;">
                            <button class="w-[120px]">
                                + Add User
                            </button>
                        </a> -->
                        {{-- <div class="flex gap-1" >
                        <button class="active w-[77px] h-[44px] text-base font-semibold border border-primary text-primary focus:outline-none rounded-lg hover:bg-[#EAEAFF]" id="all">All</button>
                        <button class="w-[90px] h-[44px] text-base font-semibold border border-primary text-primary focus:outline-none rounded-lg hover:bg-[#EAEAFF]" id="for_sale">For Sale</button>
                        <button class="w-[90px] h-[44px] text-base font-semibold border border-primary text-primary focus:outline-none rounded-lg hover:bg-[#EAEAFF]" id="for_rent">For Rent</button>
                        <button class="w-[90px] h-[44px] text-base font-semibold border border-primary text-primary focus:outline-none rounded-lg hover:bg-[#EAEAFF]" id="featured">Featured</button>
                    </div> --}}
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
                        <table class="w-full min-w-[1050px]" id="listingTable">
                            <thead>
                                <tr>
                                    <tr>
                                            <th class="text-left text-xs font-medium text-black opacity-50">
                                            <input id="check_all" type="checkbox" class="w-3 h-3">
                                        </th>
                                    <th class="text-left text-xs font-medium text-black opacity-50">ID</th>

                                    <th class="text-left text-xs font-medium text-black opacity-50">EMAIL</th>
                                    <th class="text-left text-xs font-medium text-black opacity-50">ROLE</th>

                                    <th class="text-left text-xs font-medium text-black opacity-50">DATE</th>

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
                                            url: "{{ route('admin.users.fetch') }}",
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
                    url: "{{ route('admin.users.fetch') }}",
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
                        data: 'user_email',
                        name: 'user_email'
                    },
                    {
                        data: 'user_role',
                        name: 'user_role'
                    },

                    {
                        data: 'date',
                        name: 'date'
                    },



                    {
                        data: 'action',
                        name: 'action',
                        searchable: false,
                        orderable: false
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
            }

            var listingTable = $('#listingTable').DataTable(ajaxConfig);

            listingTable.buttons().container().appendTo('#listing_export');
            $('#listing_export button').attr('class',
                'w-[90px] h-[44px] text-sm font-semibold bg-primary hover:bg-primaryHover rounded-lg text-white'
                ); 

            $("#check_all").on("click", function() {
                $(".checkbox").prop("checked", $(this).prop("checked"));
            });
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

                    var url = "{{ route('admin.user.delete', ':id') }}".replace(':id', id);
                    var form = document.createElement('form');
                    form.action = url;
                    form.method = 'GET';

                    document.body.appendChild(form);
                    form.submit();

                }
            });

        };



        // Bulk Delete
        $('#bulk-delete').on('click', function() {
            var selected = $('input.checkbox:checked');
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
                        fetch("{{ route('admin.subscribers.bulk.delete') }}", {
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


    </script>
@endsection
