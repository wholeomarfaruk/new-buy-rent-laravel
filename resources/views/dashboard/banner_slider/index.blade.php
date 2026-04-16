@extends('dashboard.layouts.app')
@section('title', 'Admin - Agencies')
@section('dashboard.content')

<section class="flex justify-between items-center">
    <h1 class="text-4xl font-semibold text-[#575757] justify-self-start">Home</h1>
</section>

<div class="p-6 bg-white rounded-[6px] mt-12 mb-10">
        <div id="tab-all" class="tab-content-agency">

            <form id="banner-slider-form" action="{{ route('rolesPerm.banner_slider.store') }}" method="POST" enctype="multipart/form-data">
                 @csrf
                 <div class="flex justify-between">

                    <div class="flex gap-5 items-center">
                        <h1 class="text-[#575757] text-[20px] font-semibold">Top Sliders</h1>

                    </div>
                    <div class="flex gap-3">
                         <button type="submit" class="px-8 py-2 text-base font-semibold bg-primary hover:bg-primaryHover  text-white rounded-lg">Save</button>
                    </div>

            </div>

                <div class="xl:col-span-8 col-span-12 mt-7">
    <div class="overflow-x-auto scroll-bar mt-14">
        <div class="border border-gray-300 rounded-lg p-4 shadow-md">
            <table class="w-full min-w-[1050px]" id="mediaBlogTable">
                <thead>
                    <tr>
                        <th class="text-left text-xs font-medium text-black opacity-50 px-4 py-3">ID</th>
                        <th class="text-left text-xs font-medium text-black opacity-50 px-4 py-3">IMAGE</th>
                        <th class="text-left text-xs font-medium text-black opacity-50 px-4 py-3">TITLE</th>
                        <th class="text-left text-xs font-medium text-black opacity-50 px-4 py-3">DESCRIPTION</th>
                        <th class="text-left text-xs font-medium text-black opacity-50 px-4 py-3">ACTIONS</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($sliders as $slider)
                    <tr class="border-t">
                        <td class="p-3 text-sm font-bold text-secondary">{{ $slider->id }}</td>
                        <td class="p-3">
                            <img src="{{ asset($slider->image_path) }}" alt="slider Image" style="width:80px;" class="object-cover rounded">
                        </td>
                        <td class="p-3 text-primary font-bold">{{ $slider->title }}</td>
                        <td class="p-3 text-sm text-black font-bold">{{ $slider->description }}</td>
                        <td class="p-3">
                            <button type="button" data-slider-id="{{ $slider->id }}" class="delete-slider-btn  text-white">
                                <i class='bx bx-trash-alt text-2xl bg-primary hover:bg-primaryHover p-2 rounded-lg'></i>
                            </button>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Slider Item Form -->
<div id="sliders-container" class="space-y-6 mt-10">
    <div class="slider-item border border-gray-300 rounded-lg p-5 bg-[#F9F9F9] shadow-md">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">New Slider Image</label>

                <div
                    class="border-2 border-dashed border-[#d3d3d3] py-6 justify-center w-full flex flex-col items-center rounded-xl bg-white">
                    <label for="slider-image-0"
                        class="cursor-pointer flex justify-center items-center w-[174px] h-[49px] bg-primary text-white rounded-lg">
                        Upload Image
                    </label>
                    <input type="file" id="slider-image-0" name="sliders[0][image]" style="display: none;" accept="image/png, image/jpeg, image/jpg">
                    <p class="mt-3 text-sm text-gray-500">Click to upload slider image</p>
                    <p class="mt-2 text-xs text-gray-400">Recommended: 1440px x 400px (png, jpg)</p>

                    <img id="preview-slider-0" src="" alt="Image Preview" class="mt-4 hidden rounded-lg" style="height: 100px; width: auto;" />

                </div>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Title</label>
                <textarea name="sliders[0][title]" rows="7" class="block w-full rounded-lg border border-gray-300 focus:ring-2 focus:ring-primary p-2 text-sm text-gray-700"></textarea>

            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Description</label>
                <textarea name="sliders[0][description]" rows="7" class="block w-full rounded-lg border border-gray-300 focus:ring-2 focus:ring-primary p-2 text-sm text-gray-700"></textarea>
            </div>
        </div>
    </div>
</div>

<!-- Add Slider Button -->
<button type="button" id="add-slider" class="mt-6 flex items-center gap-2 px-5 py-2 bg-primary text-white rounded-lg hover:bg-primary-dark focus:ring-2 focus:ring-primary">
    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M12 4v16m8-8H4"></path></svg>
    Add Another Slider
</button>
<style>
    /* Style for the file input to match the banner's style */
.file-input-style {
    display: block;
    width: 100%;
    padding: 10px;
    border-radius: 8px;
    border: 1px solid #D1D5DB;
    background-color: #F9FAFB;
    color: #4B5563;
    cursor: pointer;
    font-size: 0.875rem;
    transition: all 0.3s ease;
}

.file-input-style:hover {
    border-color: #3B82F6;
    background-color: #F3F4F6;
}

/* Add a shadow effect and rounded corners to the container */
.slider-item {
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
}

/* Add spacing and structure around the table */
table {
    border-collapse: collapse;
}

th, td {
    padding: 12px;
    text-align: left;
}

/* Add hover effect on rows */
tr:hover {
    background-color: #F3F4F6;
}

/* Button hover and focus styles */
button:hover {
    background-color: #1D4ED8;
}

button:focus {
    outline: none;
    box-shadow: 0 0 0 2px rgba(59, 130, 246, 0.5);
}

/* Styles for the table border */
table thead {
    background-color: #F3F4F6;
}

table tbody tr:nth-child(odd) {
    background-color: #FAFAFA;
}

table tbody tr:nth-child(even) {
    background-color: #FFFFFF;
}

</style>
<script type="text/javascript">
    const fileInput0 = document.getElementById('slider-image-0');
const previewImage0 = document.getElementById('preview-slider-0');

fileInput0.addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(event) {
            previewImage0.src = event.target.result;
            previewImage0.classList.remove('hidden');
        };
        reader.readAsDataURL(file);
    }
});

    let sliderIndex = 1;
document.getElementById('add-slider').addEventListener('click', function() {
    const container = document.getElementById('sliders-container');
    const html = `
    <div class="slider-item border border-gray-300 rounded-lg p-5 bg-[#F9F9F9] mt-4">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <!-- Image Upload Area -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">New Slider Image</label>

                <div
                    class="border-2 border-dashed border-[#d3d3d3] py-6 justify-center w-full flex flex-col items-center rounded-xl bg-white relative">
                    <label for="slider-image-${sliderIndex}"
                        class="cursor-pointer flex justify-center items-center w-[174px] h-[49px] bg-primary text-white rounded-lg">
                        Upload Image
                    </label>
                    <input type="file" id="slider-image-${sliderIndex}" name="sliders[${sliderIndex}][image]" style="display: none;" accept="image/png, image/jpeg, image/jpg">
                    <p class="mt-3 text-sm text-gray-500">Click to upload slider image</p>
                    <p class="mt-2 text-xs text-gray-400">Recommended: 1440px x 400px (png, jpg)</p>

                    <!-- Image Preview -->
                    <img id="preview-slider-${sliderIndex}" src="" alt="Image Preview" class="mt-4 hidden rounded-lg" style="height: 100px; width: auto;" />
                </div>
            </div>

            <!-- Title -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Title</label>

        <textarea name="sliders[${sliderIndex}][title]" rows="7"
                    class="block w-full rounded-lg border border-gray-300 focus:ring-2 focus:ring-primary p-2 text-sm text-gray-700"></textarea>
            </div>

            <!-- Description -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Description</label>
                <textarea name="sliders[${sliderIndex}][description]" rows="7"
                    class="block w-full rounded-lg border border-gray-300 focus:ring-2 focus:ring-primary p-2 text-sm text-gray-700"></textarea>
            </div>
        </div>
    </div>
    `;
    container.insertAdjacentHTML('beforeend', html);

    // Add event listener for preview
    const fileInput = document.getElementById(`slider-image-${sliderIndex}`);
    const previewImage = document.getElementById(`preview-slider-${sliderIndex}`);

    fileInput.addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(event) {
                previewImage.src = event.target.result;
                previewImage.classList.remove('hidden');
            };
            reader.readAsDataURL(file);
        }
    });

    sliderIndex++;
});




</script>






    {{-- 🔥 Middle Banner --}}


<div class="rounded-lg p-10 bg-white mt-4 w-[80%]">
    <div class="p-4 bg-[#F2F2F2] h-[480px]">
        <h1 class="text-base text-[#575757] font-semibold">Middle Banner</h1>

        <div id="middleimgpreview" style="{{ $middleBanner && $middleBanner->image_path ? '' : 'display: none;' }}">
            <img style="height: 100px;
    width: 100px;" src="{{ $middleBanner ? asset($middleBanner->image_path) : '' }}" alt="">
            <div class="status"></div>
        </div>

        <div
            class="border-2 border-dashed border-[#d3d3d3] py-10 justify-center w-full flex flex-col items-center rounded-xl mt-6 bg-white">
            <label for="imageUpload-middle"
                class="cursor-pointer flex justify-center items-center w-[174px] h-[49px] bg-primary text-white rounded-lg">
                Upload Image
            </label>
            <input type="file" name="middle_banner" id="imageUpload-middle" style="display: none;" accept="image/png, image/jpeg, image/jpg">
            <p class="mt-3">Click here to change the middle banner image on home</p>
            <p class="mt-2">Sizes: 1440px x 400px & supports png, jpg</p>
        </div>
    </div>
</div>


<script>
    document.getElementById('imageUpload-middle').addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            const preview = document.querySelector('#middleimgpreview img');
            preview.src = e.target.result;
            document.getElementById('middleimgpreview').style.display = 'block';
        };
        reader.readAsDataURL(file);
    }
});

</script>

    <div class="rounded-lg p-10 bg-white mt-4 w-[80%]">
    <div class="p-4 bg-[#F2F2F2] h-[380px]">
        <h1 class="text-base text-[#575757] font-semibold">Join Us Banner</h1>

        <div id="joinusimgpreview" style="{{ $joinUsBanner && $joinUsBanner->image_path ? '' : 'display: none;' }}">
            <img style="height: 100px;
    width: 100px;;" src="{{ $joinUsBanner ? asset($joinUsBanner->image_path) : '' }}" alt="">
            <div class="status"></div>
        </div>

        <div
            class="border-2 border-dashed border-[#d3d3d3] py-10 justify-center w-full flex flex-col items-center rounded-xl mt-6 bg-white">
            <label for="imageUpload-joinus"
                class="cursor-pointer flex justify-center items-center w-[174px] h-[49px] bg-primary text-white rounded-lg">
                Upload Image
            </label>
            <input type="file" name="join_us_banner" id="imageUpload-joinus" style="display: none;" accept="image/png, image/jpeg, image/jpg">
            <p class="mt-3">Click here to change the banner image on home</p>
            <p class="mt-2">Sizes: 1440px x 600px & supports png, jpg</p>
        </div>
    </div>
</div>
<script type="text/javascript">
    document.getElementById('imageUpload-joinus').addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            const preview = document.querySelector('#joinusimgpreview img');
            preview.src = e.target.result;
            document.getElementById('joinusimgpreview').style.display = 'block';
        };
        reader.readAsDataURL(file);
    }
});

</script>

    <hr>


</form>
 </div>
    </div>
@endsection

@push('scripts')
<script>
    // 🔥 Add Slider Logic


    // 🔥 AJAX Delete Slider Logic
    document.querySelectorAll('.delete-slider-btn').forEach(button => {
    button.addEventListener('click', function() {
        if (!confirm('Delete this slider?')) return;

        const sliderId = this.getAttribute('data-slider-id');
        const row = this.closest('tr');

        fetch(`{{ url('rolesPerm/sliders') }}/${sliderId}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json',
            }
        })
        .then(response => {
            if (response.ok) {
                row.remove();
                // alert('Slider deleted successfully.');
            } else {
                location.reload();
                // alert('Failed to delete the slider.');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('An error occurred while deleting.');
        });
    });
});

</script>
@endpush
