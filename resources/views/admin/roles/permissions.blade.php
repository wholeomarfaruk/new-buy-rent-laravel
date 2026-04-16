@extends('admin.layouts.app')

@section('title', 'Assign Permissions to Roles')

@section('admin.content')

<section>
    <div class="flex items-center  mb-6">
     
    <h1 style="padding-left:10px ;" class="text-[#575757] text-4xl font-semibold">Grant Permissions to Roles</h1>
</div>

   <div class="flex items-center justify-between mb-6">  
   <div></div>   
        <form method="POST" action="{{ route('admin.roles.permissions.updateAll') }}">
            @csrf
            <button type="submit" class="w-[200px] h-[44px] text-sm font-semibold bg-primary hover:bg-primaryHover rounded-lg text-white">
                Update Permissions
            </button>
    </div>



    <div class="grid grid-cols-1 gap-6">
        @foreach($roles as $role)
            <div class="bg-white p-6 rounded shadow">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-[#575757] text-[20px] font-semibold">{{ ucfirst($role->name) }}</h2>
                    <label class="flex items-center gap-2">
                        <input type="checkbox" class="check-all-role" data-target="perm-list-{{ $role->id }}">
                        <span class="text-sm text-[#575757] font-medium">Check All</span>
                    </label>
                </div>

                <input type="hidden" name="roles[{{ $role->id }}][id]" value="{{ $role->id }}">

                <div id="perm-list-{{ $role->id }}" class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
                    @php
                        $permissionMap = [
                            'Dashboard' => 'dashboard',
                            'Listings Requests' => 'listings requests',
                            'Manage Agencies' => 'manage agencies',
                            'New Agency Request' => 'new agency request',
                            'Website Management' => 'website management',
                            'Plan Revise Requests' => 'plans revise requests',
                            'Payment Plans' => 'payment plans',
                            'Media Blog' => 'media blog',
                            'Users Management' => 'admin users',
                            'Location' => 'location',
                            'Enquiries' => 'enquiries',
                            'Subscriber Users' => 'subscriber users',
                        ];
                    @endphp

                    @foreach($permissionMap as $label => $permName)
                        <label class="flex items-center gap-2 bg-[#F7F7F7] p-3 rounded">
                            <input
                                    type="checkbox"
                                    name="roles[{{ $role->id }}][permissions][]"
                                    value="{{ $permName }}"
                                    @if(in_array($permName, $role->permissions ?? [])) checked @endif
                                />

                            <span class="text-sm text-[#575757] font-medium">{{ $label }}</span>
                        </label>
                    @endforeach
                </div>
            </div>
        @endforeach
    </div>
    </form> {{-- Close form here --}}
</section>

@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Toggle all permissions within a role
        document.querySelectorAll('.check-all-role').forEach(function(master) {
            const targetId = master.getAttribute('data-target');
            const container = document.getElementById(targetId);
            if (!container) return;

            // Initialize master checkbox based on current children state
            const updateMasterState = () => {
                const boxes = container.querySelectorAll('input[type="checkbox"][name*="permissions"]');
                const total = boxes.length;
                const checked = container.querySelectorAll('input[type="checkbox"][name*="permissions"]:checked').length;
                master.checked = total > 0 && checked === total;
                master.indeterminate = checked > 0 && checked < total;
            };

            updateMasterState();

            master.addEventListener('change', function() {
                const boxes = container.querySelectorAll('input[type="checkbox"][name*="permissions"]');
                boxes.forEach(cb => { cb.checked = master.checked; });
                updateMasterState();
            });

            // Keep master checkbox in sync when any child toggles
            container.querySelectorAll('input[type="checkbox"][name*="permissions"]').forEach(function(cb) {
                cb.addEventListener('change', updateMasterState);
            });
        });
    });
 </script>
@endpush
