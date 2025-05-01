@extends('mobile.mobile-layouts.master')

@section('mobile-custom-css')
<style>
    .icon-bar {
        position: fixed;
        top: 75%;
        /*-webkit-transform: translateY(-200%);*/
        /*-ms-transform: translateY(-200%);*/
        /*transform: translateY(100%);*/
        transform: translateX(700%);
    }


    .heart {
        font-size: 15px;
        color:red;
    }
</style>
    @endsection
@section('mobile-main-body')
    <div class="page-content-wrapper py-3">
      <div class="container">
          <div class="card shadow">
            <div class="card-body">
                <div class="d-flex align-items-center" >
                    <div class="card-img-wrapp">
                        <img src="{{URL::asset('assets/mobile/img/bg-img/user4.png')}}" alt="" style="width: 50px">
                    </div>
                    <div class="card-content" style="margin-left: 4%; margin-top: 4%">
                        <h6>Pari </h6>
                    </div>
                </div>

                <p style="margin-top: 2%; text-align: justify">I hope you guys enjoyed the class xcvbnm ! I hope you guys enjoyed the class xcvbnm !
                    I hope you guys enjoyed the class xcvbnm !I hope you guys enjoyed the class xcvbnm ! Homework is due next FridayHomework is due next Fridayv Homework is due next FridayvvvvHomework is due next FridayHomework is due next Friday</p>


                <div class="row">
                    <div class="col-6 col-sm-6 col-md-6">
                        <p style="font-size: 13px;margin-top: 5%; color: #283593">
                            {{\Carbon\Carbon::now()->format('d M Y, H:m')}}
                        </p>
                    </div>
                    <div class="col-6 col-sm-6 col-md-6">
                        <i class="heart fa fa-heart-o"></i>  <span style="font-size: 13px">20</span>
                        &nbsp;&nbsp;<a href="{{route('all-comments')}}"> <i class="fa fa-comment-o" aria-hidden="true"></i> <span style="font-size: 13px">4</span> </a>&nbsp;
                        <a href="{{route('edit-post')}}"> <i class="icon fa fa-pencil" style="color: #8480ae"></i>&nbsp;</a>  &nbsp;
                        <i class="icon fa fa-trash-o"></i>
                    </div>
                </div>


            </div>
          </div>


          <div style="margin-top: 2%" >
              <div class="card shadow">
                  <div class="card-body">
                      <div class="d-flex align-items-center" >
                          <div class="card-img-wrapp">
                              <img src="{{URL::asset('assets/mobile/img/bg-img/user1.png')}}" alt="" style="width: 50px">
                          </div>
                          <div class="card-content" style="margin-left: 4%; margin-top: 4%">
                              <h6>Mark</h6>
                          </div>
                      </div>

                      <p style="margin-top: 2%">Homework is due next Friday Homework is due next Friday Homework is due next Friday Homework is due next Friday Homework is due next Friday</p>

                      <div class="row">
                          <div class="col-6 col-sm-6 col-md-6">
                              <p style="font-size: 13px;margin-top: 5%; color: #283593">
                                  {{\Carbon\Carbon::now()->format('d M Y, H:m')}}
                              </p>
                          </div>
                          <div class="col-6 col-sm-6 col-md-6">
                              <i class="heart fa fa-heart-o"></i>  <span style="font-size: 13px">20</span>
                              &nbsp;&nbsp;<a href="{{route('all-comments')}}">
                                  <i class="fa fa-comment-o" aria-hidden="true"></i> <span style="font-size: 13px">4</span> </a>&nbsp;
                          </div>
                      </div>
                  </div>
              </div>
          </div>


          <div style="margin-top: 2%" >
              <div class="card shadow">
                  <div class="card-body">
                      <div class="d-flex align-items-center" >
                          <div class="card-img-wrapp">
                              <img src="{{URL::asset('assets/mobile/img/bg-img/user5.png')}}" alt="" style="width: 50px">
                          </div>
                          <div class="card-content" style="margin-left: 4%; margin-top: 4%">
                              <h6>Meow</h6>
                          </div>
                      </div>

                      <p style="margin-top: 2%">goodday :)</p>

                      <div class="row">
                          <div class="col-6 col-sm-6 col-md-6">
                              <p style="font-size: 13px;margin-top: 5%; color: #283593">
                                  {{\Carbon\Carbon::now()->format('d M Y, H:m')}}
                              </p>
                          </div>
                          <div class="col-6 col-sm-6 col-md-6">
                              <i class="heart fa fa-heart-o"></i>  <span style="font-size: 13px">20</span>
                              &nbsp;&nbsp;<a href="{{route('all-comments')}}"> <i class="fa fa-comment-o" aria-hidden="true"></i> <span style="font-size: 13px">4</span> </a>&nbsp;
                          </div>
                      </div>
                  </div>
              </div>
          </div>

          <div style="margin-top: 2%" >
              <div class="card shadow">
                  <div class="card-body">
                      <div class="d-flex align-items-center" >
                          <div class="card-img-wrapp">
                              <img src="{{URL::asset('assets/mobile/img/bg-img/user2.png')}}" alt="" style="width: 50px">
                          </div>
                          <div class="card-content" style="margin-left: 4%; margin-top: 4%">
                              <h6>hmm</h6>
                          </div>
                      </div>

                      <p style="margin-top: 2%">Welcome to 2021 session students :)</p>

                      <div class="row">
                          <div class="col-6 col-sm-6 col-md-6">
                              <p style="font-size: 13px;margin-top: 5%; color: #283593">
                                  {{\Carbon\Carbon::now()->format('d M Y, H:m')}}
                              </p>
                          </div>
                          <div class="col-6 col-sm-6 col-md-6">
                              <i class="heart fa fa-heart-o"></i>  <span style="font-size: 13px">20</span>
                              &nbsp;&nbsp;<a href="{{route('all-comments')}}">
                                  <i class="fa fa-comment-o" aria-hidden="true"></i> <span style="font-size: 13px">4</span> </a>&nbsp;
                          </div>
                      </div>
                  </div>
              </div>
          </div>

          <!-- Circle Button -->
          <div class="icon-bar">
          <a class="btn btn-circle btn-primary" href="{{route('add-post')}}" >
              <svg xmlns="http://www.w3.org/2000/svg" width="25" height="25" fill="currentColor" class="bi bi-plus" viewBox="0 0 16 16">
                  <path d="M8 4a.5.5 0 0 1 .5.5v3h3a.5.5 0 0 1 0 1h-3v3a.5.5 0 0 1-1 0v-3h-3a.5.5 0 0 1 0-1h3v-3A.5.5 0 0 1 8 4z"/>
              </svg>
          </a>
          </div>
      </div>
    </div>
@endsection

@section('mobile-custom-script')
<script>
    $(".heart.fa").click(function() {
        $(this).toggleClass("fa-heart fa-heart-o");
    })
</script>

    @endsection

