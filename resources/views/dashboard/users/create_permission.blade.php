@extends('dashboard.layouts.app')
@section('title', 'Admin - Create User')
@section('dashboard.content')

<div class="flex  items-center">
    <a href="{{ url('/rolesPerm/permissions') }}">
        <i class='bx bx-arrow-back text-[30px]'></i>
    </a>
    <h1 class="text-[24px] font-bold text-black" style="padding-left:10px;">Create New Permission</h1>
    @if ($errors->any())
    <div 
        id="error-alert" 
        class="relative bg-red-50 border border-red-200 text-red-800 rounded-xl p-4 shadow-md mt-4"
    >
        <div class="flex justify-between items-start">
            <div class="flex items-start space-x-3">
                <svg class="w-4 h-4 mt-1 text-red-500" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.681-1.36 3.446 0l6.518 11.59c.75 1.333-.213 2.99-1.723 2.99H3.462c-1.51 0-2.473-1.657-1.723-2.99l6.518-11.59zM11 14a1 1 0 1 0-2 0 1 1 0 0 0 2 0zm-.25-6.75a.75.75 0 0 0-1.5 0v3.5a.75.75 0 0 0 1.5 0v-3.5z" clip-rule="evenodd" />
                </svg>
                <div>
                    <h3 class="text-base font-semibold mb-1 ml-2">Error:</h3>
                    <ul class="list-disc list-inside text-sm space-y-1 ml-2 mt-3">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
            <button 
                onclick="document.getElementById('error-alert').style.display='none'" 
                class="text-red-500 hover:text-red-700"
            >
                <svg class="w-5 h-5 mt-1" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 
                    1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 
                    11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 
                    10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"/>
                </svg>
            </button>
        </div>
    </div>
@endif



</div>

<section class="mt-12">
    <form action="{{ route('rolesPerm.permissions.store') }}" method="POST" class="bg-white p-8 rounded-xl shadow-sm max-w-4xl mx-auto">
        @csrf

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-semibold text-black mb-2" for="name">Name</label>
                <input type="text" name="name" id="name" value="{{ old('name') }}"
                       class="w-full px-4 py-3 border rounded-lg focus:outline-none focus:ring focus:ring-primary"
                       placeholder="Enter Permission Name" required>
            </div>

           
        </div>

        <div class="mt-8 flex justify-end">
            <button type="submit"
                    class="px-8 py-4 text-white bg-primary hover:bg-primaryHover rounded-lg font-semibold text-[18px]">
                Create Permission
            </button>
        </div>
    </form>
</section>

@endsection
