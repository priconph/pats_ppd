@php $layout = 'layouts.admin_layout'; @endphp

@auth
    @extends($layout)

    @section('title', 'Defects')

    @section('content_page')

        <style type="text/css">
            .hidden_scanner_input{
                position: absolute;
                opacity: 0;
            }
            textarea{
                resize: none;
            }

            #colDevice, #colMaterialProcess{
                transition: .5s;
            }
        </style>

        <!-- Content Wrapper. Contains page content -->
        <div class="content-wrapper">
            <!-- Content Header (Page header) -->
            <section class="content-header">
                <div class="container-fluid">
                    <div class="row mb-2">
                        <div class="col-sm-6">
                            <h1>First Molding Devices(For the First Molding History)</h1>
                        </div>
                        <div class="col-sm-6">
                            <ol class="breadcrumb float-sm-right">
                                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a>
                                </li>
                                <li class="breadcrumb-item active">First Molding Devices</li>
                            </ol>
                        </div>
                    </div>
                </div><!-- /.container-fluid -->
            </section>

            <!-- Main content -->
            <section class="content">
                <div class="container-fluid">
                    <div class="row">
                        <!-- left column -->
                        <div class="col-sm-12">
                            <!-- general form elements -->
                            <div class="card card-dark">
                                <div class="card-header">
                                    <h3 class="card-title">First Molding Devices Module</h3>
                                </div>

                                <!-- Start Page Content -->
                                <div class="card-body">
                                    <div style="float: right;">
                                        {{-- <button class="btn btn-dark" data-bs-toggle="modal"
                                            data-bs-target="#modalAddDefects" id="btnShowAddDevic"><i
                                                class="fa fa-initial-icon"></i> Add Defect</button> --}}
                                    </div> <br><br>
                                    <div class="table-responsive">
                                        <!-- style="max-height: 600px; overflow-y: auto;" -->
                                        <table id="tblDefectsInfo" class="table table-sm table-bordered table-striped table-hover"
                                            style="width: 100%;">
                                            <thead>
                                                <tr>
                                                    <th>Action</th>
                                                    <th>Status</th>
                                                    <th>First Molding Devices</th>
                                                    <th>Contact Name</th>
                                                    <th>Std Cycle Time</th>
                                                    <th>Maintenance Cycle</th>
                                                </tr>
                                            </thead>
                                        </table>
                                    </div>
                                </div>
                                <!-- !-- End Page Content -->

                            </div>
                            <!-- /.card -->
                        </div>
                    </div>
                    <!-- /.row -->
                </div><!-- /.container-fluid -->
            </section>
            <!-- /.content -->
        </div>
        <!-- /.content-wrapper -->

        <!-- MODALS -->
        {{-- * ADD Module --}}
        <div class="modal fade" id="modalAddDefects">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title"><i class="fa fa-plus"></i> First Molding</h4>
                        <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <form id="formDefects" autocomplete="off">
                        @csrf
                        <div class="modal-body">
                            <div class="row">
                                <div class="col-sm-12">
                                    <input type="hidden" id="first_molding_devices_id" name="first_molding_devices_id">

                                    <div class="form-group">
                                        <label>Device</label>
                                        <input type="text" class="form-control" name="device_name" id="device_name">
                                    </div>

                                     <div class="form-group">
                                        <label>Contact Name</label>
                                        <input type="text" class="form-control" name="contact_name" id="contact_name">
                                    </div>
                                     <div class="form-group">
                                        <label>Contact Name</label>
                                        <input type="text" class="form-control" name="std_cycle_time" id="std_cycle_time">
                                    </div>
                                     <div class="form-group">
                                        <label>Contact Name</label>
                                        <input type="text" class="form-control" name="maintenance_cycle" id="maintenance_cycle">
                                    </div>

                                </div>
                            </div>
                        </div>
                        <div class="modal-footer justify-content-between">
                            <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
                            <button type="submit" id="btnProcess" class="btn btn-dark"><i
                                    class="fa fa-check"></i> Save</button>
                        </div>
                    </form>
                </div>
                <!-- /.modal-content -->
            </div>
            <!-- /.modal-dialog -->
        </div>
        <!-- /.modal -->

    @endsection

    @section('js_content')
        <script type="text/javascript">
            $(document).ready(function () {

                let datatableProcesss;
                let datatableStation;

                datatableProcesss = $("#tblDefectsInfo").DataTable({
                    "processing" : true,
                    "serverSide" : true,
                    "ajax" : {
                        url: "view_first_molding_devices",
                    },
                    fixedHeader: true,
                    "columns":[

                        { "data" : "action", orderable:false, searchable:false },
                        { "data" : "status" },
                        { "data" : "device_name" },
                        { "data" : "contact_name" },
                        { "data" : "std_cycle_time" },
                        { "data" : "maintenance_cycle" },
                    ],
                });
                console.log($(document).on('.btnEdit'));

                $(document).on('click','.btnEdit', function () {
                    let first_molding_devices_id = $(this).attr('data-id');
                    $('#modalAddDefects').modal('show');
                    $.ajax({
                        type: "GET",
                        url: "get_first_molding_device",
                        data: {
                            first_molding_devices_id : first_molding_devices_id
                        },
                        dataType: "json",
                        success: function (response) {
                            console.log(response.device_name);

                            $('#first_molding_devices_id').val(response.id);
                            $('#device_name').val(response.device_name);
                            $('#contact_name').val(response.contact_name);
                            $('#std_cycle_time').val(response.std_cycle_time);
                            $('#maintenance_cycle').val(response.maintenance_cycle);
                            
                        }
                    });

                    
                });


                $('#formDefects').submit(function (e) {
                    e.preventDefault();
                    console.log('true');
                    $.ajax({
                        type: "POST",
                        url: "save_first_molding_device",
                        data: $(this).serialize(),
                        dataType: "json",
                        success: function (response) {
                            Swal.fire(
                                'Success!',
                                response.message,
                                'success'
                            )
                            $('#modalAddDefects').modal('hide');
                            datatableProcesss.draw();
                            $('#formDefects')[0].reset();
                        }
                    });
                });

            });

        </script>
    @endsection
@endauth

