@section('title', isset($page) ? 'Edit Page' : 'Create Page')
@extends('admin.layouts.app')
@section('content')

    <div class="row mb-2 mb-xl-3">
        <div class="col-auto d-none d-sm-block">
            <h3>{{ isset($page) ? 'Edit' : 'Create' }} page</h3>
            <hr>
        </div>
        <div class="col-auto ms-auto text-end mt-n1">
            <a href="{{ route('pages.index') }}" class="btn btn-primary ">
                <i class="fas fa-arrow-left"></i> Back
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">
            <div class="card shadow-sm rounded-lg mb-4">
                <div class="card-header bg-primary text-white">
                    <h4 class="card-title mb-0 text-white">{{ isset($page) ? 'Edit' : 'Create' }} Page</h4>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <form action="{{ isset($page) ? route('pages.update', $page) : route('pages.store') }}"
                            method="POST">
                            @csrf
                            @if (isset($page))
                                @method('PUT')
                            @endif
                            <div class="mb-3">
                                <label class="mt-1 fs-6"><b>Title</b></label>
                                <input class="form-control" type="text" name="title"
                                    value="{{ old('title', $page->title ?? '') }}">

                                <label class="mt-3 fs-6"><b>Description</b></label>
                                <textarea class="form-control ckeditor" name="description">{{ old('description', $page->description ?? '') }}</textarea>
                            </div>
                            <button class="btn btn-primary " type="submit">{{ isset($page) ? 'Update' : 'Add' }}
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="https://cdn.ckeditor.com/4.20.0/standard/ckeditor.js"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            CKEDITOR.replace('description');
        });
        document.addEventListener("DOMContentLoaded", function() {
            const interval = setInterval(() => {
                const apiAlert = document.querySelector('.cke_notification_warning');
                if (apiAlert) {
                    apiAlert.style.display = 'none';
                    clearInterval(interval);
                }
            }, 100);
        });
    </script>
@endpush
