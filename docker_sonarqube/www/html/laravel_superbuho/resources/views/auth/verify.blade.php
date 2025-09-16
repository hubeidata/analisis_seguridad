@extends('crypto.login')

@section('content')

                        <h4 class="">{{ __('Verify Your Email Address') }}</h4>
                        @if (session('resent'))
                        <div class="alert alert-danger" role="alert">
                            <h3 style="color:black;">{{ __('A fresh verification link has been sent to your email address.') }}</h3>
                        </div>
                        @endif
                        {{ __('Before proceeding, please check your email for a verification link.') }}
                        {{ __('If you did not receive the email') }},

                        <form class="text-left" method="POST" action="{{ route('verification.resend') }}">
                        @csrf
                            <div class="coming-soon">

                                <div class="">
                                    <div id="email-field" class="field-wrapper input">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-at-sign"><circle cx="12" cy="12" r="4"></circle><path d="M16 8v5a3 3 0 0 0 6 0v-1a10 10 0 1 0-3.92 7.94"></path></svg>
                                        
                                        <button type="submit" class="btn btn-primary" value="">{{ __('click here to request another') }}</button>
                                    </div>                                    
                                </div>

                            </div>
                        </form>

                        <p class="terms-conditions">© 2019 All Rights Reserved. <a href="index.html">CORK</a> is a product of Designreset. <a href="javascript:void(0);">Cookie Preferences</a>, <a href="javascript:void(0);">Privacy</a>, and <a href="javascript:void(0);">Terms</a>.</p>

@endsection
