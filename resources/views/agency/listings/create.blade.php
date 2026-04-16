@extends('admin.layouts.app')
@section('title', 'Agency - Add Listing')
@section('admin.content')


    <div class="col-span-12 mb-4" id="error_message" style="display: none;">
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
            <strong class="font-bold">Error!</strong>
            <span class="block sm:inline">You cannot submit the form as the maximum limit of featured properties has been
                reached.</span>
        </div>
    </div>

    <form action="{{ route('agency.listing.store') }}" method="post">
        @csrf
        <section class="flex justify-between items-center">
            <div class="flex gap-2 items-center">
                <a href="{{ route('agency.listings') }}">
                    <i class="bx bx-arrow-back text-3xl text-[#575757]"></i>
                </a>
                <h1 class="text-3xl font-semibold text-[#575757]">Add Listing</h1>
            </div>
            <button id="submit-form"
                class="px-8 py-2 text-base font-semibold bg-primary hover:bg-primaryHover  text-white rounded-lg">Save</button>
        </section>
        <section class="mt-20">
            <div class="grid grid-cols-12 gap-8">
                <div class="col-span-8">
                    {{-- title and description starts --}}
                    <div class="rounded-lg p-10 bg-white">
                        <div class="w-full p-4 bg-[#F2F2F2]  h-[99px]">
                            <label for="title" class="text-base font-semibold text-[#575757]">Title <span
                                    class="text-red-500">*</span></label>
                            <input id="title" name="title" type="text" placeholder="Add listing title here"
                                class="w-full mt-2 text-[#575757] font-normal focus:outline-none focus:-transparent placeholder-gray-400 bg-[#F2F2F2]"
                                value="{{ old('title') }}" required>
                        </div>
                        @error('title')
                            <span class="text-red-500">{{ $message }}</span>
                        @enderror
                        <div class="w-full p-4 bg-[#F2F2F2]  h-[99px] mt-4">
                            <label for="arabic_title" class="text-base font-semibold text-[#575757]">Arabic Title <span
                                    class="text-red-500">*</span></label>
                            <input id="arabic_title" name="arabic_title" type="text"
                                placeholder="Add listing arabic title here"
                                class="w-full mt-2 text-[#575757] font-normal focus:outline-none focus:-transparent placeholder-gray-400 bg-[#F2F2F2]"
                                value="{{ old('arabic_title') }}" required>
                        </div>
                        @error('arabic_title')
                            <span class="text-red-500">{{ $message }}</span>
                        @enderror
                        <div class="w-full p-4 bg-[#F2F2F2]  h-[99px] mt-4">
                            <label for="somali_title" class="text-base font-semibold text-[#575757]">Somali Title <span
                                    class="text-red-500">*</span></label>
                            <input id="somali_title" name="somali_title" type="text"
                                placeholder="Add listing somali title here"
                                class="w-full mt-2 text-[#575757] font-normal focus:outline-none focus:-transparent placeholder-gray-400 bg-[#F2F2F2]"
                                value="{{ old('somali_title') }}" required>
                        </div>
                        @error('somali_title')
                            <span class="text-red-500">{{ $message }}</span>
                        @enderror
                        <div class="w-full p-4 bg-[#F2F2F2]  h-[161px] mt-4">
                            <label for="short_description" class="text-base font-semibold text-[#575757]">Short
                                Description <span class="text-red-500">*</span></label>
                            <textarea name="short_description" id="short_description" cols="30" rows="4"
                                placeholder="This will show on listings page"
                                class="w-full mt-2 text-[#575757] font-normal -none  focus:outline-none focus:-transparent placeholder-gray-400 bg-[#F2F2F2]"
                                required>{{ old('short_description') }}</textarea>
                        </div>
                        @error('short_description')
                            <span class="text-red-500">{{ $message }}</span>
                        @enderror
                        <div class="w-full p-4 bg-[#F2F2F2]  h-[161px] mt-4">
                            <label for="arabic_short_description" class="text-base font-semibold text-[#575757]">Arabic
                                Short
                                Description <span class="text-red-500">*</span></label>
                            <textarea name="arabic_short_description" id="arabic_short_description" cols="30" rows="4"
                                placeholder="This will show on listings page"
                                class="w-full mt-2 text-[#575757] font-normal -none  focus:outline-none focus:-transparent placeholder-gray-400 bg-[#F2F2F2]"
                                required>{{ old('arabic_short_description') }}</textarea>
                        </div>
                        @error('arabic_short_description')
                            <span class="text-red-500">{{ $message }}</span>
                        @enderror
                        <div class="w-full p-4 bg-[#F2F2F2]  h-[161px] mt-4">
                            <label for="somali_short_description" class="text-base font-semibold text-[#575757]">Somali
                                Short
                                Description <span class="text-red-500">*</span></label>
                            <textarea name="somali_short_description" id="somali_short_description" cols="30" rows="4"
                                placeholder="This will show on listings page"
                                class="w-full mt-2 text-[#575757] font-normal -none  focus:outline-none focus:-transparent placeholder-gray-400 bg-[#F2F2F2]"
                                required>{{ old('somali_short_description') }}</textarea>
                        </div>
                        @error('somali_short_description')
                            <span class="text-red-500">{{ $message }}</span>
                        @enderror
                        <div class="w-full p-4 bg-[#F2F2F2]  h-[280px] mt-4">
                            <label for="description" class="text-base font-semibold text-[#575757]">Detailed
                                Description <span class="text-red-500">*</span></label>
                            <x-quill-editor id="description" name="description"
                                placeholder="Please type the porperty description ..." value="{!! old('description') !!}"
                                required />
                        </div>
                        @error('description')
                            <span class="text-red-500">{{ $message }}</span>
                        @enderror
                        <div class="w-full p-4 bg-[#F2F2F2]  h-[280px] mt-4">
                            <label for="arabic_description" class="text-base font-semibold text-[#575757]">Arabic Detailed
                                Description <span class="text-red-500">*</span></label>
                            <x-quill-editor id="arabic_description" name="arabic_description"
                                placeholder="Please type the porperty arabic description ..."
                                value="{!! old('arabic_description') !!}" required />
                        </div>
                        @error('arabic_description')
                            <span class="text-red-500">{{ $message }}</span>
                        @enderror

                        <div class="w-full p-4 bg-[#F2F2F2]  h-[280px] mt-4">
                            <label for="somali_description" class="text-base font-semibold text-[#575757]">Somali Detailed
                                Description <span class="text-red-500">*</span></label>
                            <x-quill-editor id="somali_description" name="somali_description"
                                placeholder="Please type the porperty arabic description ..."
                                value="{!! old('somali_description') !!}" required />
                        </div>
                        @error('somali_description')
                            <span class="text-red-500">{{ $message }}</span>
                        @enderror
                    </div>
                    {{-- title and description ends --}}

                    {{-- add images starts --}}
                    <div class="rounded-lg p-10 bg-white mt-7">
                        <div class="w-full p-4 bg-[#F2F2F2]">
                            <h1 class="text-base text-[#575757] font-semibold">Add Images <span class="text-red-500">*</span></h1>
                            <div class="w-full mt-4 p-4 bg-white rounded-2xl border text-center dropzone flex items-center justify-start flex-wrap gap-2"
                                id="document-dropzone">

                                <!-- ✅ Custom "+" button inside Dropzone -->
                                <button type="button" id="plus-icon"
                                    class="flex items-center justify-center w-24 h-24 text-4xl font-bold text-gray-500 border-2 border-dashed rounded-lg hover:bg-gray-100 transition"
                                    style="margin-left:20%; padding:7px;">
                                    +
                                </button>

                            </div>
                        </div>
                        <p class="mt-2">You can add at least 3 and maximum 10 images</p>
                    </div>
                    @error('images')
                        <span class="text-red-500">{{ $message }}</span>
                    @enderror
                    <script type="text/javascript">
                        var uploadedDocumentMap = {};

Dropzone.options.documentDropzone = {
    url: "{{ route('agency.listing.image.store') }}",
    maxFilesize: 10, // MB
    addRemoveLinks: true,
    maxFiles: 10,
    minFiles: 3,
    acceptedFiles: ".jpeg,.jpg,.png,.webp",
    dictDefaultMessage: "Drop files here to upload.",
    headers: {
        'X-CSRF-TOKEN': "{{ csrf_token() }}"
    },
    init: function () {
        var myDropzone = this;

        // ✅ Make the "+" button trigger Dropzone's file picker
        $('#plus-icon').on('click', function (e) {
            e.preventDefault();
            myDropzone.hiddenFileInput.click();
        });

        this.on("maxfilesexceeded", function (file) {
            this.removeFile(file);
            alert("Maximum 10 images allowed.");
        });

        this.on("addedfile", function (file) {
            // ✅ Move plus icon to the end
            var plusIcon = document.getElementById('plus-icon');
            if (plusIcon) {
                plusIcon.parentNode.appendChild(plusIcon);
            }
            updatePlusIcon();  // Check and hide/show as needed
        });

        this.on("removedfile", function (file) {
            var name = '';
            if (typeof file.name !== 'undefined') {
                name = file.name;
            } else {
                name = uploadedDocumentMap[file.name];
            }
            $('form').find('input[name="images[]"][value="' + name + '"]').remove();
            updatePlusIcon();  // Check and hide/show again
        });

        function updatePlusIcon() {
            var uploadedFiles = document.querySelectorAll('.dz-preview:not(#plus-icon)');
            var plusIcon = document.getElementById('plus-icon');
            var totalFiles = myDropzone.getAcceptedFiles().length;

            if (plusIcon) {
                if (totalFiles >= 10) {
                    plusIcon.style.display = 'none';
                } else if (totalFiles === 0) {
                    // Center when no files
                    plusIcon.style.margin = '0 auto';
                } else {
                    plusIcon.style.display = 'flex';
                    plusIcon.style.margin = '0';  // Reset margin for inline placement
                }
            }
        }
    },
    success: function (file, response) {
        $('form').append('<input type="hidden" name="images[]" value="' + response.name + '">');
        uploadedDocumentMap[file.name] = response.name;
    },
    removedfile: function (file) {
        file.previewElement.remove();
        var name = '';
        if (typeof file.name !== 'undefined') {
            name = file.name;
        } else {
            name = uploadedDocumentMap[file.name];
        }
        $('form').find('input[name="images[]"][value="' + name + '"]').remove();
    }
};

                    </script>
                    {{-- add images ends --}}

                    {{-- location detail pricing starts --}}

                    <div class="rounded-lg px-10 py-5 bg-white mt-7">
                        <div class="w-full">
                            {{-- location --}}
                            <div>
                                <label class="text-base font-semibold text-[#575757]">Locations</label>
                                <div class="grid xl:grid-cols-2 2xl:grid-cols-3 mt-2 gap-4">
                                    <div>
                                        <div class="w-full p-5 bg-[#F2F2F2] h-[99px]">
                                            <label for="country_id" class="text-sm font-semibold text-[#575757]">Country
                                                <span class="text-red-500">*</span></label>
                                            <select name="country_id" id="country_id"
                                                class="w-full mt-2 text-[#575757] font-normal focus:outline-none focus:-transparent placeholder-gray-400 bg-[#F2F2F2]"
                                                required>
                                                <option value="" hidden selected>Select Country</option>
                                                @foreach ($countries as $country)
                                                    <option value="{{ $country->id }}">{{ $country->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        @error('country_id')
                                            <span class="text-red-500">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div>
                                        <div class="w-full p-5 bg-[#F2F2F2] h-[99px]">
                                            <label for="city_id" class="text-sm font-semibold text-[#575757]">City <span
                                                    class="text-red-500">*</span></label>
                                            <select name="city_id" id="city_id"
                                                class="w-full mt-2 text-[#575757] font-normal focus:outline-none focus:-transparent placeholder-gray-400 bg-[#F2F2F2]"
                                                required>
                                                <option value="" hidden selected>Select City</option>

                                            </select>
                                        </div>
                                        @error('city_id')
                                            <span class="text-red-500">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div>
                                        <div class="w-full p-5 bg-[#F2F2F2] h-[99px]">
                                            <label for="area_id" class="text-sm font-semibold text-[#575757]">Area <span
                                                    class="text-red-500">*</span></label>
                                            <select name="area_id" id="area_id"
                                                class="w-full mt-2 text-[#575757] font-normal focus:outline-none focus:-transparent placeholder-gray-400 bg-[#F2F2F2]"
                                                required>
                                                <option value="" hidden selected>Select Area</option>

                                            </select>
                                        </div>
                                        @error('area_id')
                                            <span class="text-red-500">{{ $message }}</span>
                                        @enderror
                                    </div>


                                </div>
                                <div class="w-full p-4 bg-[#F2F2F2]  h-[99px] mt-3">
                                    <label for="address" class="text-sm font-semibold text-[#575757]">Property
                                        Location <span class="text-red-500">*</span></label>
                                    <input id="address" name="property_location" type="text" placeholder="address"
                                        value="{{ old('property_location') }}"
                                        class="w-full mt-2 text-[#575757] font-normal  focus:outline-none focus:-transparent placeholder-gray-400 bg-[#F2F2F2]"
                                        required>
                                </div>
                                @error('property_location')
                                    <span class="text-red-500">{{ $message }}</span>
                                @enderror
                                <div class="w-full p-4 bg-[#F2F2F2]  h-[150px] mt-3">
                                    <label for="address" class="text-sm font-semibold text-[#575757]">Property
                                        Pinned Map Location <span class="text-red-500">*</span></label>
                                    <input id="pinned_map" name="pinned_map" type="text"
                                        placeholder="Pinned Map Location" value="{{ old('pinned_map') }}"
                                        class="w-full mt-2 text-[#575757] font-normal  focus:outline-none focus:-transparent placeholder-gray-400 bg-[#F2F2F2]"
                                        required>

                                    <p class="text-xs text-[#575757] mt-3"><strong>Note: </strong> To pin your location on
                                        Google Maps, open Google Maps and find your location or drop a pin. Click the
                                        <strong>Share</strong> button, select <strong>Embed a map</strong>, and copy the
                                        <strong>SRC link</strong> from the HTML code. Finally, paste the SRC link above
                                        input field.Or, <a href="https://youtu.be/5mcIT175UvM" target="_blank" class="text-blue-500"> Click here to see video tutorial.</a></p>


                                </div>

                                @error('pinned_map')
                                    <span class="text-red-500">{{ $message }}</span>
                                @enderror
                            </div>
                            {{-- Details   --}}
                            <div class="mt-8">
                                <label class="text-base font-semibold text-[#575757]">Details </label>
                                <div class="grid xl:grid-cols-2 2xl:grid-cols-4 mt-2 gap-4">
                                    <div>
                                        <div class="w-full p-4 bg-[#F2F2F2]  h-[120px]">
                                            <label for="bedrooms" class="text-sm font-semibold text-[#575757]">Bedrooms
                                                <span class="text-red-500">*</span></label>
                                            <input id="bedrooms" name="bedrooms" type="number" placeholder="-"
                                                value="{{ old('bedrooms') }}"
                                                class="w-full mt-2 text-[#575757] font-normal focus:outline-none focus:-transparent placeholder-gray-400 bg-[#F2F2F2]"
                                                required>
                                            <p class="text-xs text-[#575757] mt-3"><strong>Note: </strong> Zero
                                                (0) = "Studio"</p>

                                        </div>
                                        @error('bedrooms')
                                            <span class="text-red-500">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div>
                                        <div class="w-full p-4 bg-[#F2F2F2]  h-[99px]">
                                            <label for="bathrooms" class="text-sm font-semibold text-[#575757]">Bathrooms
                                                <span class="text-red-500">*</span></label>
                                            <input id="bathrooms" name="bathrooms" type="number" placeholder="-"
                                                value="{{ old('bathrooms') }}"
                                                class="w-full mt-2 text-[#575757] font-normal  focus:outline-none focus:-transparent placeholder-gray-400 bg-[#F2F2F2]"
                                                required>
                                        </div>
                                        @error('bathrooms')
                                            <span class="text-red-500">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div>
                                        <div class="w-full p-4 bg-[#F2F2F2]  h-[99px]">
                                            <label for="floors" class="text-sm font-semibold text-[#575757]">Floors
                                                <span class="text-red-500">*</span></label>
                                            <input id="floors" name="floors" type="number" placeholder="-"
                                                value="{{ old('floors') }}"
                                                class="w-full mt-2 text-[#575757] font-normal  focus:outline-none focus:-transparent placeholder-gray-400 bg-[#F2F2F2]"
                                                required>
                                        </div>
                                        @error('floors')
                                            <span class="text-red-500">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div>
                                        <div class="w-full p-4 bg-[#F2F2F2]  h-[99px]">
                                            <label for="area" class="text-sm font-semibold text-[#575757]">Area
                                                (sqm) <span class="text-red-500">*</span></label>
                                            <input id="area" name="area" type="number" placeholder="0.00"
                                                value="{{ old('area') }}"
                                                class="w-full mt-2 text-[#575757] font-normal focus:outline-none focus:-transparent placeholder-gray-400 bg-[#F2F2F2]"
                                                step="0.01" required>
                                        </div>
                                        @error('area')
                                            <span class="text-red-500">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                            {{-- Amenities   --}}
                            <div>
                                <div class="mt-8">
                                    <label for="amenities"
                                        class="text-base font-semibold text-[#575757]">Amenities</label>
                                    <div class="grid xl:grid-cols-1 2xl:grid-cols-3 mt-2 gap-4">
                                        @foreach ($amenity_categories as $category)
                                            <div class="gap-4" style="margin-bottom: 50px;">
                                                <div class="w-full p-4 bg-[#F2F2F2]  ">
                                                    <label for="amenities"
                                                        class="text-sm font-semibold text-[#575757]">{{ $category->name }}</label>
                                                    <div class="flex flex-wrap justify-start w-full gap-3 items-center">
                                                        @foreach ($category->amenities as $amenity)
                                                            <div class="flex items-center mt-2">
                                                                <input id="{{ $amenity->id }}" name="amenities[]"
                                                                    {{ in_array($amenity->id, old('amenities', [])) ? 'checked' : '' }}
                                                                    type="checkbox" value="{{ $amenity->id }}"
                                                                    class="custom-orange">
                                                                <label for="{{ $amenity->id }}"
                                                                    class="text-sm font-normal text-[#575757] ml-2">{{ $amenity->name }}</label>
                                                            </div>
                                                        @endforeach
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                    @error('amenities')
                                        <span class="text-red-500">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            {{-- Pricing  --}}
                            <div class="mt-8">
                                <label for="name" class="text-base font-semibold text-[#575757]">Pricing</label>
                                <div class="grid xl:grid-cols-2 2xl:grid-cols-3 mt-2 gap-4">
                                    <div>
                                        <div class="w-full p-4 bg-[#F2F2F2]  h-[99px]">
                                            <label for="price" class="text-sm font-semibold text-[#575757]">Price <span
                                                    class="text-red-500">*</span></label>
                                            <input id="price" name="price" type="number" placeholder="0"
                                                value="{{ old('price') }}"
                                                class="w-full mt-2 text-[#575757] font-normal focus:outline-none focus:-transparent placeholder-gray-400 bg-[#F2F2F2]"
                                                step="0.01" required>
                                        </div>
                                        @error('price')
                                            <span class="text-red-500">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div>
                                        <div class="w-full p-5 bg-[#F2F2F2] h-[99px]">
                                            <label for="currency"
                                                class="text-sm font-semibold text-[#575757]">Currency</label>
                                            {{-- <select name="currency" id="currency" class="w-full mt-2 text-[#575757] font-normal focus:outline-none focus:border-transparent placeholder-gray-400 bg-[#F2F2F2]" required>
                                                <option value="" hidden>currency</option>
                                                <option value="AED">AED</option>
                                                <option value="USD">USD</option>
                                            </select> --}}

                                            <input id="currency" name="currency" type="text" value="USD"
                                                class="w-full mt-2 text-[#575757] font-normal focus:outline-none focus:-transparent placeholder-gray-400 bg-[#F2F2F2]"
                                                readonly>
                                        </div>
                                        @error('currency')
                                            <span class="text-red-500">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    {{-- location detail pricing ends --}}

                    {{-- select agent starts --}}
                    <div class="rounded-lg px-10 py-5 bg-white my-7">
                        <label for="name" class="text-base font-semibold text-[#575757]">Agent</label>
                        <div class="w-full p-4 bg-[#F2F2F2]  h-[99px] mt-3">
                            <label for="agent" class="text-sm font-semibold text-[#575757]">Assign Agent</label>
                            <select name="agent" id="agent"
                                class="w-full mt-2 text-[#575757] font-normal focus:outline-none focus:border-transparent placeholder-gray-400 bg-[#F2F2F2]"
                                >
                                <option value="" >Select Agent</option>
                                @foreach ($agents as $agent)
                                    <option value="{{ $agent->id }}"
                                        {{ old('agent') == $agent->id ? 'selected' : '' }}>{{ $agent->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        @error('agent')
                            <span class="text-red-500">{{ $message }}</span>
                        @enderror
                    </div>
                    {{-- select agent ends --}}
                </div>
                <div class="col-span-4 bg-white rounded-lg px-7 py-10 h-[437px]" style="height:540px;">
                    <div class="w-full p-5 bg-[#F2F2F2]  h-[99px]">
                        <label for="type" class="text-sm font-semibold text-[#575757]">Type <span
                                class="text-red-500">*</span></label>
                        <select name="type" id="type"
                            class="w-full mt-2 text-[#575757] font-normal focus:outline-none focus:border-transparent placeholder-gray-400 bg-[#F2F2F2]"
                            required>
                            <option value="" hidden {{ old('type') == '' ? 'selected' : '' }}>rent/sell</option>
                            <option value="Rent" {{ old('type') == 'Rent' ? 'selected' : '' }}>Rent</option>
                            <option value="Sell" {{ old('type') == 'Sell' ? 'selected' : '' }}>Sell</option>
                        </select>
                    </div>
                    @error('type')
                        <span class="text-red-500">{{ $message }}</span>
                    @enderror
                    <div class="w-full p-5 bg-[#F2F2F2]  h-[99px] mt-7">
                        <label for="category" class="text-sm font-semibold text-[#575757]">Category <span
                                class="text-red-500">*</span></label>
                        <select name="category_id" id="category"
                            class="w-full mt-2 text-[#575757] font-normal focus:outline-none focus:border-transparent placeholder-gray-400 bg-[#F2F2F2]"
                            required>
                            <option value="" hidden>select category</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}"
                                    {{ old('category_id') == $category->id ? 'selected' : '' }}>{{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    @error('category')
                        <span class="text-red-500">{{ $message }}</span>
                    @enderror


                   <script>
                            document.addEventListener('DOMContentLoaded', function() {
                                const categorySelect = document.getElementById('category');
                                const subcategorySelect = document.getElementById('subcategory');

                                categorySelect.addEventListener('change', function() {
                                    const categoryId = this.value;

                                    // Clear old subcategories
                                    subcategorySelect.innerHTML = '<option value="" hidden>Select subcategory</option>';

                                    if (categoryId) {
                                        fetch(`{{ route('agency.subcategories', ':id') }}`.replace(':id', categoryId))
                                            .then(response => response.json())
                                            .then(data => {
                                                data.forEach(sub => {
                                                    const option = document.createElement('option');
                                                    option.value = sub.id;
                                                    option.textContent = sub.name;
                                                    subcategorySelect.appendChild(option);
                                                });
                                            })
                                            .catch(error => {
                                                console.error('Error fetching subcategories:', error);
                                            });
                                    }
                                });
                            });
                        </script>



                    <div class="w-full p-5 bg-[#F2F2F2] h-[99px] mt-7">
                        <label for="subcategory" class="text-sm font-semibold text-[#575757]">Subcategory <span class="text-red-500">*</span></label>
                        <select name="sub_category_id" id="subcategory"
                            class="w-full mt-2 text-[#575757] font-normal focus:outline-none focus:border-transparent placeholder-gray-400 bg-[#F2F2F2]"
                            required>
                            <option value="" hidden>Select subcategory</option>
                            <!-- Subcategories will be populated dynamically -->
                        </select>
                    </div>

                    <div class="w-full p-5 bg-[#F2F2F2]  h-[99px] mt-7">
                        <label for="featured" class="text-sm font-semibold text-[#575757]">Is Featured <span
                                class="text-red-500">*</span></label>
                        {{-- <select name="is_featured" id="featured" class="w-full mt-2 text-[#575757] font-normal focus:outline-none focus:border-transparent placeholder-gray-400 bg-[#F2F2F2]" required>
                        <option value="" hidden>Active/Inactive</option>
                        @if ($allow_add_featured_property)
                            <option value="1">Active</option>
                        @endif
                        <option value="0">Inactive</option>
                    </select> --}}
                        <select name="is_featured" id="featured"
                            class="w-full mt-2 text-[#575757] font-normal focus:outline-none focus:border-transparent placeholder-gray-400 bg-[#F2F2F2]"
                            required>
                            <option value="" hidden {{ old('is_featured') == '' ? 'selected' : '' }}>Yes/No</option>
                            <option value="1" {{ old('is_featured') == '1' ? 'selected' : '' }}>Yes</option>
                            <option value="0" {{ old('is_featured') == '0' ? 'selected' : '' }}>No</option>
                        </select>
                    </div>
                    <p class="text-red-500" id="featured_error_message">You have reached maximum limit of featured
                        properties.</p>
                    @error('is_featured')
                        <span class="text-red-500">{{ $message }}</span>
                    @enderror
                </div>
            </div>
        </section>
    </form>
    <script>
        // var uploadedDocumentMap = {}
        // Dropzone.options.documentDropzone = {
        //     url: "{{ route('agency.listing.image.store') }}",
        //     maxFilesize: 10, // MB
        //     addRemoveLinks: true,
        //     maxFiles: 10,
        //     minFiles: 3,
        //     acceptedFiles: ".jpeg,.jpg,.png, .webp",
        //     dictDefaultMessage: "+"+'</br>'+"Drop files here to upload",
        //     headers: {
        //         'X-CSRF-TOKEN': "{{ csrf_token() }}"
        //     },
        //     success: function(file, response) {
        //         $('form').append('<input type="hidden" name="images[]" value="' + response.name + '">')
        //         uploadedDocumentMap[file.name] = response.name
        //     },
        //     removedfile: function(file) {
        //         file.previewElement.remove()
        //         var name = ''
        //         if (typeof file.name !== 'undefined') {
        //             name = file.name
        //         } else {
        //             name = uploadedDocumentMap[file.name]
        //         }
        //         $('form').find('input[name="images[]"][value="' + name + '"]').remove()
        //     }

        // }


        $(document).ready(function() {
            var message = $('#featured_error_message');
            message.hide();
            $('#error_message').hide();
            const allow = {{ $allow_add_featured_property ? 'true' : 'false' }};

            $('#featured').on('change', function() {
                if (this.value == 1 && !allow) {
                    message.show();
                    // $('#submit-form').prop('disabled', true);
                } else {
                    message.hide();
                    // $('#submit-form').prop('disabled', false);
                }
            });

            $('form').on('submit', function(e) {
                var isFeatured = $('#featured').val();
                if (isFeatured == 1 && !allow) {
                    e.preventDefault();
                    message.show();
                    $('#error_message').show();
                }
            });
        });
    </script>
@endsection
@push('scripts')
    <script>
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        })
        var country_select = $('#country_id');
        country_select.on('change', function() {
            var selectedCountry = $(this).val();
            $.ajax({
                url: '{{ route('agency.cities.getcities') }}',
                type: 'GET',
                dataType: 'json',
                data: {
                    country_id: selectedCountry
                },
                success: function(response) {

                    var citySelect = $('#city_id');
                    citySelect.empty();
                    citySelect.append('<option value="" hidden>Select City</option>');
                    $.each(response, function(index, city) {
                        citySelect.append('<option value="' + city.id + '">' + city.name +
                            '</option>');
                    });
                },
                error: function(xhr, status, error) {
                    console.log(error);
                }
            });
        });
        var country_select = $('#city_id');
        country_select.on('change', function() {
            var selectedCountry = $(this).val();
            $.ajax({
                url: '{{ route('agency.areas.getareas') }}',
                type: 'GET',
                dataType: 'json',
                data: {
                    city_id: selectedCountry
                },
                success: function(response) {

                    var citySelect = $('#area_id');
                    citySelect.empty();
                    citySelect.append('<option value="" hidden>Select City</option>');
                    $.each(response, function(index, city) {
                        citySelect.append('<option value="' + city.id + '">' + city.name +
                            '</option>');
                    });
                },
                error: function(xhr, status, error) {
                    console.log(error);
                }
            });
        });
    </script>
@endpush
