@extends('layouts.app')

@section('title', 'ResolveX | Manage Areas')

@section('content')
    <div class="container-fluid" style="padding: 30px;">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-3">
                @include('includes.sidebar')
            </div>

            <div class="col-md-9">
                <div class="page-header" style="border-bottom: 2px solid var(--primary-color); margin-bottom: 20px;">
                    <h1><i class="fa fa-map-pin"></i> Manage Areas</h1>
                </div>

                <!-- Create Area Form -->
                <div class="panel panel-default" style="margin-bottom: 30px; box-shadow: 0 4px 6px rgba(0,0,0,0.05);">
                    <div class="panel-heading" style="background: white; padding: 15px; border-bottom: 1px solid #eee;">
                        <h3 class="panel-title" style="margin: 0;"><i class="fa fa-plus"></i> Add New Area</h3>
                    </div>
                    <div class="panel-body" style="padding: 20px;">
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

                        <form method="POST" action="{{ route('admin.area.store') }}">
                            @csrf
                            <div class="form-group" style="margin-bottom: 15px;">
                                <label>City</label>
                                <select name="city" class="form-control" required>
                                    <option value="">Select City</option>
                                    @foreach($cities as $city)
                                        <option value="{{ $city->id }}">{{ $city->cityName }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group" style="margin-bottom: 15px;">
                                <label>Area Name</label>
                                <input type="text" name="area" class="form-control" placeholder="Enter area name" required>
                            </div>

                            <button type="submit" class="btn btn-primary"
                                style="background: var(--primary-color); border:none;">Create</button>
                        </form>
                    </div>
                </div>

                <!-- Areas Table -->
                <div class="panel panel-default" style="box-shadow: 0 4px 6px rgba(0,0,0,0.05);">
                    <div class="panel-heading"
                        style="background: white; padding: 15px; border-bottom: 1px solid #eee; display: flex; justify-content: space-between; align-items: center;">
                        <h3 class="panel-title" style="margin: 0;"><i class="fa fa-list"></i> Area List</h3>
                        <div style="display: flex; justify-content: flex-end;">
                            {{ $areas->links() }}
                        </div>
                    </div>
                    <div class="panel-body" style="padding: 20px;">
                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Area</th>
                                    <th>City</th>
                                    <th>Creation Date</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($areas as $area)
                                    <tr>
                                        <td>{{ ($areas->currentPage() - 1) * $areas->perPage() + $loop->iteration }}</td>
                                        <td>{{ $area->areaName }}</td>
                                        <td>{{ $area->city->cityName ?? 'Unknown' }}</td>
                                        <td>{{ $area->postingDate }}</td>
                                        <td>
                                            <a href="{{ route('admin.area.edit', $area->id) }}" class="btn btn-sm btn-info"
                                                style="margin-right: 5px;"><i class="fa fa-edit"></i></a>
                                            <a href="{{ route('admin.area.delete', $area->id) }}" class="btn btn-sm btn-danger"
                                                onclick="return confirm('Are you sure you want to delete this area?')"><i
                                                    class="fa fa-trash"></i></a>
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