@section('title', 'Reset Certificate Number')
@extends('admin.layouts.app')
@section('content')
<div class="container">
    <div class="card">
        <div class="card-body">
            <div class="card-title">Reset Certificate Number</div>
            <div class="row">
                  <div class="col-md-4">
                        <button class="btn btn-primary cert-a-btn" onclick="resetCertificate('A')">Reset A Certificate Number</button>
                  </div>  
                  <div class="col-md-4">
                        <button class="btn btn-primary cert-b-btn" onclick="resetCertificate('B')">Reset B Certificate Number</button>
                  </div>  
                  <div class="col-md-4">
                        <button class="btn btn-primary cert-c-btn" onclick="resetCertificate('C')">Reset C Certificate Number</button>
                  </div>  
            </div>
        </div>
    </div>
</div>
@endsection
@push('scripts')
<script>
    function resetCertificate(type) {
        if(type == 'A') {
        }
        if(type == 'B') {
            $('.cert-b-btn').text('In Progress ...');
            $('.cert-b-btn').prop('disabled', true);
        }
        if(type == 'C') {
        }
        $.ajax({
            type: 'POST',
            url: "{{ route('regenrate.certificate.number') }}",
            data: {
                _token: $('meta[name="csrf_token"]').attr('content'),
                certificate_type: type,
            },
            success: function(data){
                location.reload();
            }
        })
    }
</script>
@endpush