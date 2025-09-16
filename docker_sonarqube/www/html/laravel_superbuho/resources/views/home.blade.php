@extends('crypto.app')
@section('content')

  <nav class="navbar navbar-transparent navbar-color-on-scroll fixed-top navbar-expand-lg" color-on-scroll="100" id="sectionsNav">
    <div class="container">
      <div class="navbar-translate">
        <a class="navbar-brand" href="{{URL::asset('')}}" id="getAsset" >
          SuperBuho Web </a>
        <button class="navbar-toggler" type="button" data-toggle="collapse" aria-expanded="false" aria-label="Toggle navigation">
          <span class="sr-only">Toggle navigation</span>
          <span class="navbar-toggler-icon"></span>
          <span class="navbar-toggler-icon"></span>
          <span class="navbar-toggler-icon"></span>
        </button>
      </div>
      <div class="collapse navbar-collapse">
        <ul class="navbar-nav ml-auto">
          <li class="nav-item">
            <a class="nav-link" rel="tooltip" title="" data-placement="bottom" href="tel:51966826505" data-original-title="Llamar a la central" rel="nofollow">
              <i class="fa fa-phone"></i>
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link" rel="tooltip" title="" data-placement="bottom" href="mailto:dirin.pi3@policia.gob.pe" data-original-title="Enviar un mensaje a la central" rel="nofollow">
              <i class="fa fa-envelope"></i>
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link" rel="tooltip" title="" href="https://meet.jit.si/SuperBuho_Iphone" target="blank" data-original-title="Soporte programacion" rel="nofollow">
              Soporte de programación (Elecciones OCT2022)
            </a>
          </li>
          <li class="dropdown nav-item">
            <a href="#" class="dropdown-toggle nav-link" data-toggle="dropdown">
              <i class="material-icons">apps</i> Opciones
            </a>
            <div class="dropdown-menu dropdown-with-icons">
              <a href="{{ route('perfil')}}" class="dropdown-item">
                <i class="material-icons">account_box</i> Perfil
              </a>
             {{--  <a href="#" class="dropdown-item">
                <i class="material-icons">content_paste</i> Documentación
              </a> --}}
              <a target="_blank" href="https://play.google.com/store/apps/details?id=depgeinf.divsedig.depgeinf.super_buho&hl=es_419&gl=US" class="dropdown-item">
                <i class="material-icons">android</i> Descargar App
              </a>
              {{-- <a href="#" class="dropdown-item">
                <i class="material-icons">fingerprint</i> Historial de Referencias
              </a> --}}
            </div>
          </li>
          <li class="nav-item">
            <a class="nav-link" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
              <i class="material-icons">logout</i> SALIR
            </a>
          </li>
          
        </ul>
      </div>
    </div>
  </nav>

  <form id="logout-form" action="{{ route('user.logout') }}" method="POST" style="display: none;"> @csrf </form> 
  <div class="page-header header-filter" data-parallax="true" style="background-image: url('{{URL::asset('assets/img/city-profile.jpg')}}');"></div>
  <div class="main main-raised">
    <div class="profile-content">
      <div class="container">
        <div class="row">
          <div class="col-md-6 ml-auto mr-auto">
            <div class="profile">
              <div class="avatar">
                <img src="{{ asset('assets/img/ic_icono.png') }}" alt="Circle Image" class="img-raised rounded-circle img-fluid">
              </div>
              <div class="name">
                <h3 class="title">{{Auth::user()->nombre}}</h3>
                <h6>{{Auth::user()->unidad}}</h6>
              </div>
            </div>
          </div>
        </div>

      <div id="app">
        @if($relacion_servicio)
          @if($relacion_servicio->idcargo_usuario == 1 && $relacion_servicio->iddepartamento == 14)
                <div class="row">
                  <div class="col-md-6 ml-auto mr-auto">
                    <div class="profile">
                        <p>Bienvenido JEFE OPERATIVO - Lima (Visualización por zona)</p>
                    </div>
                  </div>
                </div>
                <superbuho-view :modalidadservicio='@json("jefe_operativo")'></superbuho-view>
          @elseif($relacion_servicio->idcargo_usuario == 4 && $relacion_servicio->iddepartamento == 14)
                <div class="row">
                  <div class="col-md-6 ml-auto mr-auto">
                    <div class="profile">
                        <p>Bienvenido OFICIAL DE CONTROL - Lima (Visualización por sección de zona)</p>
                    </div>
                  </div>
                </div>
              <superbuho-view :modalidadservicio='@json("oficial_control")'></superbuho-view>
          @elseif($relacion_servicio->idcargo_usuario == 5 && $relacion_servicio->iddepartamento == 14)
                <div class="row">
                  <div class="col-md-6 ml-auto mr-auto">
                    <div class="profile">
                      <p>Bienvenido AGENTE - Lima (Visualización por locales asignados por el oficial de control)</p>
                    </div>
                  </div>
                </div>
              <superbuho-view :modalidadservicio='@json("agente")'></superbuho-view>
          @elseif($relacion_servicio->idcargo_usuario == 5 && $relacion_servicio->iddepartamento != 14)
          <div class="row">
                  <div class="col-md-6 ml-auto mr-auto">
                    <div class="profile">
                      <p>Bienvenido AGENTE - Provincias (Visualización por provincia)</p>
                    </div>
                  </div>
                </div>
              <superbuho-view :modalidadservicio='@json("agente_provincias")'></superbuho-view>
          @else
              <p>No estas asignado a un cargo en la relación de servicio</p>
          @endif
        @else
            <p>No estas registrado en la relación de servicio</p>
        @endif
       
      </div>
        
        
      </div>
    </div>
  </div>
  <footer class="footer">
    <div class="container">
      <nav class="float-left">
        <ul>
          <li>
            <a href="#">
              PNP
            </a>
          </li>
          <li>
     <a href="#">
              DIRIN
            </a>
          </li>
          <li>
      <a href="#">
              DIVSEDIG
            </a>
          </li>
          <li>
      <a href="#">
              DEPGEINF
            </a>
          </li>
        </ul>
      </nav>
      <div class="copyright float-right">
        &copy;
        <script>
          document.write(new Date().getFullYear())
        </script>, Hecho en DIRIN <i class="material-icons"></i> por el
        <a href="" target="_blank">Desarrollador</a> AECC.
      </div>
    </div>
  </footer>
  
@endsection
