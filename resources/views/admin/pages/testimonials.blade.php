@extends('admin.pages.home')

@section('main-content')

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-7">

            <div class="card shadow-sm mb-5">
                <div class="card-body">

                    <h3 class="text-center mb-4">
                        {{ isset($testimonial->id) ? 'Edit Testimonial' : 'Add Testimonial' }}
                    </h3>

                    <form action="{{ isset($testimonial->id) 
                        ? route('admin.pages.testimonials.update', $testimonial->id) 
                        : route('admin.pages.testimonials.store') }}" 
                        method="POST">

                        @csrf

                        @if(isset($testimonial->id))
                            @method('PUT')
                        @endif

                        <div class="mb-3">
                            <label class="form-label">Client Name</label>
                            <input type="text" name="name" class="form-control"
                                placeholder="Enter client name"
                                value="{{ old('name', $testimonial->name ?? '') }}">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Title / Tag</label>
                            <input type="text" name="title" class="form-control"
                                placeholder="Example: For Flexibility"
                                value="{{ old('title', $testimonial->title ?? '') }}">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Rating</label>
                            <select name="rating" class="form-select">
                                @for($i=5; $i>=1; $i--)
                                    <option value="{{ $i }}"
                                        {{ old('rating', $testimonial->rating ?? '') == $i ? 'selected' : '' }}>
                                        {{ $i }} Star
                                    </option>
                                @endfor
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Message</label>
                            <textarea name="message" class="form-control" rows="4">{{ old('message', $testimonial->message ?? '') }}</textarea>
                        </div>
                        
                        <button type="submit" class="btn btn-primary w-100">
                            {{ isset($testimonial->id) ? 'Update Testimonial' : 'Save Testimonial' }}
                        </button>

                    </form>

                </div>
            </div>

        </div>
    </div>

    {{-- Table --}}
    <div class="row">
        <div class="col-lg-12">

            <div class="card shadow-sm">
                <div class="card-body">

                    <h4 class="mb-4">All Testimonials</h4>

                    @if(isset($testimonials) && $testimonials->count())
                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Name</th>
                                    <th>Title</th>
                                    <th>Rating</th>
                                    <th>Message</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($testimonials as $item)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $item->name }}</td>
                                        <td>{{ $item->title }}</td>
                                        <td>{{ $item->rating }} ⭐</td>
                                        <td>{{ Str::limit($item->message, 50) }}</td>
                                        <td>
                                            <a href="{{ route('admin.pages.testimonials.edit', $item->id) }}" class="btn btn-warning">Edit</a>
                                            <form action="{{ route('admin.pages.testimonials.delete', $item->id) }}" method="POST" class="d-inline-block" onsubmit="return confirm('Are you sure?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @else
                        <p class="text-center text-muted">No testimonials found.</p>
                    @endif

                </div>
            </div>

        </div>
    </div>

</div>

@endsection