@extends('layouts.master')
@section('content')
    <style>
        .dark-mode .page-item .page-link {
            color: #fff !important;
        }
    </style>
    <section class="content" id="app">
        <div class="container-fluid">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Alumni List</h5>
                </div>
                <div class="card-body">
                    <table id="example1" class="table table-bordered table-striped" v-if="isDatatable">
                        <thead>
                            <tr>
                                <th>SL</th>
                                <th>Name</th>
                                <th>Reg Code</th>
                                <th>Department</th>
                                <th>Batch</th>
                                <th>Mobile</th>
                                <th>Image</th>
                                <th>LinkedIn</th>
                                <th>Facebook</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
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
    </section>
    <script>
        new Vue({
            el: '#app',
            data: {
                summery: [],
                table: null,
                isDatatable: false,
            },
            methods: {
                showImage(imageUrl) {
                    const modalImageElement = document.getElementById('modalImage');
                    if (modalImageElement) {
                        modalImageElement.src = imageUrl;
                    }
                },

                loadTable() {
                    const vm = this;
                    axios.get('/get-alumni')
                        .then(response => {
                            vm.summery = response.data;
                            vm.isDatatable = true;

                            vm.$nextTick(() => {
                                if (vm.table && $.fn.DataTable.isDataTable('#example1')) {
                                    vm.table.destroy();
                                    $('#example1 tbody').empty();
                                }

                                let tbody = '';
                                vm.summery.forEach((item, index) => {
                                    let phones = [];
                                    try {
                                        phones = JSON.parse(item.phone);
                                        if (!Array.isArray(phones)) phones = [phones];
                                    } catch (e) {
                                        phones = [item.phone];
                                    }

                                    let phoneStr = phones.join(', ');
                                    let linkedInCell = item.linkedin_link ?
                                        `<a href="${item.linkedin_link}" target="_blank" class="btn btn-outline-primary btn-sm">
                                                 View
                                            </a>` :
                                        `<span class="text-muted">N/A</span>`;
                                    let facebookCell = item.facebook_link ?
                                        `<a href="${item.facebook_link}" target="_blank" class="btn btn-outline-primary btn-sm">
                                                 View
                                            </a>` :
                                        `<span class="text-muted">N/A</span>`;


                                    let image = `<img 
                                            src="http://alumniportal.diu.ac/${item.avatar}"
                                            alt="Photo"
                                            class="rounded-circle border" 
                                            width="50" 
                                            height="50"
                                            style="cursor:pointer"
                                            data-toggle="modal" 
                                            data-target="#imageModal"
                                            data-img-url="http://alumniportal.diu.ac/${item.avatar}" 
                                        >`
                                    tbody += `
                                <tr>
                                    <td>${index + 1}</td>
                                    <td>${item.name}</td>
                                    <td>${item.reg_code}</td>
                                    <td>${item.department}</td>
                                    <td>${item.batch}</td>
                                    <td>${phoneStr}</td>
                                         <td class="text-center">
                                        ${image}
                                    </td>
                                    <td class="text-center">
                                        ${linkedInCell}
                                    </td>
                                     <td class="text-center">
                                        ${facebookCell}
                                    </td>
                                </tr>`;
                                });
                                $('#example1 tbody').html(tbody);

                                vm.table = $('#example1').DataTable({
                                    responsive: true,
                                    lengthChange: true,
                                    autoWidth: false,
                                    // buttons: ['copy', 'csv', 'excel', 'pdf', 'print', 'colvis']
                                });

                                vm.table.buttons().container()
                                    .appendTo('#example1_wrapper .col-md-6:eq(0)');

                                $('#example1 tbody').on('click', 'img[data-toggle="modal"]',
                            function() {
                                    const imageUrl = $(this).data('img-url');
                                    vm.showImage(imageUrl);
                                });

                            });
                        })
                        .catch(error => {
                            console.error('Error fetching data:', error);
                        });
                }
            },
            mounted() {
                this.loadTable();
            }
        });
    </script>
@endsection
