<!--<style>
    .sidebar-nav ul li a {
        font-size: 15px;
    }
</style>-->
<style>
    .exact-active-link {
        background-color: #c6f8f3;
        font-weight: bold;
    }
</style>
<template>
    <div class="sidebar-nav">
        <!-- Menus List -->
        <div class="d-flex justify-content-center custom-tabs-student bg-white">
            <ul class="nav d-flex flex-xs-column flex-lg-column mt-10" id="v-pills-tab" role="tablist" aria-orientation="vertical">
            <router-link :to="{name:'payroll'}" tag="li" class="nav-item border-bottom" active-class="active" exact-active-class="exact-active-link"><a style="font-size: 1.2vw;">Home</a></router-link>
            <router-link :to="{name:'template-monthly'}" tag="li" class="nav-item border-bottom" active-class="active" exact-active-class="exact-active-link"><a style="font-size: 1.2vw;">Template</a></router-link>
            <router-link :to="{name:'payroll-teacher'}" tag="li" class="nav-item border-bottom" active-class="active" exact-active-class="exact-active-link"><a style="font-size: 1.2vw;">Teacher's Template</a></router-link>
            <router-link :to="{name:'payroll-staff'}" tag="li" class="nav-item border-bottom" active-class="active" exact-active-class="exact-active-link"><a style="font-size: 1.2vw;">Staff's Template</a></router-link>
            <router-link :to="{name:'teacher-pay-slip'}" tag="li" class="nav-item border-bottom" active-class="active" exact-active-class="exact-active-link"><a style="font-size: 1.2vw;">Teacher's Pay Slip</a></router-link>
            <router-link :to="{name:'staff-pay-slip'}" tag="li" class="nav-item border-bottom" active-class="active" exact-active-class="exact-active-link"><a style="font-size: 1.2vw;">Staff's Pay Slip</a></router-link>
            <router-link :to="{name:'advance-payment'}" tag="li" class="nav-item border-bottom" active-class="active" exact-active-class="exact-active-link"><a style="font-size: 1.2vw;">Advance Payment</a></router-link>
            <router-link :to="{name:'review-payment'}" tag="li" class="nav-item border-bottom" active-class="active" exact-active-class="exact-active-link"><a style="font-size: 1.2vw;">Review Payroll</a></router-link>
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
