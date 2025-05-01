@extends('layouts.master1')
@section('custom-style')
    <style>
        .card {
            height: 350px;
        }
    </style>
@endsection
@section('main-content')
    <div class="container-fluid">
        @include('layouts.messages')
            <div id="idDivBlock" style="margin-top: 1%">
                <div class="card" style="margin-top: 1%;height: auto">
                    <div class="card-header">
                        <div class="row">
                            <div class="col-md-10">All Id Card Template</div>
                            <div class="col-md-2" align="right">
                                @can('id-card-write')
                                    @if(!in_array('id-card-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                        <button class="btn btn-primary" data-toggle="modal" data-target="#templateModal">Add New Id Template</button>
                                    @endif
                                @endcan
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <table class="table data-table" style="width:100%">
                            <thead class="thead-dark">
                            <tr>
                                <td>sl</td>
                                <td>Name</td>
                                <td>Width</td>
                                <td>height</td>
                                <td>Applies To</td>
                                <td>Action(s)</td>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($allTemplates as $index=>$singleTemplate)
                                <tr>
                                    <td>{{++$index}}</td>
                                    <td>{{$singleTemplate->id_name}}</td>
                                    <td>{{$singleTemplate->width}}</td>
                                    <td>{{$singleTemplate->height}}</td>
                                    <td>{{$singleTemplate->id_for}}</td>
                                    <td>
                                        <a href="{{route('view-id-template',[Hashids::encode($singleTemplate->id)])}}"><i class="fa fa-eye" style="color: blue;">
                                            </i></a>
                                        @can('id-card-write')
                                            @if(!in_array('id-card-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                |
                                                <i class="fa fa-edit" style="color: blue;" @click="retrieveTempDetail('{{Hashids::encode($singleTemplate->id)}}')" data-toggle="modal" data-target="#editTemplateModal"></i> |
                                                <a href="{{route('edit-id-template',[Hashids::encode($singleTemplate->id)])}}"><i class="fas fa-list" style="color: #0000ff;"></i></a>
                                            @endif
                                        @endcan
                                        |
                                        <a href="{{route('all-template-users',[Hashids::encode($singleTemplate->id)])}}"><i class="fa fa-user" style="color: #047d65"></i></a>
                                        @can('id-card-write')
                                            @if(!in_array('id-card-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                |
                                                <i class="fa fa-trash deleteFeesType" style="color: red;"
                                                   data-content="{{Hashids::encode($singleTemplate->id)}}"></i>
                                            @endif
                                        @endcan
                                    </td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="card-footer"></div>
                </div>

                <!-- Save Modal -->
                <div class="modal fade" id="templateModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" style="margin-top: 5%">
                    <div class="modal-dialog" role="document">
                        <div class="modal-content">
                            <form action="{{'save-id-template'}}" method="post" enctype="multipart/form-data">
                                @csrf
                                <div class="modal-header">
                                    <h5 class="modal-title" id="exampleModalLabel">New Id Template</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <div class="form-group">
                                        <label for="tempName">Name</label>
                                        <input type="text" class="form-control" id="tempName" name="tempName" placeholder="Template Name" required>
                                    </div>
                                    <div class="form-group">
                                        <label for="tempWidth">Width(in)</label>
                                        <input type="text" class="form-control" @keypress="onlyNumber" id="tempWidth" name="tempWidth" placeholder="Template Width" required>
                                    </div>
                                    <div class="form-group">
                                        <label for="tempHeight">Height(in)</label>
                                        <input type="text" class="form-control" @keypress="onlyNumber" id="tempHeight" name="tempHeight" placeholder="Template Height" required>
                                    </div>
                                    <div class="form-group">
                                        <label for="tempFor">ID For</label>
                                        <select name="tempFor" id="tempFor" class="form-control" required>
                                            <option value="" hidden selected>select</option>
                                            <option value="student">Student</option>
                                            <option value="teacher">Teacher</option>
                                            <option value="other">Other</option>
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <label for="temp_background">Template Background</label>
                                        <input type="file" name="temp_background" id="temp_background" class="form-control" required>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="submit" class="btn btn-primary">save</button>
                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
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
                                <div class="modal-header">
                                    <h5 class="modal-title" id="exampleModalLabel">Edit Id Template</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <div class="form-group">
                                        <label for="tempName">Name</label>
                                        <input type="text" class="form-control" id="tempName" name="tempName" v-model="temName" placeholder="Template Name" required>
                                    </div>
                                    <div class="form-group">
                                        <label for="tempWidth">Width(in)</label>
                                        <input type="text" class="form-control" id="tempWidth" @keypress="onlyNumber" v-model="temWidth" name="tempWidth" placeholder="Template Width" required>
                                    </div>
                                    <div class="form-group">
                                        <label for="tempHeight">Height(in)</label>
                                        <input type="text" class="form-control" id="tempHeight" @keypress="onlyNumber" v-model="temHeight" name="tempHeight" placeholder="Template Height" required>
                                    </div>

                                </div>
                                <div class="modal-footer">
                                    <input type="hidden" name="temId" v-model="temId">
                                    <button type="submit" class="btn btn-primary">update</button>
                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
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
