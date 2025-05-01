
    var memberIdItemTemplate = Vue.component('MemberIdItemTemplate', {
        // data () {
        //     return {
        //         item: {id: 9, name: 'Lion', description: 'Lorem ipsum dolor sit amet, consectetur adipisicing elit.'},
        //         items: [],
        //     }
        // },
        props: {
            item: { required: true },
            searchText: { required: true }
        },

        template: `<div>
<!--                    <b>#{{item.id}}</b>-->
                    <span>{{ item.memberId }}</span>
<!--                    <abbr>{{item.description}}</abbr>-->
                  </div>`,

        // methods: {
        //     getLabel (item) {
        //         return item.name
        //     },
        //     updateItems (text) {
        //         console.log('Updating ...')
        //         // yourGetItemsMethod(text).then( (response) => {
        //         //     this.items = response
        //         // })
        //     }
        // }
    });
