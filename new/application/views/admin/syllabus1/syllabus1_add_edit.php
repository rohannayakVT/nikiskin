<?php echo form_open(base_url('admin/academics/add_edit_syllabus1'), 'class="form-horizontal" enctype="multipart/form-data"');  ?>
<input type="hidden" name="id" value="<?=$id;?>" >
<div class="col-md-12">
    <label  for="exampleInputName1">Board<span style="color:red">*</span></label>						
    <div class="form-group row">								
        <div class="col-sm-12">
             <input type="text" name="board" class="form-control" id="board" placeholder="" required value="<?=$row['board'];?>">
        </div>
    </div>
    </div>

    <div class="col-md-12">
    <label  for="exampleInputName1">Subject Code<span style="color:red">*</span></label>						
    <div class="form-group row">								
        <div class="col-sm-12">
             <input type="text" name="code" class="form-control" id="code" placeholder="" required value="<?=$row['code'];?>">
        </div>
    </div>
    </div>

     <div class="col-md-12">
    <label  for="exampleInputName1">Subject<span style="color:red">*</span></label>						
    <div class="form-group row">								
        <div class="col-sm-12">
             <input type="text" name="subject" class="form-control" id="subject" placeholder="" required value="<?=$row['subject'];?>">
        </div>
    </div>
    </div>

     <!-- <div class="col-md-12">
    <label  for="exampleInputName1">DATE OF ISSUE<span style="color:red">*</span></label>						
    <div class="form-group row">								
        <div class="col-sm-12">
             <input type="text" name="doi" class="form-control" id="doi" placeholder="" required value="<?=$row['doi'];?>">
        </div>
    </div>
    </div> -->

    
    
   
    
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
              
