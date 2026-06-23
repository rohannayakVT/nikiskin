<?php echo form_open(base_url('admin/academics/add_edit_tc4'), 'class="form-horizontal" enctype="multipart/form-data"');  ?>
<input type="hidden" name="id" value="<?=$id;?>" >

 

<div class="col-md-12">
    <label  for="exampleInputName1">Name<span style="color:red">*</span></label>						
    <div class="form-group row">								
        <div class="col-sm-12">
             <input type="text" name="name" class="form-control" id="name" placeholder="" required value="<?=$row['name'];?>">
        </div>
    </div>
    </div>

    <div class="col-md-12">
    <label  for="exampleInputName1">Name 1<span style="color:red">*</span></label>						
    <div class="form-group row">								
        <div class="col-sm-12">
             <input type="text" name="name1" class="form-control" id="name1" placeholder="" required value="<?=$row['name1'];?>">
        </div>
    </div>
    </div>

    <div class="col-md-12">
    <label  for="exampleInputName1">Name 2<span style="color:red">*</span></label>						
    <div class="form-group row">								
        <div class="col-sm-12">
             <input type="text" name="name2" class="form-control" id="name2" placeholder="" required value="<?=$row['name2'];?>">
        </div>
    </div>
    </div>

     
    

    
   
    
   
    
    <input type="submit" name="submit" value="<?=$id?'Update':'Save';?>" class="btn btn-primary pull-right">
    
    <?php echo form_close( ); ?>
              
