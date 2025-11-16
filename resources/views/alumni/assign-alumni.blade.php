@extends('layouts.master')
@section('content')
    <div class="mt-2">
        <div class="card shadow-lg border-0 rounded-3">
            <div class="card-header">
                <div class="d-flex justify-content-between">
                    <h4>Assign Alumnis List</h4>
                    @auth
                        @if (auth()->user()->role === 'admin')
                            <a href="{{ route('user.assign') }}" class="btn btn-success">Assign User</a>
                        @endif
                    @endauth
                </div>
            </div>
            <div class="card-body p-2">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped table-hover align-middle mb-0 ">
                        <thead class="table-dark text-center">
                            <tr>
                                <th>Sl</th>
                                <th>Name</th>
                                <th>Reg Code</th>
                                <th>Department</th>
                                <th>Batch</th>
                                <th>Passing Year</th>
                                <th>Phone</th>
                                <th>Image</th>
                                <th>LinkedIn</th>
                                <th>Facebook</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($alumnis as $index => $data)
                                <tr>
                                    <td class="text-center">{{ $index + 1 }}</td>
                                    <td>{{ $data['name'] }}</td>
                                    <td>{{ $data['regcode'] }}</td>
                                    <td>{{ $data['department'] }}</td>
                                    <td>{{ $data['batch'] }}</td>
                                    <td>{{ $data['passing_year'] }}</td>
                                    <td>{{ $data['PHONE_NO'] }}</td>
                                    <td class="text-center">
                                        <img src="{{ $data['image_url'] ?? 'https://via.placeholder.com/50' }}"
                                            alt="Photo" class="rounded-circle border" width="50" height="50"
                                            style="cursor:pointer" data-toggle="modal" data-target="#imageModal"
                                            onclick="showImage('{{ $data['image_url'] }}')">
                                    </td>
                                    <td class="text-center">
                                        @if (!empty($data['LinkedIn_Link']))
                                            <a href="{{ $data['LinkedIn_Link'] }}" target="_blank"
                                                class="btn btn-outline-primary btn-sm">
                                                <i class="bi bi-linkedin"></i> View
                                            </a>
                                        @else
                                            <span class="text-muted">N/A</span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        @if (!empty($data['Facebook_Link']))
                                            <a href="{{ $data['Facebook_Link'] }}" target="_blank"
                                                class="btn btn-outline-info btn-sm">
                                                <i class="bi bi-facebook"></i> View
                                            </a>
                                        @else
                                            <span class="text-muted">N/A</span>
                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{ route('alumni.show', $data['id']) }}" class="btn btn-info">Create</a>

                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="card-footer text-center text-bold small">
                Showing {{ count($alumnis) }} Alumni
            </div>
            <div class="modal fade" id="imageModal" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content bg-transparent border-0">
                        <button type="button" class="close text-white position-absolute" style="right:10px;top:10px"
                            data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true" class="h1">&times;</span>
                        </button>
                        <img id="modalImage" src="" class="img-fluid rounded shadow" alt="Full Image">
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script>
        function showImage(src) {
            document.getElementById('modalImage').src = src;
        }
    </script>
@endsection
