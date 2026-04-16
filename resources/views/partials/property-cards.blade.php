<div class="w-full mt-8 homepageproperties">
    <div id="properties-container" class="grid 2xl:grid-cols-5 lg:grid-cols-4 md:grid-cols-3 sm:grid-cols-2 grid-cols-1 gap-5">
        @foreach ($properties as $property)
            <x-property-card :property="$property" section="browse"></x-property-card>
        @endforeach
    </div>

    <!-- AJAX Pagination -->
    <div id="properties-pagination-home">
        {{ $properties->links('vendor.pagination.simple-buttons') }}
    </div>
</div>
