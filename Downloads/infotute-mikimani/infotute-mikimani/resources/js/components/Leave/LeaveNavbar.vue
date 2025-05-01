<style>
    .custom-tabs-student ul li a {
        border-radius: 0px;

    }
    .sidebar-nav ul li a {
        font-size: 18px;
        text-decoration: none;
        display: block;
        /*padding: 10px 0px;*/
        transition: 0.5s;
        padding: 10px;
    }
    .sidebar-nav ul li a:hover {
      /*  background-color: #c6f8f3;*/
        border-radius: 4px;
    }
    .sidebar-nav .offcanvas {
        width: 220px;
        border: none;
    }
    .sidebar-nav .offcanvas ul li a span {
        font-size: 18px;
        position: relative;
        top: -4px;
        transition: 0.5s;
    }
    .sidebar-nav .offcanvas.show ul li a:hover span {
        padding-left: 10px;
    }
    .sidebar-nav .dropdown-toggle::after {
        position: relative;
        top: 3px;
    }
    .exact-active-link {
        background-color: #c6f8f3;
        font-weight: bold;
    }
</style>

<template>
    <div class="sidebar-nav">
            <!-- Menus List -->
            <div class="d-flex justify-content-center custom-tabs-student p-0 bg-white">
                <ul class="nav d-flex flex-xs-column flex-lg-column mt-10" id="v-pills-tab" role="tablist" aria-orientation="vertical">
                    <router-link :to="{name:'leave'}" tag="li" class="nav-item border-bottom" active-class="active" exact-active-class="exact-active-link"><a style="font-size: 1.2vw;">Home</a></router-link>
                    <router-link :to="{name:'leave-type'}" tag="li" class="nav-item border-bottom" active-class="active" exact-active-class="exact-active-link"><a style="font-size: 1.2vw;">Leave Type</a></router-link>
                    <router-link :to="{name:'teacher'}" tag="li" class="nav-item border-bottom" active-class="active" exact-active-class="exact-active-link"><a style="font-size: 1.2vw;">Teacher</a></router-link>
                    <router-link :to="{name:'staff'}" tag="li" class="nav-item border-bottom" active-class="active" exact-active-class="exact-active-link"><a style="font-size: 1.2vw;">Staff</a></router-link>
                    <router-link :to="{name:'leave-request'}" tag="li" active-class="active" exact-active-class="exact-active-link"><a style="font-size: 1.2vw;">Leave Request</a></router-link>
                </ul>
            </div>
    </div>
</template>
<script>
    export default {
        mounted() {
            //console.log('Navbar Component mounted.')
        }
    }
</script>
