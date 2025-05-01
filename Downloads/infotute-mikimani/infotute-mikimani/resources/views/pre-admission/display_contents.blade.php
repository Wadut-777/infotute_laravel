<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header">
                <span style="font-weight: bold;color: #bb3838;font-size: 20px">{{$title}}</span>
            </div>
            <form id="myForm" action="{{route('Save-New-Pre-Admission')}}" method="post" enctype="multipart/form-data">
                @csrf
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-12 col-sm-12">
                            <div class="form-group">
                                <span style="color: #FF0000"> * </span><label for="abiAca">Course/Specialization/Class</label>
                                <select name="academic[]" id="abiAca" required class="form-control select2" multiple>
                                    @foreach($admission as $singleAdm)
                                        <option value="{{$singleAdm->admission_id}}">{{$singleAdm->admission_name}}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                    @include('dynamic_fields.dynamic_field_form')
                    @if(!$demo)
                        {{--previous academic details--}}
                        <div class="col-md-12 col-lg-12">
                            <div class="expanel expanel">
                                <div class="expanel-heading" style="background-color: #E3F2FD">
                                    <h3 class="expanel-title">Previous Academic Details</h3>
                                </div>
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
                                                        <td style="text-align: center" ><input type="text" name="preaca[board][{{$sinAca->id}}]" value="" class="form-control" required></td>
                                                        <td style="text-align: center"><input type="text" name="preaca[year][{{$sinAca->id}}]" value="" class="form-control onlyNumeric" data-limit="4" required></td>
                                                        <td style="text-align: center"><input type="text" name="preaca[per][{{$sinAca->id}}]" value="" class="form-control onlyNumeric" required></td>
                                                        <td style="text-align: center"><input type="text" name="preaca[inst][{{$sinAca->id}}]" value="" class="form-control" required></td>
                                                        <td style="text-align: center"><input type="file" name="preaca[attachment][{{$sinAca->id}}]" value="" class="form-control" required></td>
                                                    </tr>
                                                @endforeach
                                                <tr>
                                                    <th scope="row">Others</th>
                                                    <td style="text-align: center" ><input type="text" name="preaca[board][other]" value="" class="form-control"></td>
                                                    <td style="text-align: center"><input type="text" name="preaca[year][other]" data-limit="4" value="" class="form-control onlyNumeric"></td>
                                                    <td style="text-align: center"><input type="text" name="preaca[per][other]" value="" class="form-control"></td>
                                                    <td style="text-align: center"><input type="text" name="preaca[inst][other]" value="" class="form-control"></td>
                                                    <td style="text-align: center"><input type="file" name="preaca[attachment][other]" value="" class="form-control"></td>
                                                </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!--services-->
                        @if(count($services)>0)
                            <div class="col-md-12 col-lg-12">
                                <div class="expanel expanel">
                                    <div class="expanel-heading" style="background-color: #E3F2FD">
                                        <h3 class="expanel-title">Services</h3>
                                    </div>
                                    <div class="expanel-body">
                                        <div class="row">
                                            @foreach($services as $sinSer)
                                                <div class="form-check-inline">
                                                    <label class="form-check-label" for="ser{{$sinSer->id}}">
                                                        <input type="checkbox" name="services[]" id="ser{{$sinSer->id}}" class="radio-check-verify" value="{{$sinSer->id}}">
                                                        <span>{{$sinSer->service}}</span>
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
                                <div class="expanel expanel">
                                    <div class="expanel-heading" style="background-color: #E3F2FD">
                                        <h3 class="expanel-title">Extra Activity</h3>
                                    </div>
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
                                                <div class="text-right">
                                                    <button type="button" class="btn btn-secondary" id="btnNewExtra">+ new</button>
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
                            <div class="expanel expanel">
                                <div class="expanel-heading" style="background-color: #E3F2FD">
                                    <h3 class="expanel-title">Previous Academic Details</h3>
                                </div>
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
                                                </tr>
                                                </thead>
                                                <tbody >
                                                <tr>
                                                    <th scope="row">HSLC or Equivalent</th>
                                                    <td style="text-align: center" ><input type="text" name="" value="" class="form-control"></td>
                                                    <td style="text-align: center"><input type="text" name="" value="" class="form-control"></td>
                                                    <td style="text-align: center"><input type="text" name="" value="" class="form-control"></td>
                                                    <td style="text-align: center"><input type="text" name="" value="" class="form-control"></td>
                                                </tr>
                                                <tr>
                                                    <th scope="row">HS or Equivalent</th>
                                                    <td style="text-align: center" ><input type="text" name="" value="" class="form-control"></td>
                                                    <td style="text-align: center"><input type="text" name="" value="" class="form-control"></td>
                                                    <td style="text-align: center"><input type="text" name="" value="" class="form-control"></td>
                                                    <td style="text-align: center"><input type="text" name="" value="" class="form-control"></td>
                                                </tr>
                                                <tr>
                                                    <th scope="row">Bachelors Degree </th>
                                                    <td style="text-align: center" ><input type="text" name="" value="" class="form-control"></td>
                                                    <td style="text-align: center"><input type="text" name="" value="" class="form-control"></td>
                                                    <td style="text-align: center"><input type="text" name="" value="" class="form-control"></td>
                                                    <td style="text-align: center"><input type="text" name="" value="" class="form-control"></td>
                                                </tr>
                                                <tr>
                                                    <th scope="row">Masters Degree</th>
                                                    <td style="text-align: center" ><input type="text" name="" value="" class="form-control"></td>
                                                    <td style="text-align: center"><input type="text" name="" value="" class="form-control"></td>
                                                    <td style="text-align: center"><input type="text" name="" value="" class="form-control"></td>
                                                    <td style="text-align: center"><input type="text" name="" value="" class="form-control"></td>
                                                </tr>
                                                <tr>
                                                    <th scope="row">Others</th>
                                                    <td style="text-align: center" ><input type="text" name="" value="" class="form-control"></td>
                                                    <td style="text-align: center"><input type="text" name="" value="" class="form-control"></td>
                                                    <td style="text-align: center"><input type="text" name="" value="" class="form-control"></td>
                                                    <td style="text-align: center"><input type="text" name="" value="" class="form-control"></td>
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
                            <div class="expanel expanel">
                                <div class="expanel-heading" style="background-color: #E3F2FD">
                                    <h3 class="expanel-title">Services</h3>
                                </div>
                                <div class="expanel-body">
                                    <div class="row">
                                        <div class="form-check-inline">
                                            <label class="form-check-label" for="transport">
                                                <input type="checkbox" name="services[]" id="transport" class="radio-check-verify" value="transport">
                                                <span>Transport</span>
                                            </label>
                                        </div>
                                        <div class="form-check-inline">
                                            <label class="form-check-label" for="hostel">
                                                <input type="checkbox" name="services[]" id="hostel" class="radio-check-verify" value="hostel">
                                                <span>Hostel</span>
                                            </label>
                                        </div>

                                    </div>
                                </div>
                            </div>
                        </div>
                        {{--extra activity--}}
                        <div class="col-md-12 col-lg-12" >
                            <div class="expanel expanel">
                                <div class="expanel-heading" style="background-color: #E3F2FD">
                                    <h3 class="expanel-title">Extra Activity</h3>
                                </div>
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
                                                        <input type="text" name="extra[name][]" value="" class="form-control">
                                                    </td>
                                                    <td>
                                                        <textarea name="extra[description][]" id="" class="form-control" cols="30" rows="2"></textarea>
                                                    <td>
                                                        <div class="custom-file">
                                                            <input type="file" class="form-control" name="extra[attachment][]">
                                                        </div>
                                                    </td>
                                                    <td></td>
                                                </tr>
                                                </tbody>
                                            </table>
                                            <div class="text-right">
                                                <button type="button" class="btn btn-secondary" id="btnNewExtra">+ new</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif

                </div>
                <div class="card-footer text-right">
                    <input type="hidden" name="form_id" value="{{$fid}}"/>
                    @if(!$demo)
                        <button type="submit" class="btn btn-primary" id="btnsave" onclick="confirm('Do you want to submit?')">Submit</button>
                    @endif
                </div>
            </form>
        </div>
    </div>
</div>
