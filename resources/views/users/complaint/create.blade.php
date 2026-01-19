@extends('layouts.app')

@section('title', 'ResolveX | Register Complaint')

@section('content')
<div class="container" style="padding: 30px;">
    <div class="row">
         <!-- Sidebar Placeholder (Optional, can be user specific) -->
        <div class="col-md-3">
             @include('includes.user-sidebar')
        </div>

        <div class="col-md-9">
            <div class="page-header" style="border-bottom: 2px solid var(--primary-color); margin-bottom: 20px;">
                <h1><i class="fa fa-pen-square"></i> Register New Complaint</h1>
            </div>

            <div class="panel panel-default" style="box-shadow: 0 4px 6px rgba(0,0,0,0.05);">
                <div class="panel-body" style="padding: 30px;">
                    
                    @if($errors->any())
                        <div class="alert alert-danger" style="border-left: 5px solid red;">
                             <ul style="margin:0; padding-left:20px;">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('user.complaint.store') }}" enctype="multipart/form-data">
                        @csrf
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group" style="margin-bottom: 20px;">
                                    <label style="font-weight:600;">Category</label>
                                    <select name="category" id="category" class="form-control" required>
                                        <option value="">Select Category</option>
                                        @foreach($categories as $category)
                                            <option value="{{ $category->id }}">{{ $category->categoryName }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group" style="margin-bottom: 20px;">
                                    <label style="font-weight:600;">Sub Category</label>
                                    <select name="subcategory" id="subcategory" class="form-control" required>
                                        <option value="">Select Subcategory</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group" style="margin-bottom: 20px;">
                                    <label style="font-weight:600;">Complaint Type</label>
                                    <select name="complaintype" class="form-control" required>
                                        <option value="Complaint">Complaint</option>
                                        <option value="General Query">General Query</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group" style="margin-bottom: 20px;">
                                    <label style="font-weight:600;">State</label>
                                    <select name="state" id="state" class="form-control" required>
                                        <option value="">Select State</option>
                                        @foreach($states as $state)
                                            <option value="{{ $state->id }}">{{ $state->stateName }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>

                         <div class="row">
                            <div class="col-md-6">
                                <div class="form-group" style="margin-bottom: 20px;">
                                    <label style="font-weight:600;">City</label>
                                    <select name="city_id" id="city_id" class="form-control" required>
                                        <option value="">Select City</option>
                                    </select>
                                </div>
                            </div>
                             <div class="col-md-6">
                                <div class="form-group" style="margin-bottom: 20px;">
                                    <label style="font-weight:600;">Area</label>
                                    <select name="area_id" id="area_id" class="form-control" required>
                                        <option value="">Select Area</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="form-group" style="margin-bottom: 20px;">
                            <label style="font-weight:600;">Nature of Complaint</label>
                            <input type="text" name="noc" class="form-control" placeholder="Enter nature of complaint" required>
                        </div>

                        <div class="form-group" style="margin-bottom: 20px;">
                            <label style="font-weight:600;">Complaint Details (max 2000 words)</label>
                            <textarea name="complaindetails" class="form-control" rows="5" maxlength="2000" placeholder="Describe your complaint in detail..." required></textarea>
                        </div>

                        <div class="form-group" style="margin-bottom: 30px;">
                             <label style="font-weight:600;">Complaint Related Document (if any)</label>
                            <input type="file" name="compfile" class="form-control">
                        </div>

                        <button type="submit" class="btn btn-primary btn-lg" style="width: 100%; background: linear-gradient(135deg, var(--primary-color), var(--secondary-color)); border:none;">
                            <i class="fa fa-paper-plane"></i> Submit Complaint
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    $(document).ready(function() {
        // Fetch Subcategories
        $('#category').on('change', function() {
            var catId = $(this).val();
            if(catId) {
                $.ajax({
                    url: "{{ route('get.subcategories') }}",
                    type: "POST",
                    data: {
                        catid: catId,
                        _token: '{{ csrf_token() }}'
                    },
                    dataType: "json",
                    success:function(data) {
                        $('#subcategory').empty();
                        $('#subcategory').append('<option value="">Select Subcategory</option>');
                        $.each(data, function(key, value) {
                            $('#subcategory').append('<option value="'+ value.subcategory +'">'+ value.subcategory +'</option>');
                        });
                    }
                });
            } else {
                $('#subcategory').empty();
            }
        });

        // Fetch Cities
        $('#state').on('change', function() {
            var stateId = $(this).val();
            if(stateId) {
                 $.ajax({
                    url: "{{ route('get.cities') }}",
                    type: "POST",
                    data: {
                        stateid: stateId,
                        _token: '{{ csrf_token() }}'
                    },
                    dataType: "json",
                    success:function(data) {
                        $('#city_id').empty();
                        $('#city_id').append('<option value="">Select City</option>');
                         $.each(data, function(key, value) {
                            $('#city_id').append('<option value="'+ value.id +'">'+ value.cityName +'</option>');
                        });
                    }
                });
            } else {
                 $('#city_id').empty();
            }
        });

         // Fetch Areas
        $('#city_id').on('change', function() {
            var cityId = $(this).val();
            if(cityId) {
                 $.ajax({
                    url: "{{ route('get.areas') }}",
                    type: "POST",
                    data: {
                        cityid: cityId,
                        _token: '{{ csrf_token() }}'
                    },
                    dataType: "json",
                    success:function(data) {
                        $('#area_id').empty();
                        $('#area_id').append('<option value="">Select Area</option>');
                         $.each(data, function(key, value) {
                            $('#area_id').append('<option value="'+ value.id +'">'+ value.areaName +'</option>');
                        });
                    }
                });
            } else {
                 $('#area_id').empty();
            }
        });
    });
</script>
@endsection
