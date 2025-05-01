{{--
<div class="list-group list-group-transparent mb-0 mail-inbox">
    <a href="" class="list-group-item list-group-item-action d-flex align-items-center ">
        <span class="icon mr-3"><i class="fs-20 fa fa-file bg-success"></i></span>Inbox
    </a>
    <a href="{{route("sms-logs")}}" class="list-group-item list-group-item-action d-flex align-items-center">
        <span class="icon mr-3"><i class="fs-20 fa fa-paper-plane-o bg-success"></i></span>View
    </a>
    <a href="{{route("compose-email")}}" class="list-group-item list-group-item-action d-flex align-items-center">
        <span class="icon mr-3"><i class="fs-20 fa fa-file-o bg-success"></i></span>Create
    </a>
</div>
--}}
<style>
    .sidebar {
        margin: 0;
        padding: 0;
        width: 200px;
        background-color: #f1f1f1;
        height: 100%;
        overflow: auto;
    }

    .sidebar a {
        display: block;
        color: black;
        padding: 16px;
        text-decoration: none;
    }

    .sidebar a.active {
        background-color: #0660fc;
        color: white;
    }

    .sidebar a:hover:not(.active) {
        background-color: #7aa7f5;
        color: white;
    }

    @media screen and (max-width: 1000px) {
        .sidebar {
            width: 100%;
            height: auto;
            position: relative;
        }
        .sidebar a {float: left;}
        div.content {margin-left: 0;}
    }

    @media screen and (max-width: 400px) {
        .sidebar a {
            text-align: center;
            float: none;
        }
    }

</style>

<div class="sidebar">
    <a id="view" class="active" href="{{route("sms-logs")}}">View</a>
    <a id="create" href="{{route("compose-email")}}">Create</a>
    <a id="sms" href="{{route("sms-logss")}}">SMS</a>
    <a id="email" href="{{route("email-logs")}}">Mail</a>
    <a id="push" href="{{route("push_notification")}}">Push Notification</a>


{{--<div class="box-header with-border">
    <h4 class="box-title">Folders</h4>
    <ul class="box-controls pull-right">
        <li><a class="box-btn-slide" href="#"></a></li>
    </ul>
</div>
    <div class="box-body no-padding mailbox-nav">
        <ul class="nav nav-pills flex-column">
            <li class="nav-item"><a class="nav-link" id="view" href="{{route("sms-logs")}}"><i class="ion ion-ios-email-outline"></i> View
                    <span class="label pull-right"></span></a></li>
            <li class="nav-item"><a class="nav-link active" id="create" href="{{route("compose-email")}}"><i class="ion ion-paper-airplane"></i> Create</a></li>
            --}}{{--<li class="nav-item"><a class="nav-link" href=""><i class="ion ion-paper-airplane"></i> Inbox</a></li>
            <li class="nav-item"><a class="nav-link" href=""><i class="ion ion-star"></i>  Starred <span class="label label-warning pull-right">14</span></a>
            </li>
            <li class="nav-item"><a class="nav-link" href=""><i class="ion ion-trash-a"></i> Trash</a></li>--}}{{--
        </ul>
    </div>--}}
</div>
    <!-- /.box-body -->
