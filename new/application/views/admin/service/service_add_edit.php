<?php 
echo form_open_multipart(base_url('admin/service/add_edit_service'), 
    'class="form-horizontal"');  
?>

<input type="hidden" name="id" value="<?= isset($id) ? $id : ''; ?>">

<div class="col-md-12">
    <label for="title">Title <span style="color:red">*</span></label>
    <div class="form-group row">								
        <div class="col-sm-12">
            <input type="text" name="title" class="form-control" id="title" 
                   required value="<?= isset($row['title']) ? $row['title'] : ''; ?>">
        </div>
    </div>
</div>

<div class="col-md-12">
    <label for="content">Content</label>						
    <div class="form-group row">								
        <div class="col-sm-12">
            <textarea name="content" class="form-control" id="content"><?= isset($row['content']) ? $row['content'] : ''; ?></textarea>
        </div>
    </div>
</div>

<div class="col-md-12">
    <label for="price">Price</label>						
    <div class="form-group row">								
        <div class="col-sm-12">
            <textarea name="price" class="form-control" id="price"><?= isset($row['price']) ? $row['price'] : ''; ?></textarea>
        </div>
    </div>
</div>

<div class="col-md-12">
    <label for="photo">Photo <span style="color:red">*</span></label>						
    <div class="form-group row">								
        <div class="col-sm-12">
            <input type="file" name="photo" id="photo" class="form-control"
                   accept=".jpg,.jpeg,.png">
            <p id="error1" style="display:none; color:#FF0000;">Invalid Image Format!</p>

            <?php if(!empty($row['photo'])): ?>
                <div style="margin-top:10px;">
                    <img src="<?= base_url('uploads/images/service/'.$row['photo']); ?>" 
                         width="150" alt="Existing Photo">
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<div class="col-md-12">
    <input type="submit" name="submit" 
           value="<?= isset($id) && $id ? 'Update' : 'Save'; ?>" 
           class="btn btn-primary pull-right">
</div>

<?php echo form_close(); ?>
