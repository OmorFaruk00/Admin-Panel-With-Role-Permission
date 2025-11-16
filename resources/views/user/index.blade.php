@extends('layouts.master')

@section('content')
<div class="card">
    <div class="card-header">
        <div class="d-flex justify-content-between">
            <h4>Users List</h4>
            @if (canRoute('user.create'))
                <a href="{{ route('user.create') }}" class="btn btn-success">Create User</a>
            @endif
        </div>
    </div>

    <div class="card-body">
        <div class="table-responsive">
            <table id="usersTable" class="table table-bordered table-striped table-hover align-middle mb-0">
                <thead class="table-dark text-center">
                    <tr>
                        <th>SL</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Designation</th>
                        <th>Image</th>
                        <th width="120px">Action</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($users as $key => $user)
                        <tr>
                            <td>{{ $key + 1 }}</td>
                            <td>{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td>{{ $user->phone }}</td>
                            <td>{{ $user->designation }}</td>
                            <td>
                                @if ($user->image)
                                    <img src="{{ asset($user->image) }}" alt="{{ $user->name }}" height="60"
                                        width="60" class="rounded">
                                @else
                                    <span>No Image</span>
                                @endif
                            </td>
                            <td>
                                @if (canRoute('user.edit'))
                                    <a href="{{ route('user.edit', $user->id) }}" class="btn btn-info btn-sm">Edit</a>
                                @endif
                                @if (canRoute('user.destroy'))
                                    <button onclick="deleteUser({{ $user->id }})" class="btn btn-danger btn-sm">
                                        Delete
                                    </button>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>

            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')

<script>
$(document).ready(function() {
    $('#usersTable').DataTable({
        responsive: true,
        autoWidth: false,
        ordering: true,
        pageLength: 10,
        dom: 'Bfrtip',
       buttons: ['copy', 'csv', 'excel', 'pdf', 'print', 'colvis']
    });
});

// Delete user
function deleteUser(id){
    if (!confirm("Are you sure you want to delete this user?")) return;

    $.ajax({
        url: "/user/" + id,
        method: "POST",
        data: {
            _token: "{{ csrf_token() }}",
            _method: "DELETE"
        },
        success: function() {
            location.reload();
        }
    });
}
</script>
@endpush
