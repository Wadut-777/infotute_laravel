<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header">
                <span style="font-weight: bold;font-size: 20px">{{$title}}</span>
            </div>
            <form id="myForm" action="{{route('Save-New-Pre-Admission')}}" method="post" enctype="multipart/form-data">
                @csrf
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-8 col-sm-8">
                            <div class="form-group">
                                <span style="color: #FF0000"> * </span><label for="abiAca" class="text-success form-label">Course/Specialization/Class</label>
                                <select name="academic[]" id="abiAca" required class="form-control select2" multiple>
                                    @foreach($admission as $singleAdm)
                                        <option value="{{$singleAdm->admission_id}}">{{$singleAdm->admission_name}}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="discount_type" class="text-success form-label">Type</label>
                                <select name="discount_type" id="discount_type" class="form-control select2" style="width: 100%">
                                    <option value="" disabled selected hidden>Select</option>
                                    @foreach($finance_fees_discount as $dis)
                                        <option value="{{$dis->id}}" @if(old('discount_type')==$dis->id) selected @endif>
                                            {{$dis->name}}
{{--                                            {{$dis->name}} [@if($dis->type=="amount") ₹ {{$dis->percentage}} @elseif($dis->type=="percentage") {{$dis->percentage}} %@else @endif]--}}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                    @include('dynamic_fields.dynamic_field_form')
                    @if(!$demo)
                        {{--previous academic details--}}
                        @if(count($academics)>0)
                            <div class="col-md-12 col-lg-12">
                                {{--<div class="expanel expanel">--}}
                                <div class="box bg-secondary-light col-md-12 col-lg-12" id="" style="border-radius: 0px">
                                    <div class="box-body ribbon-box" style="/*background-color: #4baff9;*/ padding: 0.2%; /*color: white*/">
                                        <div class="expanel-heading">
                                            <div class="ribbon ribbon-primary" style="width: 100%">Previous Academic Details</div>
                                        </div>
                                    </div>
                                    {{--<div class="expanel-heading" style="background-color: #E3F2FD; padding: 0.5%;">
                                        <h4 class="expanel-title" style="font-weight: 450;">Previous Academic Details</h4>
                                    </div>--}}
                                    <div class="expanel-body">
                                        <div class="row">
                                            <div class="table-responsive " style="border-color: #f5f5f5">
                                                <table class="table card-table table-vcenter text-nowrap" style="padding-left: 10px;padding-right: 10px">
                                                    <thead>
                                                    <tr>
                                                        <th><b>Examination Passed</b></th>
                                                        <th ><b> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Board/University</b></th>
                                                        <th ><b>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Year of Passing</b></th>
                                                        <th ><b>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Percentage</b></th>
                                                        <th ><b>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Institution</b></th>
                                                        <th ><b>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Attachment</b></th>
                                                    </tr>
                                                    </thead>
                                                    <tbody>
                                                    @foreach($academics as $sinAca)
                                                        <tr>
                                                            <th scope="row"><span style="color: #FF0000">* </span><span>{{$sinAca->academic_name}}</span></th>
                                                            <td style="text-align: center" ><input type="text" name="preaca[board][{{$sinAca->id}}]" value="" class="txtuppercase form-control" required></td>
                                                            <td style="text-align: center"><input type="text" name="preaca[year][{{$sinAca->id}}]" value="" class="form-control onlyNumeric" data-limit="4" required></td>
                                                            <td style="text-align: center"><input type="text" name="preaca[per][{{$sinAca->id}}]" value="" class="form-control onlyNumeric" required></td>
                                                            <td style="text-align: center"><input type="text" name="preaca[inst][{{$sinAca->id}}]" value="" class="txtuppercase form-control" required></td>
                                                            <td style="text-align: center"><input type="file" name="preaca[attachment][{{$sinAca->id}}]" value="" class="txtuppercase form-control" required></td>
                                                        </tr>
                                                    @endforeach
                                                    <tr>
                                                        <th scope="row">Others</th>
                                                        <td style="text-align: center" ><input type="text" name="preaca[board][other]" value="" class="txtuppercase form-control"></td>
                                                        <td style="text-align: center"><input type="text" name="preaca[year][other]" data-limit="4" value="" class="form-control onlyNumeric"></td>
                                                        <td style="text-align: center"><input type="text" name="preaca[per][other]" value="" class="txtuppercase form-control"></td>
                                                        <td style="text-align: center"><input type="text" name="preaca[inst][other]" value="" class="txtuppercase form-control"></td>
                                                        <td style="text-align: center"><input type="file" name="preaca[attachment][other]" value="" class="txtuppercase form-control"></td>
                                                    </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif
                        <!--services-->
                        @if(count($services)>0)
                            <div class="col-md-12 col-lg-12">
                                {{--<div class="expanel expanel">--}}
                                <div class="box bg-secondary-light col-md-12 col-lg-12" id="" style="border-radius: 0px">
                                    <div class="box-body ribbon-box" style="/*background-color: #4baff9;*/ padding: 0.2%; /*color: white*/">
                                        <div class="expanel-heading">
                                            <div class="ribbon ribbon-primary" style="width: 100%">Services</div>
                                        </div>
                                    </div>
                                    {{--<div class="expanel-heading" style="background-color: #E3F2FD; padding: 0.5%;">
                                        <h4 class="expanel-title" style="font-weight: 450;">Services</h4>
                                    </div>--}}
                                    <div class="expanel-body">
                                        <div class="row" style="margin-top: 2%;margin-bottom: 2%">
                                            @foreach($services as $sinSer)
                                                <div class="form-check-inline">

                                                        <input type="checkbox" name="services[]" id="ser{{$sinSer->id}}" class="radio-check-verify" value="{{$sinSer->id}}">
                                                    <label class="form-check-label" for="ser{{$sinSer->id}}">
                                                    {{$sinSer->service}}
                                                    </label>
                                                </div>
                                            @endforeach


                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif
                        @if($form_detail->extra_activity_point<>null)
                            {{--extra activity--}}
                            <div class="col-md-12 col-lg-12">
                               {{-- <div class="expanel expanel">--}}
                                    <div class="box bg-secondary-light col-md-12 col-lg-12" id="" style="border-radius: 0px">
                                    <div class="box-body ribbon-box" style="/*background-color: #4baff9;*/ padding: 0.2%; /*color: white*/">
                                        <div class="expanel-heading">
                                            <div class="ribbon ribbon-primary" style="width: 100%">Extra Activity</div>
                                        </div>
                                    </div>
                                    {{--<div class="expanel-heading" style="background-color: #E3F2FD; padding: 0.5%;">
                                        <h4 class="expanel-title" style="font-weight: 450;">Extra Activity</h4>
                                    </div>--}}
                                    <div class="expanel-body">
                                        <div class="row" style="margin-top: 2%">
                                            <div class="table-responsive " style="border-color: #f5f5f5">
                                                <table id="tableExtra" class="table card-table table-vcenter text-nowrap" style="padding-left: 10px;padding-right: 10px">
                                                    <thead>
                                                    <tr>
                                                        <th></th>
                                                        <th><b>Name</b></th>
                                                        <th><b>Description</b></th>
                                                        <th><b>Attachment</b></th>
                                                        <th><b>Action</b></th>
                                                    </tr>
                                                    </thead>
                                                    <tbody>
                                                    {{--<tr>
                                                        <td></td>
                                                        <td>
                                                            <input type="text" name="extra[name][]" value="" class="form-control">
                                                        </td>
                                                        <td>
                                                            <textarea name="extra[description][]" id="" class="form-control" cols="30" rows="3"></textarea>
                                                        <td>
                                                            <div class="custom-file">
                                                                <input type="file" class="" name="extra[attachment][]">
                                                            </div>
                                                        </td>
                                                        <td></td>
                                                    </tr>--}}
                                                    </tbody>
                                                </table>
                                                <div align="right">
                                                    <button type="button" class="btn btn-primary" id="btnNewExtra">+ new</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif
                    @else
                        {{--previous academic details--}}
                        <div class="col-md-12 col-lg-12">
                         {{--   <div class="expanel expanel">--}}
                            <div class="box bg-secondary-light col-md-12 col-lg-12" id="" style="border-radius: 0px">
                                <div class="box-body ribbon-box" style="/*background-color: #4baff9;*/ padding: 0.2%; /*color: white*/">
                                    <div class="expanel-heading">
                                        <div class="ribbon ribbon-primary" style="width: 100%">Previous Academic Details</div>
                                    </div>
                                </div>
                                {{--<div class="expanel-heading" style="background-color: #E3F2FD; padding: 0.5%;">
                                    <h4 class="expanel-title" style="font-weight: 450;">Previous Academic Details</h4>
                                </div>--}}
                                <div class="expanel-body">
                                    <div class="row">
                                        <div class="table-responsive " style="border-color: #f5f5f5">
                                            <table class="table table-bordered table-hover nowrap margin-top-10 w-p100" style="padding-left: 10px;padding-right: 10px">
                                                <thead>
                                                <tr>
                                                    <th ><b>Examination Passed</b></th>
                                                    <th ><b> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Board/University</b></th>
                                                    <th ><b>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Year of Passing</b></th>
                                                    <th ><b>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Percentage</b></th>
                                                    <th ><b>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Institution</b></th>
                                                </tr>
                                                </thead>
                                                <tbody >
                                                <tr>
                                                    <th scope="row">HSLC or Equivalent</th>
                                                    <td style="text-align: center" ><input type="text" name="" value="" class="txtuppercase form-control"></td>
                                                    <td style="text-align: center"><input type="text" name="" value="" class="txtuppercase form-control"></td>
                                                    <td style="text-align: center"><input type="text" name="" value="" class="txtuppercase form-control"></td>
                                                    <td style="text-align: center"><input type="text" name="" value="" class="txtuppercase form-control"></td>
                                                </tr>
                                                <tr>
                                                    <th scope="row">HS or Equivalent</th>
                                                    <td style="text-align: center" ><input type="text" name="" value="" class="txtuppercase form-control"></td>
                                                    <td style="text-align: center"><input type="text" name="" value="" class="txtuppercase form-control"></td>
                                                    <td style="text-align: center"><input type="text" name="" value="" class="txtuppercase form-control"></td>
                                                    <td style="text-align: center"><input type="text" name="" value="" class="txtuppercase form-control"></td>
                                                </tr>
                                                <tr>
                                                    <th scope="row">Bachelors Degree </th>
                                                    <td style="text-align: center" ><input type="text" name="" value="" class="txtuppercase form-control"></td>
                                                    <td style="text-align: center"><input type="text" name="" value="" class="txtuppercase form-control"></td>
                                                    <td style="text-align: center"><input type="text" name="" value="" class="txtuppercase form-control"></td>
                                                    <td style="text-align: center"><input type="text" name="" value="" class="txtuppercase form-control"></td>
                                                </tr>
                                                <tr>
                                                    <th scope="row">Masters Degree</th>
                                                    <td style="text-align: center" ><input type="text" name="" value="" class="txtuppercase form-control"></td>
                                                    <td style="text-align: center"><input type="text" name="" value="" class="txtuppercase form-control"></td>
                                                    <td style="text-align: center"><input type="text" name="" value="" class="txtuppercase form-control"></td>
                                                    <td style="text-align: center"><input type="text" name="" value="" class="txtuppercase form-control"></td>
                                                </tr>
                                                <tr>
                                                    <th scope="row">Others</th>
                                                    <td style="text-align: center" ><input type="text" name="" value="" class="txtuppercase form-control"></td>
                                                    <td style="text-align: center"><input type="text" name="" value="" class="txtuppercase form-control"></td>
                                                    <td style="text-align: center"><input type="text" name="" value="" class="txtuppercase form-control"></td>
                                                    <td style="text-align: center"><input type="text" name="" value="" class="txtuppercase form-control"></td>
                                                </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!--services-->
                        <div class="col-md-12 col-lg-12">
                            {{--<div class="expanel expanel">--}}
                            <div class="box bg-secondary-light col-md-12 col-lg-12" id="" style="border-radius: 0px">
                                <div class="box-body ribbon-box" style="/*background-color: #4baff9;*/ padding: 0.2%; /*color: white*/">
                                    <div class="expanel-heading">
                                        <div class="ribbon ribbon-primary" style="width: 100%">Services</div>
                                    </div>
                                </div>
                                {{--   <div class="expanel-heading" style="background-color: #E3F2FD; padding: 0.5%;">
                                    <h4 class="expanel-title" style="font-weight: 450;">Services</h4>
                                </div>--}}
                                <div class="expanel-body" style="padding: 1%;">
                                    <div class="form-check form-check-inline">
                                        <img src="{{asset("/new_UI/images/school-bus.png")}}" style="width: 50px; height:40px" alt="logoo">
                                        <input type="checkbox" class="form-check-input" id="transport" name="services[]" value="transport">
                                        <label class="form-check-label" for="transport"{{-- style="margin-left: 2%"--}}>Transport</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <img src="{{asset("/new_UI/images/hostel.png")}}" style="width: 50px; height:40px" alt="logoo">
                                        <input type="checkbox" class="form-check-input" id="hostel" name="services[]" value="hostel">
                                        <label class="form-check-label" for="hostel">Hostel</label>
                                    </div>

                                </div>
                            </div>
                        </div>
                        {{--extra activity--}}
                        <div class="col-md-12 col-lg-12" >
                            {{--<div class="expanel expanel">--}}
                                <div class="box bg-secondary-light col-md-12 col-lg-12" id="" style="border-radius: 0px">
                                <div class="box-body ribbon-box" style="/*background-color: #4baff9;*/ padding: 0.2%; /*color: white*/">
                                    <div class="expanel-heading">
                                        <div class="ribbon ribbon-primary" style="width: 100%">Extra Activity</div>
                                    </div>
                                </div>
                                {{--<div class="expanel-heading" style="background-color: #E3F2FD; padding: 0.5%;">
                                    <h4 class="expanel-title" style="font-weight: 450;">Extra Activity</h4>
                                </div>--}}
                                <div class="expanel-body">
                                    <div class="row">
                                        <div class="table-responsive " style="border-color: #f5f5f5">
                                            <table id="tableExtra" class="table card-table table-vcenter text-nowrap" style="padding-left: 10px;padding-right: 10px">
                                                <thead>
                                                <tr>
                                                    <th></th>
                                                    <th><b>Name</b></th>
                                                    <th><b>Description</b></th>
                                                    <th><b>Attachment</b></th>
                                                    <th><b>Action</b></th>
                                                </tr>
                                                </thead>
                                                <tbody>
                                                <tr>
                                                    <td></td>
                                                    <td>
                                                        <input type="text" name="extra[name][]" value="" class="txtuppercase form-control">
                                                    </td>
                                                    <td>
                                                        <textarea name="extra[description][]" id="" class="txtuppercase form-control" cols="30" rows="2"></textarea>
                                                    <td>
                                                        <div class="custom-file">
                                                            <input type="file" class="form-control" name="extra[attachment][]">
                                                        </div>
                                                    </td>
                                                    <td></td>
                                                </tr>
                                                </tbody>
                                            </table>
                                                <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                                <button type="button" class="btn btn-primary" id="btnNewExtra">+ new</button>
                                                </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif

                </div>
                <div align="right" class="card-footer">
                    <input type="hidden" name="form_id" value="{{$fid}}"/>
                    @if(!$demo)
                        <button type="submit" class="btn btn-primary" id="btnsave" onclick="confirm('Do you want to submit?')">Submit</button>
                    @endif
                </div>
            </form>
        </div>
    </div>
</div>
