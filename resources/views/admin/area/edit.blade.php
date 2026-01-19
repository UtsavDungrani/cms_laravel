@extends('layouts.app')

@section('title', 'ResolveX | Edit Area')

@section('content')
<div class="container-fluid" style="padding: 30px;">
    <div class="row">
        <!-- Sidebar -->
         <div class="col-md-3">
             @include('includes.sidebar')
        </div>

        <div class="col-md-9">
             <div class="page-header" style="border-bottom: 2px solid var(--primary-color); margin-bottom: 20px;">
                <h1><i class="fa fa-edit"></i> Edit Area</h1>
            </div>

            <!-- Edit Area Form -->
            <div class="panel panel-default" style="margin-bottom: 30px; box-shadow: 0 4px 6px rgba(0,0,0,0.05);">
                <div class="panel-heading" style="background: white; padding: 15px; border-bottom: 1px solid #eee;">
                    <h3 class="panel-title" style="margin: 0;">Update Area</h3>
                </div>
                <div class="panel-body" style="padding: 20px;">
                    
                     @if($errors->any())
                        <div class="alert alert-danger">
                            {{ $errors->first() }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('admin.area.update', $area->id) }}">
                        @csrf
                        <div class="form-group" style="margin-bottom: 15px;">
                            <label>City</label>
                             <select name="city" class="form-control" required>
                                <option value="">Select City</option>
                                @foreach($cities as $city)
                                    <option value="{{ $city->id }}" {{ $area->city_id == $city->id ? 'selected' : '' }}>{{ $city->cityName }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group" style="margin-bottom: 15px;">
                            <label>Area Name</label>
                            <input type="text" name="area" class="form-control" value="{{ $area->areaName }}" required>
                        </div>

                        <button type="submit" class="btn btn-primary" style="background: var(--primary-color); border:none;">Update</button>
                        <a href="{{ route('admin.area.index') }}" class="btn btn-default">Cancel</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
