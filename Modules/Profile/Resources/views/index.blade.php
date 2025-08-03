@section('title', 'Profile')
@extends('admin.layouts.app')
@section('content')
@push('styles')
<link href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.12/cropper.css" rel="stylesheet" type="text/css" />
@endpush
<div class="row mb-2 mb-xl-3">
    <div class="col-auto d-none d-sm-block">
        <h3>Profile</h3>
        <hr>
    </div>
</div>
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title">Update Profile</h5>
            </div>
            <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data">
                @csrf
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label" for="name">Full Name: <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="name" name="name" placeholder="Enter Full Name"
                            value="{{ $user['name'] }}" required="">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label" for="email">E-Mail: <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="email" name="email"
                            placeholder="Enter E-Mail Address" value="{{ $user['email'] }}" required="">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label" for="phone">Phone Number: <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="phone" name="phone" placeholder="Enter Phone Number"
                            value="{{ $user['phone_number'] }}" required="">
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="row">
                            <label class="form-label" for="profile_image">Profile Image <span
                                class="text-danger">*</span></label>
                        <div class="col-md-8">
                            <input type="file" name="profile_image" class="form-control image" id="userImage">
                        </div>
                        <div class="col-md-4">
                            <img class="img-fluid rounded-circle" width="200" height="200"
                                src="{{ $user['profile_pic'] }}">
                        </div>
                        </div>
                    </div>
                </div>
            
                <button type="submit" class="btn btn-primary">Update</button>
              
            </div>
        </div>
    </div>
</div>

</form>
<div class="modal" id="modal" tabindex="-1">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Crop Image</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center">
                <div class="row">
                    <div class="col-md-8">
                        <div class="img-container">
                            <img id="image">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="preview"></div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" id="undoCrop">Cancel</button>
                <button type="button" class="btn btn-primary" id="crop">Crop</button>
            </div>
        </div>
    </div>
</div>
@endsection
@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.12/cropper.js"></script>
<script>
    var bs_modal = $('#modal');
    var image = document.getElementById('image');
    var cropper, reader, file;
    $("body").on("change", ".image", function (e) {
        var files = e.target.files;
        var done = function (url) {
            image.src = url;
            bs_modal.modal('show');
        };
        if (files && files.length > 0) {
            file = files[0];
            if (URL) {
                done(URL.createObjectURL(file));
            } else if (FileReader) {
                reader = new FileReader();
                reader.onload = function (e) {
                    done(reader.result);
                };
                reader.readAsDataURL(file);
            }
        }
    });
    bs_modal.on('shown.bs.modal', function () {
        cropper = new Cropper(image, {
            viewMode: 1,
            preview: '.preview',
            autoCropArea: 1,
        });
    }).on('hidden.bs.modal', function () {
        cropper.destroy();
        cropper = null;
    });

    $("#crop").click(function () {
        canvas = cropper.getCroppedCanvas({
            width: 160,
            height: 160,
        });
        canvas.toBlob(function (blob) {
            url = URL.createObjectURL(blob);
            var inputImage = document.getElementById("userImage");
            let data = blob;
            let file = new File([data], "cropped.jpeg", {
                type: "image/jpeg",
                lastModified: new Date().getTime()
            });
            let container = new DataTransfer();
            container.items.add(file);
            inputImage.files = container.files;
            bs_modal.modal('hide');
        });
    });
    $("#undoCrop").click(function () {
        document.getElementById("userImage").setAttribute('value', null);
    });

</script>
@endpush
