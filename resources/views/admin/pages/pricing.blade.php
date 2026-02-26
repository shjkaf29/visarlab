@extends('admin.pages.home')

@section('main-content')

<div class="container-fluid">

    <div class="card mb-4">
        <div class="card-body">

            <h4>{{ isset($pricing) ? 'Edit Pricing Plan' : 'Add Pricing Plan' }}</h4>

            <form method="POST" action="{{ isset($pricing) ? route('admin.pages.pricing.update', $pricing->id) : route('admin.pages.pricing.store') }}">

                @csrf
                @if(isset($pricing))
                    @method('PUT')
                @endif

                <div class="mb-3">
                    <label>Plan Name</label>
                    <input type="text" name="name" class="form-control" value="{{ $pricing->name ?? '' }}" required>
                </div>

                <div class="mb-3">
                    <label>Price</label>
                    <input type="text" name="price" class="form-control" value="{{ $pricing->price ?? '' }}" required>
                </div>

                <div class="mb-3">
                    <label>Duration</label>
                    <input type="text" name="duration" class="form-control" value="{{ $pricing->duration ?? '/month' }}" required>
                </div>

                <div class="mb-3">
                    <label>Features</label>
                        <textarea name="features" class="form-control" rows="4">
                            {{ $pricing->features ?? '' }}
                        </textarea>
                </div>

                
                <div class="mb-3">
                    <label>Button Text</label>
                    <input type="text" name="button_text" class="form-control"
                           value="{{ $pricing->button_text ?? 'Get Started Now' }}">
                </div>

                
                <div class="mb-3">
                    <label>Button Link</label>
                    <input type="text" name="button_link" class="form-control"
                           value="{{ $pricing->button_link ?? '#' }}">
                </div>

                
                <div class="mb-3">
                    <label>Display Order</label>
                    <input type="number" name="sort_order" class="form-control"
                           value="{{ $pricing->sort_order ?? 0 }}">
                </div>

                <button class="btn btn-primary w-25">
                    {{ isset($pricing) ? 'Update Plan' : 'Save Plan' }}
                </button>

            </form>

        </div>
    </div>

    
    <div class="card">
        <div class="card-body">

            <h4>All Pricing Plans</h4>

            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Price</th>
                        <th>Duration</th>
                        <th>Features</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($pricings as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $item->name }}</td>
                            <td>{{ $item->price }}</td>
                            <td>{{ $item->duration }}</td>
                            <td>{{ $item->features }}</td>
                            <td>
                                <a href="{{ route('admin.pages.pricing.edit',$item->id) }}" class="btn btn-warning btn-sm">Edit</a>
                                <form action="{{ route('admin.pages.pricing.delete',$item->id) }}"
                                      method="POST"
                                      style="display:inline-block;">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-danger btn-sm">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

        </div>
    </div>

</div>

@endsection