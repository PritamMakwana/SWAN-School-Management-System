@section('title', 'Avatar')
@extends('admin.layouts.app')
@section('content')

    <div class="row mb-2 mb-xl-3">
        <div class="col-auto d-none d-sm-block">
            <h3>Avatar</h3>
            <hr>
        </div>
        <div class="col-auto ms-auto text-end mt-n1">
            <a href="#" data-bs-toggle="modal" data-bs-target="#addAvatar" class="btn btn-primary">
                <i class="fa fa-plus" aria-hidden="true"></i> Add Avatar
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title">Avatar</h5>
                </div>
                <div class="card-body">
                    <table id="datatables-reponsive" class="table table-bordered table-striped" style="width:100%">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Title</th>
                                <th>Avatar</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($avatars as $items)
                                <tr>
                                    <td>{{ $items['id'] }}</td>
                                    <td>{{ $items['title'] }}</td>
                                    <td>
                                        @if ($items->avatar_image)
                                            <img src="{{ $items->avatar_image }}" alt="{{ $items->title }}" width="100"
                                                height="100">
                                        @else
                                            <p class="text-secondary">No Image</p>
                                        @endif
                                    </td>
                                    <td>
                                        <a class="edit-avatar btn btn-primary btn-sm" href="javascript:void(0)"
                                            id="{{ $items['id'] }}">
                                            <i class="fa fa-fw" aria-hidden="true" title="Edit Avatar"></i>
                                        </a>
                                        <a class="delete-record btn btn-danger btn-sm" href="javascript:void(0)"
                                            id="{{ $items['id'] }}">
                                            <i class="fa fa-fw" aria-hidden="true" title="Delete Avatar"></i>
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

    <!-- Create avatar Modal -->
    <div class="modal fade" id="addAvatar" tabindex="-1" aria-labelledby="addAvatarLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addAvatarLabel">Add Avatar</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form method="POST" action="{{ route('admin.avatar.store') }}" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body">
                        <div class="row">
                            <div class="form-group">
                                <label class="form-label">Title</label>
                                <input type="text" class="form-control" name="title" placeholder="Enter Title" />
                                @error('title')
                                    <span class="text-danger">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label>Avatar Image Upload</label>
                                <input type="file" class="form-control" name="avatar_image" accept="image/*">
                                <small class="form-text text-muted">Recommended Avatar size: 100px by 100px.</small>
                                @error('avatar_image')
                                    <span class="text-danger">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                            @if ($errors->has('error'))
                                <div class="text-danger">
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
    <!-- Create avatar Modal End -->

    <!-- Update Avatar Modal -->
    <div class="modal fade" id="updateAvatar" tabindex="-1" aria-labelledby="updateAvatarLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="updateAvatarLabel">Update Avatar</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="update-form" enctype="multipart/form-data" method="post">
                    @csrf
                    <input id="avatar-id" name="id" value="" hidden>
                    <div class="modal-body">
                        <div class="row">
                            <div class="form-group">
                                <label class="form-label">Title </label>
                                <input type="text" class="form-control" name="update_title" placeholder="Enter Title"
                                    id="avatar-title" />
                            </div>
                            <div class="form-group">
                                <label>Avatar Image Upload</label>
                                <input type="file" class="form-control" name="update_avatar_image" accept="image/*">
                                <small class="form-text text-muted">Recommended Avatar size: 100px by 100px.</small>
                            </div>
                            <div class="mt-3" id="avatar-preview">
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
    <!-- Update Avatar Modal End -->
@endsection

@push('scripts')
    <script>
        $(document).ready(function() {
            @if ($errors->has('title') || $errors->has('avatar_image'))
                $('#addAvatar').modal('show');
            @endif
        });


        $(document).on('click', '.edit-avatar', function() {

            let id = $(this).attr('id');
            let url = '{{ route('admin.avatar.edit', ':id') }}';
            url = url.replace(':id', id);
            $.ajax({
                type: "get",
                url: url,
                data: {
                    '_token': $('input[name="csrf-token"]').val()
                },
                success: function(data) {
                    $('#avatar-id').val(data.id);
                    $('#avatar-title').val(data.title);
                    if (data.avatar_image) {
                        $('#avatar-preview').html('<img src="' + data.avatar_image +
                            '" alt="Avatar" width="150" />');
                    } else {
                        $('#avatar-preview').html('<p class="text-secondary">No Avatar</p>');
                    }

                    let updateUrl = '{{ route('admin.avatar.update', ':id') }}';
                    updateUrl = updateUrl.replace(':id', data.id);
                    $('#update-form').attr('action', updateUrl);
                    $('#updateAvatar').modal('show');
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
            let url = '{{ route('admin.avatar.delete', ':id') }}';
            url = url.replace(':id', id);
            deleteAjaxRequest(url, 'DELETE');
        });
    </script>
    <script src="{{ asset('js/commonHelper.js') }}"></script>
@endpush
