@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<form action="{{ route('rolesPerm.banner_slider.store') }}" method="POST" enctype="multipart/form-data">
    @csrf

    {{-- 🔥 Top Sliders (Multiple) --}}
    <h3>Top Sliders</h3>
    <div id="sliders-container">
        <div class="slider-item">
            <label>Image:</label>
            <input type="file" name="sliders[0][image]">
            <label>Title:</label>
            <input type="text" name="sliders[0][title]">
            <label>Description:</label>
            <textarea name="sliders[0][description]"></textarea>
        </div>
    </div>
    <button type="button" id="add-slider">Add Another Slider</button>

    {{-- 🔥 Existing Sliders --}}
    <h4>Existing Sliders</h4>
    <ul>
        @foreach($sliders as $slider)
            <li>
                <img src="{{ asset('storage/'.$slider->image_path) }}" width="100">
                {{ $slider->title }}
                <form action="{{ route('sliders.destroy', $slider) }}" method="POST" style="display:inline;">
                    @csrf @method('DELETE')
                    <button class="btn btn-danger btn-sm" onclick="return confirm('Delete this slider?')">Delete</button>
                </form>
            </li>
        @endforeach
    </ul>

    <hr>

    {{-- 🔥 Middle Banner --}}
    <h3>Middle Banner</h3>
    <input type="file" name="middle_banner">
    @if($middleBanner)
        <img src="{{ asset('storage/'.$middleBanner->image_path) }}" width="200">
    @endif

    <hr>

    {{-- 🔥 Join Us Banner --}}
    <h3>Join Us Banner</h3>
    <input type="file" name="join_us_banner">
    @if($joinUsBanner)
        <img src="{{ asset('storage/'.$joinUsBanner->image_path) }}" width="200">
    @endif

    <hr>

    <button type="submit" class="btn btn-success">Save All</button>
</form>

{{-- 🔥 Add slider JS --}}
<script>
    let sliderIndex = 1;
    document.getElementById('add-slider').addEventListener('click', function() {
        const container = document.getElementById('sliders-container');
        const html = `
            <div class="slider-item">
                <label>Image:</label>
                <input type="file" name="sliders[${sliderIndex}][image]">
                <label>Title:</label>
                <input type="text" name="sliders[${sliderIndex}][title]">
                <label>Description:</label>
                <textarea name="sliders[${sliderIndex}][description]"></textarea>
            </div>
        `;
        container.insertAdjacentHTML('beforeend', html);
        sliderIndex++;
    });
</script>
