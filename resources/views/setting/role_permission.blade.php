@extends('layouts.master')
@section('content')

    <form id="accessControlForm" method="POST" action="javaScript:;">
        <div class="card mx-auto mb-3">
            <div class="card-header">Create Role</div>
            <div class="card-body">
                <div class="form-group focused">
                    <label for="role_id">Role Name *</label>
                    <select class="custom-select select" id="role_id" name="role_id">
                        <option selected value="">Select One</option>
                        @if (!empty($roles))
                            @foreach ($roles as $role)
                                <option value="{{ $role->id }}">{{ $role->name }}</option>
                            @endforeach
                        @endif
                    </select>
                    <small id="role_id_help" class="form-text text-danger">&nbsp;</small>
                </div>
                <button type="submit" class="btn btn-info btn-sm">Save</button>
            </div>
        </div>

        @if (!empty($permissions->original))
            @foreach ($permissions->original as $group_key => $group_value)
                <div class="card mx-auto mb-3">
                    <div class="card-header">
                        <div class="custom-control custom-checkbox">
                            <input type="checkbox" class="custom-control-input" id="{{ $group_key }}">
                            <label class="custom-control-label text-capitalize"
                                for="{{ $group_key }}">{{ str_replace('_', ' ', $group_key) }}</label>
                        </div>
                    </div>
                    <div class="card-body">
                        @foreach ($group_value as $key => $value)
                            <div class="custom-control custom-checkbox custom-control-inline">
                                <input type="checkbox" class="custom-control-input {{ $group_key }}" name="permissions[]"
                                    value="{{ $group_key . '.' . $value }}" id="{{ $group_key . '.' . $value }}">
                                <label class="custom-control-label text-capitalize"
                                    for="{{ $group_key . '.' . $value }}">{{ str_replace('_', ' ', $value) }}</label>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach
        @endif
    </form>


@endsection

@push('scripts')
    <script type="text/javascript">
        $(document).ready(function() {
            $("#accessControlForm").validate({
                errorElement: 'span',
                errorPlacement: function(error, element) {
                    $(".form-text").html("&nbsp;");
                    $("#" + $(element).attr("name") + "_help").html(error);
                },
                submitHandler: function() {
                    axios.post('/setting/assign-role-permission', $('#accessControlForm').serialize())
                        .then(function(response) {
                            $(".form-text").html("&nbsp;");
                            toastr.success('Permission saved.');
                        })
                        .catch(function(error) {
                            $(".form-text").html("&nbsp;");
                            $.each(error.response.data, function(index, value) {
                                $("#" + index + "_help").html(value[0]);
                            });
                            toastr.error(error.response.data.error);
                        });
                }
            });
            $("#role_id").change(function() {
                var id = $(this).val();

                axios.get('/setting/get-role-permission/' + id)
                    .then(function(response) {

                        $('input[type="checkbox"]').prop("checked", false);

                        var permissions = response.data.permissions;

                        // Parse string to array if needed
                        if (typeof permissions === 'string') {
                            permissions = JSON.parse(permissions);
                        }

                        // Loop and check checkboxes
                        permissions.forEach(function(value) {
                            var escapedId = value.replace(
                                /([!"#$%&\'()*+,.\/:;<=>?@[\\\]^`{|}~])/g, "\\$1");
                        var mainId = value.split('.')[0].replace(
                            /([!"#$%&\'()*+,.\/:;<=>?@[\\\]^`{|}~])/g, "\\$1");

                            $('input[id="' + escapedId + '"]').prop("checked", true);
                            $('input[id="' + mainId + '"]').prop("checked", true);
                        });
                    })
                    .catch(function(error) {
                        console.error('Error fetching role permissions:', error);
                    });
            });




            $('input[type="checkbox"]').click(function() {

                var id = $(this).attr("id");
                var split = id.split('.');

                if (split.length == 1) {
                    if ($(this).prop('checked')) {
                        $('.' + id + '').prop("checked", true);
                    } else {
                        $('.' + id + '').prop("checked", false);
                    }
                } else {
                    $('#' + split[0] + '').prop("checked", true);
                }
            })
        })
    </script>
@endpush
