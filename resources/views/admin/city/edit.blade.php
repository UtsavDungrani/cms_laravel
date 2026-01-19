@extends('layouts.app')

@section('title', 'ResolveX | Edit City')

@section('content')
<div class="container-fluid" style="padding: 30px;">
    <div class="row">
        <!-- Sidebar -->
         <div class="col-md-3">
             @include('includes.sidebar')
        </div>

        <div class="col-md-9">
             <div class="page-header" style="border-bottom: 2px solid var(--primary-color); margin-bottom: 20px;">
                <h1><i class="fa fa-edit"></i> Edit City</h1>
            </div>

            <!-- Edit City Form -->
            <div class="panel panel-default" style="margin-bottom: 30px; box-shadow: 0 4px 6px rgba(0,0,0,0.05);">
                <div class="panel-heading" style="background: white; padding: 15px; border-bottom: 1px solid #eee;">
                    <h3 class="panel-title" style="margin: 0;">Update City</h3>
                </div>
                <div class="panel-body" style="padding: 20px;">
                    
                     @if($errors->any())
                        <div class="alert alert-danger">
                            {{ $errors->first() }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('admin.city.update', $city->id) }}">
                        @csrf
                        <div class="form-group" style="margin-bottom: 15px;">
                            <label>State</label>
                             <select name="state" class="form-control" required>
                                <option value="">Select State</option>
                                @foreach($states as $state)
                                    <option value="{{ $state->id }}" {{ $city->state_id == $state->id ? 'selected' : '' }}>{{ $state->stateName }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group" style="margin-bottom: 15px;">
                            <label>City Name</label>
                            <input type="text" name="city" class="form-control" value="{{ $city->cityName }}" required>
                        </div>
                        <button type="submit" class="btn btn-primary" style="background: var(--primary-color); border:none;">Update</button>
                        <a href="{{ route('admin.city.index') }}" class="btn btn-default">Cancel</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
