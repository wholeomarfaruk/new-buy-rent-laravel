@extends('dashboard.layouts.app')

@section('title', 'Assign Permissions to Roles')

@section('dashboard.content')

<section>
    <div class="flex items-center  mb-6">
        <a href="{{ url('/rolesPerm/permissions') }}">
        <i class='bx bx-arrow-back text-[30px]'></i>
    </a>
    <h1 style="padding-left:10px ;" class="text-[#575757] text-4xl font-semibold">Grant Permissions to Roles</h1>
</div>

   <div class="flex items-center justify-between mb-6">  
   <div></div>   
        <form method="POST" action="{{ route('rolesPerm.roles.permissions.updateAll') }}">
            @csrf
            <button type="submit" class="w-[200px] h-[44px] text-sm font-semibold bg-primary hover:bg-primaryHover rounded-lg text-white">
                Update Permissions
            </button>
    </div>

    @if(session('success'))
        <div class="alert alert-success mb-4">{{ session('success') }}</div>
    @endif

    <div class="grid grid-cols-1 gap-6">
        @foreach($roles as $role)
            <div class="bg-white p-6 rounded shadow">
                <h2 class="text-[#575757] text-[20px] font-semibold mb-6">{{ ucfirst($role->name) }}</h2>

                <input type="hidden" name="roles[{{ $role->id }}][id]" value="{{ $role->id }}">

                <div class="grid grid-cols-3 gap-4 mb-6">
                    @foreach($permissions as $permission)
                        <div>
                            <label class="inline-flex items-center">
                                <input type="checkbox" name="roles[{{ $role->id }}][permissions][]" value="{{ $permission->name }}"
                                    {{ $role->hasPermissionTo($permission->name) ? 'checked' : '' }}>
                                <span class="ml-2 text-[#575757]">{{ ucfirst($permission->name) }}</span>
                            </label>
                        </div>
                    @endforeach
                </div>
            </div>
        @endforeach
    </div>
    </form> {{-- Close form here --}}
</section>

@endsection
