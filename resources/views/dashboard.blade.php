@extends('layouts.app')

@section('title', 'ResolveX | Dashboard')

@section('content')
<section class="dashboard-section" style="padding: 5rem 0; min-height: 80vh;">
    <div class="container">
        <div class="row">
            <!-- User Sidebar -->
            <div class="col-md-3">
                @include('includes.user-sidebar')
            </div>

            <!-- Main Content -->
            <div class="col-md-9">

                <div class="panel panel-default" style="margin-top: 30px; background: white; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.05);">
                    <div class="panel-heading" style="padding: 20px; border-bottom: 1px solid #eee; display: flex; justify-content: space-between; align-items: center;">
                        <h4 class="panel-title" style="margin: 0; font-weight: 600;">User Dashboard</h4>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-danger btn-sm">
                                <i class="fa fa-sign-out-alt"></i> Logout
                            </button>
                        </form>
                    </div>
                    <div class="panel-body" style="padding: 30px;">
                        <!-- Statistics Boxes -->
                        <div class="row" style="margin-bottom: 30px;">
                            <!-- All Complaints Box -->
                            <div class="col-md-4">
                                <div class="feature-card" style="background: white; border-left: 5px solid var(--primary-color); text-align: center; transition: all 0.3s ease;">
                                    <div class="feature-icon" style="background: rgba(37, 99, 235, 0.1); width: 80px; height: 80px; margin-bottom: 20px;">
                                        <i class="fa fa-file-alt" style="color: var(--primary-color); font-size: 2rem;"></i>
                                    </div>
                                    <h2 style="margin: 15px 0; font-size: 2.8em; font-weight: 700; color: var(--primary-color);">{{ $allComplaints }}</h2>
                                    <h4 style="margin: 10px 0; font-weight: 600; color: #0f172a;">All Complaints</h4>
                                    <p style="margin: 10px 0 0 0; color: #64748b;">Total filed complaints</p>
                                </div>
                            </div>

                            <!-- In Process Complaints Box -->
                            <div class="col-md-4">
                                <div class="feature-card" style="background: white; border-left: 5px solid var(--warning-color); text-align: center; transition: all 0.3s ease;">
                                    <div class="feature-icon" style="background: rgba(245, 158, 11, 0.1); width: 80px; height: 80px; margin-bottom: 20px;">
                                        <i class="fa fa-hourglass-half" style="color: var(--warning-color); font-size: 2rem;"></i>
                                    </div>
                                    <h2 style="margin: 15px 0; font-size: 2.8em; font-weight: 700; color: var(--warning-color);">{{ $inProcessComplaints }}</h2>
                                    <h4 style="margin: 10px 0; font-weight: 600; color: #0f172a;">In Process</h4>
                                    <p style="margin: 10px 0 0 0; color: #64748b;">Currently being handled</p>
                                </div>
                            </div>

                            <!-- Completed Complaints Box -->
                            <div class="col-md-4">
                                <div class="feature-card" style="background: white; border-left: 5px solid var(--success-color); text-align: center; transition: all 0.3s ease;">
                                    <div class="feature-icon" style="background: rgba(16, 185, 129, 0.1); width: 80px; height: 80px; margin-bottom: 20px;">
                                        <i class="fa fa-check-circle" style="color: var(--success-color); font-size: 2rem;"></i>
                                    </div>
                                    <h2 style="margin: 15px 0; font-size: 2.8em; font-weight: 700; color: var(--success-color);">{{ $completedComplaints }}</h2>
                                    <h4 style="margin: 10px 0; font-weight: 600; color: #0f172a;">Completed</h4>
                                    <p style="margin: 10px 0 0 0; color: #64748b;">Successfully resolved</p>
                                </div>
                            </div>
                        </div>

                        <hr style="margin: 30px 0;">
                        <div class="row" style="margin-top: 30px;">
                            <div class="col-md-4">
                                <div class="card" style="background: #f8fafc; padding: 20px; border-radius: 8px; text-align: center;">
                                    <i class="fa fa-user fa-3x" style="color: var(--primary-color); margin-bottom: 15px;"></i>
                                    <h4>Profile</h4>
                                    <p>Update your personal information.</p>
                                    <a href="{{ route('user.profile') }}" class="btn btn-primary btn-sm">Manage Profile</a>
                                </div>
                            </div>
                             <div class="col-md-4">
                                <div class="card" style="background: #f8fafc; padding: 20px; border-radius: 8px; text-align: center;">
                                    <i class="fa fa-key fa-3x" style="color: var(--primary-color); margin-bottom: 15px;"></i>
                                    <h4>Password</h4>
                                    <p>Change your account password.</p>
                                    <a href="{{ route('user.change.password') }}" class="btn btn-primary btn-sm">Change Password</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
