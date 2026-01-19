@extends('layouts.app')

@section('title', 'ResolveX | User Login')

@section('content')
<div class="container" style="min-height: 80vh; display: flex; align-items: center; justify-content: center;">
    <div class="login-container" style="max-width: 550px; width: 100%; background: white; border-radius: 12px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); overflow: hidden;">
        <div class="login-header" style="background: linear-gradient(135deg, var(--primary-color), var(--secondary-color)); color: white; padding: 30px; text-align: center; font-size: 28px; font-weight: 700;">
            <i class="fa fa-user"></i> User Login
        </div>

        <div class="login-body" style="padding: 35px;">
            @if($errors->any())
                <div class="alert alert-danger">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf
                <div class="form-group">
                    <input type="text" class="form-control" name="username" placeholder="Email Address" required autofocus>
                </div>

                <div class="form-group password-wrapper" style="position: relative; margin-bottom: 25px;">
                    <input type="password" class="form-control" name="password" id="loginPassword" required placeholder="Password">
                    <span class="toggle-password" onclick="togglePassword('loginPassword', this)" style="position: absolute; right: 16px; top: 50%; transform: translateY(-50%); cursor: pointer; color: #888; font-size: 18px;">
                        <i class="fa fa-eye"></i>
                    </span>
                </div>

                <div class="forgot-password" style="text-align: right; margin-bottom: 25px;">
                    <a href="#" style="color: var(--primary-color); font-weight: 600; text-decoration: none;">Forgot Password?</a>
                </div>

                <button class="btn-login" type="submit" style="background: linear-gradient(135deg, var(--primary-color), var(--secondary-color)); border: none; color: white; padding: 16px; font-size: 18px; font-weight: 600; border-radius: 8px; width: 100%; transition: all 0.3s ease; margin-bottom: 25px; cursor: pointer;">
                    <i class="fa fa-lock"></i> Sign In
                </button>
            </form>

            <div class="registration-link" style="text-align: center; padding-top: 25px; border-top: 1px solid #e2e8f0;">
                Don't have an account yet? <a href="{{ route('register') }}" style="color: var(--primary-color); font-weight: 600; text-decoration: none;">Create an account</a>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    function togglePassword(fieldId, el) {
      const input = document.getElementById(fieldId);
      const icon = el.querySelector("i");
      if (input.type === "password") {
        input.type = "text";
        icon.classList.remove("fa-eye");
        icon.classList.add("fa-eye-slash");
      } else {
        input.type = "password";
        icon.classList.remove("fa-eye-slash");
        icon.classList.add("fa-eye");
      }
    }
</script>
@endsection
