@extends('admin.pages.home')

@section('main-content')

<div class="container py-5">

    <div class="row justify-content-center">
        <div class="col-lg-7">
            <div class="card shadow-sm mb-5">
                <div class="card-body">

                    <h3 class="text-center mb-4">
                        {{ isset($beneficial) ? 'Edit Beneficial Item' : 'Add Beneficials' }}
                    </h3>

                    <form action="{{ isset($beneficial) ? route('admin.pages.beneficial.update', $beneficial->id) : route('admin.pages.beneficial.store') }}" 
                        method="POST" enctype="multipart/form-data">
                        @csrf
                        @if(isset($beneficial))
                            @method('PUT')
                        @endif

                        <div class="mb-3">
                            <label class="form-label">Section Title</label>
                            <input type="text" name="section_title" class="form-control"
                                value="{{ old('section_title', @$beneficial->section_title) }}" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Item Title</label>
                            <input type="text" name="title" class="form-control"
                                value="{{ old('title', @$beneficial->title) }}" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Upload Image</label>
                            <input type="file" name="image" class="form-control">

                            @if(!empty($beneficial->image))
                                <div class="mt-2">
                                    <img src="{{ asset('storage/'.$beneficial->image) }}" width="120" alt="Image">
                                </div>
                            @endif
                        </div>

                        <button type="submit" class="btn btn-primary w-100">
                            {{ isset($beneficial) ? 'Update Beneficial Item' : 'Save Beneficial Item' }}
                        </button>

                    </form>

                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-12">

            <div class="card shadow-sm">
                <div class="card-body">

                    <h4 class="mb-4">All Beneficial Items</h4>

                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Section Title</th>
                                <th>Item Title</th>
                                <th>Image</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($beneficials as $item)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $item->section_title }}</td>
                                    <td>{{ $item->title }}</td>
                                    <td>
                                        @if($item->image)
                                            <img src="{{ asset('storage/'.$item->image) }}" width="80" alt="Image">
                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{ route('admin.pages.beneficial.edit', $item->id) }}" class="btn btn-sm btn-warning">Edit</a>

                                        <form action="{{ route('admin.pages.beneficial.delete', $item->id) }}" method="POST" class="d-inline-block" onsubmit="return confirm('Are you sure?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center text-muted">No items available.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>

</div>

@endsection