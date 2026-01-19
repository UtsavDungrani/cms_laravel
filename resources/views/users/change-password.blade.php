@extends('layouts.app')

@section('title', 'ResolveX | Change Password')

@section('content')
<section class="dashboard-section" style="padding: 5rem 0; min-height: 80vh;">
    <div class="container">
        <div class="row">
            <div class="col-md-3">
                @include('includes.user-sidebar')
            </div>
            <div class="col-md-9">
                <div class="page-header" style="border-bottom: 2px solid var(--primary-color); margin-bottom: 20px;">
                    <h1><i class="fa fa-key"></i> Change Password</h1>
                </div>

                <div class="panel panel-default" style="box-shadow: 0 4px 6px rgba(0,0,0,0.05);">
                    <div class="panel-body" style="padding: 30px;">

                        @if(session('success'))
                            <div class="alert alert-success">
                                {{ session('success') }}
                            </div>
                        @endif

                         @if($errors->any())
                            <div class="alert alert-danger">
                                <ul>
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form class="form-horizontal" method="post" action="{{ route('user.change.password.update') }}">
                            @csrf
                            <div class="form-group" style="margin-bottom: 20px;">
                                <label class="control-label col-sm-3" for="current_password">Current Password:</label>
                                <div class="col-sm-9">
                                    <input type="password" class="form-control" name="current_password" required>
                                </div>
                            </div>
                            <div class="form-group" style="margin-bottom: 20px;">
                                <label class="control-label col-sm-3" for="password">New Password:</label>
                                <div class="col-sm-9">
                                    <input type="password" class="form-control" name="password" required>
                                </div>
                            </div>
                            <div class="form-group" style="margin-bottom: 20px;">
                                <label class="control-label col-sm-3" for="password_confirmation">Confirm Password:</label>
                                <div class="col-sm-9">
                                    <input type="password" class="form-control" name="password_confirmation" required>
                                </div>
                            </div>
                            <div class="form-group">
                                <div class="col-sm-offset-3 col-sm-9">
                                    <button type="submit" class="btn btn-primary" style="background: var(--primary-color);">Change Password</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
