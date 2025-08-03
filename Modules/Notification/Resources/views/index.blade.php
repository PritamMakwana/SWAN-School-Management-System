@section('title', 'Notification')
@extends('admin.layouts.app')
@section('content')

    <div class="row mb-2 mb-xl-3">
        <div class="col-auto d-none d-sm-block">
            <h3>Notification</h3>
            <hr>
        </div>
        <div class="col-auto ms-auto text-end mt-n1">
            <a href="#" data-bs-toggle="modal" data-bs-target="#addNotification" class="btn btn-primary">
                <i class="fa fa-plus" aria-hidden="true"></i> Add Notification
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title">Notification</h5>
                </div>
                <div class="card-body">
                    <table id="datatables-reponsive" class="table table-bordered table-striped" style="width:100%">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Type</th>
                                <th>Title</th>
                                <th>Description</th>
                                <th>Link</th>
                                <th>Image</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($notifications as $items)
                                <tr>
                                    <td>{{ $items['id'] }}</td>
                                    <td>{{ $items['type'] }}</td>
                                    <td>{{ $items['title'] }}</td>
                                    <td>{{ $items['description'] }}</td>
                                    <td>{{ $items['link'] }}</td>
                                    <td>
                                        @if ($items->image)
                                            <img src="{{ $items->image }}" alt="{{ $items->title }}" width="100"
                                                height="100">
                                        @else
                                            <p class="text-secondary">No Image</p>
                                        @endif
                                    </td>
                                    <td>
                                        <a class="edit-notification btn btn-primary btn-sm" href="javascript:void(0)"
                                            id="{{ $items['id'] }}">
                                            <i class="fa fa-fw" aria-hidden="true" title="Edit Notification"></i>
                                        </a>
                                        <a class="delete-record btn btn-danger btn-sm" href="javascript:void(0)"
                                            id="{{ $items['id'] }}">
                                            <i class="fa fa-fw" aria-hidden="true" title="Delete Notification"></i>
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

    <!-- Create Notification Modal -->
    <div class="modal fade" id="addNotification" tabindex="-1" aria-labelledby="addNotificationLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addNotificationLabel">Add Notification</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form method="POST" action="{{ route('admin.notification.store') }}" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body">
                        <div class="row">
                            <div class="form-group">
                                <label class="form-label">Type</label>
                                <select class="form-control" name="type">
                                    <option value="" selected disabled>Select Type</option>
                                    <option value="parent">Parent</option>
                                    <option value="tutor">Tutor</option>
                                </select>
                                @error('type')
                                    <span class="text-danger">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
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
                                <label class="form-label">Description</label>
                                <textarea class="form-control" name="description" placeholder="Enter Description"></textarea>
                                @error('description')
                                    <span class="text-danger">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label class="form-label">Link</label>
                                <input type="text" class="form-control" name="link" placeholder="Enter Link" />
                                @error('link')
                                    <span class="text-danger">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label>Image Upload</label>
                                <input type="file" class="form-control" name="image" accept="image/*">
                                <small class="form-text text-muted">Recommended Image size: 100px by 100px.</small>
                                @error('image')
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
    <!-- Create Notification Modal End -->

    <!-- Update Notification Modal -->
    <div class="modal fade" id="updateNotification" tabindex="-1" aria-labelledby="updateNotificationLabel"
        aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="updateNotificationLabel">Update Notification</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="update-form" enctype="multipart/form-data" method="post">
                    @csrf
                    <input id="notification-id" name="id" value="" hidden>
                    <div class="modal-body">
                        <div class="row">
                            <div class="form-group">
                                <label class="form-label">Title</label>
                                <input type="text" class="form-control" id="notification-title" name="update_title"
                                    placeholder="Enter Title" />
                                @error('title')
                                    <span class="text-danger">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label class="form-label">Description</label>
                                <textarea class="form-control" id="notification-description" name="update_description"
                                    placeholder="Enter Description"></textarea>
                                @error('description')
                                    <span class="text-danger">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label class="form-label">Link</label>
                                <input type="text" class="form-control" id="notification-link" name="update_link"
                                    placeholder="Enter Link" />
                                @error('update_link')
                                    <span class="text-danger">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label>Image Upload</label>
                                <input type="file" class="form-control" name="update_image" accept="image/*">
                                <small class="form-text text-muted">Recommended Image size: 100px by 100px.</small>
                                @error('update_image')
                                    <span class="text-danger">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                            <div class="mt-3" id="notification-preview">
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
    <!-- Update Notification Modal End -->
@endsection

@push('scripts')
    <script>
        $(document).ready(function() {
            @if ($errors->has('title') || $errors->has('description') || $errors->has('link') || $errors->has('image'))
                $('#addNotification').modal('show');
            @endif
        });


        $(document).on('click', '.edit-notification', function() {

            let id = $(this).attr('id');
            let url = '{{ route('admin.notification.edit', ':id') }}';
            url = url.replace(':id', id);
            $.ajax({
                type: "get",
                url: url,
                data: {
                    '_token': $('input[name="csrf-token"]').val()
                },
                success: function(data) {
                    $('#notification-id').val(data.id);
                    $('#notification-title').val(data.title);
                    $('#notification-description').val(data.description);
                    $('#notification-link').val(data.link);
                    if (data.image) {
                        $('#notification-preview').html('<img src="' + data.image +
                            '" alt="Avatar" width="150" />');
                    } else {
                        $('#notification-preview').html('<p class="text-secondary">No Avatar</p>');
                    }

                    let updateUrl = '{{ route('admin.notification.update', ':id') }}';
                    updateUrl = updateUrl.replace(':id', data.id);
                    $('#update-form').attr('action', updateUrl);
                    $('#updateNotification').modal('show');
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
            let url = '{{ route('admin.notification.delete', ':id') }}';
            url = url.replace(':id', id);
            deleteAjaxRequest(url, 'DELETE');
        });
    </script>
    <script src="{{ asset('js/commonHelper.js') }}"></script>
@endpush
