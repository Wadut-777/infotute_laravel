<div class="alert alert-danger alert-dismissible" v-if="errors.length>0" id="errors-alert">
    {{--<button type="button" class="close" data-dismiss="alert">&times;</button>--}}
    <ul>
        <li v-for="error in errors">@{{ error }}</li>
    </ul>
</div>

<div class="alert alert-success alert-dismissible" v-if="success!==null">
    <button type="button" class="close" data-dismiss="alert">&times;</button>
    @{{ success  }}
</div>


