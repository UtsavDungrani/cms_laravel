@extends('layouts.app')

@section('title', 'ResolveX | Admin Login')

@section('styles')
<style>
    .login-container {
        max-width: 400px !important;
    }
    .back-to-portal {
        text-align: center;
        margin-top: 25px;
        padding-top: 25px;
        border-top: 1px solid #e2e8f0;
    }
    .back-to-portal a {
        color: var(--primary-color);
        font-weight: 600;
        text-decoration: none;
    }
</style>
@endsection

@section('content')
<div class="container" style="min-height: 80vh; display: flex; align-items: center; justify-content: center;">
    <div class="login-container" style="width: 100%; background: white; border-radius: 12px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); overflow: hidden;">
        <div class="login-header" style="background: linear-gradient(135deg, var(--primary-color), var(--secondary-color)); color: white; padding: 30px; text-align: center; font-size: 24px; font-weight: 700;">
            <i class="fa fa-lock"></i> Admin Login
        </div>

        <div class="login-body" style="padding: 35px;">
            @if(session('error'))
                <div class="alert alert-danger">
                    {{ session('error') }}
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('admin.login') }}">
                @csrf
                <div class="form-group">
                    <input type="text" class="form-control" name="username" placeholder="Username" required autofocus>
                </div>

                <div class="form-group password-wrapper" style="position: relative; margin-bottom: 25px;">
                    <input type="password" class="form-control" name="password" id="adminPassword" required placeholder="Password">
                    <span class="toggle-password" onclick="togglePassword('adminPassword', this)" style="position: absolute; right: 16px; top: 50%; transform: translateY(-50%); cursor: pointer; color: #888; font-size: 18px;">
                        <i class="fa fa-eye"></i>
                    </span>
                </div>

                <button class="btn-login" type="submit" style="background: linear-gradient(135deg, var(--primary-color), var(--secondary-color)); border: none; color: white; padding: 16px; font-size: 18px; font-weight: 600; border-radius: 8px; width: 100%; transition: all 0.3s ease; margin-bottom: 25px; cursor: pointer;">
                    <i class="fa fa-sign-in-alt"></i> Sign In
                </button>
            </form>

            <div class="back-to-portal">
                <a href="{{ url('/') }}">
                    <i class="fa fa-arrow-left"></i> Back to Portal
                </a>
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
