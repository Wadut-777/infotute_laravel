<div class="row">
<div class="">
    <div class="d-flex flex-column flex-md-row flex-lg-row flex-xl-column">
        <div class="box-body bg-white text-dark m-1">
            <div class="w-200 ms-auto me-auto h-200 rounded-circle" style="background-color:white;">
                <div class="w-200 h-200 p-2">
                    <img class="rounded-circle" style="width:100%; height:100%;" src="{{$studentDetails['photo']}}" alt="">
                </div>
            </div>
            <div class="d-flex flex-column text-center mt-2">
                <div>
                    <span class="d-none d-sm-inline d-xl-none fw-bold"> {{$studentDetails['first_name']}} {{$studentDetails['middle_name']}} {{$studentDetails['last_name']}} </span>
                    <span class="d-none d-xl-inline fw-bold" style="font-size:1.5vw;"> {{$studentDetails['first_name']}} {{$studentDetails['middle_name']}} {{$studentDetails['last_name']}} </span>
                </div>
                <div>
                    <span style="color:#7b2cbf;" class="fs-5 fst-italic fw-bold">{{$studentDetails['class_name']}} ({{$studentDetails['section_name']}}) </span>
                </div>
                <div>
                    <span style="color:#7b2cbf;" class="fs-5 fw-bold">Unique ID {{$studentDetails['id_no']}} </span>
                </div>
            </div>
            <div class="d-flex flex-row mt-2 justify-content-center">
                <div class="border border-light p-2 rounded-3">
                    <a type="button" class="" data-bs-toggle="modal" data-bs-target="#modal-alerts">
                        <i class="fa fa-bell-o fs-4"></i>
                    </a>
                </div>
            </div>
        </div>
        <div class="box-body bg-white text-dark m-1">
            <div class="box-header pt-0 pb-0">
                <h4 class="box-title fw-bold">Father Details</h4>
            </div>
            <div class="d-flex flex-column mt-3">
                @if ($parent_image!=null)
                <div class="w-200 ms-auto me-auto h-200 rounded-circle">
                    <img class="rounded-circle" src="{{$parent_image['father_image']}}" style="width:80%; height:80%;" alt="">
                </div>
                @else
                    <div class="w-200 ms-auto me-auto h-200 rounded-circle">
                        <img class="rounded-circle" src="" style="width:80%; height:80%;" alt="">
                    </div>
                @endif
                @php $uid  =  \App\Login::where(['user_id' => $studentDetails['parents']['id'], 'user_type' => 'parent'])->first();  @endphp
                <div class="d-flex flex-column">
                    <span class="fs-5 fw-bold">{{$studentDetails['parents']['father_name']}}</span>
                    <span class="fs-5 fw-bold">Uid: {{$uid->unique_id}} </span>
                    <span>
							<i class="fa fa-mobile"></i> {{$studentDetails['parents']['mobile']}}
						</span>
                    <span>
							<i class="fa fa-paper-plane-o"></i> {{$studentDetails['parents']['email']}}
						</span>
                </div>
            </div>
        </div>
        <div class="box-body bg-white text-dark m-1">
            <div class="box-header pt-0 pb-0">
                <h4 class="box-title fw-bold">Mother Details</h4>
            </div>
            <div class="d-flex flex-column mt-3">
                @if ($parent_image!=null)
                <div class="w-200 ms-auto me-auto h-200 rounded-circle">
                    <img class="rounded-circle" src="{{$parent_image['mother_image']}}" style="width:80%; height:80%;" alt="">
                </div>
                @else
                    <div class="w-200 ms-auto me-auto h-200 rounded-circle">
                        <img class="rounded-circle" src="" style="width:80%; height:80%;" alt="">
                    </div>
                @endif
                <div class="d-flex flex-column">
                    <span class="fs-5 fw-bold"> {{$studentDetails['parents']['mother_name']}}</span>
                    {{--<span class="fs-6 text-mute"> Service </span>--}}
                    <span>
							<i class="fa fa-mobile"></i> {{$studentDetails['parents']['mobile']}}
						</span>
                    <span>
							<i class="fa fa-paper-plane-o"></i> {{$studentDetails['parents']['email']}}
						</span>
                </div>
            </div>
        </div>
    </div>


</div>

</div>

