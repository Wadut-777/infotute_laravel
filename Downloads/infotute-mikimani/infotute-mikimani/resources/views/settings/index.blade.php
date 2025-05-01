@extends('layouts.UI.master')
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
            <div class="page-header">
                <h4 class="page-title">Library Management</h4>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="#">Library Management</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Library Setting</li>
                </ol>
            </div>


            <div class="row">
                <div class="col-xl-12">
                    <div class="card m-b-20">
                        <h3 class="card-header" style="border-bottom: 1px solid #eae9e9">Common</h3>
                        <div class="card-bodyy mt-1 b-0 mb-0">
                            <div class="m-t-10">
                                <div class="row">
                                    <div class="col-md-12 col-lg-12">
                                        <div class="card-body">

                                            <form method="POST" action="{{ route('save.library.settings') }}" class="pt-4">
                                                {{ csrf_field() }}
                                                <input type="hidden" name="applicableFor" value="common">
                                                <fieldset>
                                                    <div class="row">
                                                        <div class="col-3">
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
                                                    <div class="row">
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
                                                                <input type="text" style="width: 210px" class="form-control" name="penaltyPerDay" id="penaltyPerDay" placeholder="Enter amount" value="{{ $librarySettingsCommon->penalty_per_day ?? '' }}" required>
                                                                <div class="input-group-append" style="height: 37px">
                                                                    <select type="text" name="penaltyType" id="penaltyType" class="form-control">
                                                                        <option value="inr" {{ (($librarySettingsCommon->penalty_in ?? '') == 'inr' ) ? 'selected' : '' }}>in INR</option>
                                                                        <option value="percent" {{ (($librarySettingsCommon->penalty_in ?? '') == 'percent' ) ? 'selected' : '' }}>in %</option>
                                                                    </select>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="row">
                                                        <div class="col-3">
                                                            <label for="bookDamagePenalty">Book damage penalty</label>
                                                        </div>
                                                        <div class="col-3">
                                                            <div class="input-group">
                                                                <input type="text" style="width: 210px" class="form-control" name="bookDamagePenalty" id="bookDamagePenalty" placeholder="Enter penalty for book damage" value="{{ ($librarySettingsCommon->book_damage_penalty ?? '') }}" required>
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
                                                                <input type="text" style="width: 210px" class="form-control" name="bookLostPenalty" id="bookLostPenalty"  placeholder="Enter penalty for book lost" value="{{ $librarySettingsCommon->book_lost_penalty ?? '' }}" required>
                                                                <div class="input-group-append" style="height: 37px">
                                                                    <select type="text" name="bookLostPenaltyType" id="bookLostPenaltyType" class="form-control" required>
                                                                        <option value="inr" {{ (($librarySettingsCommon->book_lost_penalty_in ?? '') == 'inr' ) ? 'selected' : '' }}>in INR</option>
                                                                        <option value="percent" {{ (($librarySettingsCommon->book_lost_penalty_in ?? '') == 'percent' ) ? 'selected' : '' }}>in %</option>
                                                                    </select>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="row">
                                                        <div class="col-3">
                                                            <label for="bookStolenPenalty">Book stolen penalty</label>
                                                        </div>
                                                        <div class="col-3">
                                                            <div class="input-group">
                                                                <input type="text" style="width: 210px" class="form-control" name="bookStolenPenalty" id="bookStolenPenalty" placeholder="Enter book stolen penalty" value="{{ ($librarySettingsCommon->book_stolen_penalty ?? '') }}" required>
                                                                <div class="input-group-append" style="height: 37px">
                                                                    <select type="text" name="bookStolenPenaltyType" id="bookStolenPenaltyType" class="form-control" required>
                                                                        <option value="inr" {{ (($librarySettingsCommon->book_stolen_penalty_in ?? '') == 'inr' ) ? 'selected' : '' }}>in INR</option>
                                                                        <option value="percent" {{ (($librarySettingsCommon->book_stolen_penalty_in ?? '') == 'percent' ) ? 'selected' : '' }}>in %</option>
                                                                    </select>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <button class="btn btn-primary font-bold float-right" type="submit">Update</button>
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

            <div class="row">
                <div class="col-xl-12">
                    <div class="card m-b-20">
                        <h3 class="card-header" style="border-bottom: 1px solid #eae9e9">For Teacher</h3>
                        <div class="card-bodyy mt-1 b-0 mb-0">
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
                                                    <div class="row">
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
                                                                <input type="text" style="width: 210px" class="form-control" name="penaltyPerDay" id="penaltyPerDay" placeholder="Enter amount" value="{{ $librarySettingsTeacher->penalty_per_day ?? '' }}" required>
                                                                <div class="input-group-append" style="height: 37px">
                                                                    <select type="text" name="penaltyType" id="penaltyType" class="form-control" required>
                                                                        <option value="inr" {{ (($librarySettingsTeacher->penalty_in ?? '') == 'inr' ) ? 'selected' : '' }}>in INR</option>
                                                                        <option value="percent" {{ (($librarySettingsTeacher->penalty_in ?? '') == 'percent' ) ? 'selected' : '' }}>in %</option>
                                                                    </select>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="row">
                                                        <div class="col-3">
                                                            <label for="bookDamagePenalty">Book damage penalty</label>
                                                        </div>
                                                        <div class="col-3">
                                                            <div class="input-group">
                                                                <input type="text" style="width: 210px" class="form-control" name="bookDamagePenalty" id="bookDamagePenalty" placeholder="Enter penalty for book damage" value="{{$librarySettingsTeacher->book_damage_penalty ?? '' }}" required>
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
                                                                <input type="text" style="width: 210px" class="form-control" name="bookLostPenalty" id="bookLostPenalty" placeholder="Enter penalty for book lost" value="{{ ($librarySettingsTeacher->book_lost_penalty ?? '') }}" required>
                                                                 <div class="input-group-append" style="height: 37px">
                                                                     <select type="text" name="bookLostPenaltyType" id="bookLostPenaltyType" class="form-control" required>
                                                                         <option value="inr" {{ (($librarySettingsTeacher->book_lost_penalty_in ?? '') == 'inr' ) ? 'selected' : '' }}>in INR</option>
                                                                         <option value="percent" {{ (($librarySettingsTeacher->book_lost_penalty_in ?? '') == 'percent' ) ? 'selected' : '' }}>in %</option>
                                                                     </select>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="row">
                                                        <div class="col-3">
                                                            <label for="bookStolenPenalty">Book stolen penalty</label>
                                                        </div>
                                                        <div class="col-3">
                                                            <div class="input-group">
                                                                <input type="text" style="width: 210px" class="form-control" name="bookStolenPenalty" id="bookStolenPenalty" placeholder="Enter book stolen penalty" value="{{ ($librarySettingsTeacher->book_stolen_penalty ?? '') }}" required>
                                                                <div class="input-group-append" style="height: 37px">
                                                                    <select type="text" name="bookStolenPenaltyType" id="bookStolenPenaltyType" class="form-control" required>
                                                                        <option value="inr" {{ (($librarySettingsTeacher->book_stolen_penalty_in ?? '') == 'inr' ) ? 'selected' : '' }}>in INR</option>
                                                                        <option value="percent" {{ (($librarySettingsTeacher->book_stolen_penalty_in ?? '') == 'percent' ) ? 'selected' : '' }}>in %</option>
                                                                    </select>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <button class="btn btn-primary font-bold float-right" type="submit">Update</button>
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

            <div class="row">
                <div class="col-xl-12">
                    <div class="card m-b-20">
                        <h3 class="card-header" style="border-bottom: 1px solid #eae9e9">For Students</h3>
                        <div class="card-bodyy mt-1 b-0 mb-0">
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
                                                    <div class="row">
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
                                                                <input type="text" style="width: 210px" class="form-control" name="penaltyPerDay" id="penaltyPerDay" placeholder="Enter amount" value="{{ $librarySettingsStudent->penalty_per_day ?? '' }}" required>
                                                                <div class="input-group-append" style="height: 37px">
                                                                    <select type="text" name="penaltyType" id="penaltyType" class="form-control" required>
                                                                        <option value="inr" {{ (($librarySettingsStudent->penalty_in ?? '') == 'inr' ) ? 'selected' : '' }}>in INR</option>
                                                                        <option value="percent" {{ (($librarySettingsStudent->penalty_in ?? '') == 'percent' ) ? 'selected' : '' }}>in %</option>
                                                                    </select>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="row">
                                                        <div class="col-3">
                                                            <label for="bookDamagePenalty">Book damage penalty</label>
                                                        </div>
                                                        <div class="col-3">
                                                            <div class="input-group">
                                                                <input type="text" style="width: 210px" class="form-control" name="bookDamagePenalty" id="bookDamagePenalty" placeholder="Enter penalty for book damage" value="{{ ($librarySettingsStudent->book_damage_penalty ?? '') }}" required>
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
                                                                <input type="text" style="width: 210px" class="form-control" name="bookLostPenalty" id="bookLostPenalty" placeholder="Enter penalty for book lost" value="{{ ($librarySettingsStudent->book_lost_penalty ?? '') }}" required>
                                                                <div class="input-group-append" style="height: 37px">
                                                                    <select type="text" name="bookLostPenaltyType" id="bookLostPenaltyType" class="form-control" required>
                                                                        <option value="inr" {{ (($librarySettingsStudent->book_lost_penalty_in ?? '') == 'inr' ) ? 'selected' : '' }}>in INR</option>
                                                                        <option value="percent" {{ (($librarySettingsStudent->book_lost_penalty_in ?? '') == 'percent' ) ? 'selected' : '' }}>in %</option>
                                                                    </select>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="row">
                                                        <div class="col-3">
                                                            <label for="bookStolenPenalty">Book stolen penalty</label>
                                                        </div>
                                                        <div class="col-3">
                                                            <div class="input-group">
                                                                <input type="text" style="width: 210px" class="form-control" name="bookStolenPenalty" id="bookStolenPenalty" placeholder="Enter book stolen penalty" value="{{ ($librarySettings->book_stolen_penalty ?? '') }}" required>
                                                                <div class="input-group-append" style="height: 37px">
                                                                    <select type="text" name="bookStolenPenaltyType" id="bookStolenPenaltyType" class="form-control" required>
                                                                        <option value="inr" {{ (($librarySettings->book_stolen_penalty_in ?? '') == 'inr' ) ? 'selected' : '' }}>in INR</option>
                                                                        <option value="percent" {{ (($librarySettings->book_stolen_penalty_in ?? '') == 'percent' ) ? 'selected' : '' }}>in %</option>
                                                                    </select>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <button class="btn btn-primary font-bold float-right" type="submit">Update</button>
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
