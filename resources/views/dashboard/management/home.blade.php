@extends('dashboard.layouts.app')
@section('title', 'Admin - Agencies')
@section('dashboard.content')
    <section class="flex justify-between items-center">
        <h1 class="text-4xl font-semibold text-[#575757] justify-self-start">Home</h1>
        <a href="#"
            class="px-8 py-3 text-base font-semibold bg-primary hover:bg-primaryHover justify-self-end text-white text-[20px] rounded-lg">Save</a>
    </section>
    <section class="mt-10">
    @php
        // 1️⃣ Pehle poora object get karo
        $sliderData = $website->where('key', 'home-page-hero-section-banner-image')->first();

        // 2️⃣ Ab iski 'value' ko decode karo (pehle string hai)
        $sliderItems = json_decode($sliderData->value, true);
    @endphp
    {{-- Existing Slider Images --}}
    <div class="rounded-lg p-10 bg-white w-[80%] mt-8">
        <h2 class="text-lg font-semibold mb-4">Existing Slider Images</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @if (!empty($sliderItems))
                @foreach ($sliderItems as $index => $item)
                    <div class="border rounded-lg p-4 bg-gray-50 relative">
                        <img src="{{ asset($item['image']) }}" alt="Slider Image" class="w-full h-48 object-cover rounded-lg mb-4">
                        <input type="text" name="existing_texts[{{ $index }}]" value="{{ $item['text'] }}" readonly class="w-full border rounded-lg p-2 text-sm text-gray-700 bg-gray-100" />

                        {{-- Hidden input to track the image path --}}
                        <input type="hidden" name="existing_images[{{ $index }}]" value="{{ $item['image'] }}">

                        <div class="flex justify-between mt-4">
                            <button type="button" data-index="{{ $index }}" class="edit-slider bg-blue-500 hover:bg-blue-600 text-white text-sm px-4 py-2 rounded-lg">Edit</button>
                            <button type="button" data-index="{{ $index }}" class="delete-slider bg-red-500 hover:bg-red-600 text-white text-sm px-4 py-2 rounded-lg">Delete</button>
                        </div>
                    </div>
                @endforeach
            @else
                <p class="text-gray-500 col-span-full">No existing slider images found.</p>
            @endif
        </div>
    </div>
<script>
    // Delete button: remove the card from DOM
document.addEventListener('click', function(e) {
    if (e.target.classList.contains('delete-slider')) {
        if (confirm('Are you sure you want to delete this image?')) {
            let card = e.target.closest('div.border');
            card.remove();
        }
    }
});

// Edit button: make the text field editable and allow image replacement
document.addEventListener('click', function(e) {
    if (e.target.classList.contains('edit-slider')) {
        let card = e.target.closest('div.border');
        let textInput = card.querySelector('input[type="text"]');
        if (textInput.readOnly) {
            textInput.readOnly = false;
            textInput.classList.remove('bg-gray-100');
            textInput.classList.add('bg-white', 'border-blue-400');
            e.target.textContent = 'Save';
        } else {
            textInput.readOnly = true;
            textInput.classList.add('bg-gray-100');
            textInput.classList.remove('bg-white', 'border-blue-400');
            e.target.textContent = 'Edit';
        }
    }
});

</script>

    <div class="rounded-lg p-10 bg-white w-[80%]">
    <div class="p-4 bg-[#F2F2F2]">
        <h1 class="text-base text-[#575757] font-semibold mb-4">Slider Upload</h1>
        <form action="{{ route('rolesPerm.website.images.update', $website->where('key', 'home-page-hero-section-banner-image')->first()->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div id="slider-wrapper" class="space-y-4">
                <div class="slider-item relative border-2 border-dashed border-[#d3d3d3] p-6 rounded-xl bg-white flex flex-col items-center">
                    <div class="w-full flex justify-between items-center mb-4">
                        <!-- <div class="flex-1">
                            <label class="cursor-pointer flex justify-center items-center w-full h-[150px] bg-gray-100 rounded-lg overflow-hidden relative">
                                <span class="text-gray-500">Click to upload image</span>
                                <input type="file" name="images[]" accept="image/*" class="hidden file-input" required>
                                <img src="" alt="" class="absolute inset-0 w-full h-full object-cover hidden preview-img">
                            </label>
                        </div> -->
                        <div class="flex-1 flex flex-col items-center">
                            <div class="img-preview mb-4 hidden">
                                <img src="" alt="" class="preview-img" style="width: 200px;" />
                            </div>
                            <label class="cursor-pointer flex justify-center items-center w-[174px] h-[49px] bg-primary text-white rounded-lg">
                                Upload Image
                                <input type="file" name="images[]" accept="image/*" class="hidden file-input" required>
                            </label>
                            <p class="mt-3 text-center text-sm text-gray-500">Click here to change the slider image</p>
                            <p class="mt-2 text-center text-sm text-gray-400">Sizes: 1440px x 400px & supports png, jpg</p>
                        </div>


                        <button type="button" class="remove-slider-item bg-red-500 text-white rounded-full w-8 h-8 flex items-center justify-center ml-4 hover:bg-red-600">
                            &times;
                        </button>
                    </div>
                    <input type="text" name="texts[]" placeholder="Enter text for this image" required class="w-full border rounded-lg p-2 mt-2" />
                    <p class="text-sm text-gray-400 mt-2">Recommended size: 1440px x 400px (png, jpg)</p>
                </div>
            </div>

            <button type="button" id="add-more" class="mt-4 px-4 py-2 bg-primary text-white rounded-lg hover:bg-primary-dark">Add More</button>

            <button type="submit" class="mt-4 px-6 py-2 bg-green-500 text-white rounded-lg hover:bg-green-600">Save</button>
        </form>
    </div>
</div>
<script>

document.addEventListener('change', function(e) {
    if (e.target.classList.contains('file-input')) {
        let fileInput = e.target;
        let previewImg = fileInput.closest('.flex-1').querySelector('.preview-img');
        let previewWrapper = fileInput.closest('.flex-1').querySelector('.img-preview');
        
        if (fileInput.files && fileInput.files[0]) {
            let reader = new FileReader();
            reader.onload = function(e) {
                previewImg.src = e.target.result;
                previewWrapper.classList.remove('hidden');
            }
            reader.readAsDataURL(fileInput.files[0]);
        }
    }
});



document.getElementById('add-more').addEventListener('click', function() {
    let wrapper = document.getElementById('slider-wrapper');
    let html = `
<div class="slider-item relative border-2 border-dashed border-[#d3d3d3] p-6 rounded-xl bg-white flex flex-col items-center">
    <div class="w-full flex justify-between items-center mb-4">
        <div class="flex-1 flex flex-col items-center">
            <div class="img-preview mb-4 hidden">
                <img src="" alt="" class="preview-img" style="width: 200px;" />
            </div>
            <label class="cursor-pointer flex justify-center items-center w-[174px] h-[49px] bg-primary text-white rounded-lg">
                Upload Image
                <input type="file" name="images[]" accept="image/*" class="hidden file-input" required>
            </label>
            <p class="mt-3 text-center text-sm text-gray-500">Click here to change the slider image</p>
            <p class="mt-2 text-center text-sm text-gray-400">Sizes: 1440px x 400px & supports png, jpg</p>
        </div>
        <button type="button" class="remove-slider-item bg-red-500 text-white rounded-full w-8 h-8 flex items-center justify-center ml-4 hover:bg-red-600">
            &times;
        </button>
    </div>
    <input type="text" name="texts[]" placeholder="Enter text for this image" required class="w-full border rounded-lg p-2 mt-2" />
</div>
`;

    wrapper.insertAdjacentHTML('beforeend', html);
});

// Preview image + remove functionality
document.addEventListener('change', function(e) {
    if (e.target.classList.contains('file-input')) {
        let fileInput = e.target;
        let previewImg = fileInput.nextElementSibling;
        if (fileInput.files && fileInput.files[0]) {
            let reader = new FileReader();
            reader.onload = function(e) {
                previewImg.src = e.target.result;
                previewImg.classList.remove('hidden');
                fileInput.previousElementSibling.style.display = 'none'; // Hide placeholder text
            }
            reader.readAsDataURL(fileInput.files[0]);
        }
    }
});

// Handle remove button
document.addEventListener('click', function(e) {
    if (e.target.classList.contains('remove-slider-item')) {
        e.target.closest('.slider-item').remove();
    }
});
</script>


        {{-- Middle Banner Section --}}
        <div class="rounded-lg p-10 bg-white mt-4 w-[80%]">
            <div class="p-4 bg-[#F2F2F2] h-[480px]">
                <h1 class="text-base text-[#575757] font-semibold">Middle Banner</h1>
                <div id="middleimgpreview"
                    style="{{ $website->where('key', 'home-page-middle-banner-image')->first()->value == '' ? 'display: none;' : '' }} ">
                    <img style="width:200px;" src="{{ asset($website->where('key', 'home-page-middle-banner-image')->first()->value) }}" alt="">
                    <div class="status"></div>
                </div>

                <div
                    class="border-2 border-dashed border-[#d3d3d3] py-10 justify-center w-full flex flex-col items-center rounded-xl mt-6 bg-white">
                    <label for="imageUpload-middle"
                        class="cursor-pointer flex justify-center items-center w-[174px] h-[49px] bg-primary text-white rounded-lg">
                        Upload Image
                    </label>
                    <input type="file" id="imageUpload-middle" style="display: none;" accept="image/png, image/jpeg, image/jpg, video/mp4">
                    <p class="mt-3">Click here to change the middle banner image on home</p>
                    <p class="mt-2">Sizes: 1440px x 400px & supports png, jpg</p>
                </div>
            </div>
        </div>

        {{-- Join Us Banner --}}
        <div class="rounded-lg p-10 bg-white mt-4 w-[80%]">
            <div class="p-4 bg-[#F2F2F2]  h-[280px]">
                <h1 class="text-base text-[#575757] font-semibold">Join Us Banner</h1>
                <div id="joinusimgpreview"
                    style="{{ $website->where('key', 'home-page-join-us-banner-image')->first()->value == '' ? 'display: none;' : '' }} ">
                    <img src="{{ asset($website->where('key', 'home-page-join-us-banner-image')->first()->value) }}"
                        alt="">
                    <div class="status"></div>
                </div>
                <div
                    class="border-2 border-dashed border-[#d3d3d3] py-10 justify-center w-full flex flex-col items-center rounded-xl mt-6 bg-white">
                    <label for="imageUpload-joinus"
                        class="cursor-pointer flex justify-center items-center w-[174px] h-[49px] bg-primary text-white rounded-lg">
                        Upload Image
                    </label>
                    <input type="file" id="imageUpload-joinus" style="display: none;"
                        accept="image/png, image/jpeg, image/jpg, video/mp4">
                    <p class="mt-3">Click here to change the banner image on home</p>
                    <p class="mt-2">Sizes: 1440px x 600px & supports png, jpg</p>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
    <script>
        document.getElementById('addTextField').addEventListener('click', function () {
            const textInputs = document.getElementById('text-inputs');
            const newTextField = document.createElement('input');
            newTextField.type = 'text';
            newTextField.name = 'text[]';
            newTextField.className = 'form-control';
            newTextField.placeholder = 'Enter text for next image';
            textInputs.appendChild(newTextField);
        });
    </script>
    <script>
        $(document).ready(function() {

            // Hero Banner Image Upload
            $('#imageUpload-hero').change(function() {
                var reader = new FileReader();
                reader.onload = function(e) {
                    $('#heroimgpreview img').attr('src', e.target.result);
                    $('#heroimgpreview').show();
                };
                reader.readAsDataURL(this.files[0]);
                $('#heroimgpreview .status').html(
                    '<div class="progress-bar"><span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Uploading...</div>'
                )
                const formData = new FormData();
                formData.append('image', this.files[0]);

                $.ajax({
                    url: '{{ route('rolesPerm.website.image.update', ['id' => $website->where('key', 'home-page-hero-section-banner-image')->first()->id]) }}',
                    type: 'POST',
                    headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                    data: formData,
                    contentType: false,
                    processData: false,
                    success: function(response) {
                        console.log(response);
                        $('#heroimgpreview .status').html(
                            '<div class="progress-bar"><span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Uploaded</div>'
                        )
                    },
                    error: function(xhr, status, error) {
                        console.log(error);
                        $('#heroimgpreview .status').html(
                            '<div class="progress-bar"><span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Error</div>'
                        )
                    }
                });
            });

            // Middle Banner Image Upload
            $('#imageUpload-middle').change(function() {
                var reader = new FileReader();
                reader.onload = function(e) {
                    $('#middleimgpreview img').attr('src', e.target.result);
                    $('#middleimgpreview').show();
                };
                reader.readAsDataURL(this.files[0]);
                $('#middleimgpreview .status').html(
                    '<div class="progress-bar"><span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Uploading...</div>'
                )
                const formData = new FormData();
                formData.append('image', this.files[0]);

                $.ajax({
                    url: '{{ route('rolesPerm.website.image.update', ['id' => $website->where('key', 'home-page-middle-banner-image')->first()->id]) }}',
                    type: 'POST',
                    headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                    data: formData,
                    contentType: false,
                    processData: false,
                    success: function(response) {
                        console.log(response);
                        $('#middleimgpreview .status').html(
                            '<div class="progress-bar"><span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Uploaded</div>'
                        )
                    },
                    error: function(xhr, status, error) {
                        console.log(error);
                        $('#middleimgpreview .status').html(
                            '<div class="progress-bar"><span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Error</div>'
                        )
                    }
                });
            });

            // Join Us Banner Image Upload
            $('#imageUpload-joinus').change(function() {
                var reader = new FileReader();
                reader.onload = function(e) {
                    $('#joinusimgpreview img').attr('src', e.target.result);
                    $('#joinusimgpreview').show();
                };
                reader.readAsDataURL(this.files[0]);
                $('#joinusimgpreview .status').html(
                    '<div class="progress-bar"><span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Uploading...</div>'
                )
                const formData = new FormData();
                formData.append('image', this.files[0]);

                $.ajax({
                    url: '{{ route('rolesPerm.website.image.update', ['id' => $website->where('key', 'home-page-join-us-banner-image')->first()->id]) }}',
                    type: 'POST',
                    headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                    data: formData,
                    contentType: false,
                    processData: false,
                    success: function(response) {
                        console.log(response);
                        $('#joinusimgpreview .status').html(
                            '<div class="progress-bar"><span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Uploaded</div>'
                        )
                    },
                    error: function(xhr, status, error) {
                        console.log(error);
                        $('#joinusimgpreview .status').html(
                            '<div class="progress-bar"><span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Error</div>'
                        )
                    }
                });
            });
        });
    </script>
@endpush
