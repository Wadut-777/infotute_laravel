<div class="box bg-secondary-light col-md-12 col-lg-12" style="border-radius: 0px">
    <div{{-- class="expanel expanel"--}}>
        {{--<div class="expanel-heading" style="background-color: #E3F2FD; padding: 0.5%">
            <h4 class="expanel-title" style="font-weight: 450;">RFID</h4>
        </div>--}}
        <div class="box-body ribbon-box" style="/*background-color: #E3F2FD;*/ padding: 0.5%">
            <div class="ribbon ribbon-primary" style="width: 100%">Category</div>
        </div>
        <div class="box-body">
            <div class="row" style="margin-top: 2%">
                <div class="col-sm-3 col-md-3">
                    <div class="form-group">
                        <sup><span style="color:#FF0000">★</span></sup>
                        <label class="text-success form-label">Select Category</label>
                       <select name="category" class="select2 form-control" style="width: 100%" required>
                           <option value="">select</option>
                           @foreach($teacher_category as $cat)
                               <option value="{{$cat->id}}">{{$cat->category_type}}</option>
                           @endforeach
                       </select>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
