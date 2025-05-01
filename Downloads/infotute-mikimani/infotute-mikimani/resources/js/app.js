require('./bootstrap');

//window.Vue = require('vue');

import Vue from 'vue';

import BootstrapVue from 'bootstrap-vue';
import VueRouter from 'vue-router';
/*import { VuejsDatatableFactory } from 'vuejs-datatable';*/

Vue.use(BootstrapVue);
Vue.use(VueRouter);

import { routes } from './routes/routes';
const router = new VueRouter({
    routes,
    mode  :  'history',
});

//import Navbar from './components/Navbar.vue';
/*Vue.component('nav-bar', require('./components/Navbar.vue').default);*/

// var baseURL = 'http://127.0.0.1:8000/';

import App from './App.vue';
import { store } from './store/store';

const app = new Vue(Vue.util.extend({
    router,
    store,
    /*data:{
        baseUrl : baseURL,
    }*/
}, App)).$mount('#app');

/*const app = new Vue({
    router,
    //'nav-bar' : Navbar
}).$mount('#app');*/
