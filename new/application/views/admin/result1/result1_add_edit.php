<?php echo form_open(base_url('admin/examination/add_edit_result1'), 'class="form-horizontal" enctype="multipart/form-data"');  ?>
<input type="hidden" name="id" value="<?=$id;?>" >
<div class="col-md-12">
    <label  for="exampleInputName1">Year<span style="color:red">*</span></label>						
    <div class="form-group row">								
        <div class="col-sm-12">
             <input type="text" name="year" class="form-control" id="year" placeholder="" required value="<?=$row['year'];?>">
        </div>
    </div>
    </div>


    <div class="col-md-12">
    <label  for="exampleInputName1">Registered Student<span style="color:red">*</span></label>						
    <div class="form-group row">								
        <div class="col-sm-12">
             <input type="text" name="std" class="form-control" id="std" placeholder="" required value="<?=$row['std'];?>">
        </div>
    </div>
    </div>


     <div class="col-md-12">
    <label  for="exampleInputName1">Student Passed<span style="color:red">*</span></label>						
    <div class="form-group row">								
        <div class="col-sm-12">
             <input type="text" name="passed" class="form-control" id="passed" placeholder="" required value="<?=$row['passed'];?>">
        </div>
    </div>
    </div>


    <div class="col-md-12">
    <label  for="exampleInputName1">Pass Percentage<span style="color:red">*</span></label>						
    <div class="form-group row">								
        <div class="col-sm-12">
             <input type="text" name="percentage" class="form-control" id="percentage" placeholder="" required value="<?=$row['percentage'];?>">
        </div>
    </div>
    </div>

     <div class="col-md-12">
    <label  for="exampleInputName1">Remarks<span style="color:red">*</span></label>						
    <div class="form-group row">								
        <div class="col-sm-12">
             <input type="text" name="remark" class="form-control" id="remark" placeholder="" required value="<?=$row['remark'];?>">
        </div>
    </div>
    </div>





    
    

    
   
    
    <!-- <div class="col-md-12">
        <label  for="exampleInputName1">Document<span style="color:red">*</span></label>						
        <div class="form-group row">								
            <div class="col-sm-12">
                <input type="file" class="formtextbox ext" id="Photo" name="document" style="padding:0px;"  <?=$id?'':'required';?>>
                <p id="error1" style="display:none; color:#FF0000;">
                    Invalid Image Format!.
                </p>
               

            </div>
        </div>
    </div> -->
    
    <input type="submit" name="submit" value="<?=$id?'Update':'Save';?>" class="btn btn-primary pull-right">
    
    <?php echo form_close( ); ?>
              
