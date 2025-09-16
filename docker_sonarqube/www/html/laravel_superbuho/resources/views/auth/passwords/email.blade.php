@extends('crypto.login')

@section('content')
<div class="text-center">

                <div class="card-body">
                    @if (session('status'))
                        <div class="alert alert-success" role="alert">
                            {{ session('status') }}
                        </div>
                    @endif
                        <h1 class="text-white">{{ __('Reset Password') }}</h1>
                        <form method="POST" action="{{ route('password.email') }}">
                            @csrf
                            <label for="email" class="col-md-12 col-form-label text-md-center">{{ __('E-Mail Address') }}</label>
                            <div class="form-group row">
                                

                                <div class="col-md-12">
                                    <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus>

                                    @error('email')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>

                            <div class="form-group row mb-0">
                                <div class="col-md-12 text-md-center">
                                    <button type="submit" class="btn btn-danger">
                                        {{ __('Send Password Reset Link') }}
                                    </button>
                                </div>
                            </div>
                        </form>
                </div>
</div>
@endsection
