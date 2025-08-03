@section('title', 'Pages')
@extends('admin.layouts.app')
@section('content')

    <div class="row mb-2 mb-xl-3">
        <div class="col-auto d-none d-sm-block">
            <h3>Pages</h3>
            <hr>
        </div>
        <div class="col-auto ms-auto text-end mt-n1">
            <a href="{{ route('pages.create') }}" class="btn btn-primary">
                <i class="fa fa-plus me-1" aria-hidden="true"></i>Create New Page
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title">Pages</h5>
                </div>
                <div class="card-body">
                    <table id="datatables-reponsive" class="table table-bordered table-striped" style="width:100%">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Title</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($pages as $page)
                                <tr>
                                    <td>{{ $page['id'] }}</td>
                                    <td>{{ $page['title'] }}</td>
                                    <td>
                                        <a class="btn btn-primary btn-sm" href="{{ route('pages.edit', $page) }}">
                                            <i class="fa fa-fw" aria-hidden="true" title="Edit"></i>
                                        </a>
                                        <form action="{{ route('pages.destroy', $page) }}" method="POST"
                                            style="display: inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-danger btn-sm" type="submit">
                                                <i class="fa fa-fw" aria-hidden="true" title="Delete"></i></button>
                                        </form>
                                    </td>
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
    <script>
        $(document).ready(function() {
            $('#datatables-reponsive').DataTable({
                responsive: true,
                autoWidth: false,
                language: {
                    search: "Search:",
                    lengthMenu: "Show _MENU_ entries",
                    info: "Showing _START_ to _END_ of _TOTAL_ entries",
                    paginate: {
                        previous: "Previous",
                        next: "Next"
                    }
                }
            });
        });
    </script>
@endpush
