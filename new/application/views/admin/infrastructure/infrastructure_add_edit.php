<?php echo form_open(base_url('admin/infrastructure/add_edit_infrastructure'), 'class="form-horizontal" enctype="multipart/form-data"'); ?>
<input type="hidden" name="id" value="<?=$id;?>">

<div class="col-md-12">
    <label for="title">Title<span style="color:red">*</span></label>
    <div class="form-group row">
        <div class="col-sm-12">
            <input type="text" name="title" class="form-control" id="title" placeholder="" required value="<?=$row['title'];?>">
        </div>
    </div>
</div>

<div class="col-md-12">
    <label for="photo">Photo<span style="color:red">*</span></label>
    <div class="form-group row">
        <div class="col-sm-12">
            <input type="file" class="formtextbox ext" id="photo" name="photo" style="padding:0px;" <?=$id?'':'required';?> accept=".jpg,.jpeg,.png">
            <p id="error1" style="display:none; color:#FF0000;">Invalid Image Format!.</p>

            <?php if (!empty($row['photo'])): ?>
                <img src="<?= base_url('uploads/images/infrastructure/'.$row['photo']); ?>" width="150" height="100" style="margin-top:10px;">
            <?php endif; ?>
        </div>
    </div>
</div>

<input type="submit" name="submit" value="<?=$id?'Update':'Save';?>" class="btn btn-primary pull-right">

<?php echo form_close(); ?>