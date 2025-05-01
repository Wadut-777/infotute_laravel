<template>
    <div>
        <multiselect v-model="value" :options="options"></multiselect>
    </div>
</template>

<script>

    import Multiselect from '../vue-multiselect/vue-multiselect.min.js';

    Vue.component('multiselect', Multiselect);

    export default {
        components: { MultiSelect },
        data () {
            return {
                value: null,
                options: ['list', 'of', 'options']
            }
        }
    }
</script>

<style scoped>

</style>
