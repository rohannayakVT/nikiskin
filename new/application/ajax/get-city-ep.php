<?php
if (! empty($_POST["country_id"])) {
    
    $countryId = $_POST["country_id"];
    
      ?>
<option value="">Select Student</option>
<?php
$this->db->from('ci_student',);
$this->db->where('sid',$countryId);
$query=$this->db->get();
foreach($query->result() as $row): 
        ?>
<option value="<?php echo $row["id"]; ?>"><?php echo $row["firstname"]; ?></option>
<?php
    }
}
?>
