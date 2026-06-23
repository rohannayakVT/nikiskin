<?php echo form_open(base_url('admin/academics/add_edit_tc1'), 'class="form-horizontal" enctype="multipart/form-data"');  ?>
<input type="hidden" name="id" value="<?=$id;?>" >

<!-- <div class="col-md-12">
    <label  for="exampleInputName1">SL NO<span style="color:red">*</span></label>						
    <div class="form-group row">								
        <div class="col-sm-12">
             <input type="text" name="sln" class="form-control" id="sln" placeholder="" required value="<?=$row['sln'];?>">
        </div>
    </div>
    </div> -->


 <div class="col-md-12">
    <label  for="exampleInputName1">Class<span style="color:red">*</span></label>						
    <div class="form-group row">								
        <div class="col-sm-12">
             <input type="text" name="class" class="form-control" id="class" placeholder="" required value="<?=$row['class'];?>">
        </div>
    </div>
    </div>

    <div class="col-md-12">
    <label  for="exampleInputName1">Admission<span style="color:red">*</span></label>						
    <div class="form-group row">								
        <div class="col-sm-12">
             <input type="text" name="admission" class="form-control" id="admission" placeholder="" required value="<?=$row['admission'];?>">
        </div>
    </div>
    </div>

<div class="col-md-12">
    <label  for="exampleInputName1">Name<span style="color:red">*</span></label>						
    <div class="form-group row">								
        <div class="col-sm-12">
             <input type="text" name="name" class="form-control" id="name" placeholder="" required value="<?=$row['name'];?>">
        </div>
    </div>
    </div>

    <div class="col-md-12">
    <label  for="exampleInputName1">TC NO<span style="color:red">*</span></label>						
    <div class="form-group row">								
        <div class="col-sm-12">
             <input type="text" name="tcn" class="form-control" id="tcn" placeholder="" required value="<?=$row['tcn'];?>">
        </div>
    </div>
    </div>

     
    

    
   
    
    <div class="col-md-12">
        <label  for="exampleInputName1">Document<span style="color:red">*</span></label>						
        <div class="form-group row">								
            <div class="col-sm-12">
                <input type="file" class="formtextbox ext" id="Photo" name="document" style="padding:0px;"  <?=$id?'':'required';?>>
                <p id="error1" style="display:none; color:#FF0000;">
                    Invalid Image Format!.
                </p>
               

            </div>
        </div>
    </div>
    
    <input type="submit" name="submit" value="<?=$id?'Update':'Save';?>" class="btn btn-primary pull-right">
    
    <?php echo form_close( ); ?>
              
