<div class="modal fade" id="invoicePaymentModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content"  style="width: 100%; padding: 0px !important;">
            <form action="{{route("invoice-payment")}}" method="post">
                @csrf
                <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary" style="">
                    <h5 class="modal-title col-12 text-center" id="exampleModalLabel" style="color: black">Payments Collection</h5>
                    <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                    </button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        {{--<h4>{{$userDetails->first_name}} {{$userDetails->last_name}}</h4>
                        <h6>{{$userDetails->class_name}} ({{$userDetails->section_name}}) <b>--}}{{--Unique Id: {{$unique_id}}--}}{{--
                            </b></h6>--}}
                        <div class="row">
                            <div class="col-6">
                                <span style="font-size: 20px">Name : </span>
                                <span id="StudentDetails" style="font-size: 20px"></span>
                            </div>
                            <div class="col-3">
                                <span style="font-size: 20px">Class : </span>
                                <span id="ClassSection" style="font-size: 20px"></span>
                            </div>
                            <div class="col-3">
                                <span style="font-size: 20px">Unique Id : </span>
                                <span id="UniqueId" style="font-size: 20px"></span>
                            </div>
                        </div>

                       <div class="table-responsive" style="margin-top: 2%">
                            <table class="table table-bordered">
                                <thead class="thead-dark" style="text-align: center">
                                <tr>
                                    <td>sl</td>
                                    <td>Line Item</td>
                                    <td>Rate</td>
                                    <td>Qty</td>
                                    <td>discount</td>
                                    <td>Cus Discount</td>
                                    <td>Item Total</td>
                                </tr>
                                </thead>
                                <tbody style="text-align: center">
                                <tr v-for="(sinItem,index) in invoiceItem" {{--v-if="sinItem['item_name']!=='Late Fine'"--}}>
                                    <td>
                                        @{{ ++index }}
                                    </td>
                                    <td>
                                        <div>
                                            <label for="" class="form-control">@{{ sinItem['item_name'] }}</label>
                                        </div>
                                        {{--<div>
                                            <label for="" class="form-control">@{{ sinItem['item_description'] }}</label>
                                        </div>--}}
                                    </td>
                                    <td>
                                        <label for="" class="form-control">@{{ sinItem['rate'] }}</label>
                                    </td>
                                    <td>
                                        <label for="" class="form-control">@{{ sinItem['qty'] }}</label>
                                    </td>
                                    <td>
                                        <span v-for="sinDis in sinItem['discount']" class="badge badge-pill badge-success-light">@{{sinDis['name']}}[ @{{sinDis['percentage']}} %]</span>
                                    </td>
                                    <td>
                                        <span v-if="sinItem['dis_type']=='amount'">
                                                                                            Rs @{{ sinItem['cus_discount'] }}
                                                                                        </span>
                                        <span v-else-if="sinItem['dis_type']=='percentage'">
                                                                                            @{{ sinItem['cus_discount'] }} %
                                                                                        </span>
                                        {{--<span v-else-if="grandDiscount!==0">@{{ grandDiscount }}</span>--}}
                                        <span v-else-if="sinItem['item_name']!=='Late Fine'">@{{ grandDiscount }}</span>
                                    </td>
                                    <td>
                                        <span v-if="sinItem['dis_type']=='amount'">
                                                                                            @{{ sinItem['rate'] * sinItem['qty'] - sinItem['cus_discount'] }}
                                                                                        </span>
                                        <span v-else-if="sinItem['dis_type']=='percentage'">
                                                                                            @{{ (sinItem['rate'] * sinItem['qty']) - ((sinItem['cus_discount']/100)*(sinItem['rate'] * sinItem['qty']))  }}
                                                                                        </span>

                                        <span v-else-if="sinItem['item_name']=='Late Fine'">@{{ sinItem['rate'] * sinItem['qty'] }}</span>
                                        <span  v-else>
                                                                                            @{{ (sinItem['rate'] * sinItem['qty']) - ((sinItem['cus_discount']/100)*(sinItem['rate'] * sinItem['qty'])) -  grandDiscount }}
                                                                                        </span>
                                    </td>
                                </tr>
                          {{--      <tr v-for="(sinItem,index) in lateItem" style="color: red">
                                    <td>
                                    </td>
                                    <td>
                                        <div>
                                            <label for="" class="form-control">@{{ sinItem['item_name'] }}</label>
                                        </div>
                                        --}}{{--<div>
                                            <label for="" class="form-control">@{{ sinItem['item_description'] }}</label>
                                        </div>--}}{{--
                                    </td>
                                    <td>
--}}{{--                                        <label for="" class="form-control">@{{ sinItem['rate'] }}</label>--}}{{--
                                    </td>
                                    <td>
--}}{{--                                        <label for="" class="form-control">@{{ sinItem['qty'] }}</label>--}}{{--
                                    </td>
                                    <td>
                                        <span v-for="sinDis in sinItem['discount']" class="badge badge-pill badge-success-light">@{{sinDis['name']}}[ @{{sinDis['percentage']}} %]</span>
                                    </td>
                                    <td>

                                    </td>
                                    <td>
--}}{{--                                        <input type="text" :value="sinItem['rate'] * sinItem['qty']" size="3" v-model="fineAmt">--}}{{--
                                        <input type="text" size="3" v-model="fineAmt">
                                        <button type="button" ref="myButton" @click="verifyLate">Apply</button>
                                    </td>
                                </tr>--}}
                                </tbody>
                            </table>
                            <hr>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="text-success form-label" for="">Due Amount</label>
                                <span class="form-control">Rs. @{{ due_amount }}</span>
                            </div>
                        </div>
                        <div class="col-md-6" hidden>
                            <div class="form-group">
                                <label class="text-success form-label" for="">Payment Amount</label>
                                <input type="text" v-if="financeFees.partial_payment==1" name="paid_amount" class="form-control" v-model="pay_amount_partial" required @keypress="isNumber($event)">
                                <input type="text" v-if="financeFees.partial_payment==0" name="paid_amount" class="form-control" readonly v-model="pay_amount" required @keypress="isNumber($event)">
                                <small v-if="financeFees.partial_payment==0" style="color: red">Partial Payment Unavailable</small>
                            </div>
                        </div>
                    </div>


                    @include('finance.payment_modal')
                    {{--<div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="">Discount Reason</label>
                                <input type="text" class="form-control" value="" name="discount_reason">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="">Discount Amount</label>
                                <input type="text" class="form-control onlyNumeric" v-model="discount_amount" name="discount_amount" value="" @keypress="isNumber($event)">
                            </div>
                        </div>
                    </div>--}}
                </div>
                <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                <div class="modal-footer">
                    <input type="hidden" id="unique_id" name="sess_id" value="{{$session_id}}">
                    <button type="submit" class="btn btn-primary" v-if="payment_type=='manual' && financeFees.partial_payment==0">Collect Payment @{{ due_amount - discount_amount }} </button>
                    <button type="submit" class="btn btn-primary" v-if="payment_type=='manual' && financeFees.partial_payment==1">Save </button>
                    <span id="virtualPay" @click="pay()" class="btn btn-primary" v-if="payment_type=='virtual'" :disabled="isButtonDisabled">Save</span>
                    <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
                    <input type="hidden" name="invoice_id" v-model="invoiceId">
                    {{--<input type="hidden" name="unique_id" value="{{$unique_id}}">--}}
{{--                    <input type="hidden" id="payTotalAmount" name="payTotalAmount" value="" v-model="sub1">--}}
                </div>
                </div>
            </form>
        </div>
    </div>
</div>

