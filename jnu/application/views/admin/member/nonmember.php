<div class="content-wrapper">
  <section class="content-header">
    <h3 class="card-title non-member-title">
        <i class="fa fa-user-times"></i> Non Member List
    </h3>
</section>

<style>
.non-member-title {
    font-size: 20px;        /* Size of text */
    font-weight: 600;       /* Bold text */
    color: Black;         /* Red color for non-members */
}

.non-member-title i {
    color: #c0392b;         /* Icon color */
    font-size: 22px;        /* Icon size */
    vertical-align: middle; /* Align with text */
    margin-right: 5px;      /* Space between icon and text */
}
</style>


    <section class="content">
        <div class="card">
            <div class="card-body">
                <table id="nonMemberTable" class="table table-bordered table-striped">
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
                            <!-- <th>Username</th>
                            <th>Location</th> -->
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
function allowPermission(id) {
    if(confirm('Do you want to allow permission?')) {
        $.ajax({
            url: '<?= base_url("admin/member/allow_permission/") ?>' + id,
            type: 'POST',
            success: function(response) {
                $('#nonMemberTable').DataTable().ajax.reload();
                $('#allMemberTable').DataTable().ajax.reload();
            }
        });
    }
}

$(document).ready(function () {
    $('#nonMemberTable').DataTable({
        "ajax": "<?= base_url('admin/member/datatable_json_non'); ?>",
        "order": [],
         "scrollX": true,
        "columnDefs": [
            { "orderable": false, "targets": -1 }
        ]
    });

    $('#allMemberTable').DataTable({
        "ajax": "<?= base_url('admin/member/datatable_json_all'); ?>",
        "order": [],
        "columnDefs": [
            { "orderable": false, "targets": -1 }
        ]
    });
});
</script>
