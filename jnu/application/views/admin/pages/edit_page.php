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
   
   
    <div class="col-md-12">
    <label  for="exampleInputName1">Page Type<span style="color:red">*</span></label>						
    <div class="form-group row">								
        <div class="col-sm-12">
             <input type="text" name="slug" class="form-control" id="date" placeholder="" required value="<?=$row['page_type'];?>" readonly>
        </div>
    </div>
    </div>
    

    

    
    <input type="submit" name="submit" value="<?=$id?'Update':'Save';?>" class="btn btn-primary pull-right">
    
    <?php echo form_close( ); ?>
              
