<html>
<head>
    <link rel="stylesheet" href="{{URL::asset('template_editor_v4/vendor/spectrum.min.css')}}"></link>
    <link rel="stylesheet" href="{{URL::asset('template_editor_v4/lib/style.css')}}">
{{--    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>--}}
    <script src="{{URL::asset('new_UI/jquery.js')}}"></script>
    <script  src="{{ URL::asset('/new_UI/js/axios.js')}}"></script>
    <script>
        jQuery.fn.outerHTML = function() {
            return jQuery('<div />').append(this.eq(0).clone()).html();
        };
        Number.prototype.countDecimals = function () {
            if(Math.floor(this.valueOf()) === this.valueOf()) return 0;
            return this.toString().split(".")[1].length || 0;
        }
    </script>
{{--    <script src="https://cdnjs.cloudflare.com/ajax/libs/fabric.js/3.6.3/fabric.min.js"></script>--}}
    <script src="{{URL::asset('template_editor_v4/vendor/fabric363.min.js')}}"></script>

{{--    <script src="https://cdn.jsdelivr.net/npm/spectrum-colorpicker2/dist/spectrum.min.js"></script>--}}
    <script src="{{URL::asset('template_editor_v4/vendor/spectrum.min.js')}}"></script>

{{--    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/spectrum-colorpicker2/dist/spectrum.min.css">--}}

    <script src="{{URL::asset('template_editor_v4/vendor/grapick.min.js')}}"></script>
    <link rel="stylesheet" href="{{URL::asset('template_editor_v4/vendor/grapick.min.css')}}">

    <script src="{{URL::asset('template_editor_v4/vendor/undo-redo-stack.js')}}"></script>

    <script src="{{URL::asset('template_editor_v4/lib/core.js')}}"></script>
    <script src="{{URL::asset('template_editor_v4/lib/toolbar.js')}}"></script>
    <script src="{{URL::asset('template_editor_v4/lib/canvas.js')}}"></script>
    <script src="{{URL::asset('template_editor_v4/lib/shapes.js')}}"></script>

    <script src="{{URL::asset('template_editor_v4/lib/freeDrawSettings.js')}}"></script>
    <script src="{{URL::asset('template_editor_v4/lib/canvasSettings.js')}}"></script>
    <script src="{{URL::asset('template_editor_v4/lib/selectionSettings.js')}}"></script>

    <script src="{{URL::asset('template_editor_v4/lib/drawingLine.js')}}"></script>
    <script src="{{URL::asset('template_editor_v4/lib/drawingPath.js')}}"></script>
    <script src="{{URL::asset('template_editor_v4/lib/drawingText.js')}}"></script>
    <script src="{{URL::asset('template_editor_v4/lib/tip.js')}}"></script>
    <script src="{{URL::asset('template_editor_v4/lib/upload.js')}}"></script>
    <script src="{{URL::asset('template_editor_v4/lib/apiUpload.js')}}"></script>
    <script src="{{URL::asset('template_editor_v4/lib/copyPaste.js')}}"></script>

    <script src="{{URL::asset('template_editor_v4/lib/utils.js')}}"></script>
    <script src="{{URL::asset('template_editor_v4/lib/zoom.js')}}"></script>
    <script src="{{URL::asset('template_editor_v4/lib/saveInBrowser.js')}}"></script>

    <title>Template</title>
</head>
<body>
<div id="image-editor-container"></div>
</body>
<script src="{{URL::asset('template_editor_v4/script.js')}}"></script>
</html>
