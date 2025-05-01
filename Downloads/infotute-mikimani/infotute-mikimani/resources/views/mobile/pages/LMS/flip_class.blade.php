@extends('mobile.mobile-layouts.master')

@section('mobile-custom-css')
    <style>
        .top-right {
            position: absolute;
            top: 14px;
            right: 16px;
        }
        .icon-bar {
            position: fixed;
            top: 75%;
            /*-webkit-transform: translateY(-200%);*/
            /*-ms-transform: translateY(-200%);*/
            /*transform: translateY(100%);*/
            transform: translateX(700%);
        }

    </style>
@endsection

@section('mobile-main-body')
    <!-- Page Content Wrapper-->
    <div class="page-content-wrapper py-3">
        <div class="container">
            <h4>{{$checkSubject->name}} ({{$checkSubject->code}})</h4>

            @foreach($retrieveSubjectSections as $retrieveSingleSubjectSections)
                @php
                    $lecture = 0;
                @endphp
                @foreach($retrieveLectures as $lect)
                    @if($retrieveSingleSubjectSections->id == $lect->lmsSection_id)
                        @php
                            $lecture++;
                        @endphp
                    @endif
                @endforeach
                <div class="card" style="border-radius: 2%; margin-top: 5%" id="lmsSection{{$retrieveSingleSubjectSections->id}}">
                    <div class="card-header" style="background-color: #1a237e">
                        <h4 class="text-white" style="text-align: left">{{$retrieveSingleSubjectSections->title}}
                            <span style="float: right"></span>
                        </h4>
                    </div>

                    <a href="{{route('get-lms-student-flip-class-session',[$sid,$clas,$section,$retrieveSingleSubjectSections->id])}}">
                        <div class="card-body">
                            <p style="text-align: justify">{{$retrieveSingleSubjectSections->objective}}</p>
                            <p>{{$lecture}}&nbsp; Lectures</p>
                            @if(Auth::user()->user_type == 'teacher')
                                <div class="d-flex flex-wrap circle-btn-wrapper" style="float: right">
                                    <a class="btn btn-circle btn-danger" href="#" onclick="deleteSection('{{$retrieveSingleSubjectSections->id}}')">
                                        <i class="fa fa-trash" aria-hidden="true"></i>
                                        {{--                                    <svg width="18" height="18" viewBox="0 0 16 16" class="bi bi-bag-check" fill="currentColor" xmlns="http://www.w3.org/2000/svg">--}}
                                        {{--                                        <path fill-rule="evenodd" d="M8 1a2.5 2.5 0 0 0-2.5 2.5V4h5v-.5A2.5 2.5 0 0 0 8 1zm3.5 3v-.5a3.5 3.5 0 1 0-7 0V4H1v10a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V4h-3.5zM2 5v9a1 1 0 0 0 1 1h10a1 1 0 0 0 1-1V5H2z"/>--}}
                                        {{--                                        <path fill-rule="evenodd" d="M10.854 8.146a.5.5 0 0 1 0 .708l-3 3a.5.5 0 0 1-.708 0l-1.5-1.5a.5.5 0 0 1 .708-.708L7.5 10.793l2.646-2.647a.5.5 0 0 1 .708 0z"/>--}}
                                        {{--                                    </svg>--}}
                                    </a>&nbsp;
                                    <a class="btn btn-circle btn-primary" href="{{route('get-lms-edit-section',[$sid,$clas,$section,$retrieveSingleSubjectSections->id])}}">
                                        <i class="fa fa-edit" aria-hidden="true"></i>
                                        {{--                                    <svg width="18" height="18" viewBox="0 0 16 16" class="bi bi-bookmark-star" fill="currentColor" xmlns="http://www.w3.org/2000/svg">--}}
                                        {{--                                        <path fill-rule="evenodd" d="M2 2a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v13.5a.5.5 0 0 1-.777.416L8 13.101l-5.223 2.815A.5.5 0 0 1 2 15.5V2zm2-1a1 1 0 0 0-1 1v12.566l4.723-2.482a.5.5 0 0 1 .554 0L13 14.566V2a1 1 0 0 0-1-1H4z"/>--}}
                                        {{--                                        <path d="M7.84 4.1a.178.178 0 0 1 .32 0l.634 1.285a.178.178 0 0 0 .134.098l1.42.206c.145.021.204.2.098.303L9.42 6.993a.178.178 0 0 0-.051.158l.242 1.414a.178.178 0 0 1-.258.187l-1.27-.668a.178.178 0 0 0-.165 0l-1.27.668a.178.178 0 0 1-.257-.187l.242-1.414a.178.178 0 0 0-.05-.158l-1.03-1.001a.178.178 0 0 1 .098-.303l1.42-.206a.178.178 0 0 0 .134-.098L7.84 4.1z"/>--}}
                                        {{--                                    </svg>--}}
                                    </a>
                                </div>
                            @endif
                        </div>
                    </a>
                </div>
            @endforeach

            @if(Auth::user()->user_type == 'teacher')
                <div class="icon-bar">
                    <a class="btn btn-circle btn-primary" href="{{route('get-lms-add-section',[$sid,$clas,$section])}}">
                        <svg xmlns="http://www.w3.org/2000/svg" width="25" height="25" fill="currentColor" class="bi bi-plus" viewBox="0 0 16 16">
                            <path d="M8 4a.5.5 0 0 1 .5.5v3h3a.5.5 0 0 1 0 1h-3v3a.5.5 0 0 1-1 0v-3h-3a.5.5 0 0 1 0-1h3v-3A.5.5 0 0 1 8 4z"/>
                        </svg>
                    </a>
                </div>
            @endif
        </div>
    </div>

    <div class="modal fade" id="bootstrapBasicModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title" id="exampleModalLabel">Delete</h6>
                    <button class="btn btn-close p-1 ms-auto" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p class="mb-0">Are you sure?</p>
                    <input type="hidden" name="secId" id="secId">
                </div>
                <div class="modal-footer">
                    <button class="btn btn-sm btn-secondary" type="button" data-bs-dismiss="modal">Cancel</button>
                    <button class="btn btn-sm btn-danger" id="deleteButt" type="button">Delete</button>
                </div>
            </div>
        </div>
    </div>

@endsection


@section('mobile-custom-script')
    <script>
        function deleteSection(secId)
        {
            $('#bootstrapBasicModal').modal('show');
            $('#secId').val(secId);
        }

        $('#deleteButt').on('click',function()
        {
            $('#bootstrapBasicModal').modal('hide');
            console.log($('#secId').val());
            var secId = $('#secId').val();
            $.ajax({
                method   : "DELETE",
                url      : "{{route('delete-lms-section')}}",
                dataType : "json",
                data: {
                    sectionId   : secId,
                    "_token"    : "{{ csrf_token() }}",
                },
                beforeSend: function () {
                    console.log("before")
                },
                success: function (response) {
                    console.log("success");
                    $('#lmsSection'+secId).remove();
                },
                error: function () {
                    console.log("error")
                }
            })


        })


    </script>
@endsection



