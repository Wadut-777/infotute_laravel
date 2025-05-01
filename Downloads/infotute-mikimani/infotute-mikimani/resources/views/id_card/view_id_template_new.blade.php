@extends('layouts_new.master')
@section('custom-style')
    <style>

    </style>
@endsection
@section('main-content')
    <div class="container-fluid" id="idDivBlock">
        @include('layouts.messages')
        <div class="row" style="margin-top: 1%">
            <div class="col-md-1">
                {{--<select name="" id="" @change="tempTypeFor($event)" class="form-control">
                    <option value="" selected hidden>select</option>
                    <option value="student">student</option>
                    <option value="teacher">teacher</option>
                    <option value="staff">staff</option>
                </select>--}}
            </div>
            <div class="col-md-11">

            </div>
        </div>
        <div class="row"  style="margin-top: 1%">
            <div class="col-md-1">

            </div>
            <div class="col-md-11">
                <div class="card">
                    <div class="card-body" style="height: {{$tempDetails->height}}in!important;width: {{$tempDetails->width}}in!important;padding-left: 0;padding-right: 0;padding-top: 0;padding-bottom: 0">
                        <img src="{{URL::asset('storage/IdCard/'.$tempDetails->background_image)}}" alt="Cinque Terre" width="100%" height="100%">
                        <vue-draggable-resizable
                            class-name-active="my-active-class"
                            v-for="element in values"
                            :key="element.id"
                            :x="element.x"
                            :y="element.y"
                            :w="element.w"
                            :h="element.h"
                            :resizable="false"
                            :draggable="false"
                            :parent="true"
                        >
                            {{--<p>(x: @{{ element.x }})(y: @{{ element.y }})(w: @{{ element.w }})(h: @{{ element.h }})</p>--}}

                            <p v-if="element.field_type=='file'">
                                <img src="https://cdn.arstechnica.net/wp-content/uploads/2016/02/5718897981_10faa45ac3_b-640x624.jpg" alt=""
                                     width="100%" height="100%">
                            </p>
                            <p v-else>
                                <span style="width: 100%;height: 100%">@{{ element.label_name }}</span>
                            </p>
                        </vue-draggable-resizable>
                        <vue-draggable-resizable
                            class-name-active="my-active-class"
                            v-for="element in staticElements"
                            :key="element.id"
                            :x="element.x"
                            :y="element.y"
                            :w="element.w"
                            :h="element.h"
                            :resizable="false"
                            :draggable="false"
                            :parent="true"
                        >
                            {{--<p>(id: @{{ element.id }})(x: @{{ element.x }})(y: @{{ element.y }})(w: @{{ element.w }})(h: @{{ element.h }})</p>--}}
                            <p>
                                <span style="width: 100%;height: 100%">@{{ element.static_field_text }}</span>
                            </p>
                        </vue-draggable-resizable>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('custom-script')
    <script>
        $(document).ready(function () {
            let idDiv = new Vue({
                el : '#idDivBlock',
                components:{
                    VueDraggableResizable,
                },
                data () {
                    return {
                        values      :   [],
                        options     :   [],

                        divWeight   :   0,
                        divHeight   :   0,
                        sync        :   false,
                        draggingId  :   null,
                        prevOffsetX :   0,
                        prevOffsetY :   0,
                        elements    :   [ /*{id: 1, x: 0, y: 0, w: 200,h:200,text: 'Element 1'},
                            {id: 2, x: 220, y: 0, w: 220,h:230, text: 'Element 2'}*/ ],
                        staticElements  :   [],
                    }
                },
                methods: {

                },
                mounted(){
                    axios({
                        method   : 'get',
                        url      : '{{route('all-element')}}',
                        params   : {
                            idCardId    :  '{{$tid}}'
                        },
                    })
                        .then(function (response) {
                            idDiv.options    =   response.data.dynamicFields;
                            idDiv.values     =   response.data.allIdElements;
                            idDiv.divWeight  =   response.data.tempDetails.width;
                            idDiv.divHeight  =   response.data.tempDetails.height;
                            idDiv.staticElements  =   response.data.allStaticElements;
                            //console.log(idDiv.elements);
                        })
                        .catch(function (error) {
                            console.log(error);
                        });

                    window.addEventListener('keydown', ev => {
                        if (ev.keyCode === 17) {
                            this.sync = true;
                        }
                    });
                    window.addEventListener('keyup', ev => {
                        if (ev.keyCode === 17) {
                            this.sync = false;
                        }
                    });
                },
                computed: {
                    draggingElement: function () {
                        if (! this.draggingId) return;
                        return this.elements.find(el => el.id === this.draggingId);
                    }
                }
            });

        });
    </script>
@endsection
