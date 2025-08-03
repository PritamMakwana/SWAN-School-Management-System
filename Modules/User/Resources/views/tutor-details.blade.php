@extends('admin.layouts.app')

@section('title', 'Tutor Details')

@section('content')

<div class="row mb-2 mb-xl-3">
    <div class="col-auto d-none d-sm-block">
        <h3>Teacher's List/Tutor Details</h3>
        <hr>
    </div>
    <div class="col-auto ms-auto text-end mt-n1">
        <a href="{{ route('user.index',['type'=>'teachers']) }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Back
        </a>
    </div>
</div>


<div class="row">
    <!-- First Card: Tutor Basic Details -->
    <div class="col-md-12 mb-4">
        <div class="card shadow-sm rounded-lg">
            <div class="card-header bg-primary text-white">
                <h4 class="card-title mb-0 text-white">Tutor Details</h4>
            </div>
            <div class="card-body">
                <!-- Tutor Photo -->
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

                <!-- Tutor Information -->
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

    <!-- Second Card: Tutor Classes -->
    <div class="col-md-6 mb-4">
        <div class="card shadow-sm rounded-lg">
            <div class="card-header bg-primary text-white">
                <h4 class="card-title mb-0 text-white">Tutor Classes</h4>
            </div>
            <div class="card-body">
                @if($tutorClasses->isEmpty())
                <p class="text-muted">No classes assigned to this tutor.</p>
                @else
                <div class="d-flex flex-wrap">
                    @foreach($tutorClasses as $class)
                    <p class="btn btn-info m-2">{{ $class->division->class_name }}</p>
                    @endforeach
                </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Third Card: Tutor Subjects -->
    <div class="col-md-6 mb-4">
        <div class="card shadow-sm rounded-lg">
            <div class="card-header bg-primary text-white">
                <h4 class="card-title mb-0 text-white">Tutor Subjects</h4>
            </div>
            <div class="card-body">
                @if($tutorSubjects->isEmpty())
                <p class="text-muted">No subjects assigned to this tutor.</p>
                @else
                <div class="d-flex flex-wrap">
                    @foreach($tutorSubjects as $subject)
                    <button class="btn btn-info m-2">{{ $subject->subject->subject_name }}</button>
                    @endforeach
                </div>
                @endif
            </div>
        </div>
    </div>


</div>
@endsection
