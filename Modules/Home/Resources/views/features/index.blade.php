@section('title', 'Features')
@extends('admin.layouts.app')
@section('content')

    <div class="row mb-2 mb-xl-3">
        <div class="col-auto d-none d-sm-block">
            <h3>Features</h3>
            <hr>
        </div>
        <div class="col-auto ms-auto text-end mt-n1">
            <a href="#" data-bs-toggle="modal" data-bs-target="#createFeature" class="btn btn-primary">
                <i class="fa fa-plus" aria-hidden="true"></i> Create Feature
            </a>
        </div>
    </div>
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title">Features</h5>
                </div>
                <div class="card-body">
                    <table id="datatables-reponsive" class="table table-bordered table-striped" style="width:100%">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Title</th>
                                <th>Image</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($features as $items)
                                <tr>
                                    <td>{{ $items['id'] }}</td>
                                    <td>{{ $items['title'] }}</td>
                                    <td>
                                        <a href="{{ $items['image'] }}" target="_blank">
                                            <img src="{{ $items['image'] }}" alt="{{ $items['title'] }}" width="50"
                                                height="50">
                                        </a>
                                    </td>
                                    <td>
                                        <a class="edit-feature btn btn-primary btn-sm" href="javascript:void(0)"
                                            id="{{ $items['id'] }}">
                                            <i class="fa fa-fw" aria-hidden="true" title="Edit Feature"></i>
                                        </a>
                                        <a class="delete-record btn btn-danger btn-sm" href="javascript:void(0)"
                                            id="{{ $items['id'] }}">
                                            <i class="fa fa-fw" aria-hidden="true" title="Delete Feature"></i>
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

    <!-- Create Feature Modal -->
    <div class="modal fade" id="createFeature" tabindex="-1" aria-labelledby="createFeatureLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="createFeatureLabel">Create Feature</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form method="POST" action="{{ route('features.store') }}" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body">
                        <div class="row">
                            <div class="form-group">
                                <label class="form-label" for="create-title">Title <span
                                        class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="create-title" name="title"
                                    placeholder="Enter Title" required />
                            </div>
                            <div class="form-group">
                                <label class="form-label" for="create-description">Description</label>
                                <textarea type="text" class="form-control" id="create-description" name="description" placeholder="Enter Description"
                                    rows="6" maxlength="200"></textarea>
                                    <small class="form-text text-muted">Maximum 200 characters allowed.</small>
                            </div>
                            <div class="form-group">
                                <label class="form-label" for="feature-image">Feature Image <span
                                        class="text-danger">*</span></label>
                                <input type="file" class="form-control image" id="feature-image" name="image"
                                    placeholder="Select Feature Image" required
                                    onchange="previewImage(this, 'create-image-preview')" />
                                @error('image')
                                    <div class="alert alert-danger">{{ $message }}</div>
                                @enderror
                                <small class="form-text text-muted">Recommended image size: 100px by 100px.</small>
                            </div>
                            <div class="mb-3 col-md-4 mt-4 create-image-preview d-none">
                                <img width="50" height="50">
                            </div>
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
    <!-- Create Feature Modal End -->

    <!-- Update Feature Modal -->
    <div class="modal fade" id="updateFeature" tabindex="-1" aria-labelledby="updateFeatureLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="updateFeatureLabel">Update Feature</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="update-form" enctype="multipart/form-data" method="post">
                    @csrf
                    @method('PUT')
                    <input id="feature-id" name="id" value="" hidden>
                    <div class="modal-body">
                        <div class="row">
                            <div class="form-group">
                                <label class="form-label" for="update-title">Title <span
                                        class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="update-title" name="title"
                                    placeholder="Enter Title" required />
                            </div>
                            <div class="form-group">
                                <label class="form-label" for="update-description">Description</label>
                                <textarea type="text" class="form-control" id="update-description" name="description"
                                    placeholder="Enter Description" rows="6" maxlength="200"></textarea>
                                    <small class="form-text text-muted">Maximum 200 characters allowed.</small>
                            </div>
                            <div class="form-group">
                                <label class="form-label" for="update-feature-image">Feature Image <span
                                        class="text-danger">*</span></label>
                                <input type="file" class="form-control image" id="update-feature-image"
                                    name="image" placeholder="Select Feature Image"
                                    onchange="previewImage(this, 'update-image-preview')" />
                                @error('image')
                                    <div class="alert alert-danger">{{ $message }}</div>
                                @enderror
                                <small class="form-text text-muted">Recommended image size: 100px by 100px.</small>
                            </div>

                            <div class="mb-3 col-md-4 mt-4 update-image-preview d-none">
                                <img width="50" height="50">
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Update</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- Update Feature Modal End -->

    <!-- Crop Image Modal -->
    <div class="modal" id="modal" tabindex="-2">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Crop Image</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-center">
                    <div class="img-container">
                        <div class="row">
                            <div class="col-md-8">
                                <img id="image">
                            </div>
                            <div class="col-md-4">
                                <div class="preview"></div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"
                        id="undoCrop">Cancel</button>
                    <button type="button" class="btn btn-primary" id="crop">Crop</button>
                </div>
            </div>
        </div>
    </div>
    <!-- Crop Image Modal End -->
@endsection

@push('scripts')
    <script>
        $(document).on('click', '.edit-feature', function() {
            let id = $(this).attr('id');
            let url = '{{ route('features.edit', ':id') }}';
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
                    $('.update-image-preview').removeClass('d-none');
                    $('.update-image-preview img').attr('src', data.image);

                    let updateUrl = '{{ route('features.update', ':id') }}';
                    updateUrl = updateUrl.replace(':id', data.id);
                    $('#update-form').attr('action', updateUrl);
                    $('#updateFeature').modal('show');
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
            let url = '{{ route('features.destroy', ':id') }}';
            url = url.replace(':id', id);
            deleteAjaxRequest(url, 'DELETE');
        });
    </script>
    <script src="{{ asset('js/commonHelper.js') }}"></script>
    <script src="{{ asset('js/sweetalert.min.js') }}"></script>
    <script src="{{ asset('js/axios.min.js') }}"></script>
@endpush
