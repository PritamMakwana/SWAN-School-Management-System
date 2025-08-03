@section('title', 'Users')
@extends('admin.layouts.app')
@section('content')

<div class="row mb-2 mb-xl-3">
    <div class="col-auto d-none d-sm-block">
        <h3>Parents's List/Parent Details</h3>
        <hr>
    </div>
    <div class="col-auto ms-auto text-end mt-n1">
        <a href="{{ route('user.index',['type'=>'parents']) }}" class="btn btn-secondary ">
            <i class="fas fa-arrow-left"></i> Back
        </a>
    </div>
</div>

<div class="row">
    <!-- Parent Details Card -->
    <div class="col-md-12">
        <div class="card shadow-sm rounded-lg mb-4">
            <div class="card-header bg-primary text-white">
                <h4 class="card-title mb-0 text-white">Parent Details</h4>
            </div>
            <div class="card-body">
                <!-- Parent Photo -->
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <div class="mr-3">
                        @if($user->userDetails->photo)
                        <img src="{{ $user->userDetails->photo }}" alt="User Photo" class="img-thumbnail"
                            style="width: 100px; height: 100px; object-fit: cover;">
                        @else
                        <img src="https://via.placeholder.com/100" alt="No Photo Available" class="img-thumbnail"
                            style="width: 100px; height: 100px; object-fit: cover;">
                        @endif
                    </div>
                </div>

                <!-- User Information -->
                <div class="row mb-3">
                    <div class="col-md-4">
                        <h6><i class="fas fa-user me-1"></i>User Name</h6>
                        <input type="text" class="form-control" value="{{ $user->name ?? 'N/A' }}" readonly>
                    </div>
                    <div class="col-md-4">
                        <h6><i class="fas fa-inbox"></i> User Email</h6>
                        <input type="text" class="form-control" value="{{ $user->email ?? 'N/A' }}" readonly>
                    </div>
                    <div class="col-md-4">
                        <h6><i class="fas fa-mobile-alt"></i> Mobile Number</h6>
                        <input type="text" class="form-control" value="{{ $user->userDetails->mobile_number ?? 'N/A' }}"
                            readonly>
                    </div>
                </div>

                <!-- Address Information -->
                <div class="row mb-3">
                    <div class="col-md-4">
                        <h6><i class="fas fa-map-marker-alt"></i> State</h6>
                        <input type="text" class="form-control" value="{{ $user->userDetails->state ?? 'N/A' }}"
                            readonly>
                    </div>
                    <div class="col-md-4">
                        <h6><i class="fas fa-city"></i> City</h6>
                        <input type="text" class="form-control" value="{{ $user->userDetails->city ?? 'N/A' }}"
                            readonly>
                    </div>
                    <div class="col-md-4">
                        <h6><i class="fas fa-mail-bulk"></i> Pincode</h6>
                        <input type="text" class="form-control" value="{{ $user->userDetails->pincode ?? 'N/A' }}"
                            readonly>
                    </div>
                </div>

                <!-- Full Address -->
                <div class="mb-3">
                    <h6><i class="fas fa-home"></i> Full Address</h6>
                    <textarea class="form-control" rows="2"
                        readonly>{{ $user->userDetails->full_address ?? 'N/A' }}</textarea>
                </div>
            </div>
        </div>
    </div>

    <!-- Kids and Division Details -->
    <div class="col-md-12 mb-4">
        <div class="card rounded-lg" style="width: 100%;">
            <div class="card-body">
                <h5 class="card-title"> Kid's Details</h5>

                <!-- Table within Card -->
                <table class="table table-sm table-bordered mb-0">
                    <th scope="row" class="w-50">Kid's Name</th>
                    <th scope="row" class="w-50">Division</th>
                    <tbody>
                        @foreach ($kids as $key => $kid)
                        <tr>
                            <td>{{ $kid->student_name }}</td>
                            <td>{{ $kid->divisions->class_name }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>
@endsection
