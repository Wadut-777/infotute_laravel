@extends('layouts.UI.master')
@section('title')
    Enquiry Management
@endsection
@section('custom-css')
    <style>
        .field-name-disabled {
            border              :   none;
            padding-left        :   7px;
            background-color    :   white;
        }
        td {
            cursor              :   pointer;
        }
        span{
            cursor              :   pointer;
        }
    </style>
@endsection
@section('main-content')
    <div class="content-area">
        <div class="container-fluid">
            <div class="page-header">
                <h4 class="page-title">Enquiry</h4>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="#">Visitor</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Enquiry</li>
                </ol>
            </div>

            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <div class="row">
                                <div class="col-md-6">
                                    <span class="card-title">Enquiry</span>
                                </div>
                                <div class="col-md-6" align="right">
                                    @can('enquiry-write')
                                        <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#newEnquiryModal">
                                            New Enquiry
                                        </button>
                                    @endcan
                                </div>
                            </div>

                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table data-table" style="width:100%">
                                    <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Name</th>
                                        <th>Contact No</th>
                                        <th>Email</th>
                                        <th>Date</th>
                                        <th>Description</th>
                                        <th>Action</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @php $sl    =   0; @endphp
                                    @foreach($allEnquiries as $singleEnquiry)
                                        @php $sl++; @endphp
                                        <tr>
                                            <td>{{$sl}}</td>
                                            <td>{{$singleEnquiry->name}}</td>
                                            <td>{{$singleEnquiry->contact_no}}</td>
                                            <td>{{$singleEnquiry->email}}</td>
                                            <td>{{\Carbon\Carbon::parse($singleEnquiry->date)->format('d-m-Y')}}</td>
                                            <td>{{$singleEnquiry->description}}</td>
                                            <td>
                                                <i class="fa fa-eye" style="color: #007bff" onclick="detailEnquiry('{{\Vinkla\Hashids\Facades\Hashids::encode($singleEnquiry->id)}}')" data-toggle="modal" data-target="#enquiryDetailModal"></i>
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
        </div>
    </div>

    <!-- Enquiry Detail -->
    <div class="modal fade" id="enquiryDetailModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" style="margin-top: 3%">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Enquiry</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Name: </label>
                                <span id="name"></span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Contact No: </label>
                                <span id="contact_no"></span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Email: </label>
                                <span id="email"></span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Date: </label>
                                <span id="date"></span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Address: </label>
                                <span id="address"></span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Description: </label>
                                <span id="description"></span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Source: </label>
                                <span id="source"></span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    @can('enquiry-write')
        <!-- New Enquiry Modal -->
        <div class="modal fade" id="newEnquiryModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" style="margin-top: 3%">
            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content">
                    <form action="{{route('save-enquiry')}}" method="post">
                        @csrf
                        <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLabel">Enquiry</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Name</label>
                                        <input type="text" name="name" value="{{old('name')}}" class="form-control" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Contact No</label>
                                        <input type="text" name="contact_no" value="{{old('contact_no')}}" class="form-control" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Email</label>
                                        <input type="email" name="email" value="{{old('email')}}" class="form-control" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Date</label>
                                        <input type="date" name="date" id="enquiry_date" value="{{old('date')}}" class="form-control" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Address</label>
                                        <textarea name="address" style="width: 100%" rows="2" class="form-control" required>{{old('address')}}</textarea>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Description</label>
                                        <textarea name="description" id="" style="width: 100%" rows="2" class="form-control" required>{{old('description')}}</textarea>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Source</label>
                                        <input type="text" name="source" value="{{old('source')}}" class="form-control" required>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="submit" class="btn btn-primary">Save</button>
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endcan

@endsection

@section('custom-script')
    <script>

        function detailEnquiry(eID) {
            var enqId  =  eID;
            //console.log(enqId);
            $.ajax({
                method    :  "get",
                url       :  "{{route('enquiry-detail')}}",
                dataType  :  "json",
                data: {
                    enquiryId  :  enqId,
                    "_token"   :  "{{ csrf_token() }}",
                },
                beforeSend: function () {
                    console.log("beforeSend");
                },
                success: function (response) {
                    if(response.status==="success"){
                        console.log("success");
                        //console.log(response.enquiryDetail);
                        $('#name').html(response.enquiryDetail.name);
                        $('#contact_no').html(response.enquiryDetail.contact_no);
                        $('#email').html(response.enquiryDetail.email);
                        $('#address').html(response.enquiryDetail.address);
                        $('#description').html(response.enquiryDetail.description);
                        $('#date').html(response.enquiryDetail.date);
                        $('#source').html(response.enquiryDetail.source);
                    }
                    else if(response.status==="fail"){
                        console.log("fail");
                        alert('Fail');
                    }
                },
                error: function () {
                    console.log("error");
                }
            })
        }

        $(function () {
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
            } catch (err) {
                console.log('catch data table error');
                console.log(err.message);
            }

            $( "#enquiry_date" ).datepicker({ dateFormat: 'dd-mm-yy' });
        });

    </script>
@endsection
