 <div class="sidebar-nav">
        <div class="container">
            <!-- Menus List -->
            <div class="d-flex justify-content-center custom-tabs-student p-1 bg-white">
                <ul class="nav d-flex flex-xs-column flex-lg-column mt-10">
                    @can('import-export-write')
                        <li class="nav-item" style="width: 200px"><a id="setting" class="nav-link" href="{{route('im-ex-settings')}}"><i class="fa fa-cog"></i> Settings</a></li>
                    @endcan
                    @can('import-export-write')
                        <li class="nav-item" style="width: 200px"><a id="import" class="nav-link" href="{{route('import')}}"><i class="fa fa-arrow-circle-o-up"></i> Import</a></li>
                    @endcan
                    @can('import-export-write')
                        <li class="nav-item" style="width: 200px"><a id="export" class="nav-link" href="{{route('export')}}"><i class="fa fa-arrow-circle-o-down"></i> Export</a></li>
                    @endcan
                    @can('import-export-write')
                        <li class="nav-item" style="width: 200px"><a id="partial_import" class="nav-link active" href="{{route('partial-import')}}"><i class="fa fa-arrow-up"></i> Partial Import</a></li>
                    @endcan
                </ul>
            </div>
        </div>
    </div>

<style>
    .custom-tabs-student ul li a {
        border-radius: 0px;

    }
    .sidebar-nav ul li a {
        font-size: 18px;
        text-decoration: none;
        display: block;
        padding: -10px 0px;
        transition: 0.5s;
    }
    .sidebar-nav ul li a:hover {
        background-color: #c6f8f3;
        border-radius: 4px;
    }
    .sidebar-nav .offcanvas {
        width: 220px;
        border: none;
    }
    .sidebar-nav .offcanvas ul li a span {
        font-size: 18px;
        position: relative;
        top: -4px;
        transition: 0.5s;
    }
    .sidebar-nav .offcanvas.show ul li a:hover span {
        padding-left: 10px;
    }
    .sidebar-nav .dropdown-toggle::after {
        position: relative;
        top: 3px;
    }
</style>
