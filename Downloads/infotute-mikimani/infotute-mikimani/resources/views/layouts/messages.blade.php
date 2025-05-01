<div class="container-fluid">
    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible ">
            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="alert" aria-label="Close" style="background-color: white; border-radius: 100%;">
                </button>
            </div>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
   {{-- @if(session('success'))
        --}}{{--<div class="container h-100 d-flex justify-content-center">--}}{{--
         <div class="alert alert-success alert-dismissible">
             <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                 <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="alert" aria-label="Close" style="background-color: white; border-radius: 100%;">
                 </button>
             </div>
             {{session('success')}}
         </div>
        --}}{{--</div>--}}{{--
        @endif
    @if(session('error'))
        --}}{{--<div class="container h-100 d-flex justify-content-center">--}}{{--
        <div class="alert alert-danger alert-dismissible">
            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="alert" aria-label="Close" style="background-color: white; border-radius: 100%;">
                </button>
            </div>
            {{session('error')}}
        </div>
        --}}{{--</div>--}}{{--
    @endif

    @if(session('fail'))
        --}}{{--<div class="container h-100 d-flex justify-content-center">--}}{{--
        <div class="alert alert-danger alert-dismissible">
            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="alert" aria-label="Close" style="background-color: white; border-radius: 100%;">
                </button>
            </div>
            {{session('fail')}}
        </div>
        --}}{{--</div>--}}{{--
    @endif--}}
</div>


