@extends('admin.layouts.app')

@section('title', 'School')

@section('content')
<div class="row mb-2 mb-xl-3">
    <div class="col-auto d-none d-sm-block">
        <h3>School</h3>
        <hr>
    </div>
    <div class="col-auto ms-auto text-end mt-n1">
        <a href="#" data-bs-toggle="modal" data-bs-target="#addSchool" class="btn btn-primary">
            <i class="fa fa-plus" aria-hidden="true"></i> Add School
        </a>
    </div>
</div>
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title">Schools</h5>
            </div>
            @if ($errors->any())
            @foreach ($errors->all() as $error)
            <div>{{$error}}</div>
            @endforeach
            @endif
            <div class="card-body">
                <table id="datatables-reponsive" class="table table-bordered table-striped" style="width:100%">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Title</th>
                            <th>Description</th>
                            <th>Image</th>
                            <th>Country</th>
                            <th>State</th>
                            <th>City</th>
                            <th>Pincode</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($schools as $school)
                        <tr>
                            <td>{{ $school->id }}</td>
                            <td>{{ $school->title }}</td>
                            <td>{{ $school->description }}</td>
                            <td>
                                @if($school->image)
                                <img src="{{ $school->image }}" alt="{{ $school->title }}" width="100">
                                @else
                                <p class="text-secondary">No Image</p>
                                @endif
                            </td>
                            <td>{{ $school->country }}</td>
                            <td>{{ $school->state }}</td>
                            <td>{{ $school->city }}</td>
                            <td>{{ $school->pincode }}</td>
                            <td>
                                <a class="edit-school btn btn-primary btn-sm" href="javascript:void(0)"
                                    id="{{ $school->id }}">
                                    <i class="fa fa-fw" aria-hidden="true" title="Edit School"></i>
                                </a>
                                <a class="delete-record btn btn-danger btn-sm" href="javascript:void(0)"
                                    id="{{ $school->id }}">
                                    <i class="fa fa-fw" aria-hidden="true" title="Delete School"></i>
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

<!-- Create School Modal -->
<div class="modal fade" id="addSchool" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Create School</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('school.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="title" class="form-label">Title</label>
                        <input type="text" class="form-control" id="title" name="title" placeholder="Title">
                    </div>
                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea class="form-control" id="description" name="description" rows="3"
                            placeholder="Description"></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="country" class="form-label">Country</label>
                        <input type="text" class="form-control" id="country" name="country" placeholder="Country">
                    </div>
                    <div class="mb-3">
                        <label for="state" class="form-label">State</label>
                        <input type="text" class="form-control" id="state" name="state" placeholder="State">
                    </div>
                    <div class="mb-3">
                        <label for="city" class="form-label">City</label>
                        <input type="text" class="form-control" id="city" name="city" placeholder="City">
                    </div>
                    <div class="mb-3">
                        <label for="pincode" class="form-label">Pincode</label>
                        <input type="text" class="form-control" id="pincode" name="pincode" placeholder="Pincode">
                    </div>
                    <div class="mb-3">
                        <label for="image" class="form-label">Image</label>
                        <input type="file" class="form-control" id="image" name="image">
                        <small class="form-text text-muted">Recommended image size: 60px by 60px.</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Save changes</button>
                </div>
            </form>
        </div>
    </div>
</div>
<!-- Create School Modal End -->

<!-- Update School Modal -->
<div class="modal fade" id="updateSchool" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Update School</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="" method="POST" id="update-form" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <input type="hidden" name="feature-id" id="feature-id">
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="update-title" class="form-label">Title</label>
                        <input type="text" class="form-control" id="update-title" name="title" placeholder="Title">
                    </div>
                    <div class="mb-3">
                        <label for="update-description" class="form-label">Description</label>
                        <textarea class="form-control" id="update-description" name="description" rows="3"
                            placeholder="Description"></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="update-country" class="form-label">Country</label>
                        <input type="text" class="form-control" id="update-country" name="country"
                            placeholder="Country">
                    </div>
                    <div class="mb-3">
                        <label for="update-state" class="form-label">State</label>
                        <input type="text" class="form-control" id="update-state" name="state" placeholder="State">
                    </div>
                    <div class="mb-3">
                        <label for="update-city" class="form-label">City</label>
                        <input type="text" class="form-control" id="update-city" name="city" placeholder="City">
                    </div>
                    <div class="mb-3">
                        <label for="update-pincode" class="form-label">Pincode</label>
                        <input type="text" class="form-control" id="update-pincode" name="pincode"
                            placeholder="Pincode">
                    </div>
                    <div class="mb-3">
                        <label for="image" class="form-label">Image</label>
                        <input type="file" class="form-control mb-2" id="image" name="image">
                        <small class="form-text text-muted">Recommended image size: 60px by 60px.</small>
                        <div id="thumbnail-preview"></div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Save changes</button>
                </div>
            </form>
        </div>
    </div>
</div>
<!-- Update School Modal End -->



@endsection

@push('scripts')
<script src="{{ asset('js/commonHelper.js') }}"></script>
<script>
    $(document).on('click', '.edit-school', function() {
        let id = $(this).attr('id');
        let url = '{{ route('school.edit', ':id') }}';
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
                $('#update-country').val(data.country);
                $('#update-state').val(data.state);
                $('#update-city').val(data.city);
                $('#update-pincode').val(data.pincode);

                if (data.image) {
                    $('#thumbnail-preview').html('<img src="' + data.image + '" alt="Image" width="150" />');
                } else {
                    $('#thumbnail-preview').html('<p class="text-secondary">No Image</p>');
                }

                let updateUrl = '{{ route('school.update', ':id') }}';
                updateUrl = updateUrl.replace(':id', data.id);
                $('#update-form').attr('action', updateUrl);
                $('#updateSchool').modal('show');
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
        let url = '{{ route('school.destroy', ':id') }}';
        url = url.replace(':id', id);

        swal({
            title: "Are you sure?",
            text: "Once deleted, you will not be able to recover this data!",
            icon: "warning",
            buttons: true,
            dangerMode: true,
        }).then((willDelete) => {
            if (willDelete) {
                $.ajax({
                    url: url,
                    type: 'DELETE',
                    data: {
                        '_token': $('input[name="_token"]').val()
                    },
                    success: function(result) {
                        location.reload();
                        swal("Poof! The data has been deleted!", {
                            icon: "success",
                        });
                    },
                    error: function(result) {
                        swal("Something went wrong", {
                            icon: "warning",
                        });
                    }
                });
            }
        });
    });
</script>
@endpush
