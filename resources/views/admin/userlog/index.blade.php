@extends('layouts.app')

@section('title', 'ResolveX | User Logs')

@section('content')
<div class="container" style="padding: 30px;">
    <div class="row">
        <div class="col-md-3">
             @include('includes.sidebar')
        </div>

        <div class="col-md-9">
             <div class="page-header" style="border-bottom: 2px solid var(--primary-color); margin-bottom: 20px;">
                <h1><i class="fa fa-list"></i> User Access Logs</h1>
            </div>

             <div class="panel panel-default" style="box-shadow: 0 4px 6px rgba(0,0,0,0.05);">
                <div class="panel-body" style="padding: 20px;">
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>User Email</th>
                                <th>IP Address</th>
                                <th>Login Time</th>
                                <th>Logout Time</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($logs as $log)
                            <tr>
                                <td>{{ $loop->iteration + ($logs->currentPage() - 1) * $logs->perPage() }}</td>
                                <td>{{ $log->username }}</td> <!-- Note: Model UserLog defined username field? Check legacy db. Yes, it stores email/username. -->
                                <td>{{ $log->userip }}</td>
                                <td>{{ date('d-m-Y h:i A', strtotime($log->loginTime)) }}</td>
                                <td>{{ $log->logout ? date('d-m-Y h:i A', strtotime($log->logout)) : 'N/A' }}</td>
                                <td>{{ $log->status == 1 ? 'Success' : 'Failed' }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                    
                    {{ $logs->links() }}
                </div>
             </div>
        </div>
    </div>
</div>
@endsection
