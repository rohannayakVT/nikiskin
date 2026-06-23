<style>
.card{
    margin-top: -30px;
}
.annual-member-title {
    font-size: 20px;
    font-weight: 600;
    color: black;
}
.annual-member-title i {
    color: #27ae60;
    font-size: 22px;
    margin-right: 5px;
}
</style>

<!-- DataTables CSS -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">

<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>

<!-- DataTables JS -->
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>

<div class="content-wrapper">
    <section class="content-header">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h3 class="annual-member-title">
                <i class="fa fa-calendar"></i> Annual Members List
            </h3>

            <!-- Export CSV Button -->
            <a href="<?= base_url('admin/member/export_annual_members'); ?>"
               class="btn btn-success">
                Export All Columns (Excel)
            </a>
        </div>
    </section>

    <section class="content">
        <div class="card">
            <div class="card-body">

                <table id="annualMembersTable" class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>SL No</th>
                            <th>Profile Photo</th>
                            <th>Full Name</th>
                            <th>Contact</th>
                            <th>Email</th>
                            <th>Password</th>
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
    $('#annualMembersTable').DataTable({
        processing: true,
        serverSide: false,
        ajax: "<?= base_url('admin/member/datatable_json_annual'); ?>",
        order: [],
        scrollX: true,
        columnDefs: [
            { orderable: false, targets: 10 }
        ]
    });
});
</script>
