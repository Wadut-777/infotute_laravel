@extends('layouts.UI.master')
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
            margin-top: 14%;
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
            <div class="page-header">
                <h4 class="page-title">Library Management</h4>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="#">Library Management</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Book Return</li>
                </ol>
            </div>
            <div class="row">
                <div class="col-xl-12">
                    <div class="card m-b-20">
                        <h5 class="card-header" style="border-bottom: 1px solid #eae9e9">Search Book</h5>
                        <div class="card-bodyy mt-1 b-0 mb-0">
                            <div class="m-t-10">
                                <div class="row">
                                    <div class="col-md-12 col-lg-12">
                                        <div class="card-body">
                                            <div class="row">
                                                <div class="col-xl-6 col-lg-6 col-12">
                                                    <label for="">Book ID</label>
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
                                    <span class="badge badge-danger m-2 p-2">0 Penalty</span>

                                </div>
                            </div>

                            <div class="row mt-2">
                                <div class="col-3"></div>
                                <div class="col-6">
                                    <button class="btn btn-lg btn-block btn-outline-info font-bold" style="padding: 10px" data-toggle="modal" data-target="#issueHistoryModal">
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
                                    <dt class="col-sm-3">Book Title</dt>
                                    <dd class="col-sm-9">
                                        @{{ copy.bookTitle }}
                                    </dd>
                                </dl>
                                <dl class="row">
                                    <dt class="col-sm-3">Book ID</dt>
                                    <dd class="col-sm-9">
                                        @{{ copy.bookCopyUId }}
                                    </dd>
                                </dl>
                                <dl class="row">
                                    <dt class="col-sm-3">ISBN</dt>
                                    <dd class="col-sm-9">
                                        @{{ copy.bookISBN }}
                                    </dd>
                                </dl>
                                <dl class="row">
                                    <dt class="col-sm-3">Category</dt>
                                    <dd class="col-sm-9">
                                        @{{ copy.bookCategoryName }}
                                    </dd>
                                </dl>
                                <dl class="row">
                                    <dt class="col-sm-3">Author(s)</dt>
                                    <dd class="col-sm-9">
                                        @{{ copy.bookAuthors }}
                                    </dd>
                                </dl>
                                <dl class="row">
                                    <dt class="col-sm-3">Publisher</dt>
                                    <dd class="col-sm-9">
                                        @{{ copy.publisherName }}
                                    </dd>
                                </dl>
                                <dl class="row">
                                    <dt class="col-sm-3">Description</dt>
                                    <dd class="col-sm-9">
                                        @{{ copy.bookDescription }}
                                    </dd>
                                </dl>
                                <dl class="row">
                                    <dt class="col-sm-3">Status</dt>
                                    <dd class="col-sm-9">
                                        <span class="badge badge-success" v-if="copy.bookCopyStatus == 'available'">@{{ copy.bookCopyStatus }}</span>
                                        <span class="badge badge-primary" v-if="copy.bookCopyStatus == 'issued'">@{{ copy.bookCopyStatus }}</span>
                                        <span class="badge badge-danger" v-if="copy.bookCopyStatus == 'lost' || copy.bookCopyStatus === 'stolen'">@{{ copy.bookCopyStatus }}</span>
                                        <span class="badge badge-warning" v-if="copy.bookCopyStatus == 'booked'">@{{ copy.bookCopyStatus }}</span>
                                    </dd>
                                </dl>
                                <dl class="row">
                                    <dt class="col-sm-3">Issued ID</dt>
                                    <dd class="col-sm-9">
                                        @{{ copy.issueUniqueId }}
                                    </dd>
                                </dl>
                                <dl class="row">
                                    <dt class="col-sm-3">Issued On</dt>
                                    <dd class="col-sm-9">
                                        @{{ copy.issuedOn | momentDateTimeFormat }}
                                    </dd>
                                </dl>
                                <dl class="row">
                                    <dt class="col-sm-3">Should be returned by</dt>
                                    <dd class="col-sm-9">
                                        @{{ copy.shouldReturnOn | momentDateTimeFormat }}
                                    </dd>
                                </dl>
                                <dl class="row">
                                    <dt class="col-sm-3">Action</dt>
                                    <dd class="col-sm-9">
                                        <div class="row">
                                            <div class="col-6">
                                                <button data-toggle="modal" data-target="#bookReturnModal" class="btn btn-outline-success btn-block font-bold" v-if="hasMemberInfo && copy.bookCopyStatus === 'issued'"><span title="Click to return book" data-toggle="tooltip" >Return</span></button>
                                            </div>
                                        </div>
                                    </dd>
                                </dl>
                            </div>

                        </div>
                    </div>
                </div>
            </div>

            <!-- return modal-->
            <div id="bookReturnModal" ref="bookReturnModal" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="bookReturnTitle" aria-hidden="true">
                <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="bookReturnModalTitle">Return Book @{{ bookCopy.bookTitle }}</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>

                        <form ref="bookReturnForm" @submit="checkBookReturnForm" method="POST" action="{{ route('submit.book.return') }}">
                            {{ csrf_field() }}
                            <span v-if="bookCopy.length">
                            <input type="hidden" name="bIId" :value="bookCopy[0].issueIdHashed">
                        </span>
                            <div class="modal-body">
                                <div class="row">
                                    <div class="col-6">
                                        <label for="returnedOn">
                                            Returned on <span class="text-danger">*</span>
                                        </label>
                                        <date-picker :value="returnedOn" @dp-change="disableTimeSync" name="bookReturnDate" :config="dateTimePickerOptions" maxlength="18" required></date-picker>
                                    </div>

                                    <div class="col-6">
                                        <label for="bookCondition">
                                            Book Condition <span class="text-danger">*</span>
                                        </label>
                                            <select class="form-control" name="bookCondition" id="bookCondition" v-model="returnedBookCondition" @change="calculatePenaltyCurrentReturn" required>
                                                <option value="fair" selected>Fair</option>
{{--                                                <option value="damaged">Damaged</option>--}}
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

                                </div>
                                 <div v-if="returnedBookCondition !== 'fair'">

                                    <div class="row" v-if="sendBookForRepairOrSetAsAvailable === 'repairing'">
                                        <div class="col-12">
                                            <label for="remarksOnRepairing">
                                                Remarks on book repairing <span class="text-danger">*</span>
                                            </label>
                                            <textarea class="form-control" id="remarksOnRepairing" name="remarksOnRepairing" maxlength="1000" placeholder="Enter remarks on book repairing" required></textarea>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-12">
                                            <label for="remarksOnBookCondition">
                                                Remarks on book condition <span class="text-danger">*</span>
                                            </label>
                                            <textarea class="form-control" id="remarksOnBookCondition" name="remarksOnBookCondition" v-model="remarksOnBookCondition" maxlength="1000" placeholder="Enter remarks on book condition" required></textarea>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-6">
                                            <label for="penaltyOnBookCondition">
                                                Penalty on book condition (in INR) <span class="text-danger">*</span>
                                            </label>
                                            <input type="text" class="form-control" id="penaltyOnBookCondition" name="penaltyOnBookCondition" v-model="penaltyOnBookCondition" required>
                                            <small class="text-danger font-bold">@{{ penaltyOnBookConditionMessage }}</small>
                                        </div>
                                        <div class="col-6">
                                            <label for="penaltyPaidForBookCondition">
                                                Penalty paid for book condition (in INR)
                                            </label>
                                            <input type="text" class="form-control" id="penaltyPaidForBookCondition" name="penaltyPaidForBookCondition">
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
                                        <label for="latePenalty">Late Penalty (in INR) <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" id="latePenalty" name="latePenalty" v-model="latePenalty" required>
                                    </div>
                                    <div class="col-6">
                                        <label for="latePenaltyPaid">Late Penalty Paid</label>
                                        <input type="text" class="form-control" id="latePenaltyPaid" name="latePenaltyPaid" >
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-12">
                                        <label for="remarksOnReturnedBook">Remarks on returned book</label>
                                        <textarea class="form-control" id="remarksOnReturnedBook" name="remarksOnReturnedBook" placeholder="Enter remarks on return book (optional)"></textarea>
                                    </div>
                                </div>


                            </div>

                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                <button type="submit" class="btn btn-success">SUBMIT</button>
                            </div>
                        </form>

                    </div>
                </div>
            </div>

            <!--issue history-->
            <div  id="issueHistoryModal" ref="issueHistoryModal" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="issueHistoryModalTitle" aria-hidden="true">
                <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="issueHistoryModalTitle">Issue History of @{{ memberName }}</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>

                        <div class="row">
                            <div class="col-12" style="padding: 25px">
                                <div class="table-responsive">
                                    <table id="myTable" class="table table-bordered table-striped display w-100 data-table" v-if="bookIssueHistory.length">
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
@endsection
