<?php echo form_open(base_url('admin/commitee/add_edit_commitee'), 'class="form-horizontal" enctype="multipart/form-data"');  ?>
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
        <label for="sid" class="col-md-5 control-label">Page<span style="color:red">*</span></label>

        <div class="col-md-12 ">
          <select name="page" class="form-control" required>
                <option value="">Select Page</option>
                  <option value="Admission" <?=$row['page']=="Admission"?"selected":"";?>>Admission</option>
                  <option value="College Development Commitee" <?=$row['page']=="College Development Commitee"?"selected":"";?>>College Development Commitee</option>
                  <option value="Examination Committee" <?=$row['page']=="Examination Committee"?"selected":"";?>>Examination Committee</option>
                  <option value="Empowerment of Minority Cell" <?=$row['page']=="Empowerment of Minority Cell"?"selected":"";?>>Empowerment of Minority Cell</option>
                  <option value="Finance Committee (Accounts)" <?=$row['page']=="Finance Committee (Accounts)"?"selected":"";?>>Finance Committee (Accounts)</option>
                  <option value="Legal Committee" <?=$row['page']=="Legal Committee"?"selected":"";?>>Legal Committee</option>
                  <option value="Library Committee" <?=$row['page']=="Library Committee"?"selected":"";?>>Library Committee</option>
                  <option value="Purchase Committee" <?=$row['page']=="Purchase Committee"?"selected":"";?>>Purchase Committee</option>
                  <option value="Institutional Development Committee" <?=$row['page']=="Institutional Development Committee"?"selected":"";?>>Institutional Development Committee</option>
                  <option value="Students grievance redreS5dI CE'II" <?=$row['page']=="Students grievance redreS5dI CE`II"?"selected":"";?>>Students grievance redreS5dI CE'II</option>
                  <option value="Scholarship" <?=$row['page']=="Scholarship"?"selected":"";?>>Scholarship</option>
              </select>
        </div>
    </div>
    
    
    
    <div class="form-group">
        <label for="sid" class="col-md-5 control-label">Department</label>

        <div class="col-md-12 ">
          <select name="department" class="form-control">
                <option value="">Select Department</option>
                  <option value="Economics" <?=$row['department']=="Economics"?"selected":"";?>>Economics</option>
                  <option value="English" <?=$row['department']=="English"?"selected":"";?>>English</option>
                  <option value="History" <?=$row['department']=="History"?"selected":"";?>>History</option>
                  <option value="Odia" <?=$row['department']=="Odia"?"selected":"";?>>Odia</option>
                  <option value="Political Science" <?=$row['department']=="Political Science"?"selected":"";?>>Political Science</option>
                  <option value="Botany" <?=$row['department']=="Botany"?"selected":"";?>>Botany</option>
                  <option value="Chemistry" <?=$row['department']=="Chemistry"?"selected":"";?>>Chemistry</option>
                  <option value="Mathematics" <?=$row['department']=="Mathematics"?"selected":"";?>>Mathematics</option>
                  <option value="Physics" <?=$row['department']=="Physics"?"selected":"";?>>Physics</option>
                  <option value="Zoology" <?=$row['department']=="Zoology"?"selected":"";?>>Zoology</option>
              </select>
        </div>
    </div>
    

    
    <input type="submit" name="submit" value="<?=$id?'Update':'Save';?>" class="btn btn-primary pull-right">
    
    <?php echo form_close( ); ?>
              
