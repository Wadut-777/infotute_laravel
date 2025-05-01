import vue from 'vue';
import Vuex from 'vuex';
import baseUrl from './modules/baseUrl';

vue.use(Vuex);

export const store = new Vuex.Store({
    modules: {
        baseUrl
    }

    /*state : {
        baseUrl: 'http://127.0.0.1:8000/'
    },
    getters : {
        baseurl: state => {
            return state.baseUrl;
        },
    }*/

});
