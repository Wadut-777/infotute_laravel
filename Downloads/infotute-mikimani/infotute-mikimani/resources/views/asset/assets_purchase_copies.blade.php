@extends('layouts_new.master')
@section('title')
    Assets Cpoy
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
                            <img src="{{asset("/new_UI/images/assets.svg/")}}" class="img-fluid me-1 w-50" alt="" style="margin-left: 30px" />
                        </div>
                        <div class="author-content" >
                            <a href="javascript:void(0);" class="h3 author-name">Asset Copies</a>
                            <div class="country">INFOTUTE |  School Management System</div>
                        </div>

                    </div>
                    <div class="col-5">
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{route("dashboard")}}">Home</a></li>
                                    <li class="breadcrumb-item"><a href="#">Asset</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Asset Copies</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-12 col-lg-12">
                    <div class="box">
                        <div class="box-body pt-0">
                            <form action="{{route("asset-print-barcode")}}" method="post" target="_blank">
                                @csrf
                            <div align="right" style="padding-bottom: 10px">
                                <div class="btn-group mt-2 mb-2" style="">
                                    <input type="hidden" name="asset_id" value="{{ $assetDetails->asset_id }}">
                                    <button type="submit" class="btn btn-primary btn-xs" style="margin-right:4px">Print Barcode</button>
                                </div>
                            </div>
                            <div class="table-responsive">
                                <table id="myTable" class="table data-table table-striped table-bordered dataTable no-footer">
                                    <thead style="text-align: center">
                                <tr>
                                    <th>#</th>
                                    <th>
                                        <input type="checkbox" class="enableAllAbi" id="flexCheckChecked">
                                        <label class="form-check-label" for="flexCheckChecked">
                                            Select All
                                        </label>
                                    </th>
                                    <th>Asset Unique ID</th>
                                    <th>Barcode</th>
                                    <th>Asset Name</th>
                                    <th>Unit Price</th>
                                    <th>Asset Copy Status</th>
                                    <th>Action</th>
                                </tr>
                                </thead>
                                    <tbody style="text-align: center">
                                    @php $sl=0; @endphp
                                    @foreach($copies as $retrieveCopies)
                                        @php $sl++; @endphp
                                        <tr id="">
                                            <td>{{$sl}}</td>
                                            <td>
                                                <input type="checkbox" class="checkMeAbi" name="asset_copy[]" id="{{$retrieveCopies->id}}" value="{{$retrieveCopies->id}}">
                                                <label class="form-check-label" for="{{$retrieveCopies->id}}"></label>
                                            </td>
                                            <td>{{$retrieveCopies->copy_unique_id}}</td>
                                            <td>{{--<img style="width: 50%;" src="data:image/png;base64,{{\Milon\Barcode\DNS1D::getBarcodePNG(strval($retrieveCopies->copy_unique_id), 'C39')}}" alt="barcode" />--}}</td>
                                            <td>{{$retrieveCopies->title}}</td>
                                            <td>{{$retrieveCopies->price}}</td>

                                            <td><span class="badge badge-pill badge-success">{{$retrieveCopies->status}}</span></td>
                                            <td><a class="tooltip--triangle" data-tooltip="delete" id="" data-bs-toggle=""  data-bs-target=""><i class="fa fa-trash" style="color: red"></i></a></td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                            </div>
                            </form>
                        </div>
                        <!-- table-wrapper -->
                    </div>
                    <!-- section-wrapper -->

                </div>
            </div>
        </div>
    </div>

@endsection

@section('custom-script')

    <script>
        $(function () {
            $('.enableAllAbi').click(function () {
                if ($(this).is(':checked')){
                    $('#myTable').find(".checkMeAbi").prop("checked",true);
                }
                else{
                    $('#myTable').find(".checkMeAbi").prop("checked",false);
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
            catch (err){
                console.log('catch data table error');
                console.log(err.message);
            }
        });

    </script>
@endsection
