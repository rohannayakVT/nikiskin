<?php echo form_open(base_url('admin/pages/edit_page'), 'class="form-horizontal" enctype="multipart/form-data"');  ?>
<input type="hidden" name="id" value="<?=$id;?>" >
<div class="col-md-12">
    <label  for="exampleInputName1">Page Name<span style="color:red">*</span></label>						
    <div class="form-group row">								
        <div class="col-sm-12">
             <input type="text" name="page_name" class="form-control" id="title" placeholder="" required value="<?=$row['page_name'];?>">
        </div>
    </div>
    </div>
    
    <div class="col-md-12">
    <label  for="exampleInputName1">Page URL<span style="color:red">*</span></label>						
    <div class="form-group row">								
        <div class="col-sm-12">
             <input type="text" name="slug" class="form-control" id="date" placeholder="" required value="<?=$row['slug'];?>" readonly>
        </div>
    </div>
    </div>
    
    <div class="form-group">
        <label for="sid" class="col-md-5 control-label">Page Type<span style="color:red">*</span></label>

        <div class="col-md-12 ">
          <select name="page_type" class="form-control" required>
                <option value="">Select Type</option>
                  <option value="Content" <?=$row['page_type']=="Content"?"selected":"";?>>Content</option>
                  <option value="Document" <?=$row['page_type']=="Document"?"selected":"";?>>Document</option>
              </select>
        </div>
    </div>
    

    

    
    <input type="submit" name="submit" value="<?=$id?'Update':'Save';?>" class="btn btn-primary pull-right">
    
    <?php echo form_close( ); ?>
              
