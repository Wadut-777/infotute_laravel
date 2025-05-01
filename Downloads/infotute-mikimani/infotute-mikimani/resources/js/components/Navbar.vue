<template>
    <div>
        <div class="nav flex-column nav-pills" id="v-pills-tab" role="tablist" aria-orientation="vertical">
            <router-link :to="{name:'leave-type'}" tag="li" active-class="active" exact><a>Leave Type</a></router-link>
            <router-link :to="{name:'teacher'}" tag="li" active-class="active" exact><a>Teacher</a></router-link>
            <router-link :to="{name:'staff'}" tag="li" active-class="active" exact><a>Staff</a></router-link>
            <router-link :to="{name:'leave-request'}" tag="li" active-class="active"><a>Leave Request</a></router-link>

            <!--<router-link :to="{name:'example'}" tag="li" active-class="active"><a>Example</a></router-link>
            <router-link :to="{name:'home'}" tag="li" active-class="active"><a>Home</a></router-link>-->

            <!--<a class="nav-link active" role="tab" aria-controls="v-pills-home" aria-selected="true">Home</a>-->

            <!--<a class="nav-link" id="v-pills-profile-tab" data-toggle="pill" href="#v-pills-profile" role="tab" aria-controls="v-pills-profile" aria-selected="false">Profile</a>
            <a class="nav-link" id="v-pills-messages-tab" data-toggle="pill" href="#v-pills-messages" role="tab" aria-controls="v-pills-messages" aria-selected="false">Messages</a>
            <a class="nav-link" id="v-pills-settings-tab" data-toggle="pill" href="#v-pills-settings" role="tab" aria-controls="v-pills-settings" aria-selected="false">Settings</a>-->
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
