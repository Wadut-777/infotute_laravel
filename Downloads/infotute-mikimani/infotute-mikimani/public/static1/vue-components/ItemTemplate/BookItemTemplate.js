
    var bookItemTemplate = Vue.component('BookItemTemplate', {
        props: {
            item: { required: true },
            searchText: { required: true }
        },

        template: `<div>
<!--                    <b>{{item.bookName}}</b>-->
                    <span :data-item-type="item.type" :data-item-ref="item.ref">{{ item.prefix+' '+item.name }}</span>
                  </div>`,
    });
