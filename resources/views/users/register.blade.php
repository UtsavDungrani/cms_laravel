@extends('layouts.app')

@section('title', 'ResolveX | User Registration')

@section('content')
<div class="container" style="min-height: 100vh; display: flex; align-items: center; justify-content: center;">
    <div class="registration-container" style="max-width: 550px; width: 100%; background: white; border-radius: 12px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); overflow: hidden; margin: 20px;">
        <div class="registration-header" style="background: linear-gradient(135deg, var(--primary-color), var(--secondary-color)); color: white; padding: 30px; text-align: center; font-size: 28px; font-weight: 700;">
            <i class="fa fa-user-plus"></i> Create Account
        </div>

        <div class="registration-body" style="padding: 35px;">
            @if($errors->any())
                <div class="alert alert-danger">
                    <ul style="margin: 0; padding-left: 20px;">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('register') }}">
                @csrf
                <div class="form-group" style="margin-bottom: 20px;">
                    <input type="text" class="form-control" placeholder="Full Name" name="fullname" value="{{ old('fullname') }}" required autofocus>
                </div>

                <div class="form-group" style="margin-bottom: 20px;">
                    <input type="email" class="form-control" placeholder="Email Address" name="email" value="{{ old('email') }}" required>
                </div>

                <div class="form-group password-wrapper" style="position: relative; margin-bottom: 20px;">
                    <input type="password" class="form-control" placeholder="Password" name="password" id="password" required>
                    <span class="toggle-password" onclick="togglePassword('password', this)" style="position: absolute; right: 16px; top: 50%; transform: translateY(-50%); cursor: pointer; color: #888; font-size: 18px;">
                        <i class="fa fa-eye"></i>
                    </span>
                </div>

                <div class="form-group" style="margin-bottom: 20px;">
                    <input type="text" class="form-control" maxlength="10" name="contactno" placeholder="Contact Number" value="{{ old('contactno') }}" required>
                </div>

                <button class="btn-register" type="submit" style="background: linear-gradient(135deg, var(--primary-color), var(--secondary-color)); border: none; color: white; padding: 16px; font-size: 18px; font-weight: 600; border-radius: 8px; width: 100%; transition: all 0.3s ease; margin-top: 15px; cursor: pointer;">
                    <i class="fa fa-user"></i> Register Now
                </button>
            </form>

            <div class="registration-link" style="text-align: center; margin-top: 15px; padding-top: 15px; border-top: 1px solid #e2e8f0;">
                Already have an account? <a href="{{ route('login') }}" style="color: var(--primary-color); font-weight: 600; text-decoration: none;">Sign In</a>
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
