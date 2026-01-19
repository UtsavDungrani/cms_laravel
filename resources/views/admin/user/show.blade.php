@extends('layouts.app')

@section('title', 'ResolveX | User Profile')

@section('content')
<div class="container" style="padding: 30px;">
    <div class="row">
         <div class="col-md-3">
             @include('includes.sidebar')
        </div>
        <div class="col-md-9">
            <div class="page-header" style="border-bottom: 2px solid var(--primary-color); margin-bottom: 20px;">
                <h1><i class="fa fa-user"></i> User Profile</h1>
            </div>

            <div class="panel panel-default">
                <div class="panel-heading">
                    <h3 class="panel-title">{{ $user->fullName }}'s Profile</h3>
                </div>
                <div class="panel-body">
                    <table class="table table-bordered">
                        <tr>
                            <td width="30%"><strong>Full Name</strong></td>
                            <td>{{ $user->fullName }}</td>
                        </tr>
                        <tr>
                            <td><strong>Email</strong></td>
                            <td>{{ $user->userEmail }}</td>
                        </tr>
                         <tr>
                            <td><strong>Contact No</strong></td>
                            <td>{{ $user->contactNo }}</td>
                        </tr>
                         <tr>
                            <td><strong>Address</strong></td>
                            <td>{{ $user->address }}</td>
                        </tr>
                         <tr>
                            <td><strong>State</strong></td>
                            <td>{{ $user->State }}</td>
                        </tr>
                         <tr>
                            <td><strong>Country</strong></td>
                            <td>{{ $user->country }}</td>
                        </tr>
                         <tr>
                            <td><strong>Pincode</strong></td>
                            <td>{{ $user->pincode }}</td>
                        </tr>
                         <tr>
                            <td><strong>Reg Date</strong></td>
                            <td>{{ date('d-m-Y h:i A', strtotime($user->regDate)) }}</td>
                        </tr>
                         <tr>
                            <td><strong>Status</strong></td>
                            <td>{{ $user->status == 1 ? 'Active' : 'Inactive' }}</td>
                        </tr>
                    </table>

                    <a href="javascript:history.back()" class="btn btn-default"><i class="fa fa-arrow-left"></i> Back</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
