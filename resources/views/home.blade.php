@section('title', 'Dashboard')
@extends('admin.layouts.app')
@section('content')
<div class="row mb-2 mb-xl-3">
    <div class="col-auto d-none d-sm-block">
        <h3>Dashboard</h3>
    </div>
</div>

    {{-- @csrf
    <div class="card">
        <div class="card-body">
            <div class="row">
                <div class="col-md-4 mb-2">
                    <select id="year_sorting" class="form-control" name="year">
                        <option selected disabled>SORT BY YEAR</option>
                        <option value="all">ALL</option>
                     
                        <option>2023-2024</option>
                      
                    </select>
                </div>
             
                <div class="col-md-4 mb-2">
                    <select id="group_sorting" class="form-control" name="group_id">
                        <option selected disabled>SORT BY GROUP</option>
                        <option value="all">ALL</option>
                     
                        <option>Test</option>
                     
                    </select>
                </div>
                
              
                <div class="col-md-4 mb-2">
                    <select id="unit_sorting" class="form-control" name="unit_id">
                        <option selected disabled>SORT BY UNIT</option>
                        <option value="all">ALL</option>
                    
                        <option>Test</option>
                      
                    </select>
                </div>
                
            </div>
        </div>
    </div>
</form>
<div class="card-body">
    <div class="row">
        <div class="col-sm-6 col-xl-3">
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col mt-0">
                            <h5 class="card-title">Certificate A Submissions</h5>
                        </div>
                        <div class="col-auto">
                            <div class="stat text-primary">
                                <i class="align-middle" data-feather="file"></i>
                            </div>
                        </div>
                    </div>
                    <h1 class="mt-1 mb-3"></h1>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col mt-0">
                            <h5 class="card-title">Certificate B Submissions</h5>
                        </div>
                        <div class="col-auto">
                            <div class="stat text-primary">
                                <i class="align-middle" data-feather="file"></i>
                            </div>
                        </div>
                    </div>
                    <h1 class="mt-1 mb-3"></h1>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col mt-0">
                            <h5 class="card-title">Certificate C Submissions</h5>
                        </div>
                        <div class="col-auto">
                            <div class="stat text-primary">
                                <i class="align-middle" data-feather="file"></i>
                            </div>
                        </div>
                    </div>
                    <h1 class="mt-1 mb-3"></h1>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col mt-0">
                            <h5 class="card-title">Total Submissions</h5>
                        </div>
                        <div class="col-auto">
                            <div class="stat text-primary">
                                <i class="align-middle" data-feather="file"></i>
                            </div>
                        </div>
                    </div>
                    <h1 class="mt-1 mb-3"></h1>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="card-body">
    <div class="row">
        <div class="col-sm-6 col-xl-3">
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col mt-0">
                            <h5 class="card-title">Certificate A Printed</h5>
                        </div>
                        <div class="col-auto">
                            <div class="stat text-primary">
                                <i class="align-middle" data-feather="file-text"></i>
                            </div>
                        </div>
                    </div>
                    <h1 class="mt-1 mb-3"></h1>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col mt-0">
                            <h5 class="card-title">Certificate B Printed</h5>
                        </div>
                        <div class="col-auto">
                            <div class="stat text-primary">
                                <i class="align-middle" data-feather="file-text"></i>
                            </div>
                        </div>
                    </div>
                    <h1 class="mt-1 mb-3"></h1>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col mt-0">
                            <h5 class="card-title">Certificate C Printed</h5>
                        </div>
                        <div class="col-auto">
                            <div class="stat text-primary">
                                <i class="align-middle" data-feather="file-text"></i>
                            </div>
                        </div>
                    </div>
                    <h1 class="mt-1 mb-3"></h1>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col mt-0">
                            <h5 class="card-title">Total Printed</h5>
                        </div>
                        <div class="col-auto">
                            <div class="stat text-primary">
                                <i class="align-middle" data-feather="file-text"></i>
                            </div>
                        </div>
                    </div>
                    <h1 class="mt-1 mb-3"></h1>
                </div>
            </div>
        </div>
    </div>
</div> --}}
@endsection
@push('scripts')

@endpush