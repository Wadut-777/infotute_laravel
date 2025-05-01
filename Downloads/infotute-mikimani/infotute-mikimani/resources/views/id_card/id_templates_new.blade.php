@extends('layouts_new.master')
@section('custom-style')
    <style>
        .card {
            height: 350px;
        }
    </style>
@endsection
@section('main-content')
    <div class="container-fluid">
        <div class="box top-header top-header-favorit bg-warning mb-1" style="position: relative;  padding: 5px;">
            <div class="row">
                <div class="col-7">
                    <div class="author-thumb" style="float: left; margin-right: 10px;">
                        <img src="../new_UI/images/linkSubject.svg" class="img-fluid me-1 w-50" alt="" style="margin-left: 30px" />
                    </div>
                    <div class="author-content" >
                        <a href="javascript:void(0);" class="h3 author-name">All Id Card Template</a>
                        <div class="country">INFOTUTE |  School Management System</div>
                    </div>

                </div>
                <div class="col-5">
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{route("dashboard")}}">Home</a></li>
                                <li class="breadcrumb-item"><a href="#">Id Card</a></li>
                                <li class="breadcrumb-item active" aria-current="page">All Id Card Template</li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
        @include('layouts.messages')
            <div id="idDivBlock" style="margin-top: 1%">
                <div class="box">
                    <div class="box-body">
                        <div align="right">
                    @can('id-card-write')
                        @if(!in_array('id-card-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                            <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#templateModal">Add New Id Template</button>
                        @endif
                    @endcan
                        </div>
                        <table class="table table-bordered table-hover nowrap margin-top-10 w-p100  search_functions">
                            <thead class="bg-secondary" style="text-align: center">
                            <tr>
                                <td>sl</td>
                                <td>Name</td>
                                <td>Width</td>
                                <td>height</td>
                                <td>Applies To</td>
                                <td>Action(s)</td>
                            </tr>
                            </thead>
                            <tbody style="text-align: center">
                            @foreach($allTemplates as $index=>$singleTemplate)
                                <tr>
                                    <td>{{++$index}}</td>
                                    <td>{{$singleTemplate->id_name}}</td>
                                    <td>{{$singleTemplate->width}}</td>
                                    <td>{{$singleTemplate->height}}</td>
                                    <td>{{$singleTemplate->id_for}}</td>
                                    <td>
                                        <a class="tooltip-toggle" data-tooltip="View" href="{{route('view-id-template',[Hashids::encode($singleTemplate->id)])}}"><i class="glyphicon glyphicon-eye-open" style="color: #1bafec;">
                                            </i></a>&nbsp;
                                        @can('id-card-write')
                                            @if(!in_array('id-card-write', \Illuminate\Support\Facades\Session::get('block_permissions')))

                                                <a class="tooltip-toggle" data-tooltip="Edit"><i class="ti ti-pencil" style="color: #bd22bd" @click="retrieveTempDetail('{{Hashids::encode($singleTemplate->id)}}')" data-bs-toggle="modal" data-bs-target="#editTemplateModal"></i></a>&nbsp;
                                                <a class="tooltip-toggle" data-tooltip="Edit Template" href="{{route('edit-id-template',[Hashids::encode($singleTemplate->id)])}}"><i class="glyphicon glyphicon-th-list" style="color: #44fc72"></i></a>&nbsp;
                                            @endif
                                        @endcan

                                        <a class="tooltip-toggle" data-tooltip="Users" href="{{route('all-template-users',[Hashids::encode($singleTemplate->id)])}}"><i class="glyphicon glyphicon-user" style="color: #047d65"></i></a>&nbsp;
                                        @can('id-card-write')
                                            @if(!in_array('id-card-write', \Illuminate\Support\Facades\Session::get('block_permissions')))

                                                <a class="tooltip-toggle" data-tooltip="Delete"><i class="glyphicon glyphicon-trash deleteFeesType" style="color: red;"
                                                   data-content="{{Hashids::encode($singleTemplate->id)}}"></i></a>
                                            @endif
                                        @endcan
                                    </td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>


                    <!-- Save Modal -->
                <div class="modal fade" id="templateModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" style="margin-top: 5%">
                    <div class="modal-dialog" role="document">
                        <div class="modal-content">
                            <form action="{{'save-id-template'}}" method="post" enctype="multipart/form-data">
                                @csrf
                                <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                                    <h5 class="modal-title col-12 text-center" id="exampleModalLabel" style="color: black">New Id Template</h5>
                                    <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <div class="form-group">
                                        <label class="text-success form-label" for="tempName">Name</label>
                                        <input type="text" class="form-control" id="tempName" name="tempName" placeholder="Template Name" required>
                                    </div>
                                    <div class="form-group">
                                        <label class="text-success form-label" for="tempWidth">Width(in)</label>
                                        <input type="text" class="form-control" @keypress="onlyNumber" id="tempWidth" name="tempWidth" placeholder="Template Width" required>
                                    </div>
                                    <div class="form-group">
                                        <label class="text-success form-label" for="tempHeight">Height(in)</label>
                                        <input type="text" class="form-control" @keypress="onlyNumber" id="tempHeight" name="tempHeight" placeholder="Template Height" required>
                                    </div>
                                    <div class="form-group">
                                        <label class="text-success form-label" for="tempFor">ID For</label>
                                        <select name="tempFor" id="tempFor" class="form-control" required>
                                            <option value="" hidden selected>select</option>
                                            <option value="student">Student</option>
                                            <option value="teacher">Teacher</option>
                                            <option value="other">Other</option>
                                            <option value="tc">TC</option>
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <label class="text-success form-label" for="temp_background">Template Background</label>
                                        <input type="file" name="temp_background" id="temp_background" class="form-control" required>
                                    </div>
                                </div>
                                <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                <div class="modal-footer">
                                    <button type="submit" class="btn btn-primary">save</button>
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                {{--Edit Modal--}}
                <div class="modal fade" id="editTemplateModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" style="margin-top: 5%">
                    <div class="modal-dialog" role="document">
                        <div class="modal-content">
                            <form action="{{'update-id-template'}}" method="post">
                                @csrf
                                @method('PATCH')
                                <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                                    <h5 class="modal-title col-12 text-center" id="exampleModalLabel" style="color: black">Edit Id Template</h5>
                                    <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <div class="form-group">
                                        <label class="text-success form-label" for="tempName">Name</label>
                                        <input type="text" class="form-control" id="tempName" name="tempName" v-model="temName" placeholder="Template Name" required>
                                    </div>
                                    <div class="form-group">
                                        <label class="text-success form-label" for="tempWidth">Width(in)</label>
                                        <input type="text" class="form-control" id="tempWidth" @keypress="onlyNumber" v-model="temWidth" name="tempWidth" placeholder="Template Width" required>
                                    </div>
                                    <div class="form-group">
                                        <label class="text-success form-label" for="tempHeight">Height(in)</label>
                                        <input type="text" class="form-control" id="tempHeight" @keypress="onlyNumber" v-model="temHeight" name="tempHeight" placeholder="Template Height" required>
                                    </div>
                                </div>
                                <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                <div class="modal-footer">
                                    <input type="hidden" name="temId" v-model="temId">
                                    <button type="submit" class="btn btn-primary">update</button>
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                {{--<datatable :columns="columns" :data="rows"></datatable>--}}
            </div>

    </div>
@endsection
@section('custom-script')
    <script>
        $(document).ready(function () {
            Vue.use(VuejsDatatable);
            let idDiv = new Vue({
                el : '#idDivBlock',
                components:{
                    VuejsDatatable
                },
                data () {
                    return {
                        temId      :  "",
                        temName    :  "",
                        temWidth   :  "",
                        temHeight  :  "",

                        columns: [
                            {label: 'id', field: 'id'},
                            {label: 'Username', field: 'user.username', headerClass: 'class-in-header second-class'},
                            {label: 'First Name', field: 'user.firstName'},
                            {label: 'Last Name', field: 'user.lastName'},
                            {label: 'Email', field: 'user.email'},
                        ],
                        rows: [
                            {
                                id: 1,
                                user: {
                                    username: "dprice1",
                                    firstName: "Daniel",
                                    lastName: "Price",
                                    email: "dprice0@blogs.com"
                                },
                            },
                            {
                                id: 2,
                                user: {
                                    username: "dprice2",
                                    firstName: "Daniel",
                                    lastName: "Price",
                                    email: "dprice0@blogs.com"
                                },
                            },
                            {
                                id: 3,
                                user: {
                                    username: "dprice3",
                                    firstName: "Daniel",
                                    lastName: "Price",
                                    email: "dprice0@blogs.com"
                                },
                            }
                        ]
                    }
                },
                methods: {
                    onlyNumber ($event) {
                        //console.log($event.keyCode); //keyCodes value
                        let keyCode = ($event.keyCode ? $event.keyCode : $event.which);
                        if ((keyCode < 48 || keyCode > 57) && keyCode !== 46) { // 46 is dot
                            $event.preventDefault();
                        }
                    },

                    retrieveTempDetail($tid){
                        console.log($tid);
                        idDiv.temId =   $tid;
                        axios({
                        method   : 'get',
                        url      : '{{route('get-temp-detail')}}',
                        params   : {
                            idCardId    :  $tid
                        },
                    })
                        .then(function (response) {
                            idDiv.temName    =   response.data.temDetail.id_name;
                            idDiv.temWidth   =   response.data.temDetail.width;
                            idDiv.temHeight  =   response.data.temDetail.height;
                        })
                        .catch(function (error) {
                            console.log(error);
                        });
                    }

                },
                mounted(){
                    /*axios({
                        method   : 'get',
                        url      : '{{route('all-element')}}',
                        params   : {
                            idCardId    :  3
                        },
                    })
                        .then(function (response) {
                            idDiv.elements=response.data.allIdElements;
                            console.log(idDiv.elements);
                        })
                        .catch(function (error) {
                            console.log(error);
                        });*/
                },
                computed: {

                }
            });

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
            catch (err) {
                console.log('catch data table error : all-classes');
                console.log(err.message);
            }

        });
    </script>
@endsection
