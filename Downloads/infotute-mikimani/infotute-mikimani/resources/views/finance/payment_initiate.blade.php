@extends('layouts.UI.master')
@section('title')
    Invoices
@endsection
@section('custom-css')
    <style>

    </style>
@endsection
@section('main-content')
    <div class="content-area">
        <div class="container-fluid" style="margin-top: 59px">
            <div class="page-header">
                <h4 class="page-title">INVOICE</h4>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="#">Finance</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Invoice</li>
                </ol>
            </div>


            <div class="card" id="invoiceDiv">
                <div class="card-header" id="newAccountModal1">
                    <div class="row">
                        <div>
                            <span style="color: black;font-size: 20px;">All Invoice(s)</span>
                        </div>
                    </div>
                </div>
                <div class="card-body" id="updateFeeBlock">
                    <div class="table-responsive">

                        <span @click="pay()">Pay</span>

                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('custom-script')
    <script src="https://pgi.billdesk.com/payments-checkout-widget/src/app.bundle.js"></script>
    <script>

        $(function () {

            let app = new Vue({
                el  :   '#invoiceDiv',
                components: {
                },
                data(){
                    return{
                    }
                },

                methods:{
                    pay(){
                        $.ajax({
                            type: 'GET',
                            url: "{{route('check-payment')}}",
                            data: {
                                'invoice_id'    :   "0dpJxXk7RGyO5jPQ89aL",
                                'amount'        :   1200,
                                "_token"        :   "{{ csrf_token() }}",
                            },
                            success: function (data) {
                                if(data.status=="success") {
                                    bdPayment.initialize({
                                        "msg": data.strAndChecksum,
                                        "options": {
                                            "enableChildWindowPosting": data.enableChildWindowPosting,
                                            "enablePaymentRetry": data.enablePaymentRetry,
                                            "retry_attempt_count": data.retry,
                                            //"txtPayCategory": data.txtPayCategory
                                        },
                                        "callbackUrl": data.callbackUrl
                                    });
                                }
                                else if(data.status=="error"){
                                    alert(data.message);
                                }
                                else{
                                    alert(data.message);
                                }
                            },
                            error: function (error) {

                            }
                        });
                    },
                },
                computed:{
                },
                mounted:function(){
                },
                created(){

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
                console.log('catch data table error : all-classes');
                console.log(err.message);
            }


        });
    </script>
@endsection
