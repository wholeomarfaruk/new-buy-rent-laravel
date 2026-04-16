@extends('admin.layouts.app')
@section('title', 'Admin - Media Blog')
@section('admin.content')
<section>

    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-[#575757] text-4xl font-semibold">Media Blogs</h1>
        </div>
        <div class="flex gap-3">
            <a href="{{ route('admin.media-blog.create') }}" style="border: 2px solid;color: #3F51B5 !important;border-radius: 5px;display: flex;font-size: 16px;font-weight: 700;">
                <button class="w-[110px] h-9" style="font-size:14px">
                    + Add Media
                </button>
            </a>
            <button class="w-[118px] h-[44px] text-sm font-semibold bg-primary hover:bg-primaryHover text-white rounded-lg" id="bulk-delete">Bulk Delete</button>
        </div>
    </div>

    <div class="p-6 bg-white rounded-[6px] mt-12 mb-10">
        <div id="tab-all" class="tab-content-agency">
            <div class="xl:col-span-8 col-span-12 mt-7">
                <div class="overflow-x-auto scroll-bar mt-14">
                    <table class="w-full min-w-[1150px]" id="mediaBlogTable">
                        <thead>
                            <tr>
                                <th><input id="check_all" type="checkbox" class="w-3 h-3"></th>
                                <th>ID</th>
                                <th>IMAGE</th>
                                <th>TITLE</th>
                                <th>DATE</th>
                                <th>ACTIONS</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($mediaBlogs as $media)
                            <tr>
                                <td><input type="checkbox" class="w-3 h-4 row-checkbox" name="selected[]" value="{{ $media->id }}"></td>
                                <td>{{ $media->id }}</td>
                                <td>
                                    <img src="{{ asset('uploads/media/' . $media->image) }}" alt="Media Image" style="width:80px;" class="object-cover rounded">
                                </td>
                                <td>{{ $media->short_title }}</td>
                                <td>{{ $media->created_at->format('d-m-Y') }}</td>
                                <td>
                                    <div class="flex justify-end gap-2">
                                      
                                        <a href="{{ route('admin.media-blog.edit', $media->id) }}" class="text-white">
                                            <i class='bx bx bxs-pencil text-2xl bg-primary hover:bg-primaryHover p-2 rounded-lg'></i>
                                        </a>
                                     
                                            @csrf
                                            @method('DELETE')
                                             <a onclick="deleteItem({{$media->id}})" class="text-white">
                                                <i class="bx bx-trash-alt text-2xl bg-primary hover:bg-primaryHover p-2 rounded-lg"></i>
                                            </a>
                       
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                    @if($mediaBlogs->isEmpty())
                        <p class="text-center text-gray-500 mt-5">No Media Blog entries found.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Include DataTables CSS & JS --}}

<script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script type="text/javascript">
    $(document).ready(function() {
        // Initialize DataTable
        $('#mediaBlogTable').DataTable({
            "order": [[1, "desc"]],
            "columnDefs": [
                { "orderable": false, "targets": [0, 5] }
            ],
            "paging": true,
            "searching": true,
            "lengthChange": true
        });

        // Check All functionality
        $("#check_all").on("click", function() {
            $(".row-checkbox").prop("checked", $(this).prop("checked"));
        });

        // Bulk Delete
        $('#bulk-delete').on('click', function() {
            var selected = $('input.row-checkbox:checked');
            const ids = selected.map((i, el) => $(el).val()).get();

            if(ids.length > 0){
                Swal.fire({
                    title: "Are you sure?",
                    text: "You won't be able to revert this!",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#3085d6",
                    cancelButtonColor: "#d33",
                    confirmButtonText: "Yes, delete it!"
                }).then((result) => {
                    if(result.isConfirmed){
                        fetch("{{ route('admin.media.bulk.delete') }}", {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                                'Content-Type': 'application/json',
                            },
                            body: JSON.stringify({ids: ids})
                        })
                        .then(res => res.json())
                        .then(data => {
                            if(data.success){
                                Swal.fire("Deleted!", "Your files have been deleted.", "success");
                                setTimeout(() => location.reload(), 1500);
                            } else {
                                Swal.fire("Error", "Something went wrong! " + data.message, "error");
                            }
                        })
                        .catch(err => console.error("Error:", err));
                    }
                });
            } else {
                alert("Please select at least one media to delete.");
            }
        });
    });


          function deleteItem(id) {

                Swal.fire({
                    title: "Are you sure?",
                    text: "You won't be able to revert this!",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#3085d6",
                    cancelButtonColor: "#d33",
                    confirmButtonText: "Yes, delete it!"
          
            }).then((result) => {

                if (result.isConfirmed) {

                    var url = "{{ route('admin.media.delete', ':id') }}".replace(':id', id);
                    var form = document.createElement('form');
                    form.action = url;
                    form.method = 'GET';

                    document.body.appendChild(form);
                    form.submit();

                }
            });

        };


</script>
@endsection
