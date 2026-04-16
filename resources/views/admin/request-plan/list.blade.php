@extends('admin.layouts.app')
@section('title', 'Admin - Agencies')
@section('admin.content')
<h1 class="text-4xl font-semibold text-[#575757]">Plan Revise Request</h1>
<section class="mt-12 bg-white p-7 mb-9 rounded-[10px]">
    <div class="flex justify-between">
        <div class="flex gap-11 items-center">
            <!-- <h1 class="text-[#575757] text-[20px] font-semibold"></h1> -->
            <!-- <div class="flex items-center justify-center">
                <input type="text" id="search" placeholder="Search"
                class="w-full text-black bg-[#f7f7f7] text-sm focus:outline-none h-[43px] sm:h-full p-2">
                <i class='bx bx-search text-primary bg-[#f7f7f7] p-2'></i>
           </div> -->
        </div>
        <div class="flex gap-6" style="padding-left:5px;">
            <button class="active w-[77px] h-[44px] text-base font-semibold border border-primary text-primary focus:outline-none rounded-lg hover:bg-[#EAEAFF]" id="all">All</button>
            <button class="w-[90px] h-[44px] text-base font-semibold border border-primary text-primary focus:outline-none rounded-lg hover:bg-[#EAEAFF]" id="approved">Approved</button>
            <button class="w-[120px] h-[44px] text-base font-semibold border border-primary text-primary focus:outline-none rounded-lg hover:bg-[#EAEAFF]" id="disapproved">Disapproved</button>
            <button class="w-[90px] h-[44px] text-base font-semibold border border-primary text-primary focus:outline-none rounded-lg hover:bg-[#EAEAFF]" id="pending">Pending</button>
            <!-- <span id="listing_export"></span> -->
            <button
            class="w-[118px] h-[44px] text-sm font-semibold bg-primary hover:bg-primaryHover  text-white rounded-lg"
            id="bulk-delete">Bulk Delete</button>
            <!-- <button class="w-[107px] h-[44px] text-sm font-semibold bg-primary hover:bg-primaryHover rounded-lg text-white" onclick="window.location.reload();">Reload</button> -->
        </div>
    </div>
    <div class="overflow-x-auto scroll-bar mt-14">
        <table class="w-full min-w-[950px]" id="agencies-table">
            <thead>
                <tr>
                    <th class="text-left text-xs font-medium text-black opacity-50">
                        <input type="checkbox" class="w-3 h-3" id="check_all">
                    </th>
                    <th class="text-left text-xs font-medium text-black opacity-50">ID</th>
                    <th class="text-left text-xs font-medium text-black opacity-50">AGENCY NAME</th>
                    <th class="text-left text-xs font-medium text-black opacity-50">TYPE</th>
                    <th class="text-left text-xs font-medium text-black opacity-50">VALUE</th>
                    <th class="text-left text-xs font-medium text-black opacity-50">MESSAGE</th>
                    <th class="text-left text-xs font-medium text-black opacity-50">STATUS</th>
                    <th class="text-left text-xs font-medium text-black opacity-50">DATE</th>
                    <th class="text-right text-xs font-medium text-black opacity-50">ACTIONS</th>
                </tr>
            </thead>
            <tbody>
               
            </tbody>
        </table>
    </div>
    {{--<div class="flex justify-between items-center mt-16">
        <div>
            <h1 class="text-[#575757] text-base font-normal">Showing <span class="text-base font-bold"> 10 record of 50</span></h1>
        </div>
        <div class="flex gap-6">
            <button class="w-[107px] h-[44px] text-sm font-semibold bg-primary text-white rounded-lg hover:bg-primaryHover">Previous</button>
            <button class="w-[107px] h-[44px] text-sm font-semibold bg-primary text-white rounded-lg hover:bg-primaryHover">Next</button>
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
                fetch("{{ route('admin.request.plan.bulk.delete') }}", {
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
            "Please select at least one to delete."); // **Show warning if no checkboxes are selected**
        }
    });
</script>
<script>
    $.ajaxSetup({
        headers: {
          'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    var ajaxConfig = {
        dom: 'ftrip',
        layout: {
            topStart: {
                buttons: ['csv']
            }
        },
        // dom: '<"top" B><"clear">rt<"bottom"ip>', // Removes default search bar
        buttons: [
            {
                extend: 'csv',
                text: 'Export CSV'
            }
        ],
        processing: true,
        serverSide: true,
        ajax: {
            url: "{{ route('admin.request.plans.fetch',['filter' => 'all']) }}",
            type: 'POST',
            data: function(d) {
                d.searchValue = $('#search').val(); // Add custom search input value
            }
        },
        columns: [
            { data: 'check', name: 'check', searchable: false, orderable: false },
            { data: 'counter', name: 'counter' },
            { data: 'agency', name: 'agency' },
            { data: 'type', name: 'type' },
            { data: 'value', name: 'value' },
            { data: 'message', name: 'message' },
            { data: 'status', name: 'status' },
            { data: 'date', name: 'date' },
            { data: 'action', name: 'action', searchable: false, orderable: false }
        ],
        order: [[1, 'desc']],
        initComplete: function() {
            var table = this.api();
            var searchDelay = null;

            $('#search').on('keyup change', function() {
                clearTimeout(searchDelay);
                var searchValue = this.value;

                searchDelay = setTimeout(function() {
                    table.search(searchValue).draw();
                }, 500); // Debounce time
            });
        }
    };

    var table = $('#agencies-table').DataTable(ajaxConfig);
// var table = $('#enquiries-table').DataTable({
//              dom: 'ftrip',})
    $('#agencies-table').on('draw.dt', function() {
        $('.dataTables_paginate > .pagination').addClass('inline-flex items-center -mx-1').removeClass('pagination');
    });
    $('#agencies-table').on( 'draw.dt', function () {
        $('.dataTables_paginate > .pagination').addClass('inline-flex items-center -mx-1').removeClass('pagination');
    } );

    table.buttons().container().appendTo('#listing_export');
    $('#listing_export button').attr('class', 'w-[90px] h-[44px] text-sm font-semibold bg-primary hover:bg-primaryHover rounded-lg text-white'); // Bootstrap style

    $('button').on('click', (e) => {
            const buttonId = e.target.id;
            if(buttonId == 'all' || buttonId == 'approved' || buttonId == 'disapproved' || buttonId == 'pending' ) {
                $(e.target).addClass('active').siblings().removeClass('active');

                ajaxConfig.ajax = "{{ route('admin.request.plans.fetch', ['filter' => ':filter']) }}".replace(':filter', buttonId);
                table.ajax.url(ajaxConfig.ajax).load();
            }
        });

        $("#check_all").on("click", function() {
        $(".checkbox").prop("checked", $(this).prop("checked"));
    });
</script>
@endsection
