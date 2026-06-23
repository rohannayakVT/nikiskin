<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
// -----------------------------------------------------------------------------
// Get Language by ID
function get_lang_name_by_id($id)
{
    $ci = & get_instance();
    $ci->db->where('id',$id);
    return $ci->db->get('ci_language')->row_array()['name'];
}

// -----------------------------------------------------------------------------
// Get Language Short Code
function get_lang_short_code($id)
{
    $ci = & get_instance();
    $ci->db->where('id',$id);
    return $ci->db->get('ci_language')->row_array()['short_name'];
}

// -----------------------------------------------------------------------------
// Get Language List
function get_language_list()
{
    $ci = & get_instance();
    $ci->db->where('status',1);
    return $ci->db->get('ci_language')->result_array();
}

// -----------------------------------------------------------------------------
// Get country list
function get_country_list()
{
    $ci = & get_instance();
    return $ci->db->get('ci_countries')->result_array();
}

// -----------------------------------------------------------------------------
// Get country name by ID
function get_country_name($id)
{
    $ci = & get_instance();
    return $ci->db->get_where('ci_countries', array('id' => $id))->row_array()['name'];
}

// -----------------------------------------------------------------------------
// Get City ID by Name
function get_country_id($title)
{
    $ci = & get_instance();
    return $ci->db->get_where('ci_countries', array('slug' => $title))->row_array()['id'];
}

// -----------------------------------------------------------------------------
// Get country slug
function get_country_slug($id)
{
    $ci = & get_instance();
    return $ci->db->get_where('ci_countries', array('id' => $id))->row_array()['slug'];
}

// -----------------------------------------------------------------------------
// Get country's states
function get_country_states($country_id)
{
    $ci = & get_instance();
    return $ci->db->select('*')->where('country_id',$country_id)->get('ci_states')->result_array();
}

// -----------------------------------------------------------------------------
// Get state's cities
function get_state_cities($state_id)
{
    $ci = & get_instance();
    return $ci->db->select('*')->where('state_id',$state_id)->get('ci_cities')->result_array();
}

// Get state name by ID
function get_state_name($id)
{
    $ci = & get_instance();
    return $ci->db->get_where('ci_states', array('id' => $id))->row_array()['name'];
}

// -----------------------------------------------------------------------------
// Get city name by ID
function get_city_name($id)
{
    $ci = & get_instance();
    return $ci->db->get_where('ci_cities', array('id' => $id))->row_array()['name'];
}

// -----------------------------------------------------------------------------
// Get city ID by title
function get_city_slug($id)
{
    $ci = & get_instance();
    return $ci->db->get_where('ci_cities', array('id' => $id))->row_array()['slug'];
}

// Get Stream name by ID
function get_stream_name($id)
{
    $ci = & get_instance();
    return $ci->db->get_where('ci_stream', array('id' => $id))->row_array()['stream_name'];
}
// Get Stream name by ID
function get_class_name($id)
{
    $ci = & get_instance();
    return $ci->db->get_where('ci_clasection', array('id' => $id))->row_array()['name'];
}

// Get Rack name by ID
function get_rack_name($id)
{
    $ci = & get_instance();
    return $ci->db->get_where('ci_rack', array('id' => $id))->row_array()['rack_name'];
}

// Get Student name by ID
function get_book_name($id)
{
    $ci = & get_instance();
    return $ci->db->get_where('ci_book', array('id' => $id))->row_array()['book_name'];
}
// Get Department name by ID
function get_department_name($id)
{
    $ci = & get_instance();
    return $ci->db->get_where('ci_department', array('id' => $id))->row_array()['name'];
}
// Get Department name by ID
function get_subject_name($id)
{
    $ci = & get_instance();
    return $ci->db->get_where('ci_subject', array('id' => $id))->row_array()['name'];
}

// Get Student name by ID
function get_student_name($id)
{
    $ci = & get_instance();
    return $ci->db->get_where('ci_student', array('id' => $id))->row_array()['firstname'];
}

// Get Student name by ID
function get_staff_name($id)
{
    $ci = & get_instance();
    return $ci->db->get_where('ci_staff', array('id' => $id))->row_array()['staff_fname'];
}
// Get Student name by ID
function get_dept_name($id)
{
    $ci = & get_instance();
    return $ci->db->get_where('ci_department', array('id' => $id))->row_array()['name'];
}
// Get Student name by ID
function get_student_roll($id)
{
    $ci = & get_instance();
    return $ci->db->get_where('ci_student', array('id' => $id))->row_array()['roll_no'];
}

// Get Student name by ID
function get_barcode_name($id)
{
    $ci = & get_instance();
    return $ci->db->get_where('ci_book', array('id' => $id))->row_array()['barcode_image'];
}

// Get Student name by ID
function get_accs_name($id)
{
    $ci = & get_instance();
    return $ci->db->get_where('ci_book', array('id' => $id))->row_array()['book_accs'];
}



/**
 * Generic function which returns the translation of input label in currently loaded language of user
 * @param $string
 * @return mixed
 */
function trans($string)
{
    $ci =& get_instance();
    return $ci->lang->line($string);
}

function get_visitors(){
    $ci =& get_instance();
    
    $query = $ci->db->query("SELECT amount from visitors")->row_array();
    
    return sprintf("%03d", $query['amount']);
}