{{--@extends('layouts.UI.master')--}}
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
                    <vue-multiselect v-model="values" name="multiDemo[]" tag-placeholder="Add this as new tag" label="label_name" track-by="dfId" :options="options" :multiple="true" @input="elementSelect" :taggable="true"></vue-multiselect>
                </div>
            </div>
            <div class="row"  style="margin-top: 1%">
                <div class="col-md-1">
                    <input type="button" @click="addElement" value="Add Static Field">
                    <li v-for="(element,index) in staticElements">
                        <span>@{{element.static_field_text}}</span><i class="fa fa-trash" style="color: red" @click="deleteStaticElement(index,element.id)"></i>
                    </li>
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
                                :resizable="true"
                                :parent="true"
                                @dragging="(left, top) => dragging(element.id, left,top)"
                                @dragstop="(left, top) => dragstop(element.id, left,top)"
                                @resizing="(left, top,width,height)=>onResizing(element.id, left,top,width,height)"
                                @resizestop="(left, top,width,height)=>onResizstop(element.id, left,top,width,height)"
                                :grid="[1,1]"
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
                                :resizable="true"
                                :parent="true"
                                @dragging="(left, top) => dragging(element.id, left,top)"
                                @dragstop="(left, top) => dragstop(element.id, left,top)"
                                @resizing="(left, top,width,height)=>onResizing(element.id, left,top,width,height)"
                                @resizestop="(left, top,width,height)=>onResizstop(element.id, left,top,width,height)"
                                @deactivated="onDeactivated(element.id,element.static_field_text)"
                            >
                                {{--<p>(id: @{{ element.id }})(x: @{{ element.x }})(y: @{{ element.y }})(w: @{{ element.w }})(h: @{{ element.h }})</p>--}}
                                <p>
                                    <input type="text" v-model="element.static_field_text" style="width: 100%;height: 100%">
                                    {{--<span style="width: 100%;height: 100%">@{{ element.static_field_text }}</span>--}}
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
                    'vue-multiselect': window.VueMultiselect.default,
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
                    onDeactivated(elId,static_text){
                        console.log(elId,static_text);
                        axios({
                            method   : 'patch',
                            url      : '{{route('id-element-static-text')}}',
                            params   : {
                                eleId    :  elId,
                                st_text  :  static_text,
                            },
                        })
                            .then(function (response) {
                                console.log(response.data.status);
                            })
                            .catch(function (error) {
                                console.log(error);
                            });
                    },

                    elementSelect(selItems){
                        var item = JSON.parse((JSON.stringify(selItems)));
                        console.log(item);
                        xa  = 50;
                        ya  = 50;
                        wid = 50;
                        hei = 50;
                        axios({
                            method   : 'post',
                            url      : '{{route('add-element')}}',
                            params   : {
                                id       :   '{{$tid}}',
                                width    :   wid,
                                height   :   hei,
                                xaxis    :   xa,
                                yaxis    :   ya,
                            },
                            data    :   {
                                selectedItems   :item
                            }
                        })
                            .then(function (response) {
                                if(response.data.status==='success'){
                                    //ele =   {id: response.data.id, x: xa, y: ya, w: wid,h:hei,text: 'Element 3'};
                                    ///idDiv.elements.push(ele);
                                    idDiv.options  =   response.data.dynamicFields;
                                    idDiv.values   =   response.data.allIdElements;
                                    console.log(response.data.allIdElements);
                                }
                            })
                            .catch(function (error) {
                                console.log(error);
                            });
                    },

                    tempTypeFor($event){
                        var assignIdType = event.target.value;
                        console.log(assignIdType);
                        this.value  =   [];
                        axios({
                            method   : 'get',
                            url      : '{{route('get-dynamic-fields')}}',
                            params   : {
                                type    :   assignIdType,
                            },
                        })
                            .then(function (response) {
                                if(response.data.status==='success'){
                                    idDiv.options  =   response.data.dynamicFields;
                                }
                            })
                            .catch(function (error) {
                                console.log(error);
                            });
                    },

                    deleteStaticElement(index,eleId){
                        if(confirm('Do you want to delete this element?')){
                            console.log(index,eleId);

                            axios({
                                method   : 'delete',
                                url      : '{{route('delete-static-element')}}',
                                params   : {
                                },
                                data:{
                                    id   :   eleId,
                                }
                            })
                                .then(function (response) {
                                    if(response.data.status==="success"){
                                        idDiv.staticElements  =   response.data.allStaticElements;
                                    }
                                    else{
                                        alert(response.data.message)
                                    }

                                })
                                .catch(function (error) {
                                    console.log(error);
                                });

                            this.staticElements.splice(index,1);
                        }
                    },

                    addElement(){
                        xa  = 0;
                        ya  = 0;
                        wid = 200;
                        hei = 200;

                        axios({
                            method   : 'post',
                            url      : '{{route('add-static-element')}}',
                            params   : {
                            },
                            data:{
                                id       :   '{{$tid}}',
                            }
                        })
                            .then(function (response) {
                                /*ele =   {id: response.data.id, x: xa, y: ya, w: wid,h:hei,text: 'Element 3'};
                                idDiv.elements.push(ele);*/
                                idDiv.staticElements  =   response.data.allStaticElements;
                            })
                            .catch(function (error) {
                                console.log(error);
                            });
                    },

                    onResizing(id,left,top,width,height){
                        //console.log(id,left,top,width,height);
                        this.elements.map(el => {
                            if (el.id === id) {
                                el.x = left;
                                el.y = top;
                                el.w = width;
                                el.h = height;
                            }
                            //return el;
                        });
                    },

                    onResizstop(id,left,top,width,height){
                        console.log(id,left,top,width,height);
                        this.elements.map(el => {
                            if (el.id === id) {
                                el.x = left;
                                el.y = top;
                                el.w = width;
                                el.h = height;
                            }
                            //return el;
                        });
                        axios({
                            method   : 'get',
                            url      : '{{route('drag-resize-element')}}',
                            params   : {
                                eleId    :   id,
                                width    :   width,
                                height   :   height,
                                xaxis    :   left,
                                yaxis    :   top,
                                type     :   "resize",
                            },
                        })
                            .then(function (response) {
                                console.log(response.data.myData.id);
                                ele={
                                    id: parseInt(response.data.myData.id),
                                    x: parseInt(response.data.myData.x),
                                    y: parseInt(response.data.myData.y),
                                    w: parseInt(response.data.myData.w),
                                    h:parseInt(response.data.myData.h),
                                    text: 'Element 3'};
                                // console.log(idDiv.elements.find('id',id));
                                delete (idDiv.elements.id=id);
                            })
                            .catch(function (error) {
                                console.log(error);
                            });
                    },

                    dragging(id, left, top) {
                        //console.log(id,left,top);
                        this.elements.map(el => {
                            if (el.id === id) {
                                el.x = left;
                                el.y = top;
                            }
                            //return el;
                        });
                    },

                    dragstop(id, left, top) {
                        console.log(id,left,top);
                        this.elements.map(el => {
                            if (el.id === id) {
                                el.x = left;
                                el.y = top;
                            }
                            //return el;
                        });

                        axios({
                            method   : 'get',
                            url      : '{{route('drag-resize-element')}}',
                            params   : {
                                eleId    :   id,
                                /*width    :   wid,
                                height   :   hei,*/
                                xaxis    :   left,
                                yaxis    :   top,
                                type     :   "drag",
                            },
                        })
                            .then(function (response) {
                                console.log(response.data.myData.id);
                                ele={
                                    id: parseInt(response.data.myData.id),
                                    x: parseInt(response.data.myData.x),
                                    y: parseInt(response.data.myData.y),
                                    w: parseInt(response.data.myData.w),
                                    h:parseInt(response.data.myData.h),
                                    text: 'Element 3'};
                                // console.log(idDiv.elements.find('id',id));
                                delete (idDiv.elements.id=id);
                            })
                            .catch(function (error) {
                                console.log(error);
                            });

                        this.draggingId = null;
                        this.prevOffsetX = 0;
                        this.prevOffsetY = 0;
                    },

                    deltaX(offsetX) {
                        const ret = offsetX - this.prevOffsetX;
                        this.prevOffsetX = offsetX;
                        return ret;
                    },

                    deltaY(offsetY) {
                        const ret = offsetY - this.prevOffsetY;
                        this.prevOffsetY = offsetY;
                        return ret;
                    }
                },
                mounted(){
                    axios({
                        method   : 'get',
                        url      : '{{route('all-element')}}',
                        params   : {
                            idCardId  :  '{{$tid}}'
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
