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
        <div class="container-fluid" id="bookSearchForIssueDiv">
            <div id="ex3" class="cart-button" v-if="hasMemberInfo" data-bs-toggle="tooltip" data-title="View Book Issue Cart">
                <span class="p1 fa-stack fa-2x has-badge" :data-count="bookIssueCart.length" data-bs-toggle="modal" data-bs-target="#bookIssueCartModal">
                   <i class="p2 fa fa-circle fa-stack-2x"></i>
                   <i class="p3 fa fa-shopping-cart fa-stack-1x fa-inverse" data-count="5"></i>
                </span>
            </div>
            <div class="box top-header top-header-favorit bg-warning mb-1" style="position: relative;  padding: 5px;">
                <div class="row">
                    <div class="col-7">
                        <div class="author-thumb" style="float: left; margin-right: 10px;">
                            <img src="{{asset("/new_UI/images/Book Issue.svg/")}}" class="img-fluid me-1 w-50" alt="" style="margin-left: 30px" />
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
                                    <li class="breadcrumb-item active" aria-current="page">Book Issue</li>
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
                                    <label class="text-success form-label" for="">Member ID</label>
                                    <v-autocomplete
                                        input-class="form-control"
                                        v-model="selectedMemberId"
                                        :input-attrs="memberIdInputAttr"
                                        :items="searchedMemberIdList"
                                        :get-label="getLabel"
                                        :component-item='memberIdItemTemplate'
                                        :auto-select-one-item="false"
                                        @item-clicked="showMemberInfo "
                                        @update-items="updateItems">
                                    </v-autocomplete>
                                </div>
                                <div class="col-xl-6 col-lg-6 col-12">
                                    <label class="text-success form-label" for="">Book</label>
                                    <v-autocomplete
                                        input-class="form-control"
                                        v-model="selectedBookRef"
                                        :items="searchedBookList"
                                        :get-label="getBookRefLabel"
                                        :component-item='bookItemTemplate'
                                        :auto-select-one-item="false"
                                        :input-attrs="bookRefInputAttr"
                                        @item-clicked="showBookInfo()"
                                        @update-items="updateBookRefItems">
                                    </v-autocomplete>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-xl-6" v-if="hasMemberInfo">
                    <div class="card pb-2 animated flipInX">
                        <div class="card-body">
                            <h5 class="text-center font-bold">
                                <u>@{{ memberTypeCard }} Card</u>
                            </h5>
                            <div class="row pb-2">
                                <div class="col-3 p-0">
                                    <div class="d-flex justify-content-center">
                                        <img :src="memberPhotoLink" alt="..." class="rounded-circle img-thumbnail">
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
                                <div class="col-6">
                                    <button class="btn btn-lg btn-block btn-outline-info font-bold" style="padding: 9px 36px;" data-bs-toggle="modal" data-bs-target="#issueHistoryModal">
                                        View Issued books
                                        <span class="badge badge-pill badge-warning">@{{ bookIssueHistory.length }}</span>
                                    </button>
                                </div>
                                <div class="col-6">
                                    <button class="btn btn-lg btn-block btn-outline-info font-bold" style="padding: 9px 36px;" data-bs-toggle="modal" data-bs-target="#wishListModal">
                                        View Wish list
                                        <span class="badge badge-pill badge-warning">@{{ bookWishList.length }}</span>
                                    </button>
                                </div>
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
                                        <ul class="list-inline">
                                            <li class="list-inline-item" v-for="(author, authorIndex) in authorList">
                                                @{{ author.authorName }}
                                            </li>
                                        </ul>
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
                                        <span class="badge badge-success" v-if="copy.bookCopyStatus === 'available'">@{{ copy.bookCopyStatus }}</span>
                                        <span class="badge badge-primary" v-if="copy.bookCopyStatus === 'issued'">@{{ copy.bookCopyStatus }}</span>
                                        <span class="badge badge-danger" v-if="copy.bookCopyStatus === 'lost' || copy.bookCopyStatus === 'stolen'">@{{ copy.bookCopyStatus }}</span>
                                        <span class="badge badge-warning" v-if="copy.bookCopyStatus === 'booked'">@{{ copy.bookCopyStatus }}</span>
                                        <span class="badge badge-info"  v-if="copy.bookCopyStatus === 'repairing'">@{{ copy.bookCopyStatus }}</span>
                                        {{--<span class="badge badge-warning text-danger" data-bs-toggle="modal" data-bs-target="#bookDamageInfoModal" @click="showBookActiveDamage(copy.bookCopyIdHashed)" v-if="copy.activeDamageCount"><span class="fa fa-exclamation-triangle"></span>damaged</span>--}}
                                        <span class="badge badge-warning text-danger" data-bs-toggle="modal" data-bs-target="#bookDamageInfoModal" @click="showBookActiveDamage(bookCopy.bookCopyIdHashed)" v-if="copy.bookCopyCondition == 'damaged'"><span class="fa fa-exclamation-triangle"></span>damaged
                                        </span>
                                    </dd>
                                </dl>
                                <dl class="row">
                                    <dt class="col-sm-3">Action</dt>
                                    <dd class="col-sm-9">
                                        <button @click="addToCart(copy.bookCopyIdHashed)" class="btn btn-outline-success font-bold" title="Issue Book" data-bs-toggle="tooltip" v-if="hasMemberInfo && copy.bookCopyStatus === 'available'">Add to Cart</button>
                                        {{--<button @click="addToCartCheck(copy.bookIdHashed)" class="btn btn-outline-success font-bold" title="Issue Book" data-toggle="tooltip" v-if="hasMemberInfo && copy.bookCopyStatus === 'available'">Add to Cart</button>--}}
                                        <span data-bs-toggle="tooltip" data-placement="top" title="Search member to enable issue option" class="text-info font-bold fa fa-info-circle" v-else-if="!hasMemberInfo"></span>
                                        <span data-bs-toggle="tooltip" data-placement="top" :title="'Book cannot be issued as the book is '+copy.bookCopyStatus" class="text-danger font-bold fa fa-exclamation-triangle" v-else></span>
                                    </dd>
                                </dl>
                            </div>

                            <div class="accordion" id="accordionBook" v-if="bookList">
                                <div class="card border pb-1 shadow" v-for="(book, index) in bookList">
                                    <div class="card-header p-3 collapsed" :id="'bookHeading'+index"  data-bs-toggle="collapse" :data-bs-target="'#bookCollapse'+index" aria-expanded="false" :aria-controls="'bookCollapse'+index" @click="loadBookCopyList(book.bookId)" style="background: #f5f5f5">
                                        <h5 class="mb-0 text-white" v-if="book.bookTitle">
                                            <span v-if="book.bookTitle.length<26" style="color: #ff685c">
                                                @{{ '#'+(index+1)+' '+book.bookTitle }}
                                            </span>
                                            <span v-else style="color: #ff685c">
                                                @{{ book.bookTitle.substring(0,26)+".." }}
                                            </span>
                                            <span class="badge badge-warning badge-pill float-right" v-if="book.availableBookCount">
                                                Available : @{{ book.availableBookCount }}
                                            </span>
                                        </h5>
                                    </div>

                                    <div :id="'bookCollapse'+index" class="collapse" :aria-labelledby="'bookHeading'+index" data-parent="#accordionBook">
                                        <div class="card-body">
                                            <dl class="row">
                                                <dt class="col-sm-3">Category</dt>
                                                <dd class="col-sm-9">
                                                    @{{ book.bookCategory }}
                                                </dd>
                                            </dl>
                                            <dl class="row mb-0">
                                                <dt class="col-sm-3">Authors</dt>
                                                <dd class="col-sm-9">
                                                    <ul class="list-inline">
                                                        <li class="list-inline-item" v-for="(author, authorIndex) in bookAuthorList" v-if="author.bookId == book.bookId">
                                                            @{{ author.authorName }}
                                                        </li>
                                                    </ul>
                                                </dd>
                                            </dl>
                                            <dl class="row">
                                                <dt class="col-sm-3">Publisher</dt>
                                                <dd class="col-sm-9">
                                                    @{{ book.bookPublisher }}
                                                </dd>
                                            </dl>
                                            <dl class="row">
                                                <dt class="col-sm-3">ISBN</dt>
                                                <dd class="col-sm-9">
                                                    @{{ book.bookIsbn }}
                                                </dd>
                                            </dl>
                                            <dl class="row">
                                                <dt class="col-sm-3">Description</dt>
                                                <dd class="col-sm-9">
                                                    @{{ book.bookDescription }}
                                                </dd>
                                            </dl>
                                            <div class="d-flex justify-content-center" v-if="loadingBookCopy">
                                                <div class="spinner-grow text-success" role="status">
                                                    <span class="sr-only">Loading...</span>
                                                </div>
                                                <div class="spinner-grow text-success" role="status">
                                                    <span class="sr-only">Loading...</span>
                                                </div>
                                                <div class="spinner-grow text-success" role="status">
                                                    <span class="sr-only">Loading...</span>
                                                </div>
                                            </div>
                                            <div v-if="!loadingBookCopy">
                                                <div class="table-responsive">
                                                    <table class="table table-hover table-bordered">
                                                        <thead>
                                                        <tr>
                                                            <th scope="col" width="5%">#</th>
                                                            <th scope="col" width="50%">Book ID</th>
                                                            <th scope="col" width="20%">Status</th>
                                                            <th scope="col" width="20%">Action</th>
                                                        </tr>
                                                        </thead>
                                                        <tbody>
                                                        <tr v-for="(bookCopy, bookCopyIndex) in bookCopyListPaginated" v-if="bookCopyListPaginated.length">
                                                            <td>@{{ (bookCopyListPage*10)+bookCopyIndex+1 }}</td>
                                                            <td>@{{ bookCopy.bookCopyUId }}</td>
                                                            <td class="text-center">
                                                            <span v-if="bookCopy.bookCopyStatus == 'booked'" class="badge badge-pill badge-warning">
                                                                @{{ bookCopy.bookCopyStatus }}
                                                            </span>
                                                                <span v-else-if="bookCopy.bookCopyStatus == 'issued'" class="badge badge-pill badge-primary">
                                                                @{{ bookCopy.bookCopyStatus }}
                                                            </span>
                                                                <span v-else-if="bookCopy.bookCopyStatus == 'lost'" class="badge badge-pill badge-light">
                                                                @{{ bookCopy.bookCopyStatus }}
                                                            </span>
                                                                <span v-else-if="bookCopy.bookCopyStatus == 'repairing'" class="badge badge-pill badge-info">
                                                                @{{ bookCopy.bookCopyStatus }}
                                                            </span>
                                                                <span v-else-if="bookCopy.bookCopyStatus == 'stolen'" class="badge badge-pill badge-danger">
                                                                @{{ bookCopy.bookCopyStatus }}
                                                            </span>
                                                                <span v-else class="badge badge-pill badge-success">
                                                                @{{ bookCopy.bookCopyStatus }}
                                                            </span>

                                                                {{--<span class="badge badge-warning text-danger" data-bs-toggle="modal" data-bs-target="#bookDamageInfoModal" @click="showBookActiveDamage(bookCopy.bookCopyIdHashed)" v-if="bookCopy.activeDamageCount">
                                                                <span class="fa fa-exclamation-triangle"></span>damaged
                                                            </span>--}}
                                                                <span class="badge badge-warning text-danger" data-bs-toggle="modal" data-bs-target="#bookDamageInfoModal" @click="showBookActiveDamage(bookCopy.bookCopyIdHashed)" v-if="bookCopy.bookCopyCondition == 'damaged'">
                                                                <span class="fa fa-exclamation-triangle"></span>damaged
                                                            </span>

                                                            </td>
                                                            <td class="text-center">
                                                                <a @click="addToCartCheck(bookCopy.bookCopyIdHashed)" class="btn btn-outline-success font-bold" title="Add to issue cart" data-bs-toggle="tooltip" v-if="hasMemberInfo && bookCopy.bookCopyStatus === 'available'">Add to Cart</a>
                                                                {{--<a @click="addToCart(bookCopy.bookCopyIdHashed)" class="btn btn-outline-success font-bold" title="Add to issue cart" data-toggle="tooltip" v-if="hasMemberInfo && bookCopy.bookCopyStatus === 'available'">Add to Cart</a>--}}
                                                                <span data-bs-toggle="tooltip" data-placement="top" title="Search member to enable issue option" class="text-info font-bold fa fa-info-circle" v-else-if="!hasMemberInfo"></span>
                                                                <span data-bs-toggle="tooltip" data-placement="top" :title="'Book cannot be issued as the book is '+bookCopy.bookCopyStatus" class="text-danger font-bold fa fa-exclamation-triangle" v-else></span>
                                                            </td>
                                                        </tr>
                                                        <tr v-else>
                                                            <td colspan="4" class="text-center">No result found</td>
                                                        </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                                <nav aria-label="Page navigation" v-if="bookCopyList.length >10">
                                                    <ul class="pagination justify-content-end">
                                                        <li class="page-item">
                                                            <a class="page-link" href="javascript:void(0)" aria-label="Previous" @click="showPreviouslyPaginatedBookList">
                                                                Previous
                                                            </a>
                                                        </li>
                                                        <li class="page-item">
                                                            <a class="page-link" href="javascript:void(0)" aria-label="Next" @click="showNextPaginatedBookList">
                                                                Next
                                                            </a>
                                                        </li>
                                                    </ul>
                                                </nav>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- cart modal-->
            <div id="bookIssueCartModal" ref="bookIssueCartModal" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="bookIssueCartModalTitle" aria-hidden="true">
                <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                            <h5 class="modal-title col-12 text-center" id="memberRegistrationTitle" style="color: black">Book Issue Cart</h5>
                            <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                            </button>
                        </div>

                        <div v-if="bookIssueCart.length">
                            <div class="table-responsive" style="padding: 20px">
                                <table id="myTable" class="table table-bordered table-hover nowrap margin-top-10 w-p100">
                                    <thead>
                                    <tr>
                                        <th class="wd-15p">#</th>
                                        <th class="wd-15p">Book Copy ID</th>
                                        <th class="wd-15p">Book Name</th>
                                        <th class="wd-15p">Issue Date</th>
                                        <th class="wd-15p">Return Date</th>
                                        <th class="wd-15p">Action</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <tr v-for="(bookCopyInCart, bookCopyInCartIndex) in bookIssueCart">
                                        <th scope="row">@{{ bookCopyInCartIndex+1 }}</th>
                                        <td class="text-center">@{{ bookCopyInCart.book_copy_unique_id }}</td>
                                        <td class="text-center">@{{ bookCopyInCart.book_title }}</td>
                                        <td class="text-center">@{{ now | momentDateTimeFormat }}</td>
                                        <td class="text-center">
                                            <input type="text" class="form-control" placeholder="dd-mm-yyyy, h:m a" :value="bookCopyInCart.returnDate" maxlength="20">
                                        </td>
                                        <td class="text-center">
                                            <button class="btn btn-outline-danger" data-bs-toggle="tooltip" data-title="Remove book from issue cart" @click="removeBookCopyFromCart(bookCopyInCart.bic_id)">
                                                <span class="fa fa-trash"></span>
                                            </button>
                                        </td>
                                    </tr>
                                    </tbody>
                                </table>
                            </div>
                            <div class="row" style="padding: 20px">
                                <div class="col-12">
                                    <div class="form-group">
                                        <label class="text-success form-label" for="bookIssueRemark">Remarks</label>
                                        <textarea id="bookIssueRemark" name="bookIssueRemark" v-model="bookIssueRemark" placeholder="Remarks about books to be issued. e.g. damaged when issued" class="form-control"></textarea>
                                    </div>
                                </div>
                            </div>
                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                <div class="modal-footer">
                            <button class="btn btn-block btn-success font-bold text-uppercase" @click="issueBooksFromBookCart">
                                Confirm Issue
                            </button>
                                </div>
                            </div>
                        </div>
                        <div  v-else class="alert alert-danger text-center" role="alert">
                            Empty Cart !!!
                        </div>
                    </div>
                </div>
            </div>

            <!--issue history-->
            <div  id="issueHistoryModal" ref="issueHistoryModal" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="issueHistoryModalTitle" aria-hidden="true">
                <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                            <h5 class="modal-title col-12 text-center" id="issueHistoryModalTitle" style="color: black">Issue History of @{{ memberName }}</h5>
                            <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                            </button>
                        </div>

                        <div class="row">
                            <div class="col-12" style="padding: 25px">
                                <div class="table-responsive">
                                    <table id="myTable" style="width:100%;" class="table table-bordered table-striped display data-table" v-if="bookIssueHistory.length">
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
            <div  id="wishListModal" ref="wishListModal" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="wishListModalTitle" aria-hidden="true">
                <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                            <h5 class="modal-title col-12 text-center" id="wishListModalTitle" style="color: black">Wish List of @{{ memberName }}</h5>
                            <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                            </button>
                        </div>

                        <div class="row">
                            <div class="col-12" style="padding: 25px">
                                <div class="table-responsive" v-if="bookWishList.length">
                                    <table id="myTable" class="table table-bordered table-striped display w-100 data-table">
                                        <thead>
                                        <tr>
                                            <th class="wd-15p">#</th>
                                            <th class="wd-15p">Book Details</th>
                                            <th class="wd-15p">Requested on</th>
                                            <th class="wd-15p">Needed on </th>
                                            <th class="wd-15p">Action</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <tr v-for="(book,i) in bookWishList">
                                            <th scope="row">@{{ i+1 }}</th>
                                            <td>
                                                Book Title : @{{ book.bookTitle }}<br>
                                                Author    : @{{ book.bookAuthors }}<br>
                                                Publisher : @{{ book.publisherName }}
                                            </td>
                                            <td>@{{ book.bookRequestedOn | momentDateTimeFormat }}</td>
                                            <td>@{{ book.bookNeededOn | momentDateFormat }}</td>
                                            <td>
                                                <a class="btn btn-outline-info"  @click="showBookInfo(book.bookId)">Search</a>
                                            </td>
                                        </tr>
                                        </tbody>
                                    </table>
                                </div>
                                <div class="alert alert-danger" role="alert" v-else>
                                    No book available in wish list.
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>

        </div>
    </div>

@endsection

@section('custom-script')
            <script src="{{ asset('static1/vue/axios.js') }}"></script>
            <script src="{{ asset('static1/js/type-ahead/typeahead.bundle.min.js') }}"></script>
            <script src="{{ asset('static1/v-autocomplete/v-autocomplete.js') }}"></script>
            <script src="{{ asset('static1/vue-components/autocomplete/autocomplete.js') }}"></script>
            <script src="{{ asset('static1/vue-components/ItemTemplate/MemberIdItemTemplate.js') }}"></script>
            <script src="{{ asset('static1/vue-components/ItemTemplate/BookItemTemplate.js') }}"></script>
            <script>
                var viewBookIssueUrl                 = '{{ route('view.book.issue') }}',
                    viewBookReturnUrl                = '{{ route('view.book.return') }}',
                    searchLibraryMemberUrl           = '{{ route('search.library.member') }}',
                    searchBookToIssueUrl             = '{{ route('search.book.to.issue') }}',
                    fetchMemberInfoUrl               = '{{ route('fetch.member.info.by.id') }}',
                    fetchBookInfoUrl                 = '{{ route('fetch.book.info.by.ref.n.ref.type') }}',
                    fetchBookCopyListUrl             = '{{ route('fetch.book.copy.list.by.book.id') }}',
                    addBookCopyToIssueCartUrl        = '{{ route('add.book.copy.to.issue.cart') }}',
                    refreshBookIssueCartUrl          = '{{ route('refresh.book.issue.cart') }}',
                    removeBookFromCartUrl            = '{{ route('remove.book.from.cart') }}',
                    issueBooksFromBookCartUrl        = '{{ route('issue.books.from.book.cart') }}',
                    fetchBookIssueHistoryOfMemberUrl = '{{ route('fetch.book.issue.history.of.member') }}',
                    fetchBookActiveDamageUrl         = '{{ route('fetch.book.active.damage.by.book.copy.id') }}',
                    fetchBookWishListUrl             = '{{ route('fetch.book.wish.list') }}',
                    checkBookCopyMoreThanOne         = '{{route('check.book.copy.to.issue.cart')}}';

                var librarySettings = '{!! json_encode(Session::get('librarySettings')) !!}',
                    CSRFToken = '{{ csrf_token() }}';

                    $(function () {
                        $('#book_request').removeClass("active show");
                        $('#book_issue').addClass("active show");
                    })

                $(document).ready(function () {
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
                                },
                                    // { width: '3%', targets: 0 },
                                    // { width: '8%', targets: 1 },
                                    // { width: '5%', targets: 2 },
                                    // { width: '15%', targets: 3 },
                                    // { width: '3%', targets: 4 },
                                    // { width: '5%', targets: 5 },
                                ],

                            });
                        }
                    } catch (err) {
                        console.log('catch data table error');
                        console.log(err.message);
                    }
                });
            </script>
            <script src="{{ asset('views/library/books/issue/index.js') }}"></script>
@endsection
