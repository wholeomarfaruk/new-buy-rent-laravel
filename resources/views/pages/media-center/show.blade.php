@extends('layouts.app')

@section('title', $media->seo_title ?: $media->short_title)
@section('meta_description', $media->meta_description ?: $media->short_description)

@section('content')

<section class="relative text-center text-white lg:h-[244px] h-auto bg-cover bg-center" style="background-image: url('{{ asset('uploads/media/' . $media->image) }}');height:500px;";">
    <div class="absolute inset-0 bg-black opacity-60"></div>
        <div class="relative z-10 flex flex-col h-full">
            <div class="mt-[70px] lg:mb-0 mb-5 container  items-start justify-start sm:text-left">
               
               <div class="absolute inset-0 flex flex-col items-start justify-end px-4">
                    
               
               <div class="mt-[70px] lg:mb-0 mb-5 container  items-start justify-start sm:text-left">
                <h1 class="lg:text-[40px] xl:text-[56px] md:w-[80%] w-full sm:text-[30px] text-[21px] font-bold lg:leading-[57px] leading-normal rtl:text-right">
                    
                                                         @php
                                $locale = app()->getLocale();
                                $short_description = match ($locale) {
                                    'ar' =>  $media->arabic_short_description,
                                    'so' =>  $media->somali_short_description,
                                    default => $media->short_description ?? '',
                                };

                                 $short_title = match ($locale) {
                                    'ar' =>  $media->arabic_short_title,
                                    'so' =>  $media->somali_short_title,
                                    default => $media->short_title ?? '',
                                };


                            @endphp
                            {{ $short_title }}</h1>
                <p class="text-base text-secondary font-normal">{{ __('translation.published') }}: {{ \Carbon\Carbon::parse($media->created_at)->format('d/m/Y') }}</p>
            </div>
            
        
                </div>


            </div>
        </div>   
</section>
    @php
        $locale = app()->getLocale();
        $content = match ($locale) {
            'ar' =>  $media->arabic_content,
            'so' =>  $media->somali_content,
            default => $media->content ?? '',
        };
    @endphp
@php
        $locale = app()->getLocale();
        $content_label = match ($locale) {
            'ar' =>  'محتوى',
            'so' =>  'nuxurka',
            default => 'Description' ?? '',
        };
    @endphp

<!-- <section class="container mt-14">
   
</section> -->
<section class="mt-14 container">

     <!-- <h1 class="text-[32px] text-primary font-bold mt-2">{{ $content_label }}</h1> -->
    <?php echo $short_description; ?> 
</section>    
<section class="mt-14 container">
@php
        $locale = app()->getLocale();
        $content_label = match ($locale) {
            'ar' =>  'محتوى',
            'so' =>  'nuxurka',
            default => 'Content' ?? '',
        };
    @endphp
    <!-- <h1 class="text-[32px] text-primary font-bold mt-2">{{ $content_label }}</h1> -->



</section>
<section class="mt-14 container mb-14">

<div class="mt-6"><?php echo $content; ?> </div>

</section>


@endsection