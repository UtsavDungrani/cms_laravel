@extends('layouts.app')

@section('title', 'ResolveX | Edit Category')

@section('content')
<div class="container" style="padding: 30px;">
    <div class="row">
        <!-- Sidebar Placeholder -->
        <div class="col-md-3">
             @include('includes.sidebar')
        </div>

        <div class="col-md-9">
             <div class="page-header" style="border-bottom: 2px solid var(--primary-color); margin-bottom: 20px;">
                <h1><i class="fa fa-edit"></i> Edit Category</h1>
            </div>

            <!-- Edit Category Form -->
            <div class="panel panel-default" style="margin-bottom: 30px; box-shadow: 0 4px 6px rgba(0,0,0,0.05);">
                <div class="panel-heading" style="background: white; padding: 15px; border-bottom: 1px solid #eee;">
                    <h3 class="panel-title" style="margin: 0;">Update Category</h3>
                </div>
                <div class="panel-body" style="padding: 20px;">
                    
                     @if($errors->any())
                        <div class="alert alert-danger">
                            {{ $errors->first() }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('admin.category.update', $category->id) }}">
                        @csrf
                        <div class="form-group" style="margin-bottom: 15px;">
                            <label>Category Name</label>
                            <input type="text" name="category" class="form-control" value="{{ $category->categoryName }}" required>
                        </div>
                        <div class="form-group" style="margin-bottom: 15px;">
                            <label>Description</label>
                            <textarea name="description" class="form-control" rows="3" required>{{ $category->categoryDescription }}</textarea>
                        </div>
                        <button type="submit" class="btn btn-primary" style="background: var(--primary-color); border:none;">Update</button>
                        <a href="{{ route('admin.category.index') }}" class="btn btn-default">Cancel</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
