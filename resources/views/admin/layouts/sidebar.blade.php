<aside class="main-sidebar sidebar-dark-primary elevation-4">
				<!-- Brand Logo -->
				<a href="{{route('dashboard')}}" class="brand-link text-decoration-none">
					<img src="{{asset('admin-assets/img/logo.png')}}" alt="KFI INOVASI" class="brand-image img-circle elevation-3">
					<span class="brand-text"> KFI INOVASI</span>
				</a>
				<!-- Sidebar -->
				<div class="sidebar">
					<!-- Sidebar user (optional) -->
					<nav class="mt-2">
						<ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
							<!-- Add icons to the links using the .nav-icon class
								with font-awesome or any other icon font library -->
							<li class="nav-item">
								<a href="{{route('dashboard')}}" class="nav-link">
									<i class="nav-icon fas fa-tachometer-alt"></i>
									<p>Dashboard</p>
								</a>
							</li>
							<li class="nav-item">
								<a href="{{route('service.list')}}" class="nav-link">
									<i class="nav-icon fas fa-newspaper"></i>
									<p>Services</p>
								</a>
							</li>
                            <li class="nav-item">
								<a href="{{route('manpower.list')}}" class="nav-link">
									<i class="nav-icon fas fa-user"></i>
									<p>Inquiry List</p>
								</a>
							</li>
						</ul>
					</nav>
					<!-- /.sidebar-menu -->
				</div>
				<!-- /.sidebar -->
         	</aside>
