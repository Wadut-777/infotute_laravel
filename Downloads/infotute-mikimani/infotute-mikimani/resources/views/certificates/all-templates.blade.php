{{-- Created and Maintain by Abinash Talukdar --}}
@extends('layouts.master1')
@section('title')
    Certificate
@endsection

@section('main-content')

    <div class="">
        @include('layouts.messages')

        <div class="row" style="">
            <div class="col-md-12">
                <div class="card" style="margin-top: 2%">
                    <div class="card-header" style="color: black;background-color: #80bdff">
                        <div class="row">
                            <div class="col-md-6">
                                <span style="font-weight: bold">All Templates</span>
                            </div>
                            <div class="col-md-6" align="right">
                                @can('certificate-write')
                                    @if(!in_array('certificate-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                        <a href="{{route('custom-template')}}"><button style="color: #FFFFFF;margin-top: 2%" id="btnNewTrans" class="btn btn-primary"> + Add New Template</button></a>
                                    @endif
                                @endcan
                            </div>
                        </div>
                    </div>
                    <div class="card-body" style="">
                        <div class="table-responsive">
                <table width="100%" id="dept_list2" class="table table-bordered table-striped table-condensed data-table display data-table text-nowrap">
                    <thead>
                        <tr>
                            <th>sl</th>
                            <th>Name</th>
                            <th>Type</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php $sl=0; @endphp
                        @foreach($allTemplates as $singleTemplate)
                            @php $sl++; @endphp
                            <tr>
                                <td>{{$sl}}</td>
                                <td>
                                    {{$singleTemplate->name}}
                                </td>
                                <td>{{ucfirst($singleTemplate->template_type)}}</td>
                                <td>
                                    <a target="_blank" href="{{route('view-certificate',Hashids::encode($singleTemplate->id))}}"><i class="fa fa-info-circle" style="color: #0000ff"></i></a>
                                    @can('certificate-write')
                                        @if(!in_array('certificate-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                            <a href="{{route('detail-template',Hashids::encode($singleTemplate->id))}}"><i class="fa fa-edit"></i></a>
                                            <i class="fa fa-trash" style="color: red"></i>
                                        @endif
                                    @endcan
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                        </div>
                    </div>
            </div>
        </div>

    </div>

@endsection
@section('custom-script')
    {{--<script src="https://cdn.ckeditor.com/4.12.1/full/ckeditor.js"></script>--}}
    <script src="{{ URL::asset('/static1/js/ckeditor/ckeditor.js')}}"></script>
    {{--<script src="https://cdn.ckeditor.com/4.12.1/full/ckeditor.js"></script>--}}
    <script>

        $(document).ready(function () {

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

        });
    </script>
@endsection
