@extends('mobile.mobile-layouts.master')

@section('mobile-custom-css')
<style>

    .heart {
        font-size: 12px;
        color:red;
    }

    .icon{
        font-size: 13px;
    }
</style>
    @endsection
@section('mobile-main-body')
    <div class="page-content-wrapper py-3">
      <div class="container">
          <h6 class="mb-3">Share what you've been up to !
          </h6>
          <div class="ratings-submit-form pb-3">
              <form action="#">
                  <textarea class="form-control mb-3 border-0" name="comment" cols="30" rows="10" placeholder="Write a comment"></textarea>
                  <div align="right"> <button class="btn btn-sm btn-primary" type="submit">Post Comment</button></div>
              </form>
          </div>
          <div class="rating-and-review-wrapper pb-3 mt-3">
                  <h6 class="mb-3">All comments</h6>
                  <div class="card" style="padding: 5%">
                  <div class="rating-review-content">
                      <ul class="ps-2">
                          <li class="single-user-review d-flex">
                              <div class="user-thumbnail mt-0"><img src="{{URL::asset('assets/mobile/img/bg-img/user2.png')}}" alt=""></div>
                              <div class="rating-comment">
                                  <h6>Miss</h6>
                                  <p class="comment mb-1">You've saved our business! Thanks guys</p>

                                  <div style="margin-top: 10%">
                                      <div class="row">
                                          <div class="col-6 col-sm-6 col-md-6">
                                              <span class="name-date" style="margin-top: 5%">
                                              {{\Carbon\Carbon::now()->format('d M Y, H:m')}}
                                              </span>
                                          </div>
                                          <div class="col-6 col-sm-6 col-md-6">
                                              <i class="heart fa fa-heart-o"></i>
                                              <span style="font-size: 13px;"> 5</span>
                                          </div>
                                      </div>
                                  </div>
                              </div>
                          </li>
                          <hr/>


                          <li class="single-user-review d-flex">
                              <div class="user-thumbnail mt-0"><img src="{{URL::asset('assets/mobile/img/bg-img/user5.png')}}" alt=""></div>
                              <div class="rating-comment">
                                  <h6>Max</h6>
                                  <p class="comment mb-1">Absolutely wonderful! I wish I would have thought of it first.</p>

                                  <div style="margin-top: 10%">
                                      <div class="row">
                                          <div class="col-6 col-sm-6 col-md-6">
                                              <span class="name-date" style="margin-top: 5%">
                                              {{\Carbon\Carbon::now()->format('d M Y, H:m')}}
                                              </span>
                                          </div>
                                          <div class="col-6 col-sm-6 col-md-6">
                                              <i class="heart fa fa-heart-o"></i>
                                              <span style="font-size: 13px;"> 5</span>
                                          </div>
                                      </div>
                                  </div>
                              </div>
                          </li>
                          <hr/>

                          <li class="single-user-review d-flex">
                              <div class="user-thumbnail mt-0"><img src="{{URL::asset('assets/mobile/img/bg-img/user3.png')}}" alt=""></div>
                              <div class="rating-comment">
                                  <h6>Pari</h6>
                                  <p class="comment mb-1">Goodcbcvnbmb,n bngnghhkjk,  vbvmbmn vbnbnbmnm bvbmbj,,,vvbbbcbbvjyuyuiyuu</p>

                                  <div style="margin-top: 10%">

                                      <div class="row">
                                          <div class="col-6 col-sm-6 col-md-6">
                                              <span class="name-date" style="margin-top: 5%">
                                              {{\Carbon\Carbon::now()->format('d M Y, H:m')}}
                                              </span>
                                          </div>
                                          <div class="col-6 col-sm-6 col-md-6">
                                              <i class="heart fa fa-heart-o"></i>
                                              <span style="font-size: 13px;"> 5</span>&nbsp;&nbsp;
                                              <a href="{{route('edit-comment')}}"><i class="icon fa fa-pencil" style="color: #8480ae"></i></a>&nbsp;&nbsp;&nbsp;
                                              <i class="icon fa fa-trash-o"></i>
                                          </div>
                                      </div>
                                  </div>
                              </div>
                          </li>
                      </ul>
                  </div>
                  </div>
          </div>
          <!-- Comment Form-->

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

