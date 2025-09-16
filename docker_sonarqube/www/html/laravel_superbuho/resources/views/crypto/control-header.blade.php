<header class="main-header">
	<div class="d-flex align-items-center logo-box pl-20">
		<a href="#" class="waves-effect waves-light nav-link rounded d-none d-md-inline-block push-btn" data-toggle="push-menu" role="button">
			<img src="{{URL::asset('images/svg-icon/collapse.svg')}}" class="img-fluid svg-icon" alt="">
		</a>
		<!-- Logo -->
		<a href="{{URL::asset('')}}" class="logo">
		  <!-- logo-->
		  <div class="logo-lg">
			  {{-- <span class="light-logo"><img src="{{URL::asset('images/logo-dark-text.png')}}" alt="logo"></span>
              <span class="dark-logo"><img src="{{URL::asset('images/logo-light-text.png')}}" alt="logo"></span> --}}
              SAGA
		  </div>
		</a>
	</div>
    <!-- Header Navbar -->
    <nav class="navbar navbar-static-top pl-10">
      <!-- Sidebar toggle button-->
	  <div class="app-menu">
		<ul class="header-megamenu nav">
			<li class="btn-group nav-item d-md-none">
				<a href="#" class="waves-effect waves-light nav-link rounded push-btn" data-toggle="push-menu" role="button">
					<img src="{{URL::asset('images/svg-icon/collapse.svg')}}" class="img-fluid svg-icon" alt="">
			    </a>
			</li>
			{{--
			<li class="btn-group nav-item">
				<a href="#" data-provide="fullscreen" class="waves-effect waves-light nav-link rounded full-screen" title="Full Screen">
					<img src="{{URL::asset('images/svg-icon/fullscreen.svg')}}" class="img-fluid svg-icon" alt="">
			    </a>
			</li>
			<li class="btn-group d-md-inline-flex d-none">
				<div class="search-bx ml-10">
					<form>
						<div class="input-group">
						  <input type="search" class="form-control" placeholder="Search" aria-label="Search" aria-describedby="button-addon2">
						  <div class="input-group-append">
							<button class="btn" type="submit" id="button-addon2"><img src="{{URL::asset('images/svg-icon/search.svg')}}" class="img-fluid" alt="search"></button>
						  </div>
						</div>
					</form>
				</div> 
			</li>--}}
		</ul>
	  </div>

      <div class="navbar-custom-menu r-side">
        <ul class="nav navbar-nav">	
		<li class="dropdown notifications-others">
				<img src="{{URL::asset('')}}" id="getAsset" class="img-fluid svg-icon" alt="">
		  </li>	
		  <!-- <li class="dropdown notifications-menu">
			<a href="#" class="waves-effect waves-light dropdown-toggle" data-toggle="dropdown" title="Notifications" aria-expanded="false">
				<img src="{{URL::asset('images/svg-icon/notifications.svg')}}" class="img-fluid svg-icon" alt="">
			</a>
			<ul class="dropdown-menu animated bounceIn">

			  <li class="header">
				<div class="p-20">
					<div class="flexbox">
						<div>
							<h4 class="mb-0 mt-0">Historial</h4>
						</div>
						<div>
							<a href="/historial" class="text-danger">Ver Completo</a>
						</div>
					</div>
				</div>
			  </li>

			  <li>
				<div class="slimScrollDiv" style="position: relative; overflow: hidden; width: auto; height: 250px;"><ul class="menu sm-scrol" style="overflow: hidden; width: auto; height: 250px;">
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
				</ul><div class="slimScrollBar" style="background: rgb(0, 0, 0); width: 7px; position: absolute; top: 0px; opacity: 0.4; display: block; border-radius: 7px; z-index: 99; right: 1px;"></div><div class="slimScrollRail" style="width: 7px; height: 100%; position: absolute; top: 0px; display: none; border-radius: 7px; background: rgb(51, 51, 51); opacity: 0.2; z-index: 90; right: 1px;"></div></div>
			  </li>
			  <li class="footer">
				  <a href="/historial">Ver Completo</a>
			  </li>
			</ul>
		  </li>	 -->
		  
	      <!-- User Account-->
          <li class="dropdown user user-menu">
            <a href="#" class="waves-effect waves-light dropdown-toggle" data-toggle="dropdown" title="User" aria-expanded="false">
				<img src="{{URL::asset('images/svg-icon/user.svg')}}" class="rounded svg-icon" alt="">
            </a>
            <ul class="dropdown-menu animated flipInX">
              <!-- User image -->
              <li class="user-header bg-img" style="background-image: url({{URL::asset('images/user-info.jpg')}})" data-overlay="3">
				  <div class="flexbox align-self-center">		
					<img src="{{URL::asset('images/avatar/7.jpg')}}" class="float-left rounded-circle" alt="">
					<h4 class="user-name align-self-center">
					  <span>{{Auth::user()->name}}</span>
					  <small>{{Auth::user()->email}}</small>
					  <small>CIP : {{Auth::user()->cip}}</small>
					  <small>DNI : {{Auth::user()->dni}}</small>
					</h4>
				  </div>
              </li>
              <!-- Menu Body -->
              <li class="user-body">
				    <!-- <a class="dropdown-item" href="{{ route('perfil') }}"><i class="ion ion-person"></i> Mi perfil</a> -->
					<a class="dropdown-item" href="{{ route('resetpass') }}"><i class="ion ion-bag"></i> Cambio de contraseña</a>
					<div class="dropdown-divider"></div>
					<a class="dropdown-item" href="{{ route('configurar') }}"><i class="ion ion-settings"></i> Configuraciones</a>
					<div class="dropdown-divider"></div>
					<a class="dropdown-item" href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();"><i class="ion-log-out"></i> {{ __('Salir') }}</a>
					<form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;"> @csrf </form> 
					<div class="dropdown-divider"></div>
					<!-- <div class="p-10"><a href="javascript:void(0)" class="btn btn-sm btn-rounded btn-success">{{ __('Ver Perfil') }}</a></div> -->
              </li>
            </ul>
          </li>	
		  
          <!-- Control Sidebar Toggle Button -->
          <li>
              <a href="#" data-toggle="control-sidebar" title="Setting" class="waves-effect waves-light">
			  	<img src="{{URL::asset('images/svg-icon/settings.svg')}}" class="img-fluid svg-icon" alt="">
			  </a>
          </li>
			
        </ul>
      </div>
    </nav>
</header>

  <!-- Left side column. contains the logo and sidebar -->
<aside class="main-sidebar">
    <!-- sidebar-->
    <section class="sidebar">
      <!-- sidebar menu-->
      <ul class="sidebar-menu" data-widget="tree">


		<li class="header">SECRETARIO</li>
		@if(Auth::user()->modulo_1 == 1 && Auth::user()->estado == 1)
	  		<li >
			<a href="{{ route('personal') }}">
			<img src="{{URL::asset('images/svg-icon/sidebar-menu/members.svg')}}" class="svg-icon" alt="">
			<span>PERSONAL</span>
			<span class="pull-right-container">
			</span>
			</a>
			</li>
		@endif
		@if(Auth::user()->modulo_16 == 1 && Auth::user()->estado == 1)
	  		<li >
			<a href="{{ route('bandeja_covid') }}">
			<img src="{{URL::asset('images/svg-icon/sidebar-menu/invoice.svg')}}" class="svg-icon" alt="">
			<span>BANDEJA COVID</span>
			<span class="pull-right-container">
			</span>
			</a>
			</li>
		@endif
		@if(Auth::user()->modulo_2 == 1 || Auth::user()->modulo_3 == 1 || Auth::user()->modulo_4 == 1 || Auth::user()->modulo_5 == 1 )
		<li class="treeview">
			<a href="#">
				<img src="{{URL::asset('images/svg-icon/sidebar-menu/ico.svg')}}" class="svg-icon" alt="">
				<span>LOGISTICA</span>
				<span class="pull-right-container">
					<i class="fa fa-angle-right pull-right"></i>
				</span>
			</a>
			<ul class="treeview-menu">
				@if(Auth::user()->modulo_2 == 1 && Auth::user()->estado == 1)
				<li><a href="{{ route('inventario') }}"><i class="ti-more"></i>BIENES</a></li>
				@endif
				@if(Auth::user()->modulo_3 == 1 && Auth::user()->estado == 1)
				<li><a href="{{ route('secretariotransporte')}}"><i class="ti-more"></i>TRANSPORTE</a></li>
				@endif
				@if(Auth::user()->modulo_4 == 1 && Auth::user()->estado == 1)
				<li><a href="#"><i class="ti-more"></i>ARMAMENTO</a></li>
				@endif
				@if(Auth::user()->modulo_5 == 1 && Auth::user()->estado == 1)
				<li><a href="#"><i class="ti-more"></i>INFRAESTRUCTURA</a></li>
				@endif
				@if(Auth::user()->modulo_5 == 1 && Auth::user()->estado == 1)
				<li><a href="{{ route('bandejadeptic') }}"><i class="ti-more"></i>SOPORTE TECNICO</a></li>
				@endif
			</ul>
		</li>
		@endif
		@if(Auth::user()->modulo_6 == 1 && Auth::user()->estado == 1)
		<li>
			<a href="{{ route('documentos_index') }}">
				<img src="{{URL::asset('images/svg-icon/sidebar-menu/mailbox.svg')}}" class="svg-icon" alt="">
				<span>TRAMITES DOC.</span>
				<span class="pull-right-container">
				</span>
			</a>
		</li>
		@endif
		@if(Auth::user()->modulo_7 == 1 && Auth::user()->estado == 1)
		<li>
			<a href="#">
				<img src="{{URL::asset('images/svg-icon/sidebar-menu/uielements.svg')}}" class="svg-icon" alt="">
				<span>RECURSOS ESPEC.</span>
				<span class="pull-right-container">
				</span>
			</a>
		</li>
		@endif
		@if(Auth::user()->modulo_8 == 1 || Auth::user()->modulo_9 == 1 || Auth::user()->modulo_10 == 1 || Auth::user()->modulo_11 == 1 ||
		Auth::user()->modulo_12 == 1 || Auth::user()->modulo_13 == 1 || Auth::user()->modulo_14 == 1 || Auth::user()->modulo_15 == 1)
		<li class="header">ADMINISTRADOR</li>
			@if(Auth::user()->modulo_13 == 1 || Auth::user()->modulo_14 == 1)
				<li class="treeview">
					<a href="#">
						<img src="{{URL::asset('images/svg-icon/sidebar-menu/charts3.svg')}}" class="svg-icon" alt="">
						<span>LOGISTICA</span>
						<span class="pull-right-container">
							<i class="fa fa-angle-right pull-right"></i>
						</span>
					</a>
					<ul class="treeview-menu">
						@if(Auth::user()->modulo_13 == 1 && Auth::user()->estado == 1)
						<li><a href="{{ route('bienes') }}"><i class="ti-more"></i>BIENES</a></li>
						@endif
						@if(Auth::user()->modulo_14 == 1 && Auth::user()->estado == 1)
						<li><a href="{{ route('transporte') }}"><i class="ti-more"></i>TRANSPORTE</a></li>
						@endif
					</ul>
				</li>
			@endif
			@if(Auth::user()->modulo_9 == 1 || Auth::user()->modulo_17 == 1)
				<li class="treeview">
					<a href="#">
						<img src="{{URL::asset('images/svg-icon/sidebar-menu/apps.svg')}}" class="svg-icon" alt="">
						<span>IMPLEMENTADOR</span>
						<span class="pull-right-container">
							<i class="fa fa-angle-right pull-right"></i>
						</span>
					</a>
					<ul class="treeview-menu">
						@if(Auth::user()->modulo_9 == 1 && Auth::user()->estado == 1)
						<li><a href="{{ route('usuarios') }}"><i class="ti-more"></i>USUARIOS</a></li>
						@endif
					</ul>
					<ul class="treeview-menu">
						@if(Auth::user()->modulo_17 == 1 && Auth::user()->estado == 1)
						<li><a href="{{ route('usuarios') }}"><i class="ti-more"></i>DISEÑO</a></li>
						@endif
					</ul>
				</li>
			@endif
			@if(Auth::user()->modulo_10 == 1 && Auth::user()->modulo_8 == 0)
			<li>
				<a href="{{ route('contrainteligencia') }}">
					<img src="{{URL::asset('images/svg-icon/sidebar-menu/members.svg')}}" class="svg-icon" alt="">
					<span>CODIGOS AGENTE</span>
					<span class="pull-right-container">
					</span>
				</a>
			</li>
			@endif
			@if(Auth::user()->modulo_8 == 1)
				<li class="treeview">
					<a href="#">
						<img src="{{URL::asset('images/svg-icon/sidebar-menu/forms1.svg')}}" class="svg-icon" alt="">
						<span>ECONOMIA</span>
						<span class="pull-right-container">
							<i class="fa fa-angle-right pull-right"></i>
						</span>
					</a>
					<ul class="treeview-menu">
						@if(Auth::user()->modulo_10 == 1 && Auth::user()->estado == 1)
						<li><a href="{{ route('contrainteligencia') }}"><i class="ti-more"></i>CODIGOS AGENTE</a></li>
						@endif
						@if(Auth::user()->modulo_8 == 1 && Auth::user()->estado == 1)
						<li><a href="{{ route('economia') }}"><i class="ti-more"></i>PLANES Y RENDICION</a></li>
						@endif
					</ul>
				</li>
			@endif
			@if(Auth::user()->modulo_12 == 1)
				<li>
					<a href="{{ route('divces_organizacional') }}">
						<img src="{{URL::asset('images/svg-icon/sidebar-menu/transactions.svg')}}" class="svg-icon" alt="">
						<span>DIVCES<br>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;ORGANIZACIONAL</span>
						<span class="pull-right-container">
						</span>
					</a>
				</li>
			@endif
		
		

		@endif
      </ul>
    </section>
</aside>
