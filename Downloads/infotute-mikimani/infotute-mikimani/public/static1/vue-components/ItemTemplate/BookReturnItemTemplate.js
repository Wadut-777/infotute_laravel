
var BookReturnItemTemplate = Vue.component('BookReturnItemTemplate', {
    props: {
        item: { required: true },
        searchText: { required: true }
    },

    template: `<div>
<!--                    <b>{{item.bookName}}</b>-->
                    <span :data-item-ref="item.ref">{{ item.prefix+' '+item.name }}</span>
                  </div>`,
});
