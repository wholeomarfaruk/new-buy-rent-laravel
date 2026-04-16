@foreach ($properties as $property)
    <x-property-card-lg :property="$property" />
@endforeach
