@extends('layouts.app')

@section('title', 'ResolveX | Admin Dashboard')

@section('content')
<section class="dashboard-section" style="padding: 5rem 0; min-height: 80vh;">
    <div class="container-fluid" style="padding: 30px;">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-3">
                @include('includes.sidebar')
            </div>

            <!-- Main Content -->
            <div class="col-md-9">


                <div class="panel panel-default" style="margin-top: 30px; background: white; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.05);">
                    <div class="panel-heading" style="padding: 20px; border-bottom: 1px solid #eee; display: flex; justify-content: space-between; align-items: center;">
                        <h4 class="panel-title" style="margin: 0; font-weight: 600;">Admin Dashboard</h4>
                        <form action="{{ route('admin.logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-danger btn-sm">
                                <i class="fa fa-sign-out-alt"></i> Logout
                            </button>
                        </form>
                    </div>
                    <div class="panel-body" style="padding: 30px;">
                        
                        <div class="row">
                            <div class="col-md-3">
                                <div class="card" style="background: #eef2ff; padding: 20px; border-radius: 8px; text-align: center; margin-bottom: 20px; border-left: 5px solid var(--primary-color);">
                                    <h2 style="color: var(--primary-color);">{{ $notProcessedCount }}</h2>
                                    <p style="font-weight: 600; color: #555;">Pending</p>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card" style="background: #fff7ed; padding: 20px; border-radius: 8px; text-align: center; margin-bottom: 20px; border-left: 5px solid var(--warning-color);">
                                    <h2 style="color: var(--warning-color);">{{ $inProcessCount }}</h2>
                                    <p style="font-weight: 600; color: #555;">In Process</p>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card" style="background: #f0fdf4; padding: 20px; border-radius: 8px; text-align: center; margin-bottom: 20px; border-left: 5px solid var(--success-color);">
                                    <h2 style="color: var(--success-color);">{{ $closedCount }}</h2>
                                    <p style="font-weight: 600; color: #555;">Closed</p>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card" style="background: #f8fafc; padding: 20px; border-radius: 8px; text-align: center; margin-bottom: 20px; border-left: 5px solid var(--dark-color);">
                                    <h2 style="color: var(--dark-color);">{{ $userCount }}</h2>
                                    <p style="font-weight: 600; color: #555;">Users</p>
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
