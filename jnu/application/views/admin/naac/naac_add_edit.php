<?php echo form_open(base_url('admin/naac/add_edit_naac'), 'class="form-horizontal" enctype="multipart/form-data"');  ?>
<input type="hidden" name="id" value="<?=$id;?>" >
<div class="col-md-12">
    <label  for="exampleInputName1">Title<span style="color:red">*</span></label>						
    <div class="form-group row">								
        <div class="col-sm-12">
             <input type="text" name="title" class="form-control" id="title" placeholder="" required value="<?=$row['title'];?>">
        </div>
    </div>
    </div>
    
 <div class="form-group">
        <label for="sid" class="col-md-5 control-label">Category<span style="color:red">*</span></label>

        <div class="col-md-12 ">
          <select name="category" class="form-control" required onchange="change_category(this.value)">
                <option value="">Select Category</option>
                <option value="Accreditations" <?=$row['category']=="Accreditations"?"selected":"";?>>Accreditations</option>

                  <option value="IQAC" <?=$row['category']=="IQAC"?"selected":"";?>>IQAC</option>


                  <option value="AQAR" <?=$row['category']=="AQAR"?"selected":"";?>>AQAR</option>

                  <option value="IIQA" <?=$row['category']=="IIQA"?"selected":"";?>>IIQA</option>

                  <option value="SSR" <?=$row['category']=="SSR"?"selected":"";?>>SSR</option>

                  <option value="AUDIT" <?=$row['category']=="AUDIT"?"selected":"";?>>AUDIT</option>
                                  
                  <option value="AISHE" <?=$row['category']=="AISHE"?"selected":"";?>>AISHE</option>
                  
              </select>
        </div>
    </div>
    
    <div class="form-group subcategory">
        <label for="sid" class="col-md-5 control-label">Sub category</label>

        <div class="col-md-12 ">
          <select name="sub_category" class="form-control" id="sub_category">
                  <?php
                  if($id){
                  ?>
                <option value="">Select Sub category</option>

               <?php } if($row['category']=="IQAC") { ?>   
               <option value="Meeting" <?=$row['sub_category']=="Meeting"?"selected":"";?> >IQAC Meeting</option>

               <option value="Members" <?=$row['sub_category']=="Members"?"selected":"";?>>IQAC Members</option>

               <option value="Information" <?=$row['sub_category']=="Information"?"selected":"";?>>IQAC Information</option>


               <?php } if($row['category']=="SSR") { ?>   
               <option value="Criteria-1" <?=$row['sub_category']=="Criteria-1"?"selected":"";?>>Criteria-1</option>
    	        <option value="Criteria-2" <?=$row['sub_category']=="Criteria-2"?"selected":"";?>>Criteria-2</option>
    	        <option value="Criteria-3" <?=$row['sub_category']=="Criteria-3"?"selected":"";?>>Criteria-3</option>
    	        <option value="Criteria-4" <?=$row['sub_category']=="Criteria-4"?"selected":"";?>>Criteria-4</option>
    	        <option value="Criteria-5" <?=$row['sub_category']=="Criteria-5"?"selected":"";?>>Criteria-5</option>
    	        <option value="Criteria-6" <?=$row['sub_category']=="Criteria-6"?"selected":"";?>>Criteria-6</option>
    	        <option value="Criteria-7" <?=$row['sub_category']=="Criteria-7"?"selected":"";?>>Criteria-7</option>
                <option value="Extended Profile" <?=$row['sub_category']=="Extended Profile"?"selected":"";?>>Extended Profile</option>


                <?php } if($row['category']=="AUDIT") { ?>   
               <option value="Academic Audit" <?=$row['sub_category']=="Academic Audit"?"selected":"";?> >Academic Audit</option>

               <option value="Finance Audit" <?=$row['sub_category']=="Finance Audit"?"selected":"";?>>Finance Audit</option>

               <option value="Green Audit" <?=$row['sub_category']=="Green Audit"?"selected":"";?>>Green Audit</option>

               <option value="Gender Audit" <?=$row['sub_category']=="Gender Audit"?"selected":"";?>>Gender Audit</option>










               <?php } ?>

                



              </select>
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
              
