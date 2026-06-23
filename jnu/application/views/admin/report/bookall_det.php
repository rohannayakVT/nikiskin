<!-- DataTables -->
<link rel="stylesheet" href="<?= base_url() ?>assets/plugins/datatables/dataTables.bootstrap4.css"> 
<!--formden.js communicates with FormDen server to validate fields and submit via AJAX -->
<script type="text/javascript" src="https://formden.com/static/cdn/formden.js"></script>

<!-- Special version of Bootstrap that is isolated to content wrapped in .bootstrap-iso -->
<link rel="stylesheet" href="https://formden.com/static/cdn/bootstrap-iso.css" />

<!--Font Awesome (added because you use icons in your prepend/append)-->
<link rel="stylesheet" href="https://formden.com/static/cdn/font-awesome/4.4.0/css/font-awesome.min.css" />

<!--Font Awesome (added because you use icons in your prepend/append)-->

<!-- Content Wrapper. Contains page content -->

<div class="content-wrapper bootstrap-iso">
  <section class="content">
    <!-- For Messages -->
    <?php $this->load->view('admin/includes/_messages.php') ?>
    <div class="card">
      <div class="card-header">
        <div class="d-inline-block">
          <h3 class="card-title"><i class="fa fa-list"></i>&nbsp; Book Details</h3>
        </div>
        <div class="d-inline-block float-right">
          <?php if($this->rbac->check_operation_permission('add')): ?>
            <a href="<?= base_url('admin/account/add'); ?>" class="btn btn-success"><i class="fa fa-plus"></i> <?= trans('add_account') ?></a>
          <?php endif; ?>
        </div>
      </div>
    </div>
    
    <div class="card-body">
               
            </div>
           
             <p style="color:black;font-size:25px;" align='center'> Kamala Nehru Womens College  <br>Book Details</p>
           <div class="card">
      <div class="card-header">
        <div class="d-inline-block float-left">

        </div>
        <div class="d-inline-block float-right">
          <button class="pbtn btn-primary hidden-print" onclick="jQuery('#ele1').print()"> Print this </button> 
        </div>
      </div>
    </div>
  <?php
  //echo $myinfo;
             $firt_date =$this->uri->segment(4);   
        $second_date =$this->uri->segment(5);  
      $this->db->query("SET sql_mode=(SELECT REPLACE(@@sql_mode, 'ONLY_FULL_GROUP_BY', ''));");
         $data = $this->db
     ->query("SELECT *, COUNT(id) AS total FROM ci_issue where order_date BETWEEN '$firt_date' AND '$second_date'")
     ->row();
      $book_id=$data->book_id;
      $dataa = $this->db
     ->query("SELECT *, COUNT(book_copies) AS total_book FROM ci_book ")
     ->row();
               
               
                 $data_staff = $this->db
     ->query("SELECT *, COUNT(id) AS total_issue FROM ci_staffissue where order_date BETWEEN '$firt_date' AND '$second_date'")
     ->row();  
?>
   	<div class="card-body" id="ele1">

				<div class="row">

					<div class="col-md-12">

						<table class="table table-bordered">
					<tbody>

							  <tr>

								<td colspan="2" align="center"><img src="http://knwclib.in/adminlite/assets/img/f52ae0051a9a2e0a7490d7753968128e.png" class="img-fluid" /></td>

							  </tr>

							 <tr>

								<td>Total Books</td>

								<td><?php echo $dataa->total_book;?></td>

							  </tr>
							   <tr>

								<td>Total Issue(Staff)</td>

								<td><?php echo $data_staff->total_issue;?></td>

							  </tr>
							   <tr>

								<td>Total Issue(Student)</td>

								<td><?php echo $data->total;?></td>

							  </tr>

							  
						</table>

						
                     
					

							<table class="table table-bordered">

									<thead>
									     <tr>

								<td colspan="9" align="center"><strong>All Book Report </strong></td>

							  </tr>
	<?php $query=$this->db->query('SELECT * FROM `ci_book`  where id="$book_id"
');
	   $result = $query->result_array();
	   print_r($result);
	   foreach ($result as $k => $v) {
	       ?>
                        
                       
            <tr>
              <th>#Sl No</th>
              <th><?php echo $v['book_name'];?></th>
			  
            </tr>
             <?php } ?>
          </thead>
          <tbody>
                      
              <tr>
                <th>1</th>
              
                </tr>
                
                </tbody>

									</table>		

								

							

					</div>

				</div>

			</div>
  </section>  
</div>
<script src="<?= base_url() ?>assets/plugins/datatables/jquery.dataTables.js"></script>
<script src="<?= base_url() ?>assets/plugins/datatables/dataTables.bootstrap4.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/js/bootstrap-datepicker.min.js"></script>
<script src="https://www.jqueryscript.net/demo/jQuery-Plugin-To-Print-Any-Part-Of-Your-Page-Print/jQuery.print.js"></script> 

<script type='text/javascript'>
            //<![CDATA[
            $(function() {
                $("#ele2").find('.print-link').on('click', function() {
                    //Print ele2 with default options
                    $.print("#ele2");
                });

                $("#ele4").find('button').on('click', function() {
                    //Print ele4 with custom options
                    $("#ele4").print({
                        //Use Global styles
                        globalStyles : false,

                        //Add link with attrbute media=print
                        mediaPrint : false,

                        //Custom stylesheet
                        stylesheet : "http://fonts.googleapis.com/css?family=Inconsolata",

                        //Print in a hidden iframe
                        iframe : false,

                        //Don't print this
                        noPrintSelector : ".avoid-this",

                        //Add this on top
                        append : "Free jQuery Plugins!!!<br/>",

                        //Add this at bottom
                        prepend : "<br/>jQueryScript.net!"
                    });
                });

                // Fork https://github.com/sathvikp/jQuery.print for the full list of options
            });
            //]]>

        </script>
