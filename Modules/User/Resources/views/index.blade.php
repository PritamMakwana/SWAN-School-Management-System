@section('title', 'Users')
@extends('admin.layouts.app')
@section('content')
@push('styles')
<link href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.12/cropper.css" rel="stylesheet" type="text/css" />
@endpush
<div class="row mb-2 mb-xl-3">
    <div class="col-auto d-none d-sm-block">
        <h3>{{$type === 'tutor' ? "Teacher" : "Parents"}}'s List</h3>
        <hr>
    </div>
</div>

<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title">All Users</h5>
            </div>
            <div class="card-body">
                <table id="datatables-reponsive" class="table table-bordered table-striped" style="width:100%">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Full Name</th>
                            <th>E-Mail</th>
                            <th>{{ucfirst($type)}} Id </th>
                            <th>Mobile Number</th>
                            <th>Created At</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>

                        @foreach ($users as $k => $user)
                        <tr>
                            <td>{{ $user['id'] }}</td>
                            <td>{{ $user['name'] }}</td>
                            <td>{{ $user['email'] }}</td>
                            <td>{{ $user->userDetails->identification_id ?? null }}</td>
                            <td>{{ $user['phone_number'] ?? 'N/A' }}</td>
                            <td>{{ date('Y-m-d H:i:s A', $user['created_at']->getTimestamp()) }}</td>
                            @if($type === 'tutor')
                            <td>

                                <a href="{{route("user.turor.view", ["id"=> $user['id']])}}"> <i class="fas fa-eye"
                                        title="View Details"></i></a>
                            </td>
                            @else
                            <td>
                                <a href="{{route("user.parent.view", ["id"=> $user['id']])}}"> <i class="fas fa-eye"
                                        title="View Details"></i></a>
                            </td>
                            @endif
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
@push('scripts')
<script src="{{ asset('js/commonHelper.js') }}"></script>
@endpush
