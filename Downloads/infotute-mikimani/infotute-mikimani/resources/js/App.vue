<template>
    <div>
        <div class="row">
            <div class="col-md-2 col-sm-2">
                <!--<nav-bar></nav-bar>-->
                <div class="box-body">
                    <router-view name="nav-bar"></router-view>
                </div>
            </div>
            <div class="col-md-10 col-sm-10">
                <div class="box-body">
                    <router-view>
                        <template v-slot:loader="slotProps">
                            <loading :active.sync="slotProps.isLoading"
                                     :can-cancel="canCancel"
                                     :is-full-page="fullPage"
                                     :height="height"
                                     :width="width"
                                     :color="color"
                                     :loader="loader"
                                     :background-color="bgColor">
                            </loading>
                        </template>
                    </router-view>
                </div>
            </div>

            <!--<router-link :to="{ name: 'user'}">Go to User</router-link>-->
        </div>

    </div>
</template>
<style>
    /*body {
        font-family: Arial, Verdana, sans-sarif;
        background: lightblue
    }*/
</style>

<script>
    import Loading from 'vue-loading-overlay';
    import 'vue-loading-overlay/dist/vue-loading.css';
    export default {
        data(){
            return{
                isLoading   : false,
                fullPage    : true,
                canCancel   : false,
                useSlot     : false,
                loader      : 'bars',
                color       : '#007bff',
                bgColor     : '#ffffff',
                height      : 128,
                width       : 128,
                //timeout     : 3000, //ms
            }
        },
        components: {
            Loading
        },
    }
</script>
