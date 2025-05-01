@php
    $route = Route::current()->getName();
    $studentdd = Session::get('student');
@endphp

<div class="row">
    <div class="col-12">
        <div class="form-group mb-0">
            <select class="form-select form-select-sm" id="select" name="selectStudent" aria-label="Default select example"  onchange="studentSelect()">
                @foreach($studentdd as $std)
                    @php
                        $detail = \App\Services\MyHelper::singleUserDetail($std->id,'student')
                    @endphp
                    <option value="{{route($route)}}" attId="{{$std->id}}" @if(\Illuminate\Support\Facades\Session::get('stdId') == $std->id) selected @endif>{{$detail['first_name']}} {{$detail['last_name']}}</option>
                @endforeach
            </select>
        </div>
    </div>
</div>

<script>
    function studentSelect()
    {
        console.log($("#select").find(':selected').attr('attId'));
        var value = $("#select").find(':selected').attr('attId');
        window.location.href = "{{url('mobile/change-mob-student')}}" + "/" + value;
        // window.location.href = $("#select").val();
        // location.reload();

    }
</script>
