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
        <div class="container-fluid" id="bookRequestDiv">
            <div class="page-header">
                <h4 class="page-title">Library Management</h4>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="#">Library Management</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Book Request</li>
                </ol>
            </div>
            <div class="row">
                <div class="col-xl-6">
                    <div class="card m-b-20">
                        <h5 class="card-header" style="border-bottom: 1px solid #eae9e9">Search Book</h5>
                        <div class="card-bodyy mt-1 b-0 mb-0">
                            <div class="m-t-10">
                                <div class="row">
                                    <div class="col-md-12 col-lg-12">
                                        <div class="card-body">
                                            <div class="row">
                                                <div class="col-xl-12 col-lg-12 col-12">
                                                    <label for="">Book</label>
                                                    <v-autocomplete
                                                        input-class="form-control"
                                                        v-model="selectedBookRef"
                                                        :items="searchedBookList"
                                                        :get-label="getBookRefLabel"
                                                        :component-item='bookItemTemplate'
                                                        :auto-select-one-item="false"
                                                        :input-attrs="bookRefInputAttr"
                                                        @item-clicked="showBookInfo"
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
                <div class="col-xl-6">
                    <div class="card pb-2">
                        <div class="card-body">
                            <h5 class="text-center font-bold">
                                <u> Student Card</u>
                            </h5>
                            <div class="row pb-2">
                                <div class="col-3 p-0">
                                    <div class="d-flex justify-content-center">
                                        <img src="{{$detail['memberPhotoLink']}}" alt="..." class="rounded-circle img-thumbnail">
                                    </div>
                                </div>
                                <div class="col-9">
                                    <div class="row">
                                        <div class="col-4">Member ID</div>
                                        <div class="col-8">
                                            <span id="searchedMemberId">{{$detail['memberUniqueId']}}</span>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-4">Member Name</div>
                                        <div class="col-8">{{$detail['memberName']}}</div>
                                    </div>
                                    <div class="row">
                                        <div class="col-4">Contact Number</div>
                                        <div class="col-8">{{$detail['memberEmail']}}</div>
                                    </div>
                                    <div class="row">
                                        <div class="col-4">Email ID</div>
                                        <div class="col-8">{{$detail['memberContactNumber']}}</div>
                                    </div>
                                </div>
                            </div>
                            <div class="row border-top border-bottom">
{{--                                <div class="col-3 d-flex justify-content-center align-self-center">--}}
{{--                                    <button class="btn btn-block btn-outline-danger font-bold">Send Notification</button>--}}
{{--                                </div>--}}
                                <div class="col-3 text-center d-flex justify-content-center align-self-center">
                                    <span class="badge badge-primary m-2 p-2">{{count($issued)}} Issued</span>
                                </div>
                                <div class="col-3 border-left text-center d-flex justify-content-center align-self-center">
{{--                                    <span class="badge badge-success m-2 p-2" v-if="memberTypeCard === 'Teacher' && ('teacher' in librarySettings)">--}}
{{--                                        Remaining--}}
{{--                                    </span>--}}
{{--                                    <span class="badge badge-success m-2 p-2" v-else-if="memberTypeCard === 'Student' && ('student' in librarySettings)">--}}
{{--                                        Remaining--}}
{{--                                    </span>--}}
                                    <span class="badge badge-success m-2 p-2">
                                        {{$remain}} Remaining
                                    </span>
                                </div>
                                <div class="col-3 border-left text-center d-flex justify-content-center align-self-center">
                                    <span class="badge badge-danger m-2 p-2">0 Penalty</span>

                                </div>
                            </div>

                            <div class="row mt-2">
                                <div class="col-6">
                                    <button class="btn btn-lg btn-block btn-outline-info font-bold" style="padding: 9px 36px;" data-toggle="modal" data-target="#issueHistoryModal">
                                        View Issued books
                                        <span class="badge badge-pill badge-warning">{{count($issued)}}</span>
                                    </button>
                                </div>
{{--                                <div class="col-6">--}}
{{--                                    <button class="btn btn-lg btn-block btn-outline-info font-bold" style="padding: 9px 36px;" data-toggle="modal" data-target="#wishListModal">--}}
{{--                                        View Wish list--}}
{{--                                        <span class="badge badge-pill badge-warning"></span>--}}
{{--                                    </button>--}}
{{--                                </div>--}}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-6" v-if="hasBookInfo">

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
                                        <span class="badge badge-warning text-danger" data-toggle="modal" data-target="#bookDamageInfoModal" @click="showBookActiveDamage(copy.bookCopyIdHashed)" v-if="copy.activeDamageCount"><span class="fa fa-exclamation-triangle"></span>damaged</span>
                                    </dd>
                                </dl>
                                <dl class="row">
                                    <dt class="col-sm-3">Book Needed On</dt>
                                    <dd class="col-sm-9">
                                        <input type="date" name="bookNeededOn" v-model="bookNeededOn">
                                    </dd>
                                </dl>
                                <dl class="row">
                                    <dt class="col-sm-3">Action</dt>
                                    <dd class="col-sm-9">
                                        <button @click="addBookToWishList(copy.bookCopyIdHashed,'book_copy')" class="btn btn-outline-success font-bold" title="Add to issue cart" data-toggle="tooltip">Add to Wish List</button>
                                    </dd>
                                </dl>
                            </div>

                            <div class="accordion" id="accordionBook" v-if="bookList">
                                <div class="card border pb-1 shadow" v-for="(book, index) in bookList">
                                    <div class="card-header p-3 collapsed" style="background: #f5f5f5" :id="'bookHeading'+index"  data-toggle="collapse" :data-target="'#bookCollapse'+index" aria-expanded="false" :aria-controls="'bookCollapse'+index">
                                        <h5 class="mb-0" v-if="book.bookTitle" style="color: #ff685c">
                                            <span v-if="book.bookTitle.length<26">
                                                @{{ '#'+(index+1)+' '+book.bookTitle }}
                                            </span>
                                            <span v-else>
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
                                            <dl class="row">
                                                <dt class="col-sm-3">Book Needed On</dt>
                                                <dd class="col-sm-9">
                                                    <input type="date" class="form-control" name="bookNeededOn" v-model="bookNeededOn">
                                                </dd>
                                            </dl>
                                            <dl class="row">
                                                <dt class="col-sm-3">Action</dt>
                                                <dd class="col-sm-9">
                                                    <button @click="addBookToWishList(book.bookId,'book')" class="btn btn-outline-success font-bold" title="Add to issue cart" data-toggle="tooltip">Add to Wish List </button>
                                                </dd>
                                            </dl>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-6 ml-auto">
                    <div class="card pb-2 animated flipInX">
                        <div class="card-body">
                            <h5 class="text-center font-bold">
                                Book Wish List
                            </h5>
                            <div class="table-responsive" v-if="bookWishList.length">
                                <table class="table table-bordered table-hover">
                                    <thead>
                                    <tr>
                                        <th>#</th>
                                        <th class="text-center">Book Details</th>
                                        <th class="text-center">Date</th>
                                        <th class="text-center" width="5%">Action</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <tr v-for="(book,i) in bookWishList">
                                        <td>@{{ i+1 }}</td>
                                        <td>
                                            Book Title : @{{ book.bookTitle }}<br>
                                            Author    : @{{ book.bookAuthors }}<br>
                                            Publisher : @{{ book.publisherName }}
                                        </td>
                                        <td>
                                            Requested On : @{{ book.bookRequestedOn | momentDateTimeFormat }}<br>
                                            Needed On    : @{{ book.bookNeededOn | momentDateFormat }}<br>
                                        </td>
                                        <td align="center">
                                            <a data-toggle="tooltip" data-title="Remove from wish list" @click="removeBookFromWishList(book.bookId)"><span class="fa fa-trash" style="color: red"></span></a>
                                        </td>
                                    </tr>
                                    </tbody>
                                </table>
                            </div>
                            <div class="alert alert-danger text-center" role="alert" v-else>
                                Wish list is empty!
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!--issue history-->
    <div  id="issueHistoryModal" ref="issueHistoryModal" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="issueHistoryModalTitle" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="issueHistoryModalTitle">Issue History of {{$detail['memberName']}}</h5>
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
                                @foreach($issued as $issue)
                                    <tr>
                                        <th scope="row">{{$loop->iteration}}</th>
                                        <td>
                                            <dl class="row mb-0">
                                                <dt class="col-sm-3">Book Name :</dt>
                                                <dd class="col-sm-9">
                                                    {{$issue->book_title}}
                                                </dd>
                                            </dl>
                                            <dl class="row mb-0">
                                                <dt class="col-sm-3">Book ID :</dt>
                                                <dd class="col-sm-9">
                                                    {{$issue->book_copy_unique_id}}
                                                </dd>
                                            </dl>
                                            <dl class="row mb-0">
                                                <dt class="col-sm-3">Issue ID :</dt>
                                                <dd class="col-sm-9">
                                                    {{$issue->bim_unique_id}}
                                                </dd>
                                            </dl>
                                            <dl class="row mb-0">
                                                <dt class="col-sm-3">Issue Date  :</dt>
                                                <dd class="col-sm-9">
                                                    {{$issue->book_issued_from}}
                                                </dd>
                                            </dl>
                                            <dl class="row mb-0">
                                                <dt class="col-sm-3">Return Date :</dt>
                                                <dd class="col-sm-9">
                                                    {{$issue->book_issued_to}}
                                                </dd>
                                            </dl>
                                        </td>
                                        <td class="text-center align-middle">
                                            @if($issue->book_copy_status == "issued")
                                                <span class="badge badge-primary">{{$issue->book_copy_status}}</span>
                                            @elseif($issue->book_copy_status == "available")
                                                <span class="badge badge-success">{{$issue->book_copy_status}}</span>
                                            @elseif($issue->book_copy_status == "lost")
                                                <span class="badge badge-danger">{{$issue->book_copy_status}}</span>
                                            @elseif($issue->book_copy_status == "booked")
                                                <span class="badge badge-warning">{{$issue->book_copy_status}}</span>
                                            @endif
                                            {{--                                            <span class="badge badge-success" v-if="bookIssued.bookCopyStatus === 'available'">@{{ bookIssued.bookCopyStatus }}</span>--}}
                                            {{--                                            <span class="badge badge-primary" v-if="bookIssued.bookCopyStatus === 'issued'">@{{ bookIssued.bookCopyStatus }}</span>--}}
                                            {{--                                            <span class="badge badge-danger" v-if="bookIssued.bookCopyStatus === 'lost' || bookIssued.bookCopyStatus === 'stolen'">@{{ copy.bookCopyStatus }}</span>--}}
                                            {{--                                            <span class="badge badge-warning" v-if="bookIssued.bookCopyStatus === 'booked'">@{{ bookIssued.bookCopyStatus }}</span>--}}
                                        </td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
{{--                            <div v-else role="alert" class="alert alert-danger text-center">--}}
{{--                                No Book Issued !!!--}}
{{--                            </div>--}}
                        </div>
                    </div>
                </div>
            </div>
        </div>


    </div>

@endsection

@section('custom-script')
    <script src="{{ asset('static1/vue/axios.js') }}"></script>
    <script src="{{ asset('static1/v-autocomplete/v-autocomplete.js') }}"></script>
    <script src="{{ asset('static1/vue-components/ItemTemplate/BookItemTemplate.js') }}"></script>
    <script>

        var searchBookToIssueUrl             = '{{ route('search.book.to.issue') }}',
            fetchMemberInfoUrl               = '{{ route('fetch.member.info.by.id') }}',
            fetchBookInfoUrl                 = '{{ route('fetch.book.info.by.ref.n.ref.type') }}',
            fetchBookCopyListUrl             = '{{ route('fetch.book.copy.list.by.book.id') }}',
            addBookCopyToIssueCartUrl        = '{{ route('add.book.copy.to.issue.cart') }}',
            refreshBookIssueCartUrl          = '{{ route('refresh.book.issue.cart') }}',
            removeBookFromCartUrl            = '{{ route('remove.book.from.cart') }}',
            issueBooksFromBookCartUrl        = '{{ route('issue.books.from.book.cart') }}',
            fetchBookIssueHistoryOfMemberUrl = '{{ route('fetch.book.issue.history.of.member') }}',
            fetchBookActiveDamageUrl         = '{{ route('fetch.book.active.damage.by.book.copy.id') }}',
            addBookToWishListUrl             = '{{ route('add.book.to.wish.list') }}',
            fetchBookWishListUrl             = '{{ route('fetch.book.wish.list')}}',
            removeBookFromWishListUrl        = '{{ route('remove.book.from.wish.list') }}';

    </script>
    <script src="{{ asset('views/library/books/request/index.js') }}"></script>
@endsection
