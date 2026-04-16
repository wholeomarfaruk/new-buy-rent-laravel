@extends('dashboard.layouts.app')
@section('title', 'Admin - Payment Plans')
@section('dashboard.content')

<section class="flex justify-between items-center">
    <h1 class="text-4xl font-semibold text-[#575757] justify-self-start">Payment Plans</h1>
    <a href="{{ route('rolesPerm.payment.plan.create') }}" class="px-3 py-3 text-base font-semibold bg-primary hover:bg-primaryHover justify-self-end text-white rounded-lg">Add New Plan</a>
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
            <button class="w-[107px] h-[44px] text-sm font-semibold bg-primary hover:bg-primaryHover  text-white rounded-lg">Reload</button>
        </div>
    </div>--}}
    <div class="overflow-x-auto scroll-bar">
        <table class="w-full" id="payment-plans-table">
            <thead>
                <tr>
                    <th class="text-left text-xs font-medium text-black opacity-50">
                        <input type="checkbox" class="w-3 h-3" id="check_all">
                    </th>
                    <th class="text-left text-xs font-medium text-black opacity-50">NAME</th>
                    <th class="text-left text-xs font-medium text-black opacity-50">PRICE</th>
                    <th class="text-left text-xs font-medium text-black opacity-50">TYPE</th>
                    <th class="text-left text-xs font-medium text-black opacity-50">DURATION</th>
                    <th class="text-left text-xs font-medium text-black opacity-50">LISTINGS</th>
                    <th class="text-left text-xs font-medium text-black opacity-50">FEATURED LISTINGS</th>
                    <th class="text-left text-xs font-medium text-black opacity-50">AGENTS</th>
                    <th class="text-left text-xs font-medium text-black opacity-50">Status</th>
                    <th class="text-right text-xs font-medium text-black opacity-50">Actions</th>
                </tr>
            </thead>
            <tbody>
                <!-- Repeat this block for each row -->
                <tr>
                    <td class="pt-10 text-xs font-bold text-secondary">
                        <input type="checkbox" class="w-3 h-4">
                    </td>
                    <td class="pt-10 text-xs font-bold text-secondary">Standard Plan</td>
                    <td class="pt-10 text-xs font-bold text-primary">$ 2000</td>
                    <td class="pt-10  text-sm text-black font-bold">
                        Paid
                    </td>
                    <td class="pt-10 text-xs font-bold text-black">1 month</td>
                    <td class="pt-10 text-xs font-bold text-primary">100</td>
                    <td class="pt-10  text-sm text-black font-bold">
                        16
                    </td>
                    <td class="pt-10 text-xs font-bold text-black">
                        <span class="inline-block px-7 py-1 text-xs text-primary font-normal bg-[#EAEAFF] rounded-2xl">Active</span>
                    </td>
                    <td class="pt-10 justify-end text-sm flex gap-1 text-white">
                        <i class='bx bxs-pencil text-2xl bg-primary hover:bg-primaryHover  p-2 rounded-lg'></i>
                        <i class='bx bx-trash-alt text-2xl bg-primary hover:bg-primaryHover  p-2 rounded-lg'></i>
                    </td>
                </tr>
                <tr>
                    <td class="pt-10 text-xs font-bold text-secondary">
                        <input type="checkbox" class="w-3 h-4">
                    </td>
                    <td class="pt-10 text-xs font-bold text-secondary">Standard Plan</td>
                    <td class="pt-10 text-xs font-bold text-primary">$ 2000</td>
                    <td class="pt-10  text-sm text-black font-bold">
                        Paid
                    </td>
                    <td class="pt-10 text-xs font-bold text-black">1 month</td>
                    <td class="pt-10 text-xs font-bold text-primary">100</td>
                    <td class="pt-10  text-sm text-black font-bold">
                        16
                    </td>
                    <td class="pt-10 text-xs font-bold text-black">
                        <span class="inline-block px-7 py-1 text-xs text-primary font-normal bg-[#EAEAFF] rounded-2xl">Active</span>
                    </td>
                    <td class="pt-10 justify-end text-sm flex gap-1 text-white">
                        <i class='bx bxs-pencil text-2xl bg-primary hover:bg-primaryHover  p-2 rounded-lg'></i>
                        <i class='bx bx-trash-alt text-2xl bg-primary hover:bg-primaryHover  p-2 rounded-lg'></i>
                    </td>
                </tr>
                <tr>
                    <td class="pt-10 text-xs font-bold text-secondary">
                        <input type="checkbox" class="w-3 h-4">
                    </td>
                    <td class="pt-10 text-xs font-bold text-secondary">Standard Plan</td>
                    <td class="pt-10 text-xs font-bold text-primary">$ 2000</td>
                    <td class="pt-10  text-sm text-black font-bold">
                        Paid
                    </td>
                    <td class="pt-10 text-xs font-bold text-black">1 month</td>
                    <td class="pt-10 text-xs font-bold text-primary">100</td>
                    <td class="pt-10  text-sm text-black font-bold">
                        16
                    </td>
                    <td class="pt-10 text-xs font-bold text-black">
                        <span class="inline-block px-7 py-1 text-xs text-primary font-normal bg-[#EAEAFF] rounded-2xl">Active</span>
                    </td>
                    <td class="pt-10 justify-end text-sm flex gap-1 text-white">
                        <i class='bx bxs-pencil text-2xl bg-primary hover:bg-primaryHover  p-2 rounded-lg'></i>
                        <i class='bx bx-trash-alt text-2xl bg-primary hover:bg-primaryHover  p-2 rounded-lg'></i>
                    </td>
                </tr>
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
        processing: true,
        serverSide: true,
        ajax: {
        url: "{{ route('rolesPerm.payment.plan.fetch') }}",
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

    $("#check_all").on("click", function() {
        $(".checkbox").prop("checked", $(this).prop("checked"));
    });
</script>

@endsection
