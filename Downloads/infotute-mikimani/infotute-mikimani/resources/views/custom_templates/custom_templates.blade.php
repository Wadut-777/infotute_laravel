@extends('layouts.UI.master')
@section('title')
    Custom Templates
@endsection
@section('custom-css')
    <style>
        #c {
            border: 1px solid;
        }
    </style>
@endsection
@section('main-content')
    <div class="content-area">
        <div class="container-fluid">
            <div class="page-header">
                <h4 class="page-title">Templates</h4>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="#">Class Schedule</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Class Schedule</li>
                </ol>

            </div>
            <div class="row">
                <div class="col-xl-12 col-lg-12 col-md-12" >
                    <div class="card">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-sm-12">
                                    <div class="panel panel-primary">
                                        <div class="panel-body tabs-menu-body">
                                            <div class="tab-content">
                                                {{--tab 1--}}
                                                <div class="tab-pane active " id="timingSet">
                                                    <div class="row">
                                                        <div class="col-md-12 col-lg-12">
                                                            <div class="card-header">
                                                                {{--@can('class-schedule-write')
                                                                    @if(!in_array('class-schedule-write', \Illuminate\Support\Facades\Session::get('block_permissions')))--}}
                                                                        <i class="fa fa-edit" data-toggle="modal" data-target="#myNewTimingSet"  style="font-size: 15px;margin-left: 85%;"><span>New Template</span></i>&nbsp;&nbsp;
                                                                    {{--@endif
                                                                @endcan--}}

                                                            </div>
                                                            <div class="card-body">
                                                                <div class="table-responsive">
                                                                    <table id="" class="table table-bordered w-100 data-table">
                                                                        <thead>
                                                                        <tr>
                                                                            <th class="wd-15p">Sl. No</th>
                                                                            <th class="wd-15p">Name</th>
                                                                            <th class="wd-20p">Type</th>
                                                                            <th class="wd-20p">Applicable</th>
                                                                            <th class="wd-15p">Action</th>
                                                                        </tr>
                                                                        </thead>
                                                                        <tbody>
                                                                            @foreach($allCustomTemplates as $key=>$sinTemp)
                                                                                <tr id="singleCustomTemplate{{$sinTemp->id}}">
                                                                                    <td>{{++$key}}</td>
                                                                                    <td>{{$sinTemp->name}}</td>
                                                                                    <td>{{$sinTemp->type}}</td>
                                                                                    <td>{{$sinTemp->applicable}}</td>
                                                                                    <td>
                                                                                        @if($sinTemp->json_name<>null)
                                                                                            <a href="{{asset('storage/custom_templates/templates/'.$sinTemp->json_name)}}" target="_blank" class="badge">Json</a>
                                                                                        @endif
                                                                                        @if($sinTemp->image_name<>null)
                                                                                            <a href="{{asset('storage/custom_templates/templates/'.$sinTemp->image_name)}}" target="_blank" class="badge">Image</a>
                                                                                        @endif

                                                                                        @php
                                                                                            // $url1    =   \App\Services\Admin::adminDetails();
                                                                                            // $url    =   $url1->template_domain;
                                                                                            $type   =  null;
                                                                                            if($sinTemp->json_name<>null){
                                                                                                $type   =   "edit";
                                                                                            }
                                                                                            else{
                                                                                                $type   =   "new";
                                                                                            }

                                                                                            $temp_id    =   Hashids::encode($sinTemp->id);
                                                                                        @endphp
                                                                                            {{-- @php
                                                                                                $setUrl     =   $url."?type=$type&tempid=$temp_id";
                                                                                            @endphp --}}
                                                                                            @if($type=="new")
                                                                                                <a href="{{ route('templates_editor') }}?template_id={{$temp_id}}" target="_blank" class="badge">New</a>&nbsp;

                                                                                            @elseif($type=="edit")
                                                                                                <a href="{{ route('templates_edit') }}?template_id={{$temp_id}}" target="_blank" class="badge">Edit</a>&nbsp;
                                                                                            @else
                                                                                                <a href="">other</a>
                                                                                            @endif
                                                                                            <a href="{{route('template-detail',[Hashids::encode($sinTemp->id)])}}" class="badge">Detail</a>

                                                                                            <i class="fa fa-trash" onclick="deleteCustomTemplate('{{$sinTemp->id}}')" style="color: red"></i>
                                                                                            @if($type=="edit")
                                                                                            <form action="{{ route('generate_template_user') }}" method="GET" target="_blank">
                                                                                                @csrf
                                                                                                <input  hidden type="text" name="template_id" value="{{ $temp_id }}" required>
                                                                                                <input  hidden type="text" name="user_id" value="1" required>
                                                                                                <button type="submit" class="btn btn-primary">GENERATE</button>
                                                                                            </form>
                                                                                            @endif
                                                                                            {{--@php
                                                                                                $type   =   "student";
                                                                                                $user_id    =   6;
                                                                                                $setUrl     =   $url."?type=$type&tempid=$temp_id&user_id=$user_id";
                                                                                            @endphp
                                                                                            <a href="{{$setUrl}}" target="_blank">Student</a>--}}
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
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <div class="modal fade" id="myInfoTimingSet" tabindex="-1" role="dialog"  aria-hidden="true">
        <div class="modal-dialog modal-md " role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="">View</h5>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <div class="container-fluid">
                        <div class="row">
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label>Category Name: </label>
                                    <span id="viewSetName"></span>
                                </div>
                            </div>
                            <div class="col-sm-12">
                                <div class="form-group">
                                    <label>Description: </label>
                                    <span class="block" id="viewSetDescription"></span>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12 col-lg-12">
                                <div class="table-responsive">
                                    <table class="table card-table table-vcenter text-nowrap" id="viewTimeSetTable1">
                                        <thead style="font-weight: bold">
                                        <tr>
                                            <th>Period Name</th>
                                            <th>Start Time</th>
                                            <th>End Time</th>
                                            <th>Break</th>
                                        </tr>
                                        </thead>
                                        <tbody id="viewTimeSetTable">
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                </div>

            </div>
        </div>
    </div>

    <!-- new Modal -->
    <div class="modal fade" id="myNewTimingSet" role="dialog" style="margin-top: 3%">
        <div class="modal-dialog">
            <!-- Modal content-->
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="">Create Set</h5>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <form action="{{route('save-new-custom-template')}}" method="post">
                    @csrf
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label>Name</label>
                                    <input type="text" class="form-control" name="template_name" required>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label>Type</label>
                                    <select name="template_type" id="" class="form-control" required>
                                        <option value="" hidden selected>Select</option>
                                        <option value="certificate">Certificate</option>
                                        <option value="id_card">Id Card</option>
                                        <option value="transcript">Transcript</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label>Applicable</label>
                                    <select name="template_applicable" id="" class="form-control" required>
                                        <option value="student">Student</option>
                                        <option value="teacher">Teacher</option>
                                        <option value="staff">Staff</option>
                                        <option value="parent">Parent</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary" onclick="return confirm('Do you want to submit?')">Save</button>
                        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                    </div>
                </form>
            </div>

        </div>
    </div>

    <!-- edit Modal -->
    <div class="modal fade" id="myEditTimingSet" role="dialog" style="margin-top: 3%">
        <div class="modal-dialog modal-lg">
            <!-- Modal content-->
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title"><b>Edit Set</b></h4>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <form action="{{route('update-timing-set')}}" method="post">
                    @csrf
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <b>Category Name</b>
                                    <input type="text" class="form-control" name="editSetName" id="editSetName" required>
                                </div>
                            </div>
                            <div class="col-sm-12">
                                <div class="form-group">
                                    <b>Description</b>
                                    <textarea name="editSetDescription" id="editSetDescription" cols="30" rows="2" class="form-control" required></textarea>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12 col-lg-12">
                                <div class="card">
                                    <div class="card-header">
                                        <h3 class="card-title">Available TimeSet</h3>
                                    </div>
                                    <div class="table-responsive">
                                        <table class="table table-bordered table-condensed" id="editTimeSetTable1">
                                            <thead>
                                            <tr>
                                                <th>Name</th>
                                                <th>Start Time</th>
                                                <th>End Time</th>
                                                <th>Break</th>
                                                <th>Action</th>
                                            </tr>
                                            </thead>
                                            <tbody id="editTimeSetTable">
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <span class="badge badge-primary" id="editNewSet"> + Add New Set</span>
                    </div>
                    <div class="modal-footer">
                        <input type="hidden" id="editTimeSetId" name="editTimeSetId">
                        <input type="hidden" name="enableEdit" id="enableEdit" value="0">
                        <button type="submit" class="btn btn-primary" onclick="return confirm('Do you want to submit?')">Update</button>
                        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

<!--
    <canvas id="c" width="800" height="600"></canvas>
    <input id="b" type="button" value="Save as Image" />
-->

@endsection

@section('custom-script')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/fabric.js/451/fabric.js" integrity="sha512-dtiNm9C8FwmoX5+zAtJTTKM9EBXVlmdlH5AwBkSldaBnvAG2gnQnhzfbtCXMyZeOJrMEXynqWk1aTkhw1YXTmg==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/FileSaver.js/2.0.0/FileSaver.min.js" integrity="sha512-csNcFYJniKjJxRWRV1R7fvnXrycHP6qDR21mgz1ZP55xY5d+aHLfo9/FcGDQLfn2IfngbAHd8LdfsagcCqgTcQ==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>

    <script>

        var canvas = new fabric.Canvas('c');
        var image   =   '{{asset('storage/male.jpg')}}';
        {{--var image   =   '{{asset('storage/custom_templates/templates/id_1623480041.json')}}';--}}

        /*fabric.Image.fromURL(image, function(img){
            /!*img.setWidth(200);
            img.setHeight(200);*!/
            canvas.add(img);
        });*/
        /*canvas.loadFromJSON(image, function() {
            canvas.renderAll();
        },function(o,object){
            console.log(o,object)
        })*/


        /*$("#b").click(function(){
            $("#c").get(0).toBlob(function(blob){
                saveAs(blob, "myIMG.png");
            });
        });

        function canvasJSONCallBack() {
            canvas.renderAll();
            canvas.calcOffset();
        }
*/

        function deleteCustomTemplate(tId){
            var c   =  confirm('Deleting this Template will delete all generated User Templates. Do you want to delete ? ');
            var templateId  =   tId;
            if (c===true){
                $.ajax({
                    method    : "delete",
                    url       : "{{route('delete-custom-template')}}",
                    dataType  : "json",
                    data: {
                        templateId  :  templateId,
                        "_token"   :  "{{ csrf_token() }}",
                    },
                    beforeSend: function () {
                        console.log("beforeSend");
                    },
                    success: function (response) {
                        if (response.status==='success'){
                            $('#singleCustomTemplate'+templateId).remove();
                        }
                        else {
                            console.log('error');
                        }

                    }
                });
            }
        }

        $(function(){
            // /*var text = new fabric.IText("Click to change Text", {
            //     originX: "left",
            //     originY: "top",
            //     lockMovementX: false,
            //     lockMovementY: false,
            //     lockScalingX: false,
            //     lockScalingY: false,
            //     lockRotation: false,
            //     lockUniScaling: false,
            //     lockScalingFlip: false,
            //     borderColor: "rgba(102,153,255,0.75)",
            //     cornerColor: "rgba(102,153,255,0.5)",
            //     transparentCorners: true,
            //     padding: 0,
            //     hasBorders: true,
            //     hasControls: true,
            //     cornerSize: 12,
            //     id: 5,
            //     nombre: "Objeto_5",
            //     lnk: "Pantalla_1",
            //     left: 10,
            //     top: 50,
            //     width: 300,
            //     height: 52,
            //     fill: "rgb(0,0,0)",
            //     stroke: null,
            //     strokeWidth: 1,
            //     strokeDashArray: null,
            //     strokeLineCap: "butt",
            //     strokeLineJoin: "miter",
            //     strokeMiterLimit: 10,
            //     scaleX: 1,
            //     scaleY: 1,
            //     angle: 0,
            //     flipX: false,
            //     flipY: false,
            //     opacity: 1,
            //     shadow: null,
            //     visible: true,
            //     clipTo: null,
            //     backgroundColor: "",
            //     fillRule: "nonzero",
            //     globalCompositeOperation: "source-over",
            //     transformMatrix: null,
            //     fontSize: 40,
            //     fontWeight: "normal",
            //     fontFamily: "Times New Roman",
            //     fontStyle: "",
            //     lineHeight: 1.16,
            //     textDecoration: "",
            //     textAlign: "left",
            //     textBackgroundColor: ""
            // });
            // canvas.add(text).renderAll().setActiveObject(text);
            // var JSon = JSON.stringify(canvas.toDatalessJSON(['id', 'lnk', 'lockUniScaling', 'borderColor', 'cornerColor', 'cornerSize']));
            // canvas.loadFromJSON(JSon, canvasJSONCallBack, function(o, object) {
            //     console.log(JSon);
            //     canvas.setActiveObject(object);
            // });*/




        /*$.ajax({
                method    : "get",
                url       : "{{route('json-data')}}",
                dataType  : "json",

                beforeSend: function () {
                    console.log("beforeSend");
                },
                success: function (response) {
                    var text = new fabric.IText("Click to change Text", {
                        "type": "textbox",
                        "version": "3.6.6",
                        "originX": "left",
                        "originY": "top",
                        "left": 122.73,
                        "top": 39.92,
                        "width": 183.99,
                        "height": 36.16,
                        "fill": "rgba(0, 0, 0, 1)",
                        "stroke": "rgba(255, 255, 255, 0)",
                        "strokeWidth": 1,
                        "strokeDashArray": null,
                        "strokeLineCap": "butt",
                        "strokeDashOffset": 0,
                        "strokeLineJoin": "miter",
                        "strokeMiterLimit": 4,
                        "scaleX": 1,
                        "scaleY": 1,
                        "angle": 0,
                        "flipX": false,
                        "flipY": false,
                        "opacity": 1,
                        "shadow": null,
                        "visible": true,
                        "clipTo": null,
                        "backgroundColor": null,
                        "fillRule": "nonzero",
                        "paintFirst": "fill",
                        "globalCompositeOperation": "source-over",
                        "transformMatrix": null,
                        "skewX": 0,
                        "skewY": 0,
                        "text": "First Name",
                        "fontSize": 32,
                        "fontWeight": "normal",
                        "fontFamily": "Times New Roman",
                        "fontStyle": "normal",
                        "lineHeight": 1.16,
                        "underline": false,
                        "overline": false,
                        "linethrough": false,
                        "textAlign": "left",
                        "textBackgroundColor": null,
                        "charSpacing": 0,
                        "minWidth": 20,
                        "splitByGrapheme": false,
                        "id": "63836701-8a13-4c5c-90f9-c8495eb552d3",
                        "name": "first_name",
                        "link": {
                            "enabled": false,
                            "type": "resource",
                            "state": "new",
                            "dashboard": []
                        },
                        "tooltip": {
                            "enabled": true,
                            "type": "resource",
                            "template": "<div>aasa<\/div>"
                        },
                        "animation": {
                            "type": "none",
                            "loop": true,
                            "autoplay": true,
                            "duration": 1000
                        },
                        "userProperty": [],
                        "trigger": {
                            "enabled": false,
                            "type": "alarm",
                            "script": "return message.value > 0;",
                            "effect": "style"
                        },
                        "editable": true,
                        "styles": [],
                        "userId": "first_name"
                    });
                    canvas.add(text).renderAll().setActiveObject(text);
                    var JSon = JSON.stringify(canvas.toDatalessJSON(['id', 'lnk', 'lockUniScaling', 'borderColor', 'cornerColor', 'cornerSize']));
                    canvas.loadFromJSON(JSon, canvasJSONCallBack, function(o, object) {
                        console.log(JSon);
                        canvas.setActiveObject(object);
                    });


                    /!*canvas.loadFromJSON(response, function() {
                        canvas.renderAll();
                    },function(o,object){
                        console.log(o,object)
                    })*!/

                    /!*const option = {
                        name: 'New Image',
                        format: 'image/jpeg',
                        quality: 1,
                        multiplier: 7
                    }
                    const dataUrl = new fabric.Canvas.toDataURL(option);
                    if (dataUrl) {
                        const anchorEl = document.createElement('a');
                        anchorEl.href = dataUrl;
                        anchorEl.download = `${option.name}.jpg`;
                        document.body.appendChild(anchorEl); // required for firefox
                        anchorEl.click();
                        anchorEl.remove();
                    }*!/


                    //console.log(response);
                    /!*var canvas = new fabric.Canvas('c');
                    canvas.loadFromJSON(response);
                    canvas.toDataURL('png');*!/

                    // var canvas = new fabric.Canvas('c');
                    // canvas.loadFromJSON(response, function(){
                    //     var url = canvas.toDataURL();
                    //     var $img = getImage();
                    //     $imageContainer.append($img);
                    // });

                    /!*const anchorEl = document.createElement('a');
                    anchorEl.href = dataUrl;
                    anchorEl.download = `${option.name}.png`;
                    document.body.appendChild(anchorEl); // required for firefox
                    anchorEl.click();
                    anchorEl.remove();*!/

                }
            });

            function getImage(idx) {

                var width = 343;
                var height = 300;

                var resizedCanvas = document.createElement("c");
                var resizedContext = resizedCanvas.getContext("2d");

                resizedCanvas.width = "" + width;
                resizedCanvas.height = "" + height;

                var canvas = document.getElementById("canvas"+idx);

                resizedContext.drawImage(canvas, 0, 0, width, height);
                var myResizedData = resizedCanvas.toDataURL();

                return $('<img>').attr("src", myResizedData);

            }*/



            /*fabric.Image.prototype.toObject = (function(toObject) {
                return function() {
                    return fabric.util.object.extend(toObject.call(this), {
                        src: "http://infotute.abi.com/storage/custom_templates/templates/id_1623480041.json"
                    });
                };
            })(fabric.Image.prototype.toObject);*/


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

