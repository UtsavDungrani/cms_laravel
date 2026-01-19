@extends('layouts.app')

@section('title', 'ResolveX | User Profile')

@section('content')
    <section class="dashboard-section" style="padding: 5rem 0; min-height: 80vh;">
        <div class="container">
            <div class="row">
                <div class="col-md-3">
                    @include('includes.user-sidebar')
                </div>
                <div class="col-md-9">
                    <div class="page-header" style="border-bottom: 2px solid var(--primary-color); margin-bottom: 20px;">
                        <h1><i class="fa fa-user"></i> My Profile</h1>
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
                                    {{ $errors->first() }}
                                </div>
                            @endif

                            <form class="form-horizontal" method="post" action="{{ route('user.profile.update') }}">
                                @csrf
                                <div class="form-group" style="margin-bottom: 20px;">
                                    <label class="control-label col-sm-2" for="fullname">Full Name:</label>
                                    <div class="col-sm-10">
                                        <input type="text" class="form-control" id="fullname" name="fullname"
                                            value="{{ $user->fullName }}" required>
                                    </div>
                                </div>
                                <div class="form-group" style="margin-bottom: 20px;">
                                    <label class="control-label col-sm-2" for="email">User Email:</label>
                                    <div class="col-sm-10">
                                        <input type="email" class="form-control" id="email" value="{{ $user->userEmail }}"
                                            readonly>
                                    </div>
                                </div>
                                <div class="form-group" style="margin-bottom: 20px;">
                                    <label class="control-label col-sm-2" for="contactno">Contact No:</label>
                                    <div class="col-sm-10">
                                        <input type="text" class="form-control" id="contactno" name="contactno"
                                            value="{{ $user->contactNo }}" required>
                                    </div>
                                </div>
                                <div class="form-group" style="margin-bottom: 20px;">
                                    <label class="control-label col-sm-2" for="address">Address:</label>
                                    <div class="col-sm-10">
                                        <textarea class="form-control" id="address" name="address" rows="3"
                                            required>{{ $user->address }}</textarea>
                                    </div>
                                </div>
                                <div class="form-group" style="margin-bottom: 20px;">
                                    <label class="control-label col-sm-2" for="state">State:</label>
                                    <div class="col-sm-10">
                                        <select class="form-control" id="state" name="state" required>
                                            <option value="{{ $user->State }}">{{ $user->State }}</option>
                                            {{-- In a real scenario, this should be a dynamic list of states.
                                            For now, defaulting to current value or user can type/select if we populate --}}
                                            <option value="Gujarat">Gujarat</option>
                                            <option value="Maharashtra">Maharashtra</option>
                                            <option value="Delhi">Delhi</option>
                                            {{-- Add more static or fetch from State model --}}
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group" style="margin-bottom: 20px;">
                                    <label class="control-label col-sm-2" for="country">Country:</label>
                                    <div class="col-sm-10">
                                        <input type="text" class="form-control" id="country" name="country"
                                            value="{{ $user->country }}" required>
                                    </div>
                                </div>
                                <div class="form-group" style="margin-bottom: 20px;">
                                    <label class="control-label col-sm-2" for="pincode">Pincode:</label>
                                    <div class="col-sm-10">
                                        <input type="text" class="form-control" id="pincode" name="pincode"
                                            value="{{ $user->pincode }}" required maxlength="6">
                                    </div>
                                </div>
                                <div class="form-group" style="margin-bottom: 20px;">
                                    <label class="control-label col-sm-2" for="aadhar_card">Aadhar Card:</label>
                                    <div class="col-sm-10">
                                        <input type="text" class="form-control" id="aadhar_card" name="aadhar_card"
                                            value="{{ $user->aadhar_card }}" placeholder="Enter 12 digit Aadhar number"
                                            maxlength="12" pattern="[0-9]{12}"
                                            title="Please enter a valid 12-digit Aadhar number">
                                    </div>
                                </div>
                                <div class="form-group" style="margin-bottom: 20px;">
                                    <label class="control-label col-sm-2" for="regdate">Reg Date:</label>
                                    <div class="col-sm-10">
                                        <input type="text" class="form-control" value="{{ $user->regDate }}" readonly>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <div class="col-sm-offset-2 col-sm-10">
                                        <button type="submit" class="btn btn-primary" name="submit"
                                            style="background: var(--primary-color);">Update Profile</button>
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