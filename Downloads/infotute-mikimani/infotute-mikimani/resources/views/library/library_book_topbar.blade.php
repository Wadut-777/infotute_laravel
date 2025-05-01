<div class="bb-2 border-warning d-flex justify-content-center custom-tabs-student p-1 bg-white">
    <ul class="nav d-flex flex-sm-row flex-lg-row mt-1 mb-1">

            <li class="nav-item"> <a href="{{route("all-publisher-get")}}" id="manage_publisher" class="nav-link" data-bs-toggle="" aria-expanded="false">Manage Publisher</a></li>

            <li class="nav-item"><a href="{{route("all-author-get")}}" id="manage_author" class="nav-link" data-bs-toggle="" aria-expanded="false">Manage Author</a></li>

            <li class="nav-item active"><a href="{{route("all-book-category-get")}}" id="book_category" class="nav-link" data-bs-toggle="" aria-expanded="false">Book Category</a> </li>

        <li class="nav-item active"><a href="{{ route("view.all.book.list") }}" id="manage_book" class="nav-link" data-bs-toggle="" aria-expanded="false">Manage Book</a> </li>
    </ul>
</div>
