@extends('layouts.master')
@section('content')
    <div id="app" class="col-lg-8 col-md-10 col-sm-12 mx-auto mt-4">

        <div class="card">
            <div class="card-header">
                <h4>Assign Alumni to Users</h4>
            </div>
            <div class="card-body">
                <table class="table table-bordered table-hover">
                    <thead class="thead-dark">
                        <tr>
                            <th>
                                <label>
                                    <input type="checkbox" v-model="selectAll" @change="toggleAll">
                                    <span class="pl-2"> Select All</span>
                                </label>
                            </th>
                            <th>Name</th>
                            <th>Pending Assign</th>
                            <th>Assign</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="user in filteredUsers" :key="user.id">
                            <td class="">
                                <input type="checkbox" v-model="selectedUsers" :value="user.id">
                            </td>
                            <td v-text="user.name"></td>
                            <td v-text="user.pending_assign"></td>
                            <td>
                                <input type="text" v-model="assign[user.id]" class="form-control"
                                    placeholder="Enter value">
                            </td>
                        </tr>
                    </tbody>
                </table>

            </div>
            <div class="card-footer">
                <button class="btn btn-info" @click="submitData" :disabled="!selectedUsers.length">
                    Submit
                </button>

            </div>
        </div>



    </div>


    <script>
        new Vue({
            el: '#app',
            data: {
                users: {!! json_encode($users) !!},
                selectedUsers: [],
                assign: {},
                selectAll: false,
            },

            mounted() {
                // Set default value 50 for all users
                this.users.forEach(u => {
                    this.$set(this.assign, u.id, 50);
                });
            },
            computed: {
                filteredUsers() {
                    return this.users;
                }
            },

            methods: {
                toggleAll() {
                    if (this.selectAll) {
                        this.selectedUsers = this.users.map(u => u.id);
                    } else {
                        this.selectedUsers = [];
                    }
                },
                async submitData() {
                    const payload = this.selectedUsers.map(id => ({
                        user_id: id,
                        assign_value: this.assign[id] || ''
                    }));
                    console.log(payload);

                      try {
                        const response = await axios.post('/user-assign-alumni', { users: payload });

                        toastr.success('User Created Successfully');
                        this.selectedUsers = [];
                        this.selectAll = false;
                        window.location.reload();
                      } catch (error) {
                        toastr.success('Something went wrong!');
                      }
                }
            },
           
        });
    </script>
@endsection
