@extends('layouts_new.master')
@section('custom-head')
    <title>Library Management</title>
@endsection
@section('custom-css')
    <link rel="stylesheet" href="{{ asset('static1/v-autocomplete/v-autocomplete.css') }}">
    <link rel="stylesheet" href="{{ asset('static1/v-autocomplete/custom.css') }}">

    <style>

        .form-group input[type=file] {
            opacity: 1!important;
            position: relative!important;
        }

        .happyReza
        {
            color: green;
        }
        .angryReza
        {
            color: red;
        }

        .rheaGap
        {
            padding-bottom: 15px;
        }
        .head
        {
            font-weight: bold;
        }

        .modal{
           /* margin-top: 14%;*/
            /*padding: 20px;*/
            /*width: 90%;*/
        }
        select.form-control {
            border: 1px solid #e3ebf3;
            box-shadow: none;
            border-radius: 5px;
        }
        .text-nowrap {
            white-space: none!important;
        }

        /*table {*/
        /*    table-layout:fixed;!important;*/
        /*}*/

        #ex4 .p1[data-count]:after{
            position:absolute;
            right:10%;
            top:8%;
            content: attr(data-count);
            font-size:40%;
            padding:.2em;
            border-radius:50%;
            line-height:1em;
            color: white;
            background:rgba(255,0,0,.85);
            text-align:center;
            min-width: 1em;
        //font-weight:bold;
        }


        #ex3 .fa-stack[data-count]:after{
            position:absolute;
            right:0%;
            top:1%;
            content: attr(data-count);
            font-size:30%;
            padding:.6em;
            border-radius:50%;
            line-height:.8em;
            color: white;
            background:rgba(255,0,0,.85);
            text-align:center;
            min-width: 1em;
            font-weight:bold;
        }


        /* on ex2 if you include bootstrap v3 css the number is a rounded circle with the .has-badge class */
        #ex2 .fa-stack[data-count]:after{
            position:absolute;
            right:0%;
            top:1%;
            content: attr(data-count);
            font-size:30%;
            padding:.6em;
            border-radius:999px;
            line-height:.75em;
            color: white;
            background:rgba(255,0,0,.85);
            text-align:center;
            min-width:2em;
            font-weight:bold;
        }




        #ex1 .icon-grey {color: grey}
        #ex1 i {
            width:100px;
            text-align:center;
            vertical-align:middle;
            position: relative;
        }
        #ex1 .badge:after{
            content:"100";
            position: absolute;
            background: rgba(0,0,255,1);
            height:2rem;
            top:1rem;
            right:1.5rem;
            width:2rem;
            text-align: center;
            line-height: 2rem;;
            font-size: 1rem;
            border-radius: 50%;
            color:white;
            border:1px solid blue;
        }
        .cart-button{
            position: fixed;
            top: 30%;
            right: 1%;
            z-index:2;
        }
        .accordion .card .card-header{
            cursor:pointer;
        }
    </style>
@endsection
@section('main-content')
    <div class="content-area">
        <div class="container-fluid" id="bookSearchForReturnDiv">
            <div class="box top-header top-header-favorit bg-warning mb-1" style="position: relative;  padding: 5px;">
                <div class="row">
                    <div class="col-7">
                        <div class="author-thumb" style="float: left; margin-right: 10px;">
                            <img src="{{asset("/new_UI/images/Book Return.svg/")}}" class="img-fluid me-1 w-50" alt="" style="margin-left: 30px" />
                        </div>
                        <div class="author-content" >
                            <a href="javascript:void(0);" class="h3 author-name">Library Management</a>
                            <div class="country">INFOTUTE |  School Management System</div>
                        </div>

                    </div>
                    <div class="col-5">
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{route("dashboard")}}">Home</a></li>
                                    <li class="breadcrumb-item"><a href="#">Library Management</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Book Return</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-xl-12">
                    <div class="box">
                        @include('library.library_transection_topbar')
                        <div class="box-body">
                            <div class="row">
                                <h5>Search Book</h5>
                                <div class="col-xl-6 col-lg-6 col-12">
                                    <label class="text-success form-label" for="">Book ID</label>
                                    <v-autocomplete
                                        input-class="form-control"
                                        v-model="selectedBookRef"
                                        :items="searchedBookList"
                                        :get-label="getBookRefLabel"
                                        :component-item='bookItemTemplate'
                                        :auto-select-one-item="false"
                                        :input-attrs="bookRefInputAttr"
                                        @item-clicked="showBookNMemberInfo"
                                        @update-items="updateBookRefItems">
                                    </v-autocomplete>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-6" v-if="hasMemberInfo">

                    <div class="card pb-2 animated flipInX">
                        <div class="card-body">
                            <h5 class="text-center font-bold">
                                <u>@{{ memberTypeCard }} Card</u>
                            </h5>
                            <div class="row pb-2">
                                <div class="col-3 p-0">
                                    <div class="d-flex justify-content-center">
                                        <img :src="memberPhotoLink" :alt="memberName" class="rounded-circle img-thumbnail">
                                    </div>
                                </div>
                                <div class="col-9">
                                    <div class="row">
                                        <div class="col-4">Member ID</div>
                                        <div class="col-8">
                                            <span id="searchedMemberId">@{{ memberUniqueId }}</span>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-4">Member Name</div>
                                        <div class="col-8"> @{{ memberName }}</div>
                                    </div>
                                    <div class="row">
                                        <div class="col-4">Contact Number</div>
                                        <div class="col-8"> @{{ memberContactNumber }}</div>
                                    </div>
                                    <div class="row">
                                        <div class="col-4">Email ID</div>
                                        <div class="col-8"> @{{ memberEmail }}</div>
                                    </div>
                                </div>
                            </div>
                            <div class="row border-top border-bottom">
                                <div class="col-3 d-flex justify-content-center align-self-center">
                                    <button class="btn btn-block btn-outline-danger font-bold">Send Notification</button>
                                </div>
                                <div class="col-3 border-left text-center d-flex justify-content-center align-self-center">
                                    <span class="badge badge-primary m-2 p-2">@{{ bookIssueHistory.length }} Issued</span>

                                </div>
                                <div class="col-3 border-left text-center d-flex justify-content-center align-self-center">
                                    <span class="badge badge-success m-2 p-2" v-if="memberTypeCard === 'Teacher' && ('teacher' in librarySettings)">
                                        @{{ Math.max(0,librarySettings.teacher.maxBookOnHold - bookIssueHistory.length) }} Remaining

                                    </span>
                                    <span class="badge badge-success m-2 p-2" v-else-if="memberTypeCard === 'Student' && ('student' in librarySettings)">
                                        @{{ Math.max(0,librarySettings.student.maxBookOnHold - bookIssueHistory.length) }} Remaining
                                    </span>
                                    <span class="badge badge-success m-2 p-2" v-else>
                                        @{{ Math.max(0, librarySettings.common.maxBookOnHold - bookIssueHistory.length) }} Remaining
                                    </span>

                                </div>
                                <div class="col-3 border-left text-center d-flex justify-content-center align-self-center">
                                    <div v-for="copy in bookCopy">
                                        <span class="badge badge-danger m-2 p-2" v-if="Date.now() > new Date(copy.shouldReturnOn)">Penalty: @{{  copy.bookPenalty }}
</span>
                                        <span class="badge badge-danger m-2 p-2" v-else>No Penalty</span>
                                    </div>

                                </div>
                            </div>

                            <div class="row mt-2">
                                <div class="col-3"></div>
                                <div class="col-6">
                                    <button class="btn btn-lg btn-block btn-outline-info font-bold" style="padding: 10px" data-bs-toggle="modal" data-bs-target="#issueHistoryModal">
                                        View Issue History
                                        <span class="badge badge-pill badge-warning">@{{ bookIssueHistory.length }}</span>
                                    </button>
                                </div>
                                <div class="col-3"></div>
{{--                                <div class="col-6">--}}
{{--                                    <button class="btn btn-lg btn-block btn-outline-info font-bold" style="padding: 10px" data-toggle="modal" data-target="#wishListModal">--}}
{{--                                        View Wish list--}}
{{--                                        <span class="badge badge-pill badge-warning">@{{ bookWishList.length }}</span>--}}
{{--                                    </button>--}}
{{--                                </div>--}}
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-6 ml-auto" v-if="hasBookInfo">
                    <div class="card pb-2 animated flipInX">
                        <div class="card-body">
                            <h5 class="text-center font-bold">
                                Book Info.
                            </h5>
                            <div v-if="bookCopy.length" v-for="copy in bookCopy">
                                <dl class="row">
                                    <dt class="col-sm-6">Book Title: @{{ copy.bookTitle }}</dt>
                                    <dt class="col-sm-6">Book ID: @{{ copy.bookCopyUId }}</dt>
                                </dl>
                                <dl class="row">
                                    <dt class="col-sm-6">ISBN: @{{ copy.bookISBN }}</dt>
                                    <dt class="col-sm-6">Publisher: @{{ copy.publisherName }}</dt>
                                </dl>
                                <dl class="row">
                                    <dt class="col-sm-6">Issued ID: @{{ copy.issueUniqueId }}</dt>
                                    <dt class="col-sm-6">Issued On: @{{ copy.issuedOn | momentDateTimeFormat }}</dt>
                                </dl>

                                <dl class="row">
                                    <dt class="col-sm-6">Should be returned by: @{{ copy.shouldReturnOn | momentDateTimeFormat }}</dt>
                                    <dt class="col-sm-6">Status: <span class="badge badge-success" v-if="copy.bookCopyStatus == 'available'">@{{ copy.bookCopyStatus }}</span>
                                        <span class="badge badge-primary" v-if="copy.bookCopyStatus == 'issued'">@{{ copy.bookCopyStatus }}</span>
                                        <span class="badge badge-danger" v-if="copy.bookCopyStatus == 'lost' || copy.bookCopyStatus === 'stolen'">@{{ copy.bookCopyStatus }}</span>
                                        <span class="badge badge-warning" v-if="copy.bookCopyStatus == 'booked'">@{{ copy.bookCopyStatus }}</span>
                                    </dt>
                                </dl>
                                <dl class="row">
                                    <dt class="col-sm-12">Category: @{{ copy.bookCategoryName }}</dt>
                                </dl>
                                <dl class="row">
                                    <dt class="col-sm-12">Author(s): @{{ copy.bookAuthors }}</dt>
                                </dl>
                                <dl class="row">
                                    <dt class="col-sm-12">Publisher: @{{ copy.publisherName }}</dt>
                                </dl>
                                <dl class="row">
                                    <dt class="col-sm-12">Description: @{{ copy.bookDescription }}</dt>
                                </dl>
                                <div align="right">
                                    <button data-bs-toggle="modal" data-bs-target="#bookReturnModal" class="btn btn-outline-success btn-block font-bold" v-if="hasMemberInfo && copy.bookCopyStatus === 'issued'"><span title="Click to return book" data-bs-toggle="tooltip" >Return</span></button>
                                </div>


                        </div>
                    </div>
                </div>
            </div>

            <!-- return modal-->
            <div id="bookReturnModal" ref="bookReturnModal" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="bookReturnTitle" aria-hidden="true">
                <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                            <h5 class="modal-title col-12 text-center" id="bookReturnModalTitle" style="color: black">Return Book @{{ bookCopy.bookTitle }}</h5>
                            <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                            </button>
                        </div>

                        <form ref="bookReturnForm" @submit="checkBookReturnForm" method="POST" action="{{ route('submit.book.return') }}">
                            {{ csrf_field() }}
                            <span v-if="bookCopy.length">
                                <input type="hidden" name="bIId" :value="bookCopy[0].issueIdHashed">
                            </span>
                            <span v-for="copy in bookCopy">
                                <input type="hidden" name="bookUnitPrice" :value=" copy.bookUnitPrice">
                            </span>
                            <div class="modal-body">
                                <div class="row">
                                    <div class="col-6">
                                        <label class="text-success form-label" for="returnedOn">
                                            Returned on <span class="text-danger">*</span>
                                        </label>
                                        {{--<date-picker :value="returnedOn" @dp-change="disableTimeSync" name="bookReturnDate" :config="dateTimePickerOptions" maxlength="18" required></date-picker>--}}
                                        <input class="form-control" type="datetime-local" name="bookReturnDate" value="{{ Carbon\Carbon::now()->format('Y-m-d h:i:s')}}">
                                    </div>

                                    <div class="col-6">
                                        <label class="text-success form-label" for="bookCondition">
                                            Book Condition <span class="text-danger">*</span>
                                        </label>
                                            <select class="form-control" name="bookCondition" id="bookCondition" v-model="returnedBookCondition" @change="calculatePenaltyCurrentReturn" required>
                                                <option value="fair" selected>Fair</option>
                                                <option value="damaged">Damaged</option>
                                                <option value="lost">Lost/Stolen</option>
{{--                                                <option value="stolen">Stolen</option>--}}
                                            </select>

{{--                                            <select name="sendBookForRepairOrSetAsAvailable" id="sendBookForRepairOrSetAsAvailable" v-model="sendBookForRepairOrSetAsAvailable" class="form-control" required v-if="returnedBookCondition === 'damaged'">--}}
{{--                                                <option value="repairing">Send for repair</option>--}}
{{--                                                <option value="available" selected>Set as available</option>--}}
{{--                                            </select>--}}
{{--                                        <small class="text-danger" v-if="returnedBookCondition === 'damaged'">--}}
{{--                                            Book sent for repairing cannot be issued until repaired.--}}
{{--                                        </small>--}}
                                    </div>
                                    {{--<div class="col-sm-6 damaged" hidden>
                                        <div class="form-group">
                                            <label class="text-success form-label">damaged</label>
                                            <input class="form-check-input" type="text" value="">
                                        </div>
                                    </div>
                                    <div class="col-sm-6 lost" hidden>
                                        <div class="form-group">
                                            <label class="text-success form-label">lost</label>
                                            <input class="form-control" type="text" value="">
                                        </div>
                                    </div>--}}
                                </div>
                                 <div {{--v-if="returnedBookCondition !== 'fair'"--}}>

                                    <div class="row" v-if="sendBookForRepairOrSetAsAvailable === 'repairing'">
                                        <div class="col-12">
                                            <label class="text-success form-label" for="remarksOnRepairing">
                                                Remarks on book repairing <span class="text-danger">*</span>
                                            </label>
                                            <textarea class="form-control" id="remarksOnRepairing" name="remarksOnRepairing" maxlength="1000" placeholder="Enter remarks on book repairing" required></textarea>
                                        </div>
                                    </div>
                                    {{--<div class="row">
                                        <div class="col-12">
                                            <label class="text-success form-label" for="remarksOnBookCondition">
                                                Remarks on book condition <span class="text-danger">*</span>
                                            </label>
                                            <textarea class="form-control" id="remarksOnBookCondition" name="remarksOnBookCondition" v-model="remarksOnBookCondition" maxlength="1000" placeholder="Enter remarks on book condition" required></textarea>
                                        </div>
                                    </div>--}}
                                     <div class="box-controls">
                                         <label class="switch switch-border switch-success mt-2 p-1">
                                             <input type="checkbox" id="custom-switch" value="1" class="enableEdit">
                                             <span class="switch-indicator"></span>
                                             <span class="switch-description"></span>
                                         </label>
                                         <span class="margin-adjustment me-1">Edit Data</span>
                                     </div>
                                    <div class="row">
                                        <div class="col-6" v-if="returnedBookCondition !== 'fair'">
                                            <label class="text-success form-label" for="penaltyOnBookCondition">
                                                Penalty on book condition (in INR) <span class="text-danger">*</span>
                                            </label>
                                            <input type="text" class="form-control field-disabled clsEnable" id="penaltyOnBookCondition" name="penaltyOnBookCondition" v-model="penaltyOnBookCondition" required readonly>
                                            <small class="text-danger font-bold">@{{ penaltyOnBookConditionMessage }}</small>
                                        </div>
                                        <div class="col-6" v-else>
                                            <label class="text-success form-label" for="penaltyOnBookCondition">
                                                Penalty on book condition (in INR) <span class="text-danger">*</span>
                                            </label>
                                            <div v-for="copy in bookCopy">
                                                <input type="text" class="form-control field-disabled clsEnable" id="penaltyOnBookCondition" name="penaltyOnBookCondition" :value=" copy.bookPenalty" readonly required>
                                            </div>
                                        </div>
                                       {{-- <div class="col-6">
                                            <label class="text-success form-label" for="penaltyPaidForBookCondition">
                                                Penalty paid for book condition (in INR)
                                            </label>
                                            <input type="text" class="form-control" id="penaltyPaidForBookCondition" name="penaltyPaidForBookCondition">
                                        </div>--}}
                                        <div class="col-6" v-if="returnedBookCondition !== 'fair'">
                                            <label class="text-success form-label" for="penaltyPaidForBookCondition">
                                                Discount
                                            </label>
                                            <div class="input-group">
                                                <input type="text" class="form-control" name="discount_qty" value="disQty" placeholder="Qty" v-model="disQty">
                                                <div class="input-group-append" style="height: 37px">
                                                    <select type="text" name="discountType" id="discountType" class="form-control" v-model="disType">
                                                        <option value="amount" >in INR</option>
                                                        <option value="percentage">in %</option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-6" v-if="returnedBookCondition !== 'fair'">
                                            <label class="text-success form-label" for="penaltyPaidForBookCondition">
                                                Penalty after discount (in INR)
                                            </label>
                                            <input type="text" class="form-control" name="penaltyPaidForBookCondition"   v-model="computedDiscountAmount" readonly>
                                        </div>
                                    </div>
                                    {{--<div class="row">--}}
                                    {{--<div v-if="sendBookForRepairOrSetAsAvailable == 'repairing'">--}}
                                    {{--<div class="col-12">--}}
                                    {{--<label for="remarksOnRepairing">--}}
                                    {{--Vendor for book repairing <span class="text-danger">*</span>--}}
                                    {{--</label>--}}
                                    {{--<select class="form-control" name="bookRepairVendor" id="bookRepairVendor" required>--}}
                                    {{--<option value="fair" selected>Fair</option>--}}
                                    {{--<option value="damaged">Damaged</option>--}}
                                    {{--<option value="lost">Lost</option>--}}
                                    {{--<option value="stolen">Stolen</option>--}}
                                    {{--</select>--}}
                                    {{--</div>--}}
                                    {{--</div>--}}
                                    {{--</div>--}}
                                </div>
                                <div class="row" v-if="latePenalty">
                                    <div class="col-6">
                                        <label  class="text-success form-label" for="latePenalty">Late Penalty (in INR) <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" id="latePenalty" name="latePenalty" v-model="latePenalty" required>
                                    </div>
                                    <div class="col-6">
                                        <label  class="text-success form-label" for="latePenaltyPaid">Late Penalty Paid</label>
                                        <input type="text" class="form-control" id="latePenaltyPaid" name="latePenaltyPaid" >
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-12">
                                        <label class="text-success form-label" for="remarksOnReturnedBook">Remarks on returned book</label>
                                        <textarea class="form-control" id="remarksOnReturnedBook" name="remarksOnReturnedBook" placeholder="Enter remarks on return book (optional)"></textarea>
                                    </div>
                                </div>
                            </div>
                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                <button type="submit" class="btn btn-success">SUBMIT</button>
                            </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!--issue history-->
            <div  id="issueHistoryModal" ref="issueHistoryModal" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="issueHistoryModalTitle" aria-hidden="true">
                <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                            <h4 class="modal-title col-12 text-center" id="issueHistoryModalTitle" style="color: black">Issue History of @{{ memberName }}</h4>
                            <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                            </button>
                        </div>
                        <div class="modal-body">
                        <div class="table-responsive">
                            <table id="myTable" class="table table-bordered table-striped display" v-if="bookIssueHistory.length">
                                <thead>
                                <tr>
                                    <th class="wd-15p">#</th>
                                    <th class="wd-15p">Book Details</th>
                                    <th class="wd-15p">Book Status</th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr v-for="(bookIssued, bookIssuedIndex) in bookIssueHistory">
                                    <th scope="row">@{{ bookIssuedIndex+1 }}</th>
                                    <td>
                                        <dl class="row mb-0">
                                            <dt class="col-sm-3">Book Name :</dt>
                                            <dd class="col-sm-9">
                                                @{{ bookIssued.bookTitle }}
                                            </dd>
                                        </dl>
                                        <dl class="row mb-0">
                                            <dt class="col-sm-3">Book ID :</dt>
                                            <dd class="col-sm-9">
                                                @{{ bookIssued.bCUId }}
                                            </dd>
                                        </dl>
                                        <dl class="row mb-0">
                                            <dt class="col-sm-3">Issue ID :</dt>
                                            <dd class="col-sm-9">
                                                @{{ bookIssued.bIMUId }}
                                            </dd>
                                        </dl>
                                        <dl class="row mb-0">
                                            <dt class="col-sm-3">Issue Date  :</dt>
                                            <dd class="col-sm-9">
                                                @{{ bookIssued.issueDate | momentDateTimeFormat }}
                                            </dd>
                                        </dl>
                                        <dl class="row mb-0">
                                            <dt class="col-sm-3">Return Date :</dt>
                                            <dd class="col-sm-9">
                                                @{{ bookIssued.returnDate | momentDateTimeFormat }}
                                            </dd>
                                        </dl>
                                    </td>
                                    <td class="text-center align-middle">
                                        <span class="badge badge-success" v-if="bookIssued.bookCopyStatus === 'available'">@{{ bookIssued.bookCopyStatus }}</span>
                                        <span class="badge badge-primary" v-if="bookIssued.bookCopyStatus === 'issued'">@{{ bookIssued.bookCopyStatus }}</span>
                                        <span class="badge badge-danger" v-if="bookIssued.bookCopyStatus === 'lost' || bookIssued.bookCopyStatus === 'stolen'">@{{ copy.bookCopyStatus }}</span>
                                        <span class="badge badge-warning" v-if="bookIssued.bookCopyStatus === 'booked'">@{{ bookIssued.bookCopyStatus }}</span>
                                    </td>
                                </tr>
                                </tbody>
                            </table>
                            <div v-else role="alert" class="alert alert-danger text-center">
                                No Book Issued !!!
                            </div>
                        </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- wishlist modal-->
{{--            <div  id="wishListModal" ref="wishListModal" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="wishListModalTitle" aria-hidden="true">--}}
{{--                <div class="modal-dialog modal-lg modal-dialog-centered" role="document">--}}
{{--                    <div class="modal-content">--}}
{{--                        <div class="modal-header">--}}
{{--                            <h5 class="modal-title" id="wishListModalTitle">Wish List of @{{ memberName }}</h5>--}}
{{--                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">--}}
{{--                                <span aria-hidden="true">&times;</span>--}}
{{--                            </button>--}}
{{--                        </div>--}}

{{--                        <div class="table-responsive" v-if="bookWishList.length">--}}
{{--                            <table id="myTable" class="table table-bordered table-striped display w-100 data-table">--}}
{{--                                <thead class="thead-dark">--}}
{{--                                <tr>--}}
{{--                                    <th class="wd-15p">#</th>--}}
{{--                                    <th class="wd-15p">Book Details</th>--}}
{{--                                    <th class="wd-15p">Requested on</th>--}}
{{--                                    <th class="wd-15p">Needed on </th>--}}
{{--                                    <th class="wd-15p">Action</th>--}}
{{--                                </tr>--}}
{{--                                </thead>--}}
{{--                                <tbody>--}}
{{--                                <tr v-for="(book,i) in bookWishList">--}}
{{--                                    <th scope="row">@{{ i+1 }}</th>--}}
{{--                                    <td>--}}
{{--                                        Book Title : @{{ book.bookTitle }}<br>--}}
{{--                                        Author    : @{{ book.bookAuthors }}<br>--}}
{{--                                        Publisher : @{{ book.publisherName }}--}}
{{--                                    </td>--}}
{{--                                    <td>@{{ book.bookRequestedOn | momentDateTimeFormat }}</td>--}}
{{--                                    <td>@{{ book.bookNeededOn | momentDateFormat }}</td>--}}
{{--                                    <td>--}}
{{--                                        <a class="btn btn-outline-info"  @click="showBookInfo(book.bookId)">Search</a>--}}
{{--                                    </td>--}}
{{--                                </tr>--}}
{{--                                </tbody>--}}
{{--                            </table>--}}
{{--                        </div>--}}
{{--                        <div class="alert alert-danger" role="alert" v-else>--}}
{{--                            No book available in wish list.--}}
{{--                        </div>--}}
{{--                    </div>--}}
{{--                </div>--}}
{{--            </div>--}}
{{--        </div>--}}

    @endsection

    @section('custom-script')
        <!-- Date-picker -->
            <script src="{{ asset('static1/vue-bootstrap-date-time-picker/bootstrap-datetimepicker.min.js') }}"></script>
            {{--    <script src="{{ asset('public/static1/vue-bootstrap-date-time-picker/vue-bootstrap-datetimepicker@5.js') }}"></script>--}} {{-- <- not working   --}}

            {{-- working ->   --}}
            <script src="https://cdn.jsdelivr.net/npm/vue-bootstrap-datetimepicker@5"></script>

            <script src="{{ asset('static1/vue/axios.js') }}"></script>
            <script src="{{ asset('static1/v-autocomplete/v-autocomplete.js') }}"></script>
            <script src="{{ asset('static1/vue-components/autocomplete/autocomplete.js') }}"></script>
            <script src="{{ asset('static1/vue-components/ItemTemplate/BookItemTemplate.js') }}"></script>
            <script>
                var viewBookIssueUrl = '{{ route('view.book.issue') }}',
                    viewBookReturnUrl = '{{ route('view.book.return') }}',
                    searchBookToReturnUrl = '{{ route('search.book.for.return') }}',
                    fetchMemberInfoUrl = '{{ route('fetch.member.info.by.id') }}',
                    fetchBookInfoForReturnUrl = '{{ route('fetch.book.info.for.return') }}',
                    fetchBookIssueHistoryOfMemberUrl = '{{ route('fetch.book.issue.history.of.member') }}';

                var librarySettings = '{!! json_encode(Session::get('librarySettings')) !!}';
            </script>
            <script src="{{ asset('views/library/books/return/index.js') }}"></script>
            <script>
                $(function () {
                    $('#book_request').removeClass("active show");
                    $('#book_return').addClass("active show");
                })

                $('.enableEdit').change(function(){
                    console.log('aa');
                    if ($(this).is(':checked')) {
                        $('.enableEdit').prop('checked', true);
                        $('.clsEnable').prop('readonly',false);
                        $('.clsEnable').removeClass('field-disabled');
                    }
                    else{
                        $('.enableEdit').prop('checked', false);
                        $('.clsEnable').prop('readonly',true);
                        $('.clsEnable').addClass('field-disabled');
                    }
                });
            </script>
@endsection
