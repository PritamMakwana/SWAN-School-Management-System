@section('title', 'Manual PDF Generator')
@extends('admin.layouts.app')
@section('content')
<div class="container">
    <div class="card">
        <div class="card-body">
            <div class="row">
                    <div class="col-md-8 d-flex card-title">
                        <input name="certificate_type" value="B" hidden>
                        <select id="group_sorting" name="group_id" class="form-control m-1">
                            <option selected disabled>Sort By Group:</option>
                            <option value="all">All</option>
                            @foreach($groups as $items)
                            <option value="{{ $items['id'] }}">{{ $items['group_name'] }}</option>
                            @endforeach
                        </select>
                        <select name="unit_id"
                            id="unit_sorting" class="form-control m-1">
                            <option selected disabled>Sort By Unit:</option>
                            <option value="all">All</option>
                            @foreach($units as $items)
                            <option value="{{ $items['id'] }}">{{ $items['unit_name'] }}</option>
                            @endforeach
                        </select>
                    </div>
            </div>
            <button class="btn btn-primary get-count" type="button">Get Count</button>
            <button style="display: none;" class="btn btn-danger generate-pdf" type="button">Generate PDF</button>
            <div class="row text-center">
                <span style="display: none;" class="fs-1 fw-bolder text-success total-count">Total Approved Certificated: 0</span>
                <span style="display: none;" class="fs-1 fw-bolder text-danger total-generated">Total Generated: 0</span>
            </div>
        </div>
    </div>
</div>
@endsection
@push('scripts')
<script>
    $('.get-count').click(function(){
        $.ajax({
            type: 'POST',
            url: "{{ route('manual.bpdf.generator.count') }}",
            data: {
                _token: $('meta[name="csrf_token"]').attr('content'),
                certificate_type: 'B',
                group_id: $('#group_sorting').val(),
                unit_id: $('#unit_sorting').val(),
            },
            success: function(data){
                $('.total-count').show();
                $('.total-count').html("Total Approved Certificated: " + data.count);
                $('.generate-pdf').show();
            }
        })
    });
    $('.generate-pdf').click(function(){
        $('#group_sorting').prop('readonly', true);
        $('#unit_sorting').prop('readonly', true);
        $.ajax({
            type: 'POST',
            url: "{{ route('manual.bpdf.generator.generate') }}",
            data: {
                _token: $('meta[name="csrf_token"]').attr('content'),
                certificate_type: 'B',
                group_id: $('#group_sorting').val(),
                unit_id: $('#unit_sorting').val(),
            },
            success: function(data){
                console.log(data);
                $('#group_sorting').prop('readonly', false);
                $('#unit_sorting').prop('readonly', false);
            }
        })
    });
</script>
@endpush