@section('title', 'Home Sliders')
@extends('admin.layouts.app')
@section('content')

    <div class="row mb-2 mb-xl-3">
        <div class="col-auto d-none d-sm-block">
            <h3>Home Sliders</h3>
            <hr>
        </div>
        <div class="col-auto ms-auto text-end mt-n1">
            <a href="#" data-bs-toggle="modal" data-bs-target="#createSlider" class="btn btn-primary">
                <i class="fa fa-plus" aria-hidden="true"></i> Create Slider
            </a>
        </div>
    </div>
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title">Home Sliders</h5>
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
                            @foreach ($homeSliders as $items)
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
                                        <a class="edit-slider btn btn-primary btn-sm" href="javascript:void(0)"
                                            id="{{ $items['id'] }}">
                                            <i class="fa fa-fw" aria-hidden="true" title="Edit Slider"></i>
                                        </a>
                                        <a class="delete-record btn btn-danger btn-sm" href="javascript:void(0)"
                                            id="{{ $items['id'] }}">
                                            <i class="fa fa-fw" aria-hidden="true" title="Delete Slider"></i>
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

    <!-- Create Slider Modal -->
    <div class="modal fade" id="createSlider" tabindex="-1" aria-labelledby="createSliderLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="createSliderLabel">Create Slider</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form method="POST" action="{{ route('home.sliders.store') }}" enctype="multipart/form-data">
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
                                <label class="form-label" for="slider-image">Slider Image <span
                                        class="text-danger">*</span></label>
                                <input type="file" class="form-control image" id="slider-image" name="image"
                                    placeholder="Select Slider Image" required
                                    onchange="previewImage(this, 'create-image-preview')" />
                                @error('image')
                                    <div class="alert alert-danger">{{ $message }}</div>
                                @enderror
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
    <!-- Create Slider Modal End -->

    <!-- Update Slider Modal -->
    <div class="modal fade" id="updateSlider" tabindex="-1" aria-labelledby="updateSliderLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="updateSliderLabel">Update Slider</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="update-slider-form" enctype="multipart/form-data" method="post">
                    @csrf
                    @method('PUT')
                    <input id="slider-Id" name="id" value="" hidden>
                    <div class="modal-body">
                        <div class="row">
                            <div class="form-group">
                                <label class="form-label" for="update-title">Title <span
                                        class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="update-title" name="title"
                                    placeholder="Enter Title" required />
                            </div>
                            <div class="form-group">
                                <label class="form-label" for="update-slider-image">Slider Image <span
                                        class="text-danger">*</span></label>
                                <input type="file" class="form-control image" id="update-slider-image" name="image"
                                    placeholder="Select Slider Image"
                                    onchange="previewImage(this, 'update-image-preview')" />
                                @error('image')
                                    <div class="alert alert-danger">{{ $message }}</div>
                                @enderror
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
    <!-- Update Slider Modal End -->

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
        $(document).on('click', '.edit-slider', function() {
            let id = $(this).attr('id');
            let url = '{{ route('home.sliders.edit', ':id') }}';
            url = url.replace(':id', id);
            $.ajax({
                type: "get",
                url: url,
                data: {
                    '_token': $('input[name="csrf-token"]').val()
                },
                success: function(data) {
                    $('#slider-Id').val(data.id);
                    $('#update-title').val(data.title);
                    $('.update-image-preview').removeClass('d-none');
                    $('.update-image-preview img').attr('src', data.image);

                    let updateUrl = '{{ route('home.sliders.update', ':id') }}';
                    updateUrl = updateUrl.replace(':id', data.id);
                    $('#update-slider-form').attr('action', updateUrl);
                    $('#updateSlider').modal('show');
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
            let url = '{{ route('home.sliders.destroy', ':id') }}';
            url = url.replace(':id', id);
            deleteAjaxRequest(url, 'DELETE');
        });
    </script>
    <script src="{{ asset('js/commonHelper.js') }}"></script>
    <script src="{{ asset('js/sweetalert.min.js') }}"></script>
    <script src="{{ asset('js/axios.min.js') }}"></script>
@endpush

