<?php echo form_open(base_url('admin/gallery/add_edit_gallery'), 'class="form-horizontal" enctype="multipart/form-data"');  ?>
<input type="hidden" name="id" value="<?=$id;?>" >
<div class="col-md-12">
    <label  for="exampleInputName1">Title<span style="color:red">*</span></label>						
    <div class="form-group row">								
        <div class="col-sm-12">
             <input type="text" name="title" class="form-control" id="title" placeholder="" required value="<?=$row['title'];?>">
        </div>
    </div>
    </div>

    <div class="col-md-12">
    <label  for="exampleInputName1">Description<span style="color:red">*</span></label>						
    <div class="form-group row">								
        <div class="col-sm-12">
             <input type="text" name="description" class="form-control" id="description" placeholder="" required value="<?=$row['description'];?>">
        </div>
    </div>
    </div>
<div class="col-md-12 photosec">
    <label for="exampleInputName1">
        Photo <span style="color:red">*</span>
    </label>						
    <div class="form-group row">								
        <div class="col-sm-12">
            <input type="file"
                   class="formtextbox ext"
                   id="Photo"
                   name="photo"
                   style="padding:0px;"
                   onclick="Filevalidation()"
                   accept=".jpg,.jpeg,.png"
                   required>

            <p id="error1" style="display:none; color:#FF0000;">
                Invalid Image Format!
            </p>
        </div>
    </div>
</div>

<input type="submit"
       name="submit"
       value="<?= $id ? 'Update' : 'Save'; ?>"
       class="btn btn-primary pull-right">

    
 <!--<div class="form-group">-->
 <!--       <label for="sid" class="col-md-5 control-label">Category<span style="color:red">*</span></label>-->

 <!--       <div class="col-md-12 ">-->
 <!--         <select name="category" class="form-control" required>-->
 <!--               <option value="">Select Tab</option>-->

 <!--                 <option value="Chandua" <?=$row['category']=="Chandua"?"selected":"";?>>Chandua</option>-->

 <!--                 <option value="Bedsheet" <?=$row['category']=="Bedsheet"?"selected":"";?>>Bedsheet</option>-->

 <!--                 <option value="Crafting" -->
 <!--                 <?=$row['category']=="Crafting"?"selected":"";?>>Ethnic Crafting</option>-->

 <!--                 <option value="Handbag" <?=$row['category']=="Handbag"?"selected":"";?>>Handbag</option>-->
                  
 <!--                 <option value="Umbrella" <?=$row['category']=="Umbrella"?"selected":"";?>>Umbrella</option>-->

                  
 <!--             </select>-->
 <!--       </div>-->
 <!--   </div>-->
    
    
   

    
   

        
    <?php echo form_close( ); ?>
              
<script>
    function select_type(val){
        if(val=="Photo"){
            $('.photosec').show();
            $('.videosec').hide();
        } else{
            $('.photosec').hide();
            $('.videosec').show();
        }
    }
</script>