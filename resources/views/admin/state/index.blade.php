@extends('layouts.app')

@section('title', 'ResolveX | Manage States')

@section('content')
    <div class="container-fluid" style="padding: 30px;">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-3">
                @include('includes.sidebar')
            </div>

            <div class="col-md-9">
                <div class="page-header" style="border-bottom: 2px solid var(--primary-color); margin-bottom: 20px;">
                    <h1><i class="fa fa-map-marker-alt"></i> Manage States</h1>
                </div>

                <!-- Create State Form -->
                <div class="panel panel-default" style="margin-bottom: 30px; box-shadow: 0 4px 6px rgba(0,0,0,0.05);">
                    <div class="panel-heading" style="background: white; padding: 15px; border-bottom: 1px solid #eee;">
                        <h3 class="panel-title" style="margin: 0;"><i class="fa fa-plus"></i> Add New State</h3>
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

                        <form method="POST" action="{{ route('admin.state.store') }}">
                            @csrf
                            <div class="form-group" style="margin-bottom: 15px;">
                                <label>State Name</label>
                                <input type="text" name="state" class="form-control" placeholder="Enter state name"
                                    required>
                            </div>
                            <div class="form-group" style="margin-bottom: 15px;">
                                <label>Description</label>
                                <textarea name="description" class="form-control" rows="3"
                                    placeholder="Enter state description" required></textarea>
                            </div>
                            <button type="submit" class="btn btn-primary"
                                style="background: var(--primary-color); border:none;">Create</button>
                        </form>
                    </div>
                </div>

                <!-- States Table -->
                <div class="panel panel-default" style="box-shadow: 0 4px 6px rgba(0,0,0,0.05);">
                    <div class="panel-heading"
                        style="background: white; padding: 15px; border-bottom: 1px solid #eee; display: flex; justify-content: space-between; align-items: center;">
                        <h3 class="panel-title" style="margin: 0;"><i class="fa fa-list"></i> State List</h3>
                        <div style="display: flex; justify-content: flex-end;">
                            {{ $states->links() }}
                        </div>
                    </div>
                    <div class="panel-body" style="padding: 20px;">
                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>State Name</th>
                                    <th>Description</th>
                                    <th>Creation Date</th>
                                    <th>Last Updated</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($states as $state)
                                    <tr>
                                        <td>{{ ($states->currentPage() - 1) * $states->perPage() + $loop->iteration }}</td>
                                        <td>{{ $state->stateName }}</td>
                                        <td>{{ $state->stateDescription }}</td>
                                        <td>{{ $state->postingDate }}</td>
                                        <td>{{ $state->updationDate }}</td>
                                        <td>
                                            <a href="{{ route('admin.state.edit', $state->id) }}" class="btn btn-sm btn-info"
                                                style="margin-right: 5px;"><i class="fa fa-edit"></i></a>
                                            <a href="{{ route('admin.state.delete', $state->id) }}"
                                                class="btn btn-sm btn-danger"
                                                onclick="return confirm('Are you sure you want to delete this state?')"><i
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