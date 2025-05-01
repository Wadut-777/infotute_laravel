<!-- jquery-->
<script  src="{{ URL::asset('/static1/js/jquery-3.3.1.min.js')}}"></script>

<!-- Plugins js -->
<script  src="{{ URL::asset('/static1/js/plugins.js')}}"></script>
<!-- Popper js -->
<script  src="{{ URL::asset('/static1/js/popper.min.js')}}"></script>
<!-- Bootstrap js -->
<script  src="{{ URL::asset('/static1/js/bootstrap-441.min.js')}}"></script>
{{--<script  src="{{ URL::asset('/static1/js/bootstrap.min.js')}}"></script>--}}

{{--<script src="https://unpkg.com/bootstrap-material-design@4.1.1/dist/js/bootstrap-material-design.js" integrity="sha384-CauSuKpEqAFajSpkdjv3z9t8E7RlpJ1UP0lKM/+NdtSarroVKu069AlsRPKkFBz9" crossorigin="anonymous"></script>--}}
<!-- select2 -->
<script  src="{{ URL::asset('/static1/js/select2.min.js')}}"></script>
<!-- data-table -->
<script  src="{{ URL::asset('/static1/js/jquery.dataTables.min.js')}}"></script>
<!-- Counterup Js -->
<script  src="{{ URL::asset('/static1/js/jquery.counterup.min.js')}}"></script>
<!-- Moment Js -->
<script  src="{{ URL::asset('/static1/js/moment.min.js')}}"></script>
<!-- Waypoints Js -->
<script  src="{{ URL::asset('/static1/js/jquery.waypoints.min.js')}}"></script>
<!-- Scroll Up Js -->
<script  src="{{ URL::asset('/static1/js/jquery.scrollUp.min.js')}}"></script>
<!-- Full Calender Js -->
<script  src="{{ URL::asset('/static1/js/fullcalendar.min.js')}}"></script>
<!-- Chart Js -->
<script  src="{{ URL::asset('/static1/js/Chart.min.js')}}"></script>
<!-- jqueryUI-->
<script  src="{{ URL::asset('/static1/js/jqueryUI.js')}}"></script>

<script  src="{{ URL::asset('/static1/js/ddmenu.js')}}"></script>

<!-- bootstrap toogle-->
<script  src="{{ URL::asset('/static1/js/bootstrap-toggle.js')}}"></script>

<!-- Custom Js -->
<script  src="{{ URL::asset('/static1/js/main.js')}}"></script>

<!-- sweetalert-->
<script  src="{{ URL::asset('/static1/js/sweetalert.js')}}"></script>
<!-- bootstrap tags -->
<script  src="{{ URL::asset('/static1/js/bootstrap-tagsinput.js')}}"></script>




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

<!-- my custom js-->
<script  src="{{ URL::asset('/static1/js/my_custom_js.js')}}"></script>


{{--<script href="https://cdn.datatables.net/buttons/1.5.6/js/dataTables.buttons.min.js"></script>
<script href="https://cdn.datatables.net/buttons/1.5.6/js/buttons.flash.min.js"></script>
<script href="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
<script href="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
<script href="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
<script href="https://cdn.datatables.net/buttons/1.5.6/js/buttons.html5.min.js"></script>
<script href="https://cdn.datatables.net/buttons/1.5.6/js/buttons.print.min.js"></script>--}}

<script>

    function readAtNotification(nId) {
        $.ajax({
            method    :  "patch",
            url       :  "{{route('readat-notifications')}}",
            dataType  :  "json",
            data: {
                'notification_id'  :  nId,
                "_token"           :  "{{ csrf_token() }}",
            },
            beforeSend: function () {
                console.log("beforeSend");
            },
            success: function (response) {
                if(response.status==="success"){

                }
                else if(response.status==="fail"){
                    console.log("fail");
                }
            },
            error: function () {
                console.log("error");
            }
        })
    }

</script>
