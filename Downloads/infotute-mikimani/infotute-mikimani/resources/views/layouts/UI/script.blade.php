{{--<script src="{{URL::asset('assets/js/vendors/jquery-3.2.1.min.js')}}"></script>--}}
<!--carousel-->
{{-- <script  src="{{ URL::asset('/static1/js/vendors.min.js')}}"></script> --}}



<script src="{{URL::asset('assets/js/vendors/bootstrap.bundle.min.js')}}"></script>
<script src="{{URL::asset('assets/js/vendors/jquery.sparkline.min.js')}}"></script>
<script src="{{URL::asset('assets/js/vendors/selectize.min.js')}}"></script>
<script src="{{URL::asset('assets/js/vendors/jquery.tablesorter.min.js')}}"></script>
<script src="{{URL::asset('assets/js/vendors/circle-progress.min.js')}}"></script>
<script src="{{URL::asset('assets/plugins/rating/jquery.rating-stars.js')}}"></script>
<script src="{{URL::asset('assets/plugins/flot/jquery.flot.js')}}"></script>
<script src="{{URL::asset('assets/plugins/flot/jquery.flot.fillbetween.js')}}"></script>
<script src="{{URL::asset('assets/plugins/flot/jquery.flot.pie.js')}}"></script>


<!-- Echarts Js-->
{{--<script src="{{URL::asset('assets/plugins/echarts/echarts.js')}}"></script>
<script src="{{URL::asset('assets/js/index1.js')}}"></script>--}}

<!-- popover js -->
<script src="{{URL::asset('assets/js/popover.js')}}"></script>

<!-- Moment Js -->
<script  src="{{ URL::asset('/static1/js/moment.min.js')}}"></script>
<!--othercharts js-->
<script src="{{URL::asset('assets/js/othercharts.js')}}"></script>

<!-- Charts Plugin -->
<script src="{{URL::asset('assets/plugins/chart/Chart.bundle.js')}}"></script>
<script src="{{URL::asset('assets/plugins/chart/utils.js')}}"></script>

<!--Jquery.knob js-->
<script src="{{URL::asset('assets/plugins/othercharts/jquery.knob.js')}}"></script>

<!--Amcharts Charts Plugin -->
<script src="{{URL::asset('assets/plugins/am-chart/amcharts.js')}}"></script>
<script src="{{URL::asset('assets/plugins/am-chart/serial.js')}}"></script>

<!-- peitychart -->
<script src="{{URL::asset('assets/plugins/peitychart/jquery.peity.min.js')}}"></script>
<script src="{{URL::asset('assets/plugins/peitychart/peitychart.init.js')}}"></script>

<!--Horizontal-menu Js-->
<script src="{{URL::asset('assets/plugins/horizontal-menu/webslidemenu.js')}}"></script>

<!-- Custom scroll bar Js-->
<script src="{{URL::asset('assets/plugins/scroll-bar/jquery.mCustomScrollbar.concat.min.js')}}"></script>

<!-- Custom Js-->
<script src="{{URL::asset('assets/js/custom.js')}}"></script>

<!-- forn-wizard js-->
<script src="{{URL::asset('assets/plugins/forn-wizard/js/material-bootstrap-wizard.js')}}"></script>
<script src="{{URL::asset('assets/plugins/forn-wizard/js/jquery.validate.min.js')}}"></script>
<script src="{{URL::asset('assets/plugins/forn-wizard/js/jquery.bootstrap.js')}}"></script>
<script src="{{URL::asset('assets/plugins/bootstrap-wizard/jquery.bootstrap.wizard.js')}}"></script>
<script src="{{URL::asset('assets/plugins/bootstrap-wizard/wizard.js')}}"></script>

<!-- Data tables -->
<script src="{{URL::asset('assets/plugins/datatable/jquery.dataTables.min.js')}}"></script>
<script src="{{URL::asset('assets/plugins/datatable/dataTables.bootstrap4.min.js')}}"></script>
<script src="{{URL::asset('assets/plugins/datatable/datatable.js')}}"></script>

<!--Select2 js -->
<script src="{{URL::asset('assets/plugins/select2/select2.full.min.js')}}"></script>

<!-- Timepicker js -->
<script src="{{URL::asset('assets/plugins/time-picker/jquery.timepicker.js')}}"></script>
<script src="{{URL::asset('assets/plugins/time-picker/toggles.min.js')}}"></script>

<!-- Datepicker js -->
<script src="{{URL::asset('assets/plugins/date-picker/spectrum.js')}}"></script>
<script src="{{URL::asset('assets/plugins/date-picker/jquery-ui.js')}}"></script>
<script src="{{URL::asset('assets/plugins/input-mask/jquery.maskedinput.js')}}"></script>

<!-- Inline js -->
<script src="{{URL::asset('assets/js/select2.js')}}"></script>

<!-- file uploads js -->
<script src="{{URL::asset('assets/plugins/fileuploads/js/dropify.js')}}"></script>
<script src="{{URL::asset('assets/plugins/fileuploads/js/dropify-demo.js')}}"></script>


<script src="{{URL::asset('assets/js/ddmenu.js')}}"></script>

<script  src="{{ URL::asset('/static1/js/axios.js')}}"></script>

{{--sweet alert--}}
<script src="{{URL::asset('vendor/sweetalert/sweetalert.all.js')}}"></script>


<script src="https://cdn.jsdelivr.net/npm/@fengyuanchen/datepicker@0.6.5/dist/datepicker.min.js"></script>
<link href="https://cdn.jsdelivr.net/npm/@fengyuanchen/datepicker@0.6.5/dist/datepicker.min.css" rel="stylesheet">

<!-- Full Calender Js -->
<script  src="{{ URL::asset('/static1/js/fullcalendar.min.js')}}"></script>

<!-- Custom JS-->
<script src="{{URL::asset('assets/js/fullcalendar.js')}}"></script>
<script src="{{URL::asset('assets/js/custom.js')}}"></script>

<!-- bootstrap toogle-->
<script  src="{{ URL::asset('/static1/js/bootstrap-toggle.js')}}"></script>

<!-- sweetalert-->
<script  src="{{ URL::asset('/static1/js/sweetalert.js')}}"></script>

<!--sidemenu-->
<script  src="{{ URL::asset('assets/plugins/toggle-sidebar/sidemenu.js')}}"></script>


<script  src="{{ URL::asset('/static1/js/my_custom_js.js')}}"></script>

{{--<script  src="{{ URL::asset('/static1/js/jquery-lazyload-191.js')}}"></script>--}}


{{--<script  src="{{ URL::asset('/static1/js/jqueryUI.js')}}"></script>--}}

{{-- Datatable --}}
{{-- <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.11.3/js/jquery.dataTables.js"></script> --}}
{{--
<script src="{{ asset('vendor/datatables/buttons.server-side.js') }}"></script>
@stack('scripts') --}}

<!-- vue -->
@php $url       = url()->current(); @endphp
@php $urlArray  =  explode('/', trim($url, '/')); @endphp
@if(array_key_exists(3, $urlArray))
    @php $final = explode('/', trim($url, '/'))[3]; @endphp
@else
    @php $final = "demo"; @endphp
@endif

@if(($final<>"leave") && ($final<>"payroll"))
    <script  src="{{ URL::asset('/static1/js/vue.js')}}"></script>

    {{--<script src="https://unpkg.com/vue-multiselect@2.1.0/dist/vue-multiselect.min.js"></script>--}}

    <script  src="{{ URL::asset('/static1/js/axios.js')}}"></script>
    {{--vue date picker--}}
    <script  src="{{ URL::asset('/static1/js/vuejs-datepicker.js')}}"></script>
    <script  src="{{ URL::asset('/static1/js/VueDraggableResizable.umd.js')}}"></script>

    <script  src="{{ URL::asset('/static1/js/vuejs-datatable.js')}}"></script>

    <script  src="{{ URL::asset('/static1/js/vue-multiselect.min.js')}}"></script>
@endif
