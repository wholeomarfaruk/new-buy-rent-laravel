@extends('admin.layouts.app')
@section('title', 'Admin - Agencies')
@section('admin.content')
    <section class="flex justify-between items-center">
        <h1 class="text-4xl font-semibold text-[#575757] justify-self-start">Login / Register</h1>
        <a href="#"
            class="px-8 py-3 text-base font-semibold bg-primary hover:bg-primaryHover justify-self-end text-white text-[20px] rounded-lg">Save</a>
    </section>
    <section class="mt-10">
        <div class="rounded-lg p-10 bg-white w-[80%]">
            <div class="p-4 bg-[#F2F2F2] ">
                <h1 class="text-base text-[#575757] font-semibold">Login Banner</h1>
                <div id="loginbanerimgpreview"
                    style="{{ $website->where('key', 'login-loginbanner-img')->first()?->value == '' ? 'display: none;' : '' }} ">
                    <img src="{{ asset($website->where('key', 'login-loginbanner-img')->first()?->value) }}" alt="">

                    <div class="status"></div>
                </div>
                <div
                    class="border-2 border-dashed border-[#d3d3d3] py-10 justify-center w-full flex flex-col items-center rounded-xl mt-6 bg-white">
                    <label for="imageUpload-loginbanner"
                        class="cursor-pointer flex justify-center items-center w-[174px] h-[49px] bg-primary text-white rounded-lg">
                        Upload Image
                    </label>
                    <input type="file" id="imageUpload-loginbanner" style="display: none;"
                        accept="image/png, image/jpeg, image/jpg">
                    <p class="mt-3">Click here to change the banner image on home</p>
                    <p class="mt-2">Sizes: 1440px x 1155px & supports png, jpg</p>
                </div>
            </div>
        </div>
        <div class="rounded-lg p-10 bg-white w-[80%] mt-4">
            <div class="p-4 bg-[#F2F2F2]  ">
                <h1 class="text-base text-[#575757] font-semibold">Register Top Banner</h1>
                <div id="registertopbannerimgpreview"
                    style="{{ $website->where('key', 'register-topbanner-img')->first()?->value == '' ? 'display: none;' : '' }} ">
                    <img src="{{ asset($website->where('key', 'register-topbanner-img')->first()?->value) }}" alt="">

                    <div class="status"></div>
                </div>
                <div
                    class="border-2 border-dashed border-[#d3d3d3] py-10 justify-center w-full flex flex-col items-center rounded-xl mt-6 bg-white">
                    <label for="imageUpload-registertopbanner"
                        class="cursor-pointer flex justify-center items-center w-[174px] h-[49px] bg-primary text-white rounded-lg">
                        Upload Image
                    </label>
                    <input type="file" id="imageUpload-registertopbanner" style="display: none;"
                        accept="image/png, image/jpeg, image/jpg">
                    <p class="mt-3">Click here to change the banner image on home</p>
                    <p class="mt-2">supports png, jpg, mp4</p>
                </div>
            </div>
        </div>
        <div class="rounded-lg p-10 bg-white w-[80%] mt-4">
            <div class="p-4 bg-[#F2F2F2] ">
                <h1 class="text-base text-[#575757] font-semibold">Register Side Banner</h1>
                <div id="registersidebannerimgpreview"
                style="{{ $website->where('key', 'register-sidebanner-img')->first()?->value == '' ? 'display: none;' : '' }} ">
                <img src="{{ asset($website->where('key', 'register-sidebanner-img')->first()?->value) }}" alt="">

                <div class="status"></div>
            </div>
                <div
                    class="border-2 border-dashed border-[#d3d3d3] py-10 justify-center w-full flex flex-col items-center rounded-xl mt-6 bg-white">
                    <label for="imageUpload-sidebanner"
                        class="cursor-pointer flex justify-center items-center w-[174px] h-[49px] bg-primary text-white rounded-lg">
                        Upload Image
                    </label>
                    <input type="file" id="imageUpload-sidebanner" style="display: none;"
                        accept="image/png, image/jpeg, image/jpg">
                    <p class="mt-3">Click here to change the banner image on home</p>
                    <p class="mt-2">supports png, jpg, mp4</p>
                </div>
            </div>
        </div>
    </section>
@endsection
@push('scripts')
    <script>

        $('#imageUpload-loginbanner').change(function() {

            var reader = new FileReader();
            reader.onload = function(e) {
                $('#loginbanerimgpreview img').attr('src', e.target.result);
                $('#loginbanerimgpreview').show();
            };
            reader.readAsDataURL(this.files[0]);
         


            const formData = new FormData();
            formData.append('image', this.files[0]);

            $.ajax({
                url: '{{ route('admin.website.image.update', ['id' => $website->where('key', 'login-loginbanner-img')->first()?->id]) }}',
                type: 'POST',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                data: formData,
                contentType: false,
                processData: false,
                success: function(response) {
                    console.log(response);
                    
                        Swal.fire({
                            toast: true,
                            position: "top-end",
                            icon: "success",
                            title: "Image Uploaded",
                            showConfirmButton: false,
                            timer: 3000,
                            timerProgressBar: true
                        });


                },
                error: function(xhr, status, error) {
                    console.log(error);
                       Swal.fire({
                            toast: true,
                            position: "top-end",
                            icon: "error",
                            title: "Image not uploaded",
                            showConfirmButton: false,
                            timer: 3000,
                            timerProgressBar: true
                        });

                }

            });
        });

        //register top banner
        $('#imageUpload-registertopbanner').change(function() {

            var reader = new FileReader();
            reader.onload = function(e) {
                $('#registertopbannerimgpreview img').attr('src', e.target.result);
                $('#registertopbannerimgpreview').show();
            };
            reader.readAsDataURL(this.files[0]);
    

            const formData = new FormData();
            formData.append('image', this.files[0]);

            $.ajax({
                url: '{{ route('admin.website.image.update', ['id' => $website->where('key', 'register-topbanner-img')->first()?->id]) }}',
                type: 'POST',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                data: formData,
                contentType: false,
                processData: false,
                success: function(response) {
                    console.log(response);
                           Swal.fire({
                            toast: true,
                            position: "top-end",
                            icon: "success",
                            title: "Image Uploaded",
                            showConfirmButton: false,
                            timer: 3000,
                            timerProgressBar: true
                        });
                },
                error: function(xhr, status, error) {
                    console.log(error);
                      Swal.fire({
                            toast: true,
                            position: "top-end",
                            icon: "error",
                            title: "Image not uploaded",
                            showConfirmButton: false,
                            timer: 3000,
                            timerProgressBar: true
                        });
                }

            });
        });
        //register side banner
        $('#imageUpload-sidebanner').change(function() {

            var reader = new FileReader();
            reader.onload = function(e) {
                $('#registersidebannerimgpreview img').attr('src', e.target.result);
                $('#registersidebannerimgpreview').show();
            };
            reader.readAsDataURL(this.files[0]);
        


            const formData = new FormData();
            formData.append('image', this.files[0]);

            $.ajax({
                url: '{{ route('admin.website.image.update', ['id' => $website->where('key', 'register-sidebanner-img')->first()?->id]) }}',
                type: 'POST',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                data: formData,
                contentType: false,
                processData: false,
                success: function(response) {
                    console.log(response);
                          Swal.fire({
                            toast: true,
                            position: "top-end",
                            icon: "success",
                            title: "Image Uploaded",
                            showConfirmButton: false,
                            timer: 3000,
                            timerProgressBar: true
                        });
                },
                error: function(xhr, status, error) {
                    console.log(error);
                      Swal.fire({
                            toast: true,
                            position: "top-end",
                            icon: "error",
                            title: "Image not uploaded",
                            showConfirmButton: false,
                            timer: 3000,
                            timerProgressBar: true
                        });
                }

            });
        });


   </script>
@endpush
