
<!-- Flexbox container for aligning the toasts -->
<div aria-live="polite" aria-atomic="true" class="bottom-toast d-flex justify-content-center align-items-center" style="min-height: 200px;">

    @if(session()->has('success'))
    {{--    Success Toast    --}}
    <div  id="toast-success" class="toast toast-success" role="alert" aria-live="assertive" aria-atomic="true" data-autohide="true" data-delay="10000">
        <div class="toast-body">
            <b>Success </b>:
            {{ session('success') }}

            <button type="button" class="ml-2 mt-1 close" data-dismiss="toast" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    </div>
    @endif

    @if(session()->has('fail'))
    {{--    Fail toast    --}}
    <div  id="toast-danger" class="toast toast-danger" role="alert" aria-live="assertive" aria-atomic="true" data-autohide="true" data-delay="20000">
        <div class="toast-body">
            <b>Fail </b>:
            {{ session('fail') }}

            <button type="button" class="ml-2 mt-1 close" data-dismiss="toast" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    </div>
    @endif

    @if($errors->any())
    {{--    Error toast    --}}
    <div  id="toast-alert" class="toast toast-danger" role="alert" aria-live="assertive" aria-atomic="true" data-autohide="true" data-delay="20000">
        <div class="toast-body">

            @foreach($errors->all() as $error)

                @if(count($errors->all()) > 1)
                    <br>
                @endif

                {{ $error }}

            @endforeach

            <button type="button" class="ml-2 mt-1 close" data-dismiss="toast" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    </div>
    @endif

</div>
