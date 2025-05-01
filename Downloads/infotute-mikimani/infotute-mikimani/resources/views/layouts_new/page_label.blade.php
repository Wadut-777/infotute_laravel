<div class="row justify-content-between">
    <div class="col-auto">
        <h3>@yield('page_header')</h3>
    </div>
    <div class="col-auto">
        <nav class="mt-3" aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item active ">@yield('first_link')</li>
                <li class="breadcrumb-item">@yield('second_link')</li>
            </ol>
        </nav>
    </div>
</div>