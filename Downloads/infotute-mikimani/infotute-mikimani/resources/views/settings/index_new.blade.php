@extends('layouts_new.master')
@section('custom-head')
    <title>Library Management || APEX INFOTUTE</title>
@endsection
@section('custom-css')

    <link rel="stylesheet" href="{{URL::asset('static1/css/bootstrap-tagsinput.css')}}">

    <style>

        .tag {
            font-size: 12px;
            padding: 1px 7px;
        }
        .bootstrap-tagsinput .tag {
            margin-right: 2px;
            color: white;
            margin-top: 6px;
        }

        .bootstrap-tagsinput {
            background-color: #fff;
            border: 1px solid #e3ebf3;
            box-shadow: inset 0 1px 1px rgba(0, 0, 0, 0);
            display: block;
            padding: 4px 6px;
            color: #555;
            vertical-align: middle;
            border-radius: 4px;
            max-width: 100%;
            line-height: 28px;
            cursor: text;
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

        .select2-container {
            box-sizing: border-box;
            display: inline-block;
            margin: 0;
            position: relative;
            vertical-align: middle;
            width: 369px!important;
        }

    </style>
@endsection
@section('main-content')
    <div class="content-area">
        <div class="container-fluid">
            <div class="box top-header top-header-favorit bg-warning mb-1" style="position: relative;  padding: 5px;">
                <div class="row">
                    <div class="col-7">
                        <div class="author-thumb" style="float: left; margin-right: 10px;">
                            <img src="{{asset("/new_UI/images/libarray settings.svg/")}}" class="img-fluid me-1 w-50" alt="" style="margin-left: 30px" />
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
                                    <li class="breadcrumb-item active" aria-current="page">Library Setting</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
            <div class="box">
                <div class="bb-2 border-warning d-flex justify-content-center custom-tabs-student p-1 bg-white">
                    <!-- Nav tabs -->
                    <ul class="nav d-flex flex-xs-column flex-lg-row mt-1 mb-1">
                        <li class="nav-item"> <a href="#Common" class="nav-link active" data-bs-toggle="tab" aria-expanded="false">Common</a> </li>

                        <li class="nav-item"> <a href="#Teacher" class="nav-link" data-bs-toggle="tab" aria-expanded="false">Teacher</a> </li>

                        <li class="nav-item"><a href="#Students" class="nav-link" data-bs-toggle="tab" aria-expanded="false">Students</a> </li>
                    </ul>
                </div>
                <div class="box-body pt-0">

                <div class="tab-content">
                    <div id="Common" class="tab-pane active">
                        <div class="m-t-10">
                            <div class="row">
                                <div class="col-md-12 col-lg-12">
                                    <div class="card-body">

                                        <form method="POST" action="{{ route('save.library.settings') }}" class="pt-4">
                                            {{ csrf_field() }}
                                            <input type="hidden" name="applicableFor" value="common">
                                            <fieldset>
                                                <div class="row">
                                                    <div class="col-3" >
                                                        <label for="maxBookAllowed">Max. book allowed ( per issue per day )</label>
                                                    </div>
                                                    <div class="col-3">
                                                        <input type="text" name="maxBookAllowed" id="maxBookAllowed" class="form-control" placeholder="Enter number of books" value="{{ $librarySettingsCommon->max_book_allowed ?? '' }}" required>
                                                    </div>
                                                    <div class="col-3">
                                                        <label for="maxBookOnHold">Max. Number book on hold at a time</label>
                                                    </div>
                                                    <div class="col-3">
                                                        <input type="text" name="maxBookOnHold" id="maxBookOnHold" class="form-control" placeholder="Enter number of books" value="{{ $librarySettingsCommon->max_book_on_hold ?? '' }}" required>
                                                    </div>
                                                </div>
                                                <div class="row"style="margin-top: 1%">
                                                    <div class="col-3">
                                                        <label for="maxNoOfDays">Max. no. of days to hold a book</label>
                                                    </div>
                                                    <div class="col-3">
                                                        <input type="text" name="maxNoOfDays" id="maxNoOfDays" class="form-control" placeholder="Enter number of days" value="{{ $librarySettingsCommon->max_day_to_hold_a_book ?? '' }}" required>
                                                    </div>
                                                    <div class="col-3">
                                                        <label for="penaltyPerDay">
                                                            Penalty (per day)
                                                        </label>
                                                    </div>
                                                    <div class="col-3">
                                                        <div class="input-group">
                                                            <input type="text" class="form-control" name="penaltyPerDay" id="penaltyPerDay" placeholder="Enter amount" value="{{ $librarySettingsCommon->penalty_per_day ?? '' }}" required>
                                                            <div class="input-group-append" style="height: 37px">
                                                                <select type="text" name="penaltyType" id="penaltyType" class="form-control">
                                                                    <option value="inr" {{ (($librarySettingsCommon->penalty_in ?? '') == 'inr' ) ? 'selected' : '' }}>in INR</option>
                                                                    <option value="percent" {{ (($librarySettingsCommon->penalty_in ?? '') == 'percent' ) ? 'selected' : '' }}>in %</option>
                                                                </select>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row"style="margin-top: 1%">
                                                    <div class="col-3">
                                                        <label for="bookDamagePenalty">Book damage penalty</label>
                                                    </div>
                                                    <div class="col-3">
                                                        <div class="input-group">
                                                            <input type="text" class="form-control" name="bookDamagePenalty" id="bookDamagePenalty" placeholder="Enter penalty for book damage" value="{{ ($librarySettingsCommon->book_damage_penalty ?? '') }}" required>
                                                            <div class="input-group-append" style="height: 37px">
                                                                <select type="text" name="bookDamagePenaltyType" id="bookDamagePenaltyType" class="form-control" required>
                                                                    <option value="inr" {{ (($librarySettingsCommon->book_damage_penalty_in ?? '') == 'inr' ) ? 'selected' : '' }}>in INR</option>
                                                                    <option value="percent" {{ (($librarySettingsCommon->book_damage_penalty_in ?? '') == 'percent' ) ? 'selected' : '' }}>in %</option>
                                                                </select>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-3">
                                                        <label for="bookLostPenalty">
                                                            Book lost penalty
                                                        </label>
                                                    </div>
                                                    <div class="col-3">
                                                        <div class="input-group">
                                                            <input type="text" class="form-control" name="bookLostPenalty" id="bookLostPenalty"  placeholder="Enter penalty for book lost" value="{{ $librarySettingsCommon->book_lost_penalty ?? '' }}" required>
                                                            <div class="input-group-append" style="height: 37px">
                                                                <select type="text" name="bookLostPenaltyType" id="bookLostPenaltyType" class="form-control" required>
                                                                    <option value="inr" {{ (($librarySettingsCommon->book_lost_penalty_in ?? '') == 'inr' ) ? 'selected' : '' }}>in INR</option>
                                                                    <option value="percent" {{ (($librarySettingsCommon->book_lost_penalty_in ?? '') == 'percent' ) ? 'selected' : '' }}>in %</option>
                                                                </select>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row" style="margin-top: 1%">
                                                    <div class="col-3">
                                                        <label for="bookStolenPenalty">Book stolen penalty</label>
                                                    </div>
                                                    <div class="col-3">
                                                        <div class="input-group">
                                                            <input type="text" class="form-control" name="bookStolenPenalty" id="bookStolenPenalty" placeholder="Enter book stolen penalty" value="{{ ($librarySettingsCommon->book_stolen_penalty ?? '') }}" required>
                                                            <div class="input-group-append" style="height: 37px">
                                                                <select type="text" name="bookStolenPenaltyType" id="bookStolenPenaltyType" class="form-control" required>
                                                                    <option value="inr" {{ (($librarySettingsCommon->book_stolen_penalty_in ?? '') == 'inr' ) ? 'selected' : '' }}>in INR</option>
                                                                    <option value="percent" {{ (($librarySettingsCommon->book_stolen_penalty_in ?? '') == 'percent' ) ? 'selected' : '' }}>in %</option>
                                                                </select>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <button class="btn btn-primary font-bold float-right" type="submit" style="float: right">Update</button>
                                            </fieldset>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div id="Teacher" class="tab-pane">
                        <div class="m-t-10">
                            <div class="row">
                                <div class="col-md-12 col-lg-12">
                                    <div class="card-body">
                                        <form method="POST" action="{{ route('save.library.settings') }}">
                                            {{ csrf_field() }}
                                            <input type="hidden" name="applicableFor" value="teacher">
                                            <fieldset>

                                                <div class="row">
                                                    <div class="col-3">
                                                        <label for="maxBookAllowed">Max. book allowed ( per issue per day )</label>
                                                    </div>
                                                    <div class="col-3">
                                                        <input type="text" name="maxBookAllowed" id="maxBookAllowed" class="form-control" placeholder="Enter number of books" value="{{ $librarySettingsTeacher->max_book_allowed ?? '' }}" required>
                                                    </div>
                                                    <div class="col-3">
                                                        <label for="maxBookOnHold">Max. Number book on hold at a time</label>
                                                    </div>
                                                    <div class="col-3">
                                                        <input type="text" name="maxBookOnHold" id="maxBookOnHold" class="form-control" placeholder="Enter number of books" value="{{ $librarySettingsTeacher->max_book_on_hold ?? '' }}" required>
                                                    </div>
                                                </div>
                                                <div class="row" style="margin-top: 1%">
                                                    <div class="col-3">
                                                        <label for="maxNoOfDays">Max. no. of days to hold a book</label>
                                                    </div>
                                                    <div class="col-3">
                                                        <input type="text" name="maxNoOfDays" id="maxNoOfDays" class="form-control" placeholder="Enter number of days" value="{{ $librarySettingsTeacher->max_day_to_hold_a_book ?? '' }}" required>
                                                    </div>
                                                    <div class="col-3">
                                                        <label for="penaltyPerDay">
                                                            Penalty (per day)
                                                        </label>
                                                    </div>
                                                    <div class="col-3">
                                                        <div class="input-group">
                                                            <input type="text" class="form-control" name="penaltyPerDay" id="penaltyPerDay" placeholder="Enter amount" value="{{ $librarySettingsTeacher->penalty_per_day ?? '' }}" required>
                                                            <div class="input-group-append" style="height: 37px">
                                                                <select type="text" name="penaltyType" id="penaltyType" class="form-control" required>
                                                                    <option value="inr" {{ (($librarySettingsTeacher->penalty_in ?? '') == 'inr' ) ? 'selected' : '' }}>in INR</option>
                                                                    <option value="percent" {{ (($librarySettingsTeacher->penalty_in ?? '') == 'percent' ) ? 'selected' : '' }}>in %</option>
                                                                </select>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row" style="margin-top: 1%">
                                                    <div class="col-3">
                                                        <label for="bookDamagePenalty">Book damage penalty</label>
                                                    </div>
                                                    <div class="col-3">
                                                        <div class="input-group">
                                                            <input type="text" class="form-control" name="bookDamagePenalty" id="bookDamagePenalty" placeholder="Enter penalty for book damage" value="{{$librarySettingsTeacher->book_damage_penalty ?? '' }}" required>
                                                            <div class="input-group-append" style="height: 37px">
                                                                <select type="text" name="bookDamagePenaltyType" id="bookDamagePenaltyType" class="form-control" required>
                                                                    <option value="inr" {{ (($librarySettingsTeacher->book_damage_penalty_in ?? '') == 'inr' ) ? 'selected' : '' }}>in INR</option>
                                                                    <option value="percent" {{ (($librarySettingsTeacher->book_damage_penalty_in ?? '') == 'percent' ) ? 'selected' : '' }}>in %</option>
                                                                </select>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-3">
                                                        <label for="bookLostPenalty">
                                                            Book lost penalty
                                                        </label>
                                                    </div>
                                                    <div class="col-3">
                                                        <div class="input-group">
                                                            <input type="text" class="form-control" name="bookLostPenalty" id="bookLostPenalty" placeholder="Enter penalty for book lost" value="{{ ($librarySettingsTeacher->book_lost_penalty ?? '') }}" required>
                                                            <div class="input-group-append" style="height: 37px">
                                                                <select type="text" name="bookLostPenaltyType" id="bookLostPenaltyType" class="form-control" required>
                                                                    <option value="inr" {{ (($librarySettingsTeacher->book_lost_penalty_in ?? '') == 'inr' ) ? 'selected' : '' }}>in INR</option>
                                                                    <option value="percent" {{ (($librarySettingsTeacher->book_lost_penalty_in ?? '') == 'percent' ) ? 'selected' : '' }}>in %</option>
                                                                </select>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row" style="margin-top: 1%">
                                                    <div class="col-3">
                                                        <label for="bookStolenPenalty">Book stolen penalty</label>
                                                    </div>
                                                    <div class="col-3">
                                                        <div class="input-group">
                                                            <input type="text" class="form-control" name="bookStolenPenalty" id="bookStolenPenalty" placeholder="Enter book stolen penalty" value="{{ ($librarySettingsTeacher->book_stolen_penalty ?? '') }}" required>
                                                            <div class="input-group-append" style="height: 37px">
                                                                <select type="text" name="bookStolenPenaltyType" id="bookStolenPenaltyType" class="form-control" required>
                                                                    <option value="inr" {{ (($librarySettingsTeacher->book_stolen_penalty_in ?? '') == 'inr' ) ? 'selected' : '' }}>in INR</option>
                                                                    <option value="percent" {{ (($librarySettingsTeacher->book_stolen_penalty_in ?? '') == 'percent' ) ? 'selected' : '' }}>in %</option>
                                                                </select>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <button class="btn btn-primary font-bold float-right" type="submit" style="float: right">Update</button>
                                            </fieldset>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div id="Students" class="tab-pane">
                        <div class="m-t-10">
                            <div class="row">
                                <div class="col-md-12 col-lg-12">
                                    <div class="card-body">
                                        <form method="POST" action="{{ route('save.library.settings') }}">
                                            {{ csrf_field() }}
                                            <input type="hidden" name="applicableFor" value="student">
                                            <fieldset>

                                                <div class="row">
                                                    <div class="col-3">
                                                        <label for="maxBookAllowed">Max. book allowed ( per issue per day )</label>
                                                    </div>
                                                    <div class="col-3">
                                                        <input type="text" name="maxBookAllowed" id="maxBookAllowed" class="form-control" placeholder="Enter number of books" value="{{ $librarySettingsStudent->max_book_allowed ?? '' }}" required>
                                                    </div>
                                                    <div class="col-3">
                                                        <label for="maxBookOnHold">Max. Number book on hold at a time</label>
                                                    </div>
                                                    <div class="col-3">
                                                        <input type="text" name="maxBookOnHold" id="maxBookOnHold" class="form-control" placeholder="Enter number of books" value="{{ $librarySettingsStudent->max_book_on_hold ?? '' }}" required>
                                                    </div>
                                                </div>
                                                <div class="row" style="margin-top: 1%">
                                                    <div class="col-3">
                                                        <label for="maxNoOfDays">Max. no. of days to hold a book</label>
                                                    </div>
                                                    <div class="col-3">
                                                        <input type="text" name="maxNoOfDays" id="maxNoOfDays" class="form-control" placeholder="Enter number of days" value="{{ $librarySettingsStudent->max_day_to_hold_a_book ?? '' }}" required>
                                                    </div>
                                                    <div class="col-3">
                                                        <label for="penaltyPerDay">
                                                            Penalty (per day)
                                                        </label>
                                                    </div>
                                                    <div class="col-3">
                                                        <div class="input-group">
                                                            <input type="text" class="form-control" name="penaltyPerDay" id="penaltyPerDay" placeholder="Enter amount" value="{{ $librarySettingsStudent->penalty_per_day ?? '' }}" required>
                                                            <div class="input-group-append" style="height: 37px">
                                                                <select type="text" name="penaltyType" id="penaltyType" class="form-control" required>
                                                                    <option value="inr" {{ (($librarySettingsStudent->penalty_in ?? '') == 'inr' ) ? 'selected' : '' }}>in INR</option>
                                                                    <option value="percent" {{ (($librarySettingsStudent->penalty_in ?? '') == 'percent' ) ? 'selected' : '' }}>in %</option>
                                                                </select>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row" style="margin-top: 1%">
                                                    <div class="col-3">
                                                        <label for="bookDamagePenalty">Book damage penalty</label>
                                                    </div>
                                                    <div class="col-3">
                                                        <div class="input-group">
                                                            <input type="text" class="form-control" name="bookDamagePenalty" id="bookDamagePenalty" placeholder="Enter penalty for book damage" value="{{ ($librarySettingsStudent->book_damage_penalty ?? '') }}" required>
                                                            <div class="input-group-append" style="height: 37px">
                                                                <select type="text" name="bookDamagePenaltyType" id="bookDamagePenaltyType" class="form-control" required>
                                                                    <option value="inr" {{ (($librarySettingsStudent->book_damage_penalty_in ?? '') == 'inr' ) ? 'selected' : '' }}>in INR</option>
                                                                    <option value="percent" {{ (($librarySettingsStudent->book_damage_penalty_in ?? '') == 'percent' ) ? 'selected' : '' }}>in %</option>
                                                                </select>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-3">
                                                        <label for="bookLostPenalty">
                                                            Book lost penalty
                                                        </label>
                                                    </div>
                                                    <div class="col-3">
                                                        <div class="input-group">
                                                            <input type="text" class="form-control" name="bookLostPenalty" id="bookLostPenalty" placeholder="Enter penalty for book lost" value="{{ ($librarySettingsStudent->book_lost_penalty ?? '') }}" required>
                                                            <div class="input-group-append" style="height: 37px">
                                                                <select type="text" name="bookLostPenaltyType" id="bookLostPenaltyType" class="form-control" required>
                                                                    <option value="inr" {{ (($librarySettingsStudent->book_lost_penalty_in ?? '') == 'inr' ) ? 'selected' : '' }}>in INR</option>
                                                                    <option value="percent" {{ (($librarySettingsStudent->book_lost_penalty_in ?? '') == 'percent' ) ? 'selected' : '' }}>in %</option>
                                                                </select>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row" style="margin-top: 1%">
                                                    <div class="col-3">
                                                        <label for="bookStolenPenalty">Book stolen penalty</label>
                                                    </div>
                                                    <div class="col-3">
                                                        <div class="input-group">
                                                            <input type="text" class="form-control" name="bookStolenPenalty" id="bookStolenPenalty" placeholder="Enter book stolen penalty" value="{{ ($librarySettingsStudent->book_stolen_penalty ?? '') }}" required>
                                                            <div class="input-group-append" style="height: 37px">
                                                                <select type="text" name="bookStolenPenaltyType" id="bookStolenPenaltyType" class="form-control" required>
                                                                    <option value="inr" {{ (($librarySettingsStudent->book_stolen_penalty_in ?? '') == 'inr' ) ? 'selected' : '' }}>in INR</option>
                                                                    <option value="percent" {{ (($librarySettingsStudent->book_stolen_penalty_in ?? '') == 'percent' ) ? 'selected' : '' }}>in %</option>
                                                                </select>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <button class="btn btn-primary font-bold" type="submit" style="float: right">Update</button>
                                            </fieldset>
                                        </form>
                                    </div>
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

    <script src="{{URL::asset('static1/js/bootstrap-tagsinput.js')}}"></script>

    @include('shared.toast-js')

    <script src="{{ asset('static1/vue/axios.js') }}"></script>
    <script>

        /*let app = new Vue({
            el: '#app',
            data:{
                bookList: 'test'
            }
        });*/
    </script>
@endsection
