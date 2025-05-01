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
                    <div class="card-body" style="height: {{$tempDetails->height}}in!important;width: {{$tempDetails->width}}in!important; padding-left: 0;padding-right: 0;padding-top: 0;padding-bottom: 0">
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
                                <img :src="element.result" alt="" width="100%" height="100%">
                            </p>
                            <p v-else>
                                <span style="width: 100%;height: 100%">@{{ element.result }}</span>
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
                        values          :   [],
                        staticElements  :   [],
                    }
                },
                methods: {

                },
                mounted(){
                    axios({
                        method   : 'get',
                        url      : '{{route('get-id-result')}}',
                        params   : {
                            idCardId    :  '{{$tid}}',
                            stuId    :  '{{$sId}}'
                        },
                    })
                        .then(function (response) {
                            idDiv.values          =   response.data.allIdElements;
                            idDiv.staticElements  =   response.data.allStaticElements;
                        })
                        .catch(function (error) {
                            console.log(error);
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
