{{-- Created and Maintain by Abinash Talukdar --}}
@extends('layouts.master1')
@section('title')
    Template
@endsection
@section('main-content')
    <div class="">
        @include('layouts.messages')
        <div class="row" style="margin-top: 1%">
            <div class="col-md-12">
                <div id="toolbar-container"></div>
                <div class="card">
                    <div class="card-header" style="color: black;background-color: #80bdff">
                        Template
                    </div>
                    <div class="card-body">
                        <form action="{{route('save-doc-template')}}" method="post">
                            @csrf
                            <input type="hidden" name="template_id" value="{{$template_id}}">
                            <div class="row">
                                <div class="col-md-3 form-group">
                                    <label for="template">Name</label>
                                    <input type="text" class="form-control" name="template" id="template" placeholder="Template Name" value="{{$template_name}}">
                                </div>
                                <div class="col-md-3 form-group">
                                    <label for="template_type">Template Type</label>
                                    @if($edit==0)
                                        <select name="template_type" id="template_type" class="form-control cls-template-type select2">
                                            <option value="" hidden selected disabled>-select-</option>
                                            <option value="application">Application</option>
                                            <option value="certificate">Certificate</option>
                                            <option value="email">Email</option>
                                            <option value="other">Other</option>
                                        </select>
                                    @else
                                        <span style="font-weight: bold">{{ucfirst($template_type)}}</span>
                                    @endif
                                </div>
                                @if($edit==0)
                                    <div class="col-md-3 form-group">
                                        <label>Background Image URL : <a href="{{route('certificate-background-image')}}" class="btn btn-primary" target="_blank">Images</a></label><input type="text" id="bgURL" name="bgURL" class="form-control">
                                        {{--<div><span>Page Width : </span><input type="text" name="width" id="width"></div>
                                        <div><span>Page Height : </span><input type="text" name="height" id="height"></div>--}}
                                        <div>

                                        </div>
                                    </div>
                                    <div class="col-md-3 form-group">
                                        <label for="orientation">Orientation</label>
                                        <select name="" id="orientation" class="form-control select2">
                                            <option value="" hidden selected disabled>--select--</option>
                                            <option value="a4portrait">A4 Portrait</option>
                                            <option value="a4landscape">A4 Landscape</option>
                                        </select>
                                    </div>
                                @endif
                            </div>

                            @if($edit==0)
                                <div class="col-md-12" align="right">
                                    <span id="btnBackground" class="btn btn-primary">Show</span>
                                </div>
                            @endif

                            <div class="row">
                                <div class="col-md-10">

                                    @if($edit==0)

                                        <div id="divOther" hidden>
                                            <div class="card">
                                                <div class="card-body">
                                                    <label for="editor"></label>
                                                    <textarea name="editor_other" id="editor_other" class="editor">@include($template_path_other)</textarea>
                                                </div>
                                            </div>
                                        </div>
                                        <div id="divCertificate" hidden>
                                            <div class="card">
                                                <div class="card-body">
                                                    <label for="editor"></label>
                                                    <textarea name="editor_certificate" id="editor_certificate" class="editor">@include($template_path_certificate)</textarea>
                                                </div>
                                            </div>
                                        </div>
                                    @else
                                        <div class="card">
                                            <div class="card-body">
                                                <div>
                                                    <label for="editor"></label>
                                                    <textarea name="editor" class="editor">@include($template_path)</textarea>
                                                </div>
                                            </div>
                                        </div>
                                    @endif
                                    <div align="right">
                                        <button type="submit" class="btn btn-primary btn-lg saveBtn" hidden>Save</button>
                                        <span id="btnPreview" class="btn btn-primary btn-lg saveBtn" hidden>Print Preview</span>
                                    </div>

                                </div>
                                <div class="col-md-2" style="margin-top: 9%">
                                    <div id="dynamicFields" hidden >
                                        <div class="card">
                                            <div class="card-body">
                                                <div>{{$inst_name}}</div>
                                                <div>{{$username}}</div>
                                                <div>{{$inst_url}}</div>
                                                {{--<div class="draggableFields">{{$password}}</div>--}}
                                            </div>
                                        </div>
                                    </div>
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
    {{--<script src="https://cdn.ckeditor.com/4.12.1/full/ckeditor.js"></script>--}}
    <script src="{{ URL::asset('/static1/js/ckeditor/ckeditor.js')}}"></script>
    {{--<script src="https://cdn.ckeditor.com/4.12.1/full/ckeditor.js"></script>--}}

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jQuery.print/1.3.3/jQuery.print.min.js"></script>
    <script>

        $(document).ready(function () {

            $('#btnPreview').on('click',function(){
                let tem_type   = $('#template_type').val();
                if(tem_type==="certificate"){
                    $.print($('#editor_certificate').text());
                    console.log($('#editor_certificate').text())
                }
                else {
                    $.print("#editor_other");
                }


            });

            $('#btnBackground').click(function () {
                let tem_type   = $('#template_type').val();

                if(tem_type!=""){
                    $('.saveBtn').prop('hidden',false);
                }


                if(tem_type==="certificate"){
                    let textTextArea    =   $("#editor_certificate").text();
                    let styleTagEndPosition = textTextArea.search('</head>');
                    index = styleTagEndPosition -1;

                    let bgI =   $('#bgURL').val();
                    let ori =   $('#orientation').val();
                    let wid =   null;
                    let hei =   null;
                    if (ori==="a4portrait"){
                        wid  =  18;
                        hei  =  27.5;
                    }
                    else if (ori==="a4landscape"){
                        wid  =  27.5;
                        hei  =  18;
                    }
                    else {

                    }

                    let cusCSS  =   "<style>" +
                        "body{" +
                        "height: "+hei+"cm;width: "+wid+"cm;"+
                        "background-image: url("+bgI+");"+
                        "background-repeat: no-repeat;"+
                        "background-size: "+wid+"cm "+hei+"cm;"+
                        "    }" +
                        "@media print {" +
                        "    a[href]:after {" +
                        "        content: none;" +
                        "    }" +
                        "}" +
                        "page[size=\"A4\"] {" +
                        "    width: "+wid+"cm;" +
                        "    height: "+hei+"cm;" +
                        "    display: block;" +
                        "    margin: 0 auto;" +

                        "}" +
                        "@page {" +
                        "    margin: 0px;" +
                        "    size: A4;" +
                        "" +
                        "}" +
                        "@media print {" +
                        "    html, body {" +
                        "        width: "+wid+"cm;" +
                        "        height: "+hei+"cm;" +
                        "    }" +
                        "}" +
                        "</style>";
                    CKEDITOR.instances.editor_certificate.setData(textTextArea.substr(0, index) + cusCSS + textTextArea.substr(index));
                }
                else {
                    let textTextArea    =   $("#editor_other").text();
                    let styleTagEndPosition = textTextArea.search('</head>');
                    index = styleTagEndPosition -1;

                    let bgI =   $('#bgURL').val();
                    let ori =   $('#orientation').val();
                    let wid =   null;
                    let hei =   null;
                    if (ori==="a4portrait"){
                        wid  =  19;
                        hei  =  27.5;
                    }
                    else if (ori==="a4landscape"){
                        wid  =  27.5;
                        hei  =  19;
                    }
                    else {

                    }

                    let cusCSS  =   "<style>" +
                        "body{" +
                        "height: "+hei+"cm;width: "+wid+"cm;"+
                        "background-image: url("+bgI+");"+
                        "background-repeat: no-repeat;"+
                        "background-size: "+wid+"cm "+hei+"cm;"+
                        "@media print {" +
                        "    a[href]:after {" +
                        "        content: none;" +
                        "    }" +
                        "}" +
                        "page[size='A4'] {" +
                        "    width: "+wid+"cm;" +
                        "    height: "+hei+"cm;" +
                        "    display: block;" +
                        "    margin: 0 auto;" +

                        "}" +
                        "@page {" +
                        "    margin: 0px;" +
                        "    size: A4;" +
                        "" +
                        "}" +
                        "@media print {" +
                        "    html, body {" +
                        "        width: "+wid+"cm;" +
                        "        height: 100%" +
                        "    }" +
                        "}" +
                        "</style>";
                    CKEDITOR.instances.editor_other.setData(textTextArea.substr(0, index) + cusCSS + textTextArea.substr(index));
                }


            });

            $(".draggableFields").draggable({
                connectToSortable   : ".sort-field",
                helper              : 'clone',
                revert              : "invalid",
                start: function (event, ui) {
                    console.log("before stop");
                },
                stop: function (event, ui) {
                    console.log("after stop");
                }
            });

            $(".editor").droppable({

            });

            $('.cls-template-type').change(function(){
                $('#dynamicFields').prop('hidden',false);
                let tem_type = $(this).val();
                if (tem_type==="certificate"){
                    $('#divCertificate').prop('hidden',false);
                    $('#divOther').prop('hidden',true);
                }
                else {
                    console.log(tem_type);
                    $('#divCertificate').prop('hidden',true);
                    $('#divOther').prop('hidden',false);
                }
            });

            /*DecoupledEditor
                .create( document.querySelector( '#editor' ) )
                .then( editor => {
                    const toolbarContainer = document.querySelector( '#toolbar-container' );

                    toolbarContainer.appendChild( editor.ui.view.toolbar.element );
                } )
                .catch( error => {
                    console.error( error );
                } );*/

            let editor_config = {
                extraPlugins   :  'uploadimage',
                fullPage       :  true,
                allowdContent  :  true,
                startupFocus   :  false,
                uiColor        :  '#FFFFFF',
                height         :  '500px',
                //removeButtons   :  'Source,Print,NewPage',

                /*filebrowserBrowseUrl: "{{ asset('ckfinder/ckfinder.html?Type=Files') }}",
                filebrowserImageBrowseUrl: "{{ asset('ckfinder/ckfinder.html?Type=Images') }}",
                filebrowserFlashBrowseUrl: "{{ asset('ckfinder/ckfinder.html?Type=Flash') }}",
                filebrowserUploadUrl: "{{ asset('ckfinder/core/connector/php/connector.php?command=QuickUpload&type=Files') }}",
                filebrowserFlashUploadUrl: "{{ asset('ckfinder/core/connector/php/connector.php?command=QuickUpload&type=Flash') }}"*/

                //filebrowserBrowseUrl: "{{ route('custom-template') }}",
                filebrowserImageBrowseUrl: "{{ route('display-server-image',['_token' => csrf_token() ]) }}",
                filebrowserImageUploadUrl: "{{ route('send-to-server-image',['_token' => csrf_token() ]) }}",

            };

            let val = "<?php echo $edit ?>";
            if (val==0){
                CKEDITOR.replace( 'editor_other',editor_config);

                CKEDITOR.replace( 'editor_certificate',editor_config);
            }
            else {
                CKEDITOR.replace( 'editor',editor_config);
            }

        });
    </script>
@endsection
