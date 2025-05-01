Vue.component('m-auto-complete', {
    props: {

    },
    template:   '<div>' +
                '   <input class="form-control" name="" value="" >' +
                '   <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">\n' +
                '       <span v-for="item as items" class="dropdown-item" data-ref-id="{{ item.ref }}">' +
                '       {{ item.value }}' +
                '       </span>\n' +
                '    </div>' +
                '</div>'
});

