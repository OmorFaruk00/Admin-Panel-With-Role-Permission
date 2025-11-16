@extends('layouts.master')

@section('content')
    <div class="container mt-4">
        <div class="d-flex justify-content-between">
            <h2>Roles</h2>

            <button class="btn btn-info mb-3" data-toggle="modal" data-target="#roleModal" onclick="openCreateModal()">Add
                Role</button>
        </div>

        <table class="table table-bordered" id="rolesTable">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Role Name</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($roles as $role)
                    <tr id="roleRow{{ $role->id }}">
                        <td>{{ $loop->index + 1 }}</td>
                        <td class="roleName">{{ $role->name }}</td>
                        <td>
                            <button class="btn btn-sm btn-warning" data-toggle="modal" data-target="#roleModal"
                                onclick="openEditModal({{ $role->id }}, '{{ $role->name }}')">Edit</button>
                            <button class="btn btn-sm btn-danger" onclick="deleteRole({{ $role->id }})">Delete</button>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Modal -->
    <div class="modal fade" id="roleModal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <form id="roleForm">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="modalTitle">Add Role</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span>&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        @csrf
                        <input type="text" name="name" id="roleName" class="form-control" placeholder="Role Name"
                            required>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary" id="modalSubmit">Save</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        let currentRoleId = null;

        function openCreateModal() {
            currentRoleId = null;
            $('#modalTitle').text("Add Role");
            $('#roleName').val("");
            $('#roleForm').attr('action', "{{ route('setting.roles.store') }}");
        }

        function openEditModal(id, name) {
            currentRoleId = id;
            $('#modalTitle').text("Edit Role");
            $('#roleName').val(name);
            $('#roleForm').attr('action', "/setting/roles/" + id);
        }

        $('#roleForm').submit(function(e) {
            e.preventDefault();

            let form = $(this);
            let url = form.attr('action');
            let data = form.serialize();

            if (currentRoleId) {
                data += '&_method=PUT';
            }

            $.ajax({
                url: url,
                method: 'POST',
                data: data,
                success: function(response) {
                    if (currentRoleId) {
                        let row = $('#roleRow' + currentRoleId);
                        row.find('.roleName').text(response.name);
                    } else {
                        let id = response.id;
                        let name = response.name;
                        $('#rolesTable tbody').append(`
                    <tr id="roleRow${id}">
                        <td>${id}</td>
                        <td class="roleName">${name}</td>
                        <td>
                            <button class="btn btn-sm btn-warning" data-toggle="modal" data-target="#roleModal" onclick="openEditModal(${id}, '${name}')">Edit</button>
                            <button class="btn btn-sm btn-danger" onclick="deleteRole(${id})">Delete</button>
                        </td>
                    </tr>
                `);
                    }
                    $('#roleModal').modal('hide');
                },
                error: function(xhr) {
                    alert(xhr.responseJSON?.errors?.name[0] || 'Something went wrong');
                }
            });
        });

        function deleteRole(id) {
            if (!confirm("Are you sure want to delete this role?")) return;

            $.ajax({
                url: "/setting/roles/" + id,
                method: 'POST',
                data: {
                    _method: 'DELETE',
                    _token: '{{ csrf_token() }}'
                },
                success: function(response) {
                    $('#roleRow' + id).remove();
                },
                error: function() {
                    alert('Failed to delete role.');
                }
            });
        }
    </script>
@endpush
