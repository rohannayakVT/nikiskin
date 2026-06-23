<?php echo form_open(base_url('admin/academics/add_edit_facility'), 'class="form-horizontal" enctype="multipart/form-data"');  ?>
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
        <label for="sid" class="col-md-5 control-label">Department<span style="color:red">*</span></label>

        <div class="col-md-12 ">
          <select name="department" class="form-control" required>
                <option value="">Select Department</option>
                  <option value="Arts" <?=$row['department']=="Arts"?"selected":"";?>>Arts</option>
                  <option value="Commerce" <?=$row['department']=="Commerce"?"selected":"";?>>Commerce</option>
                  <option value="Science" <?=$row['department']=="Science"?"selected":"";?>>Science</option>
                  <option value="PPP" <?= $row['department'] == "PPP" ? "selected" : ""; ?>>PPP (Self Financing)</option>
              </select>
        </div>
    </div>
    
    <div class="form-group">
    <label for="sid" class="col-md-5 control-label">Subject</label>

    <div class="col-md-12 ">
        <select name="subject" class="form-control">
            <option value="">Select Subject</option>

            <!-- ARTS -->
            <option value="Economics" <?= $row['subject'] == "Economics" ? "selected" : ""; ?>>Economics</option>

            <option value="Education" <?= $row['subject'] == "Education" ? "selected" : ""; ?>>Education</option>

            <option value="English" <?= $row['subject'] == "English" ? "selected" : ""; ?>>English</option>

            <option value="History" <?= $row['subject'] == "History" ? "selected" : ""; ?>>History</option>

            <option value="Hindi" <?= $row['subject'] == "Hindi" ? "selected" : ""; ?>>Hindi</option>

            <option value="Mathematics" <?= $row['subject'] == "Mathematics" ? "selected" : ""; ?>>Mathematics</option>

            <option value="Odia" <?= $row['subject'] == "Odia" ? "selected" : ""; ?>>Odia</option>

            <option value="Philosophy" <?= $row['subject'] == "Philosophy" ? "selected" : ""; ?>>Philosophy</option>

            <option value="Political Science" <?= $row['subject'] == "Political Science" ? "selected" : ""; ?>>Political Science
            </option>

            <option value="Psychology" <?= $row['subject'] == "Psychology" ? "selected" : ""; ?>>Psychology</option>

            <option value="Sanskrit" <?= $row['subject'] == "Sanskrit" ? "selected" : ""; ?>>Sanskrit</option>

            <option value="Sociology" <?= $row['subject'] == "Sociology" ? "selected" : ""; ?>>Sociology</option>


            <!-- COMMERCE -->
            <option value="Accounting" <?= $row['subject'] == "Accounting" ? "selected" : ""; ?>>Accounting</option>


            <!-- SCIENCE -->
            <option value="Botany" <?= $row['subject'] == "Botany" ? "selected" : ""; ?>>Botany</option>

            <option value="Bio-Technology" <?= $row['subject'] == "Bio-Technology" ? "selected" : ""; ?>>Bio-Technology</option>

            <option value="Chemistry" <?= $row['subject'] == "Chemistry" ? "selected" : ""; ?>>Chemistry</option>

            <option value="Computer Science" <?= $row['subject'] == "Computer Science" ? "selected" : ""; ?>>Computer Science</option>

            <option value="Physics" <?= $row['subject'] == "Physics" ? "selected" : ""; ?>>Physics</option>

            <option value="Zoology" <?= $row['subject'] == "Zoology" ? "selected" : ""; ?>>Zoology</option>


            <!-- PPP -->
            <option value="MSC" <?= $row['subject'] == "MSC" ? "selected" : ""; ?>>MSC</option>

            <option value="MBA" <?= $row['subject'] == "MBA" ? "selected" : ""; ?>>MBA</option>

            <option value="MSW" <?= $row['subject'] == "MSW" ? "selected" : ""; ?>>MSW</option>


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
              
