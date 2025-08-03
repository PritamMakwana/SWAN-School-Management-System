@section('title', 'Video')
@extends('admin.layouts.app')
@section('content')

<div class="row mb-2 mb-xl-3">
    <div class="col-auto d-none d-sm-block">
        <h3>Video</h3>
        <hr>
    </div>
    <div class="col-auto ms-auto text-end mt-n1">
        <a href="#" data-bs-toggle="modal" data-bs-target="#addvideo" class="btn btn-primary">
            <i class="fa fa-plus" aria-hidden="true"></i> Add Video
        </a>
    </div>
</div>
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title">Videos</h5>
            </div>
            <div class="card-body">
                <table id="datatables-reponsive" class="table table-bordered table-striped" style="width:100%">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Title</th>
                            <th>Description</th>
                            <th>User Type</th>
                            <th>Video</th>
                            <th>Thumbnail</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($videos as $items)
                        <tr>
                            <td>{{ $items['id'] }}</td>
                            <td>{{ $items['title'] }}</td>
                            <td>{{ $items['description'] }}</td>
                            <td>{{ $items['user_type'] }}</td>
                            <td>
                                @if($items->video_file_path)
                                <video width="200" height="200" controls>
                                    <source src="{{ $items['video_file_path'] }}" alt="{{ $items['title'] }}">
                                </video>
                                @elseif($items->video_link)
                                <video width="200" height="200" controls>
                                    <source src="{{ $items['video_link'] }}" alt="{{ $items['title'] }}">
                                </video>
                                @else
                                <p class="text-secondary">No Video</p>
                                @endif
                            </td>
                            <td>
                                @if($items->thumbnail_image)
                                <img src="{{ $items->thumbnail_image }}" alt="{{ $items->title }}" width="100">
                                @else
                                <p class="text-secondary">No Thumbnail</p>
                                @endif
                            </td>
                            <td>
                                <a class="edit-video btn btn-primary btn-sm" href="javascript:void(0)"
                                    id="{{ $items['id'] }}">
                                    <i class="fa fa-fw" aria-hidden="true" title="Edit Video"></i>
                                </a>
                                <a class="delete-record btn btn-danger btn-sm" href="javascript:void(0)"
                                    id="{{ $items['id'] }}">
                                    <i class="fa fa-fw" aria-hidden="true" title="Delete Video"></i>
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Create video Modal -->
<div class="modal fade" id="addvideo" tabindex="-1" aria-labelledby="addvideoLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addvideoLabel">Add Video</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST" action="{{ route('video.store') }}" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="row">
                        <div class="form-group">
                            <label class="form-label" for="create-title">Title</label>
                            <input type="text" class="form-control" id="create-title" name="title"
                                placeholder="Enter Title" />
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="create-description">Description</label>
                            <textarea type="text" class="form-control" id="create-description" name="description"
                                placeholder="Enter Description" rows="6"></textarea>
                        </div>

                        <div class="form-group">
                            <label for="video_file">Upload Video File</label>
                            <input type="file" class="form-control" id="video_file" name="video_file" {{
                                old('video_link') ? 'disabled' : '' }}>
                        </div>
                        <div class="form-group">
                            <label for="video_link">Or Provide Video Link</label>
                            <input type="url" class="form-control" id="video_link" name="video_link"
                                value="{{ old('video_link') }}" {{ old('video_file') ? 'disabled' : '' }}>
                        </div>


                        <div class="form-group">
                            <label for="user_type">Select User Type</label>
                            <select class="form-control" id="user_type" name="user_type">
                                <option value="parent">Parent</option>
                                <option value="tutor">Tutor</option>
                                <option value="guest">Guest</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="thumbnail_image">Upload Thumbnail Image</label>
                            <input type="file" class="form-control" id="thumbnail_image" name="thumbnail_image"
                                accept="image/*">
                            <small class="form-text text-muted">Recommended thumbnail size: 100px by 100px.</small>
                        </div>

                        @if ($errors->has('error'))
                        <div class="alert alert-danger">
                            {{ $errors->first('error') }}
                        </div>
                        @endif
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Create</button>
                </div>
            </form>
        </div>
    </div>
</div>
<!-- Create video Modal End -->

<!-- Update video Modal -->
<div class="modal fade" id="updateVideo" tabindex="-1" aria-labelledby="updateVideoLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="updateVideoLabel">Update Video</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="update-form" enctype="multipart/form-data" method="post">
                @csrf
                @method('PUT')
                <input id="feature-id" name="id" value="" hidden>
                <div class="modal-body">
                    <div class="row">
                        <div class="form-group">
                            <label class="form-label" for="update-title">Title </label>
                            <input type="text" class="form-control" id="update-title" name="title"
                                placeholder="Enter Title" />
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="update-description">Description</label>
                            <textarea type="text" class="form-control" id="update-description" name="description"
                                placeholder="Enter Description" rows="6"></textarea>
                        </div>

                        <div class="form-group">
                            <label for="video_file">Upload Video File</label>
                            <input type="file" class="form-control" id="video_file_update" name="video_file">
                        </div>
                        <div class="form-group">
                            <label for="video_link">Or Provide Video Link</label>
                            <input type="url" class="form-control" id="video_link_update" name="video_link">
                        </div>

                        <div class="form-group">
                            <label for="update-user_type">Select User Type</label>
                            <select class="form-control" id="update-user_type" name="user_type">
                                <option value="parent">Parent</option>
                                <option value="tutor">Tutor</option>
                                <option value="guest">Guest</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="thumbnail_image_update">Upload Thumbnail Image</label>
                            <input type="file" class="form-control" id="thumbnail_image_update" name="thumbnail_image"
                                accept="image/*">
                            <small class="form-text text-muted">Recommended thumbnail size: 100px by 100px.</small>
                        </div>
                        <div class="mt-3" id="thumbnail-preview">
                        </div>



                        @if ($errors->has('error'))
                        <div class="alert alert-danger">
                            {{ $errors->first('error') }}
                        </div>
                        @endif



                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Update</button>
                    </div>
            </form>
        </div>
    </div>
</div>
<!-- Update video Modal End -->
@endsection

@push('scripts')
<script>
    $(document).on('click', '.edit-video', function() {

        $('#video_link_update').prop('disabled', false);
        $('#video_file_update').prop('disabled', false);

            let id = $(this).attr('id');
            let url = '{{ route('video.edit', ':id') }}';
            url = url.replace(':id', id);
            $.ajax({
                type: "get",
                url: url,
                data: {
                    '_token': $('input[name="csrf-token"]').val()
                },
                success: function(data) {
                    $('#feature-id').val(data.id);
                    $('#update-title').val(data.title);
                    $('#update-description').val(data.description);
                    $('#video_link_update').val(data.video_link);
                    $('#update-user_type').val(data.user_type);


                    if(data.video_file_path == "" && data.video_link == ""){
                            $('#video_link_update').prop('disabled', false);
                            $('#video_file_update').prop('disabled', false);
                        }
                    else{
                        if(data.video_file_path == ""){
                            $('#video_file_update').prop('disabled', true);
                        }

                        if(data.video_link == "")
                        {
                            $('#video_link_update').prop('disabled', true);
                        }
                    }

                     // Show existing thumbnail preview
                    if (data.thumbnail_image) {
                         $('#thumbnail-preview').html('<img src="' + data.thumbnail_image + '" alt="Thumbnail" width="150" />');
                    } else {
                        $('#thumbnail-preview').html('<p class="text-secondary">No Thumbnail</p>');
                    }

                    let updateUrl = '{{ route('video.update', ':id') }}';
                    updateUrl = updateUrl.replace(':id', data.id);
                    $('#update-form').attr('action', updateUrl);
                    $('#updateVideo').modal('show');
                },
                error: function(data) {
                    swal("Something went wrong", {
                        icon: "warning",
                    });
                },
            });
        });


        $(document).on('click', '.delete-record', function() {
            let id = $(this).attr('id');
            let url = '{{ route('video.destroy', ':id') }}';
            url = url.replace(':id', id);
            deleteAjaxRequest(url, 'DELETE');
        });

        $('#video_file').change(function() {
            if ($(this).val()) {
                $('#video_link').prop('disabled', true);
            } else {
                $('#video_link').prop('disabled', false);
            }
        });

        $('#video_link').on('input', function() {
            if ($(this).val()) {
                $('#video_file').prop('disabled', true);
            } else {
                $('#video_file').prop('disabled', false);
            }
        });

        $('#video_file_update').change(function() {
            if ($(this).val()) {
                $('#video_link_update').prop('disabled', true);
            } else {
                $('#video_link_update').prop('disabled', false);
            }
        });

        $('#video_link_update').on('input', function() {
            if ($(this).val()) {
                $('#video_file_update').prop('disabled', true);
            } else {
                $('#video_file_update').prop('disabled', false);
            }
        });
</script>
<script src="{{ asset('js/commonHelper.js') }}"></script>
@endpush
