@extends('crypto.login')

@section('content')
<nav class="navbar navbar-transparent navbar-color-on-scroll fixed-top navbar-expand-lg" color-on-scroll="100" id="sectionsNav">
    <div class="container">
      <div class="navbar-translate">
        <a class="navbar-brand" href="#">
          SuperBuho Web </a>
      </div>
    </div>
  </nav>
  <div class="page-header header-filter" style="background-image: url('{{ asset('assets/img/south1.jpeg')}}'); background-size: cover; background-position: top center;">
    <div class="container">
      <div class="row">
        <div class="col-lg-4 col-md-6 ml-auto mr-auto">
          <div class="card card-login">
            <form class="form" method="POST" action="{{ route('login.check') }}">
              @csrf
              <div class="card-header card-header-danger text-center">
               {{--  <h4 class="card-title">Super-Buho V.3</h4> --}}
				<div class="avatar">
					<img src="{{ asset('assets/img/ic_icono.png') }}" width="35%" alt="Circle Image" class="img-raised rounded-circle img-fluid">
				</div>
                <div class="social-line">
				  <a href="tel:51966826505" class="btn btn-just-icon btn-link">
                    <i class="fa fa-phone"></i>
                  </a>
				  <a href="mailto:dirin.pi3@policia.gob.pe" class="btn btn-just-icon btn-link">
                    <i class="fa fa-envelope"></i>
                  </a>
				  <a href="https://es-la.facebook.com/Policia/" target="_blank" class="btn btn-just-icon btn-link">
                    <i class="fa fa-facebook-square"></i>
                  </a>
                  <a href="https://twitter.com/PoliciaPeru?ref_src=twsrc%5Egoogle%7Ctwcamp%5Eserp%7Ctwgr%5Eauthor" target="_blank" class="btn btn-just-icon btn-link">
                    <i class="fa fa-twitter"></i>
                  </a>
                </div>
              </div>
              <p class="description text-center">Gestion de la información</p>
              <div class="card-body">
                <div class="input-group">
                  <div class="input-group-prepend">
                    <span class="input-group-text">
                      <i class="material-icons">face</i>
                    </span>
                  </div>
                  <input id="email" name="email"  type="number" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" required autocomplete="cip" autofocus placeholder="cip">
                </div>
                @error('email')
                  <div class="input-group">
                    <p class="text-danger" role="alert">
                      <strong>{{ $message }}</strong>
                    </p>
                  </div>
                @enderror  
                <div class="input-group">
                  <div class="input-group-prepend">
                    <span class="input-group-text">
                      <i class="material-icons">lock_outline</i>
                    </span>
                  </div>
                  <input id="password" name="password"  type="password" type="password" class="form-control  @error('password') is-invalid @enderror" placeholder="Contraseña..." required autocomplete="current-password">
                </div>		
                @error('password')
                  <div class="input-group">
                    <p class="text-danger" role="alert">
                      <strong>{{ $message }}</strong>
                    </p>
                  </div>
                @enderror 	
                <div class="input-group">
                  
                </div>
                <div class="input-group">
                  <div class="footer text-center">
                    <button type="submit" class="btn btn-danger btn-link btn-wd btn-lg">{{ __('Login') }}</button>
                  </div>
                </div>
              </div>
            </form>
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
  </div>
@endsection
