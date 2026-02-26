@extends('admin.pages.home')

@section('main-content')

<div class="container-fluid">

    {{-- FORM --}}
    <div class="row">
        <div class="col-12">
            <div class="bg-white p-4 rounded shadow-sm mb-4">

                <h5 class="mb-4">
                    {{ isset($feature) ? 'Edit Feature' : 'Add Feature' }}
                </h5>

                <form method="POST"
                      action="{{ isset($feature) ? route('admin.feature.update',$feature->id) : route('admin.feature.store') }}"
                      enctype="multipart/form-data">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Title</label>
                        <input type="text" name="title" class="form-control"
                               value="{{ @$feature->title }}">
                    </div>

                    <div class="mb-3">
                        <label>Description</label>
                        <textarea name="description" class="form-control">{{ @$feature->description }}</textarea>
                    </div>

                    <div class="mb-3">
                        <label>Icon</label>
                        <input type="file" name="icon" class="form-control">

                        @if(!empty($feature->icon))
                            <img src="{{ asset('storage/'.$feature->icon) }}" width="60" class="mt-2">
                        @endif
                    </div>

                    <button class="btn btn-primary">
                        {{ isset($feature) ? 'Update' : 'Save' }}
                    </button>

                </form>

            </div>
        </div>
    </div>

    {{-- TABLE --}}
    <div class="row">
        <div class="col-12">
            <div class="bg-white p-4 rounded shadow-sm">

                <h5 class="mb-3">All Features</h5>

                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Icon</th>
                            <th>Title</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($features as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>

                            <td>
                                @if($item->icon)
                                    <img src="{{ asset('storage/'.$item->icon) }}" width="40">
                                @endif
                            </td>

                            <td>{{ $item->title }}</td>

                            <td>
                                <a href="{{ route('admin.feature.edit',$item->id) }}"
                                class="btn btn-sm btn-warning">
                                    Edit
                                </a>

                                <form action="{{ route('admin.feature.delete',$item->id) }}"
                                    method="POST"
                                    style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="btn btn-sm btn-danger">
                                        Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center">No features found</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>

            </div>
        </div>
    </div>

</div>

@endsection