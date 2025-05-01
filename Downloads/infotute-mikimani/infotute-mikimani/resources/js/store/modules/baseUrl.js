import * as types from '../types';

const state = {
    baseUrl: 'http://127.0.0.1:8000/'
};

const getters = {
    baseurl : state => {
        return state.baseUrl;
    },
};

export default {
    state,
    getters
}
