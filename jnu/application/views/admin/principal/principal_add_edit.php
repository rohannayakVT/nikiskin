<?php echo form_open(base_url('admin/academics/add_edit_principal'), 'class="form-horizontal" enctype="multipart/form-data"');  ?>
<input type="hidden" name="id" value="<?=$id;?>" >
<div class="col-md-12">
    <label  for="exampleInputName1">Name<span style="color:red">*</span></label>						
    <div class="form-group row">								
        <div class="col-sm-12">
             <input type="text" name="title" class="form-control" id="title" placeholder="" required value="<?=$row['title'];?>">
        </div>
    </div>
    </div>
    
    <div class="col-md-12">
    <label  for="exampleInputName1">Start Date<span style="color:red">*</span></label>						
    <div class="form-group row">								
        <div class="col-sm-12">
             <input type="text" name="start_date" class="form-control" id="date" placeholder="DD-MM-YYYY" required value="<?=$row['start_date'];?>">
        </div>
    </div>
    </div>
    
    
    <div class="col-md-12">
    <label  for="exampleInputName1">End Date<span style="color:red">*</span></label>						
    <div class="form-group row">								
        <div class="col-sm-12">
             <input type="text" name="end_date" class="form-control" id="date" placeholder="DD-MM-YYYY" required value="<?=$row['end_date'];?>">
        </div>
    </div>
    </div>
    


    
    <input type="submit" name="submit" value="<?=$id?'Update':'Save';?>" class="btn btn-primary pull-right">
    
    <?php echo form_close( ); ?>
              
