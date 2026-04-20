@extends('items.layout')

@section('content')
<div class="card mt-5">
    <h2 class="card-header">Car Fleet Listing</h2>
    <div class="card-body">

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="d-flex justify-content-end mb-3">
            <a class="btn btn-success btn-sm" href="{{ route('items.create') }}">
                <i class="fa fa-plus"></i> Add New Vehicle
            </a>
        </div>

        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>Product</th>
                    <th>Category</th>
                    <th>Quantity</th>
                    <th>Price (per day)</th>
                    <th width="220px">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($items as $item)
                    <tr>
                        <td>{{ $item->product }}</td>
                        <td>{{ $item->categoryRel?->name ?? $item->category }}</td>
                        <td>{{ $item->quantity }}</td>
                        <td>{{ $item->price }}</td>
                        <td>
                            <a class="btn btn-info btn-sm" href="{{ route('items.show', $item) }}">Show</a>
                            <a class="btn btn-primary btn-sm" href="{{ route('items.edit', $item) }}">Edit</a>
                            <form action="{{ route('items.destroy', $item) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm"
                                    onclick="return confirm('Are you sure you want to delete this vehicle?')">
                                    Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5">There are no vehicles.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        {!! $items->links() !!}

    </div>
</div>
@endsection