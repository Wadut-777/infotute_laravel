@extends('layouts.UI.master')
@section('title')
    Invoices
@endsection
@section('custom-css')
    <style>

    </style>
@endsection
@section('main-content')
    <div class="container-fluid" id="fixme">

        <div class="col-md-8 col-md-offset-2">

            <div>

                <form id="form1" action="#" method="post">

                    <button id="online1" type="submit" class="btn btn-info jurassic masudBtn " style="width: 320px;">
                        <b>PAY NOW USING ONLINE PAYMENT</b>
                    </button>
                </form>
                <br><br>



                <div style="height: 25px;">&nbsp;</div>

            </div>


        </div>
    </div>
@endsection
@section('custom-script')
    <script>

        $(function () {

            $("#online1").click(function (e) {
                e.preventDefault();
                $(this).attr("disabled", true);
                var xx="{{ route('check-payment') }}";
                $.get(xx,{ invoice_id: "0dpJxXk7RGyO5jPQ89aL", amount: 1200 }, function (data) {
                    console.log(data);
                    $("#form1").attr("action", "https://pgi.billdesk.com/pgidsk/PGIMerchantPayment");
                    $('#form1').append("<input type='hidden' name='msg' value='" + data + "' />");
                    $("#form1").submit();
                });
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
