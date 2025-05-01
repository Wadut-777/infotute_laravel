<header id="navshow" class="main-header light-skin navbar-show bg-dark">
	<div class="inside-header bg-dark">
		<div class="d-flex align-items-center logo-box justify-content-start bg-dark">
			<!-- Logo -->
			<a href="index.html" class="logo">
				<!-- logo-->
				<div class="logo-lg">
                    <span class="light-logo"><img src="../new_UI/images/infotute_logo.png" alt="logo"></span>
				</div>
			</a>
		</div>
		<!-- Header Navbar -->
		<nav class="navbar navbar-static-top">
			<!-- Sidebar toggle button-->
			<div class="app-menu">
				<ul class="header-megamenu nav">
					<li class="btn-group nav-item d-lg-inline-flex d-none dropdown mega-dropdown">
						<a class="waves-effect waves-light full-screen btn-success-light" class="dropdown-toggle" data-toggle="dropdown"> <i data-feather="home"></i> </a>
						@include("layouts_new.megamenu_scroll")
					</li>
					<li class="btn-group d-lg-inline-flex d-none">
						<div class="app-menu">
							<div class="search-bx mx-5">
								<form>
									<div class="input-group">
										<input type="search" class="form-control" placeholder="Search" aria-label="Search" aria-describedby="button-addon2">
										<div class="input-group-append">
											<button class="btn" type="submit" id="button-addon3"><i data-feather="search"></i></button>
										</div>
									</div>
								</form>
							</div>
						</div>
					</li>
				</ul>
			</div>

			<div class="d-none d-xxl-block">
				<div class="d-flex flex-row">
					<div class="d-flex flex-column mx-4 text-end">
						<div class="mt-3">
							<h6 class="month">July</h6>
						</div>
						<div>
							<h6 class="year">2021</h6>
						</div>
					</div>
					<div class="m-auto">
						<h2 class="day_number">27</h2>
					</div>
					<div class="m-auto mx-2">
						<h2 class="text-mute">|</h2>
					</div>
					<div class="m-auto d-flex flex-row">
						<div class="mt-1" id="weather_icon"><img class="wicon" src="" alt="Weather icon"></div>
						<div>
							<h2 class="temp">42 </h2>
						</div>
					</div>
					<div class="d-flex flex-column mx-4">
						<div class="mt-3">
							<h6>India</h6>
						</div>
						<div>
							<h6 class="time">3:04 pm</h6>
						</div>
					</div>
				</div>
			</div>


			<div class="navbar-custom-menu r-side">
				<ul class="nav navbar-nav">
					<li class="btn-group nav-item d-lg-inline-flex d-none">
						<a href="#" data-provide="fullscreen" class="waves-effect waves-light nav-link full-screen btn-warning-light" title="Full Screen">
							<i data-feather="maximize"></i>
						</a>
					</li>
					<!-- Notifications -->
					<li class="dropdown notifications-menu">
						<a href="#" class="waves-effect waves-light dropdown-toggle btn-info-light" data-bs-toggle="dropdown" title="Notifications">
							<i data-feather="bell"></i>
						</a>
						<ul class="dropdown-menu animated bounceIn">

							<li class="header">
								<div class="p-20">
									<div class="flexbox">
										<div>
											<h4 class="mb-0 mt-0">Notifications</h4>
										</div>
										<div>
											<a href="#" class="text-danger">Clear All</a>
										</div>
									</div>
								</div>
							</li>

							<li>
								<!-- inner menu: contains the actual data -->
								<ul class="menu sm-scrol">
									<li>
										<a href="#">
											<i class="fa fa-users text-info"></i> Curabitur id eros quis nunc suscipit blandit.
										</a>
									</li>
									<li>
										<a href="#">
											<i class="fa fa-warning text-warning"></i> Duis malesuada justo eu sapien elementum, in semper diam posuere.
										</a>
									</li>
									<li>
										<a href="#">
											<i class="fa fa-users text-danger"></i> Donec at nisi sit amet tortor commodo porttitor pretium a erat.
										</a>
									</li>
									<li>
										<a href="#">
											<i class="fa fa-shopping-cart text-success"></i> In gravida mauris et nisi
										</a>
									</li>
									<li>
										<a href="#">
											<i class="fa fa-user text-danger"></i> Praesent eu lacus in libero dictum fermentum.
										</a>
									</li>
									<li>
										<a href="#">
											<i class="fa fa-user text-primary"></i> Nunc fringilla lorem
										</a>
									</li>
									<li>
										<a href="#">
											<i class="fa fa-user text-success"></i> Nullam euismod dolor ut quam interdum, at scelerisque ipsum imperdiet.
										</a>
									</li>
								</ul>
							</li>
							<li class="footer">
								<a href="#">View all</a>
							</li>
						</ul>
					</li>

					<!-- Control Sidebar Toggle Button -->
					<li class="btn-group nav-item">
						<a href="#" data-toggle="control-sidebar" title="Setting" class="waves-effect full-screen waves-light btn-danger-light">
							<i data-feather="settings"></i>
						</a>
					</li>

					<!-- User Account-->
					<li class="dropdown user user-menu">
						<a href="#" class="waves-effect waves-light dropdown-toggle w-auto l-h-12 bg-transparent py-0 no-shadow" data-bs-toggle="dropdown" title="User">
							<div class="d-flex pt-1">
								<div class="text-end me-10">
									<p class="pt-5 fs-14 mb-0 fw-700 text-primary">Johen Doe</p>
									<small class="fs-10 mb-0 text-uppercase text-mute">Admin</small>
								</div>
								<img src="..new_UI/images/avatar/avatar-1.png" class="avatar rounded-10 bg-primary-light h-40 w-40" alt="" />
							</div>
						</a>
						<ul class="dropdown-menu animated flipInX">
							<li class="user-body">
								<a class="dropdown-item" href="#"><i class="ti-user text-muted me-2"></i> Profile</a>
								<a class="dropdown-item" href="#"><i class="ti-wallet text-muted me-2"></i> My Wallet</a>
								<a class="dropdown-item" href="#"><i class="ti-settings text-muted me-2"></i> Settings</a>
								<div class="dropdown-divider"></div>
								<a class="dropdown-item" href="#"><i class="ti-lock text-muted me-2"></i> Logout</a>
							</li>
						</ul>
					</li>

				</ul>
			</div>
		</nav>
	</div>
</header>
