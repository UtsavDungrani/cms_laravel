@extends('layouts.app')

@section('title', 'ResolveX | Manage Cities')

@section('content')
    <div class="container-fluid" style="padding: 30px;">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-3">
                @include('includes.sidebar')
            </div>

            <div class="col-md-9">
                <div class="page-header" style="border-bottom: 2px solid var(--primary-color); margin-bottom: 20px;">
                    <h1><i class="fa fa-map-marked-alt"></i> Manage Cities</h1>
                </div>

                <!-- Create City Form -->
                <div class="panel panel-default" style="margin-bottom: 30px; box-shadow: 0 4px 6px rgba(0,0,0,0.05);">
                    <div class="panel-heading" style="background: white; padding: 15px; border-bottom: 1px solid #eee;">
                        <h3 class="panel-title" style="margin: 0;"><i class="fa fa-plus"></i> Add New City</h3>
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

                        <form method="POST" action="{{ route('admin.city.store') }}">
                            @csrf
                            <div class="form-group" style="margin-bottom: 15px;">
                                <label>State</label>
                                <select name="state" class="form-control" required>
                                    <option value="">Select State</option>
                                    @foreach($states as $state)
                                        <option value="{{ $state->id }}">{{ $state->stateName }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group" style="margin-bottom: 15px;">
                                <label>City Name</label>
                                <input type="text" name="city" class="form-control" placeholder="Enter city name" required>
                            </div>
                            <button type="submit" class="btn btn-primary"
                                style="background: var(--primary-color); border:none;">Create</button>
                        </form>
                    </div>
                </div>

                <!-- Cities Table -->
                <div class="panel panel-default" style="box-shadow: 0 4px 6px rgba(0,0,0,0.05);">
                    <div class="panel-heading"
                        style="background: white; padding: 15px; border-bottom: 1px solid #eee; display: flex; justify-content: space-between; align-items: center;">
                        <h3 class="panel-title" style="margin: 0;"><i class="fa fa-list"></i> City List</h3>
                        <div style="display: flex; justify-content: flex-end;">
                            {{ $cities->links() }}
                        </div>
                    </div>
                    <div class="panel-body" style="padding: 20px;">
                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>State Name</th>
                                    <th>City Name</th>
                                    <th>Creation Date</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($cities as $city)
                                    <tr>
                                        <td>{{ ($cities->currentPage() - 1) * $cities->perPage() + $loop->iteration }}</td>
                                        <td>{{ $city->state->stateName ?? 'Unknown' }}</td>
                                        <td>{{ $city->cityName }}</td>
                                        <td>{{ $city->postingDate }}</td>
                                        <td>
                                            <a href="{{ route('admin.city.edit', $city->id) }}" class="btn btn-sm btn-info"
                                                style="margin-right: 5px;"><i class="fa fa-edit"></i></a>
                                            <a href="{{ route('admin.city.delete', $city->id) }}" class="btn btn-sm btn-danger"
                                                onclick="return confirm('Are you sure you want to delete this city?')"><i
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