@extends('admin.layouts.app')
@section('title', 'Admin - Payment Plans')
@section('admin.content')

<section class="flex justify-between items-center">
   
    <h1 class="text-4xl font-semibold text-[#575757]">Payment Plans</h1>
     <div class="flex items-center space-x-4">
        <a style="margin-right: 10px;" href="{{ route('admin.payment.plan.create') }}" class="px-3 py-3 text-base font-semibold bg-primary hover:bg-primaryHover text-white rounded-lg">
            Add New Plan
        </a>
        <a  href="#" id="bulk-delete" class="px-3 py-3 text-base font-semibold bg-primary hover:bg-primaryHover text-white rounded-lg">
            Bulk Delete
        </a>
        
    </div>
</section>
<section class="mt-12 bg-white p-7 mb-9 rounded-[10px]">
    {{--<div class="flex justify-between  mb-14">
        <div class="flex gap-11 items-center">
            <h1 class="text-[#575757] text-[20px] font-semibold">Agencies</h1>
            <div class="flex items-center justify-center">
                <input type="text" id="search" placeholder="Search"
                class="w-full text-black bg-[#f7f7f7] text-sm focus:outline-none h-[43px] sm:h-full p-2">
                <i class='bx bx-search text-primary bg-[#f7f7f7] p-2'></i>
           </div>
        </div>
        <div class="flex gap-6">
            <button class="w-[118px] h-[44px] text-sm font-semibold bg-primary hover:bg-primaryHover  text-white rounded-lg">Export CSV</button>
            
            <!-- <button class="w-[107px] h-[44px] text-sm font-semibold bg-primary hover:bg-primaryHover  text-white rounded-lg">Reload</button> -->
        </div>
    </div>--}}
    <div class="overflow-x-auto scroll-bar">
        <table class="w-full" id="payment-plans-table">
            <thead>
                <tr>
                    <th class="text-left text-xs font-medium text-black opacity-50">
                        <input type="checkbox" class="w-3 h-3" id="check_all">
                    </th>
                    <th class="text-left text-xs font-medium text-black opacity-50">ID</th>
                    <th class="text-left text-xs font-medium text-black opacity-50">NAME</th>
                    <th class="text-left text-xs font-medium text-black opacity-50">PRICE</th>
                    <th class="text-left text-xs font-medium text-black opacity-50">TYPE</th>
                    <th class="text-left text-xs font-medium text-black opacity-50">DURATION</th>
                    <th class="text-left text-xs font-medium text-black opacity-50">LISTINGS</th>
                    <th class="text-left text-xs font-medium text-black opacity-50">FEATURED LISTINGS</th>
                    <th class="text-left text-xs font-medium text-black opacity-50">AGENTS</th>
                    <th class="text-left text-xs font-medium text-black opacity-50">STATUS</th>
                    <th class="text-right text-xs font-medium text-black opacity-50">ACTIONS</th>
                </tr>
            </thead>
            <tbody>
              
            </tbody>
        </table>
    </div>
</section>
<script>
    $.ajaxSetup({
        headers: {
          'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });
    $('#payment-plans-table').DataTable({
                                 dom: 'ftrip',
                                processing: true,
                                serverSide: true,
                                ajax: {
                                url: "{{ route('admin.payment.plan.fetch') }}",
                                type: 'POST',
                                data: {}
                                },
                                   columns: [
                                        {
                                            data: 'check',
                                            name: 'check',
                                            searchable: false,
                                            orderable: false,
                                            render: function(data, type, row) {
                                                return '<input type="checkbox" class="row-checkbox" value="' + row.id + '">';
                                            }
                                      },
                                    {
                                        data: 'id',
                                        name: 'id'
                                    },
                                     {
                                        data: 'name',
                                        name: 'name'
                                    },
                                    {
                                        data: 'price',
                                        name: 'price'
                                    },
                                    {
                                        data: 'type',
                                        name: 'type'
                                    },
                                    {
                                        data: 'duration',
                                        name: 'duration'
                                    },
                                    {
                                        data: 'allowed_listings',
                                        name: 'allowed_listings'
                                    },
                                    {
                                        data: 'allowed_featured_listings',
                                        name: 'allowed_featured_listings'
                                    },
                                    {
                                        data: 'allowed_agents',
                                        name: 'allowed_agents'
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
        "initComplete": function() {
            table.columns().every(function() {
                var that = this;
                $('input', this.footer()).on('keyup change', function() {
                that.search(this.value).draw();
                });
            });
        },

    });

    $("#check_all").on("click", function() {
        $(".row-checkbox").prop("checked", $(this).prop("checked"));
    });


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
                        fetch("{{ route('admin.payment.plan.bulk.delete') }}", {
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

     // Bulk delete
    $('#bulk-delete').on('click', function(e) {
        e.preventDefault();
        const ids = $('.row-checkbox:checked').map(function(){ return $(this).val(); }).get();

        if (ids.length === 0) {
            alert("Please select at least one plan to delete.");
            return;
        }

        Swal.fire({
            title: "Are you sure?",
            text: "Selected plans will be deleted!",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#3085d6",
            cancelButtonColor: "#d33",
            confirmButtonText: "Yes, delete them!"
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: "{{ route('admin.payment.plan.bulk.delete') }}",
                    type: "POST",
                    data: { ids: ids },
                    success: function(data) {
                        if (data.success) {
                            Swal.fire("Deleted!", "Selected plans have been deleted.", "success");
                          
                          setInterval(() => {
                                        location.reload();

                                    }, 2000);



                        } else {
                            Swal.fire("Error", data.message || "Something went wrong!", "error");
                        }
                    },
                    error: function() {
                        Swal.fire("Error", "Failed to delete plans.", "error");
                    }
                });
            }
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

                    var url = "{{ route('admin.payment.plan.destroy', ':id') }}".replace(':id', id);
                    var form = document.createElement('form');
                    form.action = url;
                    form.method = 'GET';

                    document.body.appendChild(form);
                    form.submit();

                }
            });

        };


</script>

@endsection
