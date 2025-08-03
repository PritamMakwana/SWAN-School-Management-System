@extends('admin.layouts.app')
@section('title', __('configurations::lang.name'))
@section('content')
<div class="app-main__inner">
    <div class="row mb-2 mb-xl-3">
        <div class="col-auto d-none d-sm-block">
            <h3>{{__('global-lang.configurations')}}</h3>
            <hr>
        </div>
    </div>
    <form action="{{route('configurations.save')}}" method="post" enctype="multipart/form-data">
        @csrf
        <div class="row ">
            <div class="col-md-12">
                <!-- configurations -->
                @include('configurations::configurations.config')
                <div class="divider">
                </div>

                <!-- footer configurations -->
                @include('configurations::footer.footer-config')
            </div>
        </div>
    </form>
</div>
@endsection
