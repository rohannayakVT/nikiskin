<!-- DataTables CSS -->
<link rel="stylesheet"
      href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">

<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>

<!-- DataTables JS -->
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>

<div class="content-wrapper">

    <!-- HEADER -->
    <section class="content-header">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h3 class="card-title non-member-title">
                <i class="fa fa-users"></i> All Member List
            </h3>

            <!-- EXPORT CSV -->
            <a href="<?= base_url('admin/member/export_all_members'); ?>"
               class="btn btn-success">
                Export All Columns (Excel)
            </a>
        </div>
    </section>

    <!-- TITLE STYLE -->
    <style>
        .non-member-title {
            font-size: 20px;
            font-weight: 600;
            color: black;
        }
        .non-member-title i {
            color: #27ae60;
            font-size: 22px;
            vertical-align: middle;
            margin-right: 5px;
        }
    </style>

    <!-- CONTENT -->
    <section class="content">
        <div class="card">
            <div class="card-body">

                <table id="allMemberTable" class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>SL No</th>
                            <th>Profile Photo</th>
                            <th>Full Name</th>
                            <th>Contact</th>
                            <th>Email</th>
                            <th>School</th>
                            <th>Centre</th>
                            <th>Year of Passing</th>
                            <th>Degree</th>
                            <th>Membership Type</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>

            </div>
        </div>
    </section>

</div>

<script>
$(document).ready(function () {
    $('#allMemberTable').DataTable({
        processing: true,
        ajax: "<?= base_url('admin/member/datatable_json_all'); ?>",
        order: [],
        scrollX: true,
        columnDefs: [
            { orderable: false, targets: -1 } // Action column
        ]
    });
});
</script>
