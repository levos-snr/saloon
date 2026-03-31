@extends('layouts.app')

@section('title', 'Manage Items')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-12">
            <h1>Item Management</h1>
            <a href="{{ route('admin.items.add') }}" class="btn btn-primary mb-3">Add New Item</a>
            <hr>
            
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Item Name</th>
                            <th>Brand</th>
                            <th>Category</th>
                            <th>Price (₹)</th>
                            <th>Stock</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($items as $item)
                            <tr>
                                <td>{{ $item->Item_id }}</td>
                                <td>{{ $item->Item_name }}</td>
                                <td>{{ $item->brand->Brand_name ?? 'N/A' }}</td>
                                <td>{{ $item->category->Item_Cat_name ?? 'N/A' }}</td>
                                <td>{{ $item->Item_price }}</td>
                                <td>
                                    <span class="badge {{ $item->Item_stock > 10 ? 'badge-success' : 'badge-warning' }}">
                                        {{ $item->Item_stock }}
                                    </span>
                                </td>
                                <td>
                                    @if($item->status == 1)
                                        <span class="badge badge-success">Active</span>
                                    @else
                                        <span class="badge badge-danger">Inactive</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('admin.items.edit', $item->Item_id) }}" class="btn btn-sm btn-warning">Edit</a>
                                    <form method="POST" action="{{ route('admin.items.delete', $item->Item_id) }}" style="display:inline;" onsubmit="return confirm('Are you sure?');">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-danger">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center">No items found</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{ $items->links() }}
        </div>
    </div>
</div>
@endsection
