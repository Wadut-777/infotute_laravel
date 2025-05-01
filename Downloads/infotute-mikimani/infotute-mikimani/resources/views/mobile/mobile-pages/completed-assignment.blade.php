@extends('mobile.mobile-layouts.master')
<style>
    .top-right {
        position: absolute;
        top: 25px;
        right: 16px;
    }

</style>
@section('mobile-main-body')
    <!-- Page Content Wrapper-->
    <div class="page-content-wrapper py-3">
        <div class="container">
            <h5>Answers</h5>
            <div class="card">
                <div class="card-body shadow">
                    <div class="row" style="margin-bottom: 10%">
                        <div class="col-sm-12">
                            Marks Scored:  <span class="badge bg-primary top-right">25/30</span>
                        </div>
                    </div>
                    <h6>Q. Assignments ..Show that 1 + tan2(x) = sec2(x) vdf bdf hhh ddgd dgsg gdg</h6>
                    <p> tan2(x) + 1 = sin2(x)/cos2(x) + 1 = [sin2(x) + cos2(x)]/cos2(x) = 1/cos2(x) = (1/cos(x))2 = sec2(x). Thus tan2(x) + 1 = sec2(x).</p>
                </div>
            </div>

            <div class="card" style="margin-top: 3%">
                <div class="card-body shadow">
                    <div class="row" style="margin-bottom: 10%">
                        <div class="col-sm-12">
                            Marks Scored:    <span class="badge bg-primary top-right">10/30</span></div>
                    </div>
                    <h6>Q. Show that 1 + tan2(x) = sec2(x)</h6>
                    <div class="row">
                        <div class="col-9 col-sm-9 col-md-9">
                            Download PDF
                        </div>
                        <div class="col-3 col-sm-3 col-md-3">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-download" style="color: #1A237E" viewBox="0 0 16 16">
                                <path d="M.5 9.9a.5.5 0 0 1 .5.5v2.5a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1v-2.5a.5.5 0 0 1 1 0v2.5a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2v-2.5a.5.5 0 0 1 .5-.5z"/>
                                <path d="M7.646 11.854a.5.5 0 0 0 .708 0l3-3a.5.5 0 0 0-.708-.708L8.5 10.293V1.5a.5.5 0 0 0-1 0v8.793L5.354 8.146a.5.5 0 1 0-.708.708l3 3z"/>
                            </svg>
                        </div>
                    </div>
                </div>
            </div>



            <div class="card" style="margin-top: 3%">
                <div class="card-body shadow">
                    <div class="form-group mb-3" style="margin-top: 5%">
                        <label class="form-label" for="Username">Enter Marks(For Teachers)</label>
                        <input class="form-control" id="" type="number" value="cvb">
                    </div>
                </div>
            </div>

        </div>
    </div>
@endsection
