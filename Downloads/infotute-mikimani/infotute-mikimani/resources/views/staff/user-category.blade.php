@extends('layouts_new.master')
@section('title')
    User Category
@endsection
@section('custom-css')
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
                            <a href="javascript:void(0);" class="h3 author-name">User Category</a>
                            <div class="country">INFOTUTE |  School Management System</div>
                        </div>

                    </div>
                    <div class="col-5">
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{route("dashboard")}}">Home</a></li>
                                    <li class="breadcrumb-item"><a href="#">Staff</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">User Category</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
            <div class="box">
                <div class="box-body">
                    <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalCategory">
                        <i class="fs-6" data-feather="plus"></i>
                        <div class="d-inline pt-1">Add Category</div>
                    </button>

                    <div class="table-responsive mt-30">
                        <table class="table table-bordered table-hover nowrap margin-top-10 w-p100  search_functions">
                            <!-- editable_table -->
                            <thead class="bg-secondary" style="text-align: center">
                            <tr>
                                <th>Sl</th>
                                <th>Category</th>
                                <th>User Type</th>
                                <th>Action</th>
                            </tr>
                            </thead>
                            <tbody style="text-align: center;">
                            @php $sl=0; @endphp
                            @foreach($allCategory as $key=>$category)
                                @php $sl++; @endphp
                                <tr>
                                    <td>{{ $sl }}</td>
                                    <td>{{$category->category_type}}</td>
                                    <td>{{$category->user_type}}
                                        @foreach($category_sta as $sta)
                                            @if($category->id==$sta->id)
                                                [{{$sta->staff_count}}]
                                            @endif
                                        @endforeach
                                        @foreach($category_tea as $sta)
                                            @if($category->id==$sta->id)
                                                [{{$sta->teacher_count}}]
                                            @endif
                                        @endforeach
                                    </td>
                                    <td>
                                        <a class="tooltip-toggle" data-tooltip="Assign User" href="{{route('assign-user',[$category->id,$category->user_type])}}" ><i class="glyphicon glyphicon-link" aria-hidden="true"  alt=""></i></a>&nbsp;
                                        <a class="tooltip-toggle" data-tooltip="Access" href="{{route('user-type-access',[$category->id,$category->user_type])}}" ><i class="glyphicon glyphicon-arrow-right" aria-hidden="true"  alt=""></i></a>
                                    </td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="modalCategory" tabindex="-1" role="dialog"  aria-hidden="true">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <form style="" method="post" action="{{route('save-category-type')}}">
                            @csrf
                            <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                                <h4 class="modal-title col-12 text-center" id="myLargeModalLabel" style="color: black">Add Category</h4>
                                <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                                </button>
                            </div>
                            <div class="modal-body">
                                <div class="form-group">
                                    <label class="text-success form-label">Category Type</label>
                                    <span style="color: #ff0000">*</span>
                                    <input type="text" name="category_type" class="form-control" required>
                                </div>
                                <div class="form-group">
                                    <label class="text-success form-label">User Type</label>
                                    <span style="color: #ff0000">*</span>
                                    <select class="form-control select2" name="type" style="width: 100%">
                                        <option>select</option>
                                        <option value="teacher">Teacher</option>
                                        <option value="staff">Staff</option>
                                    </select>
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
    </div>
@endsection

@section('custom-script')

@endsection
