@extends('layouts_new.master')
@section('title')
Subject Category
@endsection

@section('main-content')
    <div class="content-area">
        <div class="container-fluid">
            <div class="box top-header top-header-favorit bg-warning mb-1" style="position: relative;  padding: 5px;">
                <div class="row">
                    <div class="col-7">
                        <div class="author-thumb" style="float: left; margin-right: 10px;">
                            <img src="../new_UI/images/linkSubject.svg" class="img-fluid me-1 w-50" alt="" style="margin-left: 30px" />
                        </div>
                        <div class="author-content" >
                            <a href="javascript:void(0);" class="h3 author-name">Subject Category</a>
                            <div class="country">INFOTUTE |  School Management System</div>
                        </div>

                    </div>
                    <div class="col-5">
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{route("dashboard")}}">Home</a></li>
                                    <li class="breadcrumb-item"><a onclick="history.back()" style="color:#4a5497;  cursor: pointer">Academic</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Subject Category</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card">
                        <div class="box-header without-border mt-0">
                            <div class="row">
                                <div class="col-md-16">
                                    <span class="card-title">Subject Category</span>
                                    <div class="col-md-9" style="float: right">
                                    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalSubCategory" style="margin-left: 80%">+ New Category</button>
                                </div>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="table-responsive">
                                    <table id="subjectTable" class="table table-bordered table-hover nowrap margin-top-10 w-p100  search_functions">
                                        <thead class="bg-secondary" style="text-align: center">
                                        <tr>
                                            <th class="wd-15p">Sl</th>
                                            <th class="wd-15p">Category Name</th>
                                            <th class="wd-15p">Category Code</th>
                                            <th class="wd-25p">Action</th>
                                        </tr>
                                        </thead>
                                        <tbody style="text-align: center">
                                        @foreach($allCategories as $index=>$category)
                                            <tr id="category{{$category->id}}">
                                                <td>{{ ++$index }}</td>
                                                <td>
                                                    <span>{{$category->category_name}}</span>
                                                </td>
                                                <td>
                                                    <span>{{$category->category_short_code}}</span>
                                                </td>

                                                <td>
                                                    {{-- @if(\Carbon\Carbon::parse($holiday->date)->gt(\Carbon\Carbon::now())) --}}
                                                        <i class="fa fa-trash deleteCategory" style="color: #FF0000" data-subcategory="{{$category->id}}"></i>
                                                    {{-- @endif --}}

                                                </td>
                                            </tr>
                                        @endforeach

                                        </tbody>
                                    </table>
                                </div>

                                {{--{!! $calendar->calendar() !!}
                                {!! $calendar->script() !!}--}}


                            </div>
                        </div>
                    </div>

        </div>

        <div class="modal fade" id="modalSubCategory" tabindex="-1" role="dialog"  aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                        <h5 class="modal-title col-12 text-center" style="color: black">Add Subject Category</h5>
                        <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                        </button>
                    </div>
                    <form method="post" action="{{route('save-subject-category')}}">
                        @csrf
                        <div class="modal-body">
                            <div class="row">
                                <div class="col-md-6 col-sm-6">
                                    <div class="form-group">
                                        <label class="text-success form-label">Category Name</label>
                                        <span style="color: #ff0000">*</span>
                                        <input type="text" class="form-control" name="category_name" required value="{{old("category_name")}}" id="category_name" required>
                                    </div>
                                </div>
                                <div class="col-md-6 col-sm-6">
                                    <div class="form-group">
                                        <label class="text-success form-label">Category Code</label>
                                        <span style="color: #ff0000">*</span>
                                        <input type="text" class="form-control" name="category_code" required value="{{old("category_code")}}" id="category_code" required>
                                    </div>
                                </div>

                            </div>
                        </div>
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <div class="modal-footer">
                            <button type="submit" class="btn btn-primary">Save</button>
                            <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
                        </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>


    </div>

        <!-- End Footer-->

@endsection
@section('custom-script')
    <script>
        $(function() {
           {{--/*$('#calendar-{{$calendar->getId()}}').fullCalendar({--}}
           {{--     selectable: true,--}}
           {{--     header: {--}}
           {{--         left: 'prev,next today',--}}
           {{--         center: 'title',--}}
           {{--         right: 'month,agendaWeek,agendaDay'--}}
           {{--     },--}}
           {{--     dayClick: function(date) {--}}
           {{--         alert('clicked ' + date.format());--}}
           {{--     },--}}

           {{-- });*/--}}

           {{-- /*$('#calendar-{{$calendar->getId()}}').fullCalendar({--}}
           {{--     "header":{--}}
           {{--         "left":"prev,next today","center":"title","right":"month,agendaWeek,agendaDay"--}}
           {{--     },--}}
           {{--     "eventLimit":true,--}}
           {{--     "firstday":1,--}}
           {{--     "eventClick":function(event) {--}}
           {{--         if(confirm('Do you want to delete ? ')) {--}}
           {{--             alert(event.id)--}}
           {{--         }},--}}
           {{--     "events":[--}}
           {{--         {"id":"holiday1","title":"Republic Day","allDay":true,"start":"2021-01-26T00:00:00+05:30","end":"2021-01-26T00:00:00+05:30","color":"#FF0000"},--}}
           {{--         {"id":"holiday2","title":"Holiday 1","allDay":true,"start":"2021-02-01T00:00:00+05:30","end":"2021-02-01T00:00:00+05:30","color":"#FF0000"}--}}
           {{--     ]--}}
           {{-- });*/--}}

            try {
                if ($.fn.DataTable !== undefined) {
                    $('.data-table').DataTable({
                        paging: true,
                        searching: true,
                        info: true,
                        lengthChange: true,
                        lengthMenu: [10, 30, 50, 100],
                        columnDefs: [{
                            targets: [0, -1], // column or columns numbers
                            orderable: false // set orderable for selected columns
                        }],
                    });
                }
            }
            catch (err){
                console.log('catch data table error');
                console.log(err.message);
            }

            $(document).on('click','.deleteCategory',function (e) {
                if(confirm("Do you want to delete ? ")){
                    let sub_category_id =   $(this).data('subcategory');
                    console.log(sub_category_id);
                    axios({
                        method  : 'delete',
                        url     : '{{route('delete-subj-category')}}',
                        data  : {
                            sub_category_id   :   sub_category_id
                        },
                    })
                        .then(function (response) {
                            let mydata  =   response.data;
                            if(mydata.status==="success"){
                                $('#category'+sub_category_id).remove();
                                //alert(mydata.message);
                            }
                            if(mydata.status==="error"){
                                alert("Category Already Asigned");
                            }
                            else{
                                //alert("error");
                            }
                        })
                        .catch(function (error) {

                        });
                }

            });
        });
    </script>
@endsection







