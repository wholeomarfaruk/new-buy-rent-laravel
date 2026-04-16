@extends('dashboard.layouts.app')
@section('title', 'Admin - Enquiry Detail')
@section('dashboard.content')

    <section x-data="{ modelOpen: false }">
        <div class="flex justify-between items-center">
            <a href="{{ route('rolesPerm.request.plans') }}">
                <i class='bx bx-arrow-back text-[30px]'></i>
            </a>
            <div class="flex gap-3">
                @if ($requestplan->status == 'pending')
                    <form action="{{ route('rolesPerm.request.plan.update.status', ['id' => $requestplan->id]) }}" method="POST"
                        onsubmit="return confirm('Are you sure you want to disapprove this request?')">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="status" value="disapprove">
                        <button
                            class="px-6 py-4 text-sm font-semibold bg-primary hover:bg-primaryHover  text-white text-[20px] rounded-lg">Disapprove</button>
                    </form>
                @endif
                @if ($requestplan->status != 'approved' && $requestplan->status != 'disapproved')
                    <button
                        class="px-6 py-4 text-sm font-semibold bg-primary hover:bg-primaryHover  text-white text-[20px] rounded-lg"
                        @click="modelOpen =!modelOpen">Upgrade plan</button>
                @endif
            </div>
        </div>
        <div x-show="modelOpen"
            class="alpine-modal fixed hidden z-50 inset-0 bg-gray-900 bg-opacity-60 h-full overflow-hidden w-full"
            aria-labelledby="modal-title" role="dialog" aria-modal="true">
            <div class="flex items-end justify-center min-h-screen text-start md:items-center sm:block">
                <div x-cloak @click="modelOpen = false" x-show="modelOpen"
                    x-transition:enter="transition ease-out duration-300 transform" x-transition:enter-start="opacity-0"
                    x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-200 transform"
                    x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
                    class="fixed inset-0 transition-opacity bg-gray-500 bg-opacity-40" aria-hidden="true">
                </div>

                <div x-cloak x-show="modelOpen" x-transition:enter="transition ease-out duration-300 transform"
                    x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                    x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                    x-transition:leave="transition ease-in duration-200 transform"
                    x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                    x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                    class="relative mx-auto shadow-xl rounded-md bg-[#f7f7f7] max-w-[1146px] p-10 sm:h-[95vh] h-[100vh] sm:top-5 overflow-y-auto scroll-bar" style="height: 57vh;">
                    <div class="flex justify-between">
                        <div class="w-full">
                            <p class="text-[#575757] font-bold text-3xl text-left">Approved Agency</p>
                        </div>
                        <button @click="modelOpen = false" class="text-[#575757] focus:outline-none hover:text-gray-700">
                            <i class="bx bx-x text-[24px]"></i>
                        </button>
                    </div>
                    <div class="mt-[53px]">
                        <h1 class="text-[#575757] text-2xl font-semibold">Select Plan</h1>
                    </div>
                    <form action="{{ route('rolesPerm.request.plan.approve', ['id' => $requestplan->id]) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="w-full p-5 bg-white  border h-[99px] mt-8">
                            <label for="plan" class="text-sm font-semibold text-black">Plan</label>
                            <select name="plan" id="plan"
                                class="w-full mt-2 text-black font-normal focus:outline-none focus:border-transparent placeholder-gray-400 bg-[#F2F2F2]"
                                required>
                                <option value="" hidden>Select Plan</option>
                                @foreach ($plans as $plan)
                                    <option value="{{ $plan->id }}"
                                        {{ $plan->id == $requestplan->agency->plan_id ? 'selected' : '' }}>
                                        {{ $plan->name }}</option>
                                @endforeach
                            </select>
                            @error('plan')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="mt-6">
                            <button
                                class="px-5 py-3 hover:bg-primaryHover bg-primary rounded-lg text-white font-semibold text-[16px]">Update Plan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

    </section>

    <section class="mt-5 grid grid-cols-12 gap-5">

        <div class="xl:col-span-6 col-span-12">
            <h1 class="text-[20px] font-semibold text-[#575757]">Request Plan Details</h1>
            {{-- <img src="{{asset('uploads/enquiries/images/' . $requestplan->image)}}" alt="" class="w-[152px] h-[152px] object-cover rounded-2xl"> --}}
            <div class="mt-10">
                <h1 class="text-[#575757] text-[40px] font-bold">{{ $requestplan->name }}</h1>
                <p class="mt-2 text-[#575757] text-[20px] font-normal">Type: {{ $requestplan->type }}</p>
                <p class="mt-2 text-[#575757] text-[20px] font-normal">Need: {{ $requestplan->value }}</p>
                <p class="mt-2 text-[#575757] text-[20px] font-normal">Received:
                    {{ \Carbon\Carbon::parse($requestplan->created_at)->format('d-m-Y') }}</p>
            </div>
            <div class="mt-20">
                <h1 class="text-2xl font-semibold text-[#575757]">Message</h1>

                <p class="mt-8 border border-[#575757] p-2">{{ $requestplan->message }}</p>
            </div>
        </div>
        <div class="xl:col-span-6 col-span-12">
            @if ($requestplan->agency)
                <div class="bg-white  px-12 py-9 rounded-[10px] mt-5">
                    <h1 class="text-[#575757] font-semibold text-2xl mb-4">Agency Information</h1>
                    <div class="grid grid-cols-12 gap-5 ">
                        <div class="xl:col-span-6 col-span-12">
                            <img src="{{ asset('uploads/agencies/logos/' . $requestplan->agency->image) }}" alt=""
                                class="w-full h-[226px]  object-cover rounded-2xl border border-[#575757]"
                                style="min-height: 126px">
                        </div>
                        <div class="xl:col-span-6 col-span-12">

                            <h4 class="text-2xl font-semibold text-[#575757]">{{ $requestplan->agency->agency_name }}</h4>
                            <p class="text-[12px] text-[#575757] font-normal">
                                {{ $requestplan->agency->contact_person_first_name }}
                                {{ $requestplan->agency->contact_person_last_name }}</p>
                            <p class="text-[12px] text-[#575757] font-normal"> {{ $requestplan->agency->email }}</p>
                            <p class="text-[12px] text-[#575757] font-normal">{{ $requestplan->agency->phone_number }}</p>

                        </div>
                    </div>
                </div>
            @endif

        </div>
    </section>
    <section class="mt-10 mb-20">
        <h1 class="text-[20px] font-semibold text-[#575757] mb-3">Current Plan Details</h1>
        <h3 class="text-[16px] font-semibold text-[#575757]">Plan: {{ $requestplan->agency->plan->name }}</h3>
        <div class="grid xl:grid-cols-4 sm:grid-cols-2 grid-cols-1 gap-7 mt-2">
            <div class=" h-auto bg-white rounded-lg p-4 w-full">
                <div id="container-radialbar"></div>
                <div class="flex flex-col relative bottom-16">
                    <div class="flex items-center justify-between">
                        <div class="flex gap-2 items-center">
                            <p  style="background:rgb(255 120 0)" class="block w-4 h-4 bg-[#D9D9D9] rounded-full"></p>
                            <h1 class="text-[#575757] text-[18px]">Total Listings</h1>
                        </div>
                        <span class="font-bold text-[#575757] text-[18px]">{{ $total_allowed_listings }}</span>
                    </div>
                    <div class="flex items-center justify-between mt-4">
                        <div class="flex gap-2 items-center">
                            <p style="background:rgb(0 0 125)" class="block w-4 h-4 bg-[#575757] rounded-full"></p>
                            <h1 class="text-[#575757] text-[18px]">Used Listings</h1>
                        </div>
                        <span class="font-bold text-[#575757] text-[18px]">{{ $total_listings }}</span>
                    </div>
                </div>
            </div>
            <div class=" h-auto bg-white rounded-lg p-4 w-full">
                <div id="container-radialbar-chart2"></div>
                <div class="flex flex-col relative bottom-[-10px]">
                    <div class="flex items-center justify-between">
                        <div class="flex gap-2 items-center">
                            <p  style="background:rgb(255 120 0)" class="block w-4 h-4 bg-[#D9D9D9] rounded-full"></p>
                            <h1 class="text-[#575757] text-[18px]">Total Featured Listings</h1>
                        </div>
                        <span class="font-bold text-[#575757] text-[18px]">{{ $total_allowed_featured_listings }}</span>
                    </div>
                    <div class="flex items-center justify-between mt-4">
                        <div class="flex gap-2 items-center">
                            <p style="background:rgb(0 0 125)" class="block w-4 h-4 bg-[#575757] rounded-full"></p>
                            <h1 class="text-[#575757] text-[18px]">Used Featured Listings</h1>
                        </div>
                        <span class="font-bold text-[#575757] text-[18px]">{{ $total_featured_listings }}</span>
                    </div>
                </div>
            </div>
            <div class=" h-auto bg-white rounded-lg p-4 w-full">
                <div id="container-radialbar-chart3"></div>
                <div class="flex flex-col relative bottom-[-10px]">
                    <div class="flex items-center justify-between">
                        <div class="flex gap-2 items-center">
                            <p  style="background:rgb(255 120 0)" class="block w-4 h-4 bg-[#D9D9D9] rounded-full"></p>
                            <h1 class="text-[#575757] text-[18px]">Total Duration</h1>
                        </div>
                        <span

                            class="font-bold text-[#575757] text-[18px]">{{ number_format($requestplan->agency->plan->duration) }}
                            month(s)</span>
                    </div>
                    <div class="flex items-center justify-between mt-4">
                        <div class="flex gap-2 items-center">
                            <p style="background:rgb(0 0 125)" class="block w-4 h-4 bg-[#575757] rounded-full"></p>
                            <h1 class="text-[#575757] text-[18px]">Used Duration</h1>
                        </div>
                        <span
                            class="font-bold text-[#575757] text-[18px]">{{ $requestplan?->agency?->plan_spent == 'Expired' ? number_format($requestplan?->agency?->plan?->duration) . ' (' . 'Expired' . ')' : $requestplan?->agency?->plan_spent }}</span>
                    </div>
                </div>
            </div>
            <div class=" h-auto bg-white rounded-lg p-4 w-full">
                <div id="container-radialbar-chart4"></div>
                <div class="flex flex-col relative bottom-[-10px]">
                    <div class="flex items-center justify-between">
                        <div class="flex gap-2 items-center">
                            <p  style="background:rgb(255 120 0)" class="block w-4 h-4 bg-[#D9D9D9] rounded-full"></p>
                            <h1 class="text-[#575757] text-[18px]">Total Agents</h1>
                        </div>
                        <span
                            class="font-bold text-[#575757] text-[18px]">{{ number_format($requestplan?->agency?->plan?->allowed_agents) }}</span>
                    </div>
                    <div class="flex items-center justify-between mt-4">
                        <div class="flex gap-2 items-center">
                            <p style="background:rgb(0 0 125)" class="block w-4 h-4 bg-[#575757] rounded-full"></p>
                            <h1 class="text-[#575757] text-[18px]">Used Agents</h1>
                        </div>
                        <span
                            class="font-bold text-[#575757] text-[18px]">{{ $requestplan?->agency?->agents->count() }}</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var chart = Highcharts.chart('container-radialbar', {
                chart: {
                    type: 'solidgauge',
                    height: '100%',
                    backgroundColor: 'transparent',
                    marginTop: 70
                },
                title: {
                    text: 'Total Listings',
                    style: {
                        fontSize: '16px',
                        color: '#575757'
                    },
                    align: 'start',
                    verticalAlign: 'top',
                    y: 20
                },
                pane: {
                    startAngle: 0,
                    endAngle: 360,
                    background: [{ // Track for Total Listings
                        outerRadius: '112%',
                        innerRadius: '88%',
                        backgroundColor: 'rgb(255 120 0)',
                        borderWidth: 0
                    }]
                },
                yAxis: {
                    min: 0,
                    max: {{ $total_allowed_listings }},
                    lineWidth: 0,
                    tickPositions: []
                },
                plotOptions: {
                    solidgauge: {
                        dataLabels: {
                            enabled: true,
                            borderWidth: 0,
                            format: '{y}/{{ $requestplan?->agency?->plan?->allowed_listings }}',
                            style: {
                                fontSize: '20px',
                                color: '#575757'
                            },
                            y: -20
                        },
                        linecap: 'round',
                        stickyTracking: false,
                        rounded: true
                    }
                },
                series: [{
                    name: 'Used Listings',
                    data: [{
                        color: 'rgb(0 0 124)',
                        radius: '112%',
                        innerRadius: '88%',
                        y: {{ $total_listings }}
                    }]
                }],
                tooltip: {
                    enabled: false
                }
            });
        });
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var chart = Highcharts.chart('container-radialbar-chart2', {
                chart: {
                    type: 'solidgauge',
                    height: '100%',
                    backgroundColor: 'transparent',
                    marginTop: 70
                },
                title: {
                    text: 'Featured Listings',
                    style: {
                        fontSize: '16px',
                        color: '#575757'
                    },
                    align: 'start',
                    verticalAlign: 'top',
                    y: 20
                },
                pane: {
                    startAngle: 0,
                    endAngle: 360,
                    background: [{ // Track for Total Listings
                        outerRadius: '112%',
                        innerRadius: '88%',
                        backgroundColor: 'rgb(255 120 0)',
                        borderWidth: 0
                    }]
                },
                yAxis: {
                    min: 0,
                    max: {{ $total_allowed_featured_listings }},
                    lineWidth: 0,
                    tickPositions: []
                },
                plotOptions: {
                    solidgauge: {
                        dataLabels: {
                            enabled: true,
                            borderWidth: 0,
                            format: '{y}/{{ $total_allowed_featured_listings }}',
                            style: {
                                fontSize: '20px',
                                color: '#575757'
                            },
                            y: -20 // Adjust the vertical position
                        },
                        linecap: 'round',
                        stickyTracking: false,
                        rounded: true
                    }
                },
                series: [{
                    name: 'Used Listings',
                    data: [{
                        color: 'rgb(0 0 124)',
                        radius: '112%',
                        innerRadius: '88%',
                        y: {{ $total_featured_listings }}
                    }]
                }],
                tooltip: {
                    enabled: false
                }
            });
        });
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var chart = Highcharts.chart('container-radialbar-chart3', {
                chart: {
                    type: 'solidgauge',
                    height: '100%',
                    backgroundColor: 'transparent',
                    marginTop: 70
                },
                title: {
                    text: 'Time Duration',
                    style: {
                        fontSize: '16px',
                        color: '#575757'
                    },
                    align: 'start',
                    verticalAlign: 'top',
                    y: 20
                },
                pane: {
                    startAngle: 0,
                    endAngle: 360,
                    background: [{ // Track for Total Listings
                        outerRadius: '112%',
                        innerRadius: '88%',
                        backgroundColor: 'rgb(255 120 0)',
                        borderWidth: 0
                    }]
                },
                yAxis: {
                    min: 0,
                    max: {{ number_format($requestplan?->agency?->plan?->duration) }},
                    lineWidth: 0,
                    tickPositions: []
                },
                plotOptions: {
                    solidgauge: {
                        dataLabels: {
                            enabled: true,
                            borderWidth: 0,
                            format: '{y}/{{ number_format($requestplan?->agency?->plan?->duration) }}',
                            style: {
                                fontSize: '20px',
                                color: '#575757'
                            },
                            y: -20 // Adjust the vertical position for centering
                        },
                        linecap: 'round',
                        stickyTracking: false,
                        rounded: true
                    }
                },
                series: [{
                    name: 'Used Listings',
                    data: [{
                        color: 'rgb(0 0 124)',
                        radius: '112%',
                        innerRadius: '88%',
                        y: {{ $time_spent == 'Expired' ? number_format($requestplan?->agency?->plan?->duration) : (int) $time_spent }}
                    }]
                }],
                tooltip: {
                    enabled: false
                }
            });
        });
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var chart = Highcharts.chart('container-radialbar-chart4', {
                chart: {
                    type: 'solidgauge',
                    height: '100%',
                    backgroundColor: 'transparent',
                    marginTop: 70
                },
                title: {
                    text: 'Agents',
                    style: {
                        fontSize: '16px',
                        color: '#575757'
                    },
                    align: 'start',
                    verticalAlign: 'top',
                    y: 20
                },
                pane: {
                    startAngle: 0,
                    endAngle: 360,
                    background: [{ // Track for Total Listings
                        outerRadius: '112%',
                        innerRadius: '88%',
                        backgroundColor: 'rgb(255 120 0)',
                        borderWidth: 0
                    }]
                },
                yAxis: {
                    min: 0,
                    max: {{ number_format($allowed_agents) }},
                    lineWidth: 0,
                    tickPositions: []
                },
                plotOptions: {
                    solidgauge: {
                        dataLabels: {
                            enabled: true,
                            borderWidth: 0,
                            format: '{y}/{{ number_format($allowed_agents) }}',
                            style: {
                                fontSize: '20px',
                                color: '#575757'
                            },
                            y: -20 // Adjust the vertical position for centering
                        },
                        linecap: 'round',
                        stickyTracking: false,
                        rounded: true
                    }
                },
                series: [{
                    name: 'Used Agents',
                    data: [{
                        color: 'rgb(0 0 124)',
                        radius: '112%',
                        innerRadius: '88%',
                        y: {{ (int) $agents_used }}
                    }]
                }],
                tooltip: {
                    enabled: false
                }
            });
        });
    </script>

@endsection
