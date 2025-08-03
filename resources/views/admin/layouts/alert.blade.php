@if ($message = Session::get('success'))
<div class="position-fixed top-0 end-0 p-3 alert-z-index">
    <div id="liveToast" class="toast hide text-white bg-primary  border-0" role="alert" aria-live="assertive"
        aria-atomic="true">
        <div class="d-flex">
            <div class="toast-body">
                {{ $message }}
            </div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"
                aria-label="Close"></button>
        </div>
    </div>
</div>
@endif

@if ($message = Session::get('error'))
<div class="position-fixed top-0 end-0 p-3 alert-z-index">
    <div id="liveToast" class="toast hide text-white bg-danger  border-0" role="alert" aria-live="assertive"
        aria-atomic="true">
        <div class="d-flex">
            <div class="toast-body">
                {{ $message }}
            </div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"
                aria-label="Close"></button>
        </div>
    </div>
</div>
@endif
