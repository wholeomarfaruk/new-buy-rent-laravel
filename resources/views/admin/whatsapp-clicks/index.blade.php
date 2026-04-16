@extends('admin.layouts.app')
@section('title', 'Admin - WhatsApp Clicks')
@section('admin.content')
<section>
    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-[#575757] text-4xl font-semibold">WhatsApp Clicks Tracking</h1>
        </div>
    </div>

    <div class="p-6 bg-white rounded-[6px] mt-12 mb-10">
        <div class="xl:col-span-8 col-span-12 mt-7">
            <div class="overflow-x-auto scroll-bar mt-14">
                <table class="w-full min-w-[1150px]" id="whatsappClicksTable">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Property</th>
                            <th>Agent</th>
                            <th>Agency</th>
                            <th>IP Address</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($whatsappClicks as $click)
                        <tr>
                            <td>{{ $click->id }}</td>
                            <td>{{ $click->property ? $click->property->title : 'N/A' }}</td>
                            <td>{{ $click->agent ? $click->agent->name : 'N/A' }}</td>
                            <td>{{ $click->agency ? $click->agency->agency_name : 'N/A' }}</td>
                            <td>{{ $click->ip_address ?? 'N/A' }}</td>
                            <td>{{ $click->created_at->format('Y-m-d H:i:s') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                @if($whatsappClicks->isEmpty())
                    <p class="text-center text-gray-500 mt-5">No WhatsApp clicks found.</p>
                @endif
            </div>
        </div>
    </div>
</section>

<script>
$(document).ready(function() {
    $('#whatsappClicksTable').DataTable({
        "order": [[0, "desc"]],
        "paging": true,
        "searching": true,
        "lengthChange": true
    });
});
</script>
@endsection