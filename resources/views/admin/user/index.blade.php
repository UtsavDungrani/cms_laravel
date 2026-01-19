@extends('layouts.app')

@section('title', 'ResolveX | Manage Users')

@section('content')
    <div class="container-fluid" style="padding: 30px;">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-3">
                @include('includes.sidebar')
            </div>

            <div class="col-md-9">
                <div class="page-header" style="border-bottom: 2px solid var(--primary-color); margin-bottom: 20px;">
                    <h1><i class="fa fa-users"></i> Manage Users</h1>
                </div>

                <div class="panel panel-default" style="box-shadow: 0 4px 6px rgba(0,0,0,0.05);">
                    <div class="panel-heading"
                        style="background: white; padding: 15px; border-bottom: 1px solid #eee; display: flex; justify-content: space-between; align-items: center;">
                        <h3 class="panel-title" style="margin: 0;"><i class="fa fa-list"></i> User List</h3>
                        <div style="display: flex; justify-content: flex-end;">
                            {{ $users->links() }}
                        </div>
                    </div>
                    <div class="panel-body" style="padding: 20px;">
                        @if(session('success'))
                            <div class="alert alert-success">
                                {{ session('success') }}
                            </div>
                        @endif

                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Contact No</th>
                                    <th>Reg. Date</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($users as $user)
                                    <tr>
                                        <td>{{ ($users->currentPage() - 1) * $users->perPage() + $loop->iteration }}</td>
                                        <td>{{ $user->fullName }}</td>
                                        <td>{{ $user->userEmail }}</td>
                                        <td>{{ $user->contactNo }}</td>
                                        <td>{{ $user->regDate }}</td>
                                        <td>
                                            <a href="{{ route('admin.user.show', $user->id) }}" class="btn btn-primary btn-xs"
                                                target="_blank">
                                                <i class="fa fa-eye"></i> View Details
                                            </a>
                                            <a href="{{ route('admin.users.delete', $user->id) }}" class="btn btn-danger btn-xs"
                                                onclick="return confirm('Are you sure you want to delete this user?')">
                                                <i class="fa fa-trash"></i>
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection