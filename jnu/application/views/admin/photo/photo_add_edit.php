<?php echo form_open(base_url('admin/photo/add_edit_photo'), 'class="form-horizontal" enctype="multipart/form-data"');  ?>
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
    <label  for="exampleInputName1">Project Name<span style="color:red">*</span></label>						
    <div class="form-group row">								
        <div class="col-sm-12">
             <input type="text" name="project" class="form-control" id="project" placeholder="" value="<?=$row['project'];?>">
        </div>
    </div>
    </div>
    
    <div class="col-md-12">
    <label  for="exampleInputName1">Year<span style="color:red">*</span></label>						
    <div class="form-group row">								
        <div class="col-sm-12">
             <input type="text" name="year" class="form-control" id="year" placeholder="" value="<?=$row['year'];?>">
        </div>
    </div>
    </div>
    
    <div class="col-md-12">
    <label  for="exampleInputName1">Area of Opeartion<span style="color:red">*</span></label>						
    <div class="form-group row">								
        <div class="col-sm-12">
             <input type="text" name="area" class="form-control" id="area" placeholder="" value="<?=$row['area'];?>">
        </div>
    </div>
    </div>
    <!--<div class="form-group">-->
    <!--    <label for="sid" class="col-md-5 control-label">Section Type<span style="color:red">*</span></label>-->

    <!--    <div class="col-md-12 ">-->
    <!--      <select name="category" class="form-control" required onchange="select_type(this.value)">-->
    <!--            <option value="">Select Section</option>-->
    <!--              <option value="Section1" >Section-1</option>-->
    <!--              <option value="Section2" >Section-2</option>-->
    <!--          </select>-->
    <!--    </div>-->
    <!--</div>-->
    
    <!--<div class="col-md-12 descriptionsec" style="display:none;">-->
    <!--<label  for="exampleInputName1">Description</label>						-->
    <!--<div class="form-group row">								-->
    <!--    <div class="col-sm-12">-->
    <!--         <textarea name="description" class="form-control" id="description" placeholder=""><?=$row['description'];?></textarea>-->
    <!--    </div>-->
    <!--</div>-->
    <!--</div>-->
    
    
    
 
    

    
    <!--<div class="col-md-12 " >-->
    <!--    <label  for="exampleInputName1">Photo<span style="color:red">*</span></label>						-->
    <!--    <div class="form-group row">								-->
    <!--        <div class="col-sm-12">-->
    <!--            <input type="file" class="formtextbox ext" id="Photo" name="photo" style="padding:0px;" onclick="Filevalidation()"  accept=".jpg,.jpeg,.png">-->
    <!--            <p id="error1" style="display:none; color:#FF0000;">-->
    <!--                Invalid Image Format!.-->
    <!--            </p>-->
               

    <!--        </div>-->
    <!--    </div>-->
    <!--</div>-->
    

    
    <input type="submit" name="submit" value="<?=$id?'Update':'Save';?>" class="btn btn-primary pull-right">
    
    <?php echo form_close( ); ?>
    
    <script>
    function select_type(value){
        if(value=="Section1"){
            $('.descriptionsec').show();
            
        } else{
            $('.descriptionsec').hide();
            
        }
    }
</script>
              
