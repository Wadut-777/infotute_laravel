@extends('layouts.master1')
@section('custom-style')
{{--    <link rel="stylesheet" href="https://unpkg.com/vue-multiselect@2.1.0/dist/vue-multiselect.min.css">--}}
@endsection
@section('main-content')
    <div class="container-fluid">
        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible">
                <button type="button" class="close" data-dismiss="alert">&times;</button>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if(session('success'))
            {{--<div class="container h-100 d-flex justify-content-center">--}}
            <div class="alert alert-success alert-dismissible">
                <button type="button" class="close" data-dismiss="alert">&times;</button>
                {{session('success')}}
            </div>
            {{--</div>--}}
        @endif

        @if(session('error'))
            {{--<div class="container h-100 d-flex justify-content-center">--}}
            <div class="alert alert-danger alert-dismissible">
                <button type="button" class="close" data-dismiss="alert">&times;</button>
                {{session('error')}}
            </div>
            {{--</div>--}}
        @endif
        <div>
            <p>jquery Date: <input type="text" id="datepicker" name="my_date"></p>
            <p>
                <input list="browsers" name="browser">
                <datalist id="browsers">
                    <option value="Internet Explorer">
                    <option value="Firefox">
                    <option value="Chrome">
                    <option value="Opera">
                    <option value="Safari">
                </datalist>
            </p>
        </div>
            <div class="ui-widget">
                <label for="tags">Tags: </label>
                <input id="tags">
            </div>
            <div>
                <p><label for="age">Your age:</label><input id="age" title="We ask for your age only for statistical purposes."></p>
            </div>
        <div class="card" id="demoBlock" style="margin-top: 1%">
            <form action="{{route('demo-test')}}" method="post">
                @csrf
                <div class="card-body" style="margin-bottom: 1%">
                    <p>Vue Date : <vuejs-datepicker name="invoice_date" format="yyyy-MM-dd" required></vuejs-datepicker></p>
                    vue multi select :
                    <vue-multiselect v-model="value" name="multiDemo[]" tag-placeholder="Add this as new tag" placeholder="click" label="class_name" track-by="section_name" :options="options" :multiple="true" :taggable="true" @tag="addTag"></vue-multiselect>

                    <pre class="language-json"><code>@{{ value  }}</code></pre>
                    {{--<input type="text" name="aaa" v-model="value">--}}

                    <vue-draggable-resizable :w="100" :h="100" @dragging="onDrag" @resizing="onResize" :parent="true">
                        X: @{{ x }} / Y: @{{ y }} - Width: @{{ width }} / Height: @{{ height }}</p>
                    </vue-draggable-resizable>
                </div>
                <div class="card-footer">
                    <input type="submit" value="save">
                </div>
            </form>
        </div>
        <div class="card-body">
            <input type="text" data-role="tagsinput" id="mytags">
        </div>
    </div>
@endsection
@section('custom-script')
{{--    <script src="https://unpkg.com/vue-multiselect@2.1.0/dist/vue-multiselect.min.js"></script>--}}
    <script>
        $(document).ready(function () {

            $("#mytags").keypress(function (e) {
                var keycode = e.keyCode || e.which;
                if(keycode === '13') {
                    alert('You pressed a "enter" key in somewhere');
                }
            });

            $( function() {

                $( "#datepicker" ).datepicker();

                var availableTags = [
                    "ActionScript",
                    "AppleScript",
                    "Asp",
                    "BASIC",
                    "C",
                    "C++",
                    "Clojure",
                    "COBOL",
                    "ColdFusion",
                    "Erlang",
                    "Fortran",
                    "Groovy",
                    "Haskell",
                    "Java",
                    "JavaScript",
                    "Lisp",
                    "Perl",
                    "PHP",
                    "Python",
                    "Ruby",
                    "Scala",
                    "Scheme"
                ];

                $( "#tags" ).autocomplete({
                    source: availableTags
                });

                $( document ).tooltip();

            } );

            //  console.log(VueDraggableResizable);

            let demoApp = new Vue({
                el : '#demoBlock',
                components:{
                    vuejsDatepicker,
                    'vue-multiselect': window.VueMultiselect.default,
                    VueDraggableResizable
                },
                data () {
                    return {
                        value: [
                        ],
                        options: [

                        ],
                        width: 0,
                        height: 0,
                        x: 0,
                        y: 0
                    }
                },
                methods: {
                    onResize: function (x, y, width, height) {
                        this.x = x
                        this.y = y
                        this.width = width
                        this.height = height
                    },
                    onDrag: function (x, y) {
                        this.x = x
                        this.y = y
                    },

                    addTag (newTag) {
                        /*const tag = {
                            class_name: newTag,
                            section_name: newTag,
                            section_id: newTag.substring(0, 2) + Math.floor((Math.random() * 10000000))
                        }
                        this.options.push(tag)
                        this.value.push(tag)*/
                    }

                },
                mounted:function(){
                    axios({
                        method   : 'get',
                        url      : '{{route('get-payers')}}',
                        params   : {
                            payerTypeId    :   1,
                        },
                    })
                        .then(function (response) {
                            demoApp.options  =   response.data.allPayers;
                        })
                        .catch(function (error) {
                            console.log(error);
                        });
                },
            });

        });
    </script>
@endsection
