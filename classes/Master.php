<?php
require_once('../config.php');
Class Master extends DBConnection {
	private $settings;
	public function __construct(){
		global $_settings;
		$this->settings = $_settings;
		parent::__construct();
	}
	public function __destruct(){
		parent::__destruct();
	}
	function capture_err(){
		if(!$this->conn->error)
			return false;
		else{
			$resp['status'] = 'failed';
			$resp['error'] = $this->conn->error;
			return json_encode($resp);
			exit;
		}
	}
	function delete_img(){
		extract($_POST);
		if(is_file($path)){
			if(unlink($path)){
				$resp['status'] = 'success';
			}else{
				$resp['status'] = 'failed';
				$resp['error'] = 'failed to delete '.$path;
			}
		}else{
			$resp['status'] = 'failed';
			$resp['error'] = 'Unkown '.$path.' path';
		}
		return json_encode($resp);
	}
	function save_requirements(){
		$this->conn->query("SELECT * from `requirements` ")->fetch_array()[0];
		
		extract($_POST);
		$data = "";
		foreach($_POST as $k =>$v){
			if(!in_array($k,array('id'))){
				if(!empty($data)) $data .=",";
				$v = $this->conn->real_escape_string($v);
				$data .= " `{$k}`='{$v}' ";
			}
		}
		$check = $this->conn->query("SELECT * FROM `requirements` where `req_name` = '{$req_name}' ".($id > 0 ? " and id != '{$id}' " : '')." ")->num_rows;
		if($check > 0){
			$resp['status'] = 'failed';
			$resp['msg'] = 'Requirements already exists.';
			return json_encode($resp);
		}
		if(empty($id)){
			$sql = "INSERT INTO `requirements` set {$data} ";
		}else{
			$sql = "UPDATE `requirements` set {$data} where id = '{$id}' ";
		}
			$save = $this->conn->query($sql);
		if($save){
			$aid = !empty($id) ? $id : $this->conn->insert_id;
			$resp['status'] = 'success';
			$resp['aid'] = $aid;

			if(empty($id))
				$resp['msg'] = "New Requirements successfully saved.";
			else
				$resp['msg'] = " Requirements successfully updated.";
			
		}else{
			$resp['status'] = 'failed';
			$resp['err'] = $this->conn->error."[{$sql}]";
		}
		if($resp['status'] == 'success')
			$this->settings->set_flashdata('success',$resp['msg']);
			return json_encode($resp);
	}
	function delete_requirements(){
		extract($_POST);
		//$del = $this->conn->query("UPDATE `office_list` set delete_flag = 1 where id = '{$id}'");
		$del = $this->conn->query("DELETE FROM `requirements` where id = '{$id}'");
		if($del){
			$resp['status'] = 'success';
			$this->settings->set_flashdata('success'," Requirements successfully deleted.");
		}else{
			$resp['status'] = 'failed';
			$resp['error'] = $this->conn->error;
		}
		return json_encode($resp);

	}
	function save_college(){
		$this->conn->query("SELECT * from `college` ")->fetch_array()[0];
		
		extract($_POST);
		$data = "";
		foreach($_POST as $k =>$v){
			if(!in_array($k,array('id'))){
				if(!empty($data)) $data .=",";
				$v = $this->conn->real_escape_string($v);
				$data .= " `{$k}`='{$v}' ";
			}
		}
		$check = $this->conn->query("SELECT * FROM `college` where `abbreviation` = '{$abbreviation}' ".($id > 0 ? " and id != '{$id}' " : '')." ")->num_rows;
		if($check > 0){
			$resp['status'] = 'failed';
			$resp['msg'] = 'College already exists.';
			return json_encode($resp);
		}
		if(empty($id)){
			$sql = "INSERT INTO `college` set {$data} ";
		}else{
			$sql = "UPDATE `college` set {$data} where id = '{$id}' ";
		}
			$save = $this->conn->query($sql);
		if($save){
			$aid = !empty($id) ? $id : $this->conn->insert_id;
			$resp['status'] = 'success';
			$resp['aid'] = $aid;

			if(empty($id))
				$resp['msg'] = "New College successfully saved.";
			else
				$resp['msg'] = " College successfully updated.";
			
		}else{
			$resp['status'] = 'failed';
			$resp['err'] = $this->conn->error."[{$sql}]";
		}
		if($resp['status'] == 'success')
			$this->settings->set_flashdata('success',$resp['msg']);
			return json_encode($resp);
	}
	function delete_college(){
		extract($_POST);
		$del = $this->conn->query("DELETE FROM `college` where id = '{$id}'");
		if($del){
			$resp['status'] = 'success';
			$this->settings->set_flashdata('success'," College successfully deleted.");
		}else{
			$resp['status'] = 'failed';
			$resp['error'] = $this->conn->error;
		}
		return json_encode($resp);

	}
	function save_department(){
		$this->conn->query("SELECT * from `department` ")->fetch_array()[0];
		
		extract($_POST);
		$data = "";
		foreach($_POST as $k =>$v){
			if(!in_array($k,array('id'))){
				if(!empty($data)) $data .=",";
				$v = $this->conn->real_escape_string($v);
				$data .= " `{$k}`='{$v}' ";
			}
		}
		$check = $this->conn->query("SELECT * FROM `department` where `dept_abbreviation` = '{$dept_abbreviation}' ".($id > 0 ? " and id != '{$id}' " : '')." ")->num_rows;
		if($check > 0){
			$resp['status'] = 'failed';
			$resp['msg'] = 'Department already exists.';
			return json_encode($resp);
		}
		if(empty($id)){
			$sql = "INSERT INTO `department` set {$data} ";
		}else{
			$sql = "UPDATE `department` set {$data} where id = '{$id}' ";
		}
			$save = $this->conn->query($sql);
		if($save){
			$aid = !empty($id) ? $id : $this->conn->insert_id;
			$resp['status'] = 'success';
			$resp['aid'] = $aid;

			if(empty($id))
				$resp['msg'] = "New Department successfully saved.";
			else
				$resp['msg'] = " Department successfully updated.";
			
		}else{
			$resp['status'] = 'failed';
			$resp['err'] = $this->conn->error."[{$sql}]";
		}
		if($resp['status'] == 'success')
			$this->settings->set_flashdata('success',$resp['msg']);
			return json_encode($resp);
	}
	function delete_department(){
		extract($_POST);
		$del = $this->conn->query("DELETE FROM `department` where id = '{$id}'");
		if($del){
			$resp['status'] = 'success';
			$this->settings->set_flashdata('success'," Department successfully deleted.");
		}else{
			$resp['status'] = 'failed';
			$resp['error'] = $this->conn->error;
		}
		return json_encode($resp);

	}
	function save_program(){
		$this->conn->query("SELECT * from `program` ")->fetch_array()[0];
		
		extract($_POST);
		$data = "";
		foreach($_POST as $k =>$v){
			if(!in_array($k,array('id'))){
				if(!empty($data)) $data .=",";
				$v = $this->conn->real_escape_string($v);
				$data .= " `{$k}`='{$v}' ";
			}
		}
		$check = $this->conn->query("SELECT * FROM `program` where `prog_abbreviation` = '{$prog_abbreviation}' ".($id > 0 ? " and id != '{$id}' " : '')." ")->num_rows;
		if($check > 0){
			$resp['status'] = 'failed';
			$resp['msg'] = 'Program already exists.';
			return json_encode($resp);
		}
		if(empty($id)){
			$sql = "INSERT INTO `program` set {$data} ";
		}else{
			$sql = "UPDATE `program` set {$data} where id = '{$id}' ";
		}
			$save = $this->conn->query($sql);
		if($save){
			$aid = !empty($id) ? $id : $this->conn->insert_id;
			$resp['status'] = 'success';
			$resp['aid'] = $aid;

			if(empty($id))
				$resp['msg'] = "New Program successfully saved.";
			else
				$resp['msg'] = " Program successfully updated.";
			
		}else{
			$resp['status'] = 'failed';
			$resp['err'] = $this->conn->error."[{$sql}]";
		}
		if($resp['status'] == 'success')
			$this->settings->set_flashdata('success',$resp['msg']);
			return json_encode($resp);
	}
	function delete_program(){
		extract($_POST);
		$del = $this->conn->query("DELETE FROM `program` where id = '{$id}'");
		if($del){
			$resp['status'] = 'success';
			$this->settings->set_flashdata('success'," Program successfully deleted.");
		}else{
			$resp['status'] = 'failed';
			$resp['error'] = $this->conn->error;
		}
		return json_encode($resp);

	}
	function save_files(){
		$this->conn->query("SELECT * from `file_list` ")->fetch_array()[0];
		
		extract($_POST);
		$data = "";
		foreach($_POST as $k =>$v){
			if(!in_array($k,array('id'))){
				if(!empty($data)) $data .=",";
				$v = $this->conn->real_escape_string($v);
				$data .= " `{$k}`='{$v}' ";
			}
		}
		//$check = $this->conn->query("SELECT * FROM `file_list` where `student_id` = '{$student_id}' and `file_name` = '{$file_name}' ".($id > 0 ? " and id != '{$id}' " : '')." ")->num_rows;
		$check_id = $this->conn->query("SELECT student_id FROM `student_info` ")->num_rows;
		$check = $this->conn->query("SELECT * FROM `file_list` where student_id = '{$student_id}' and file_name = '{$file_name}' ".($id > 0 ? " and id != '{$id}' " : '')." ")->num_rows;
		if($check_id <= 0){
			$resp['status'] = 'failed';
			$resp['msg'] = 'Student ID No. does not exist!';
			return json_encode($resp);
		}
		if($check > 0){
			$resp['status'] = 'failed';
			$resp['msg'] = 'File already exists.';
			return json_encode($resp);
		}
		if(empty($id)){
			$sql = "INSERT INTO `file_list` set {$data} ";
		}else{
			$sql = "UPDATE `file_list` set {$data} where id = '{$id}' ";
		}
			$save = $this->conn->query($sql);
		if($save){
			$aid = !empty($id) ? $id : $this->conn->insert_id;
			$resp['status'] = 'success';
			$resp['aid'] = $aid;

			if(empty($id))
				$resp['msg'] = "New File successfully saved.";
			else
				$resp['msg'] = " File successfully updated.";
			
		}else{
			$resp['status'] = 'failed';
			$resp['err'] = $this->conn->error."[{$sql}]";
		}
		if($resp['status'] == 'success')
			$this->settings->set_flashdata('success',$resp['msg']);
			return json_encode($resp);
	}
	/*function save_files(){
		$this->conn->query("SELECT * from `file_list` ")->fetch_array()[0];
		
		extract($_POST);
		$data = "";
		foreach($_POST as $k =>$v){
			if(!in_array($k,array('id'))){
				if(!empty($data)) $data .=",";
				$v = $this->conn->real_escape_string($v);
				$data .= " `{$k}`='{$v}' ";
			}
		}
		if($_FILES['upload']['tmp_name'] != ''){
			$fname = strtotime(date('y-m-d H:i')).'_'.$_FILES['upload']['name'];
			$move = move_uploaded_file($_FILES['upload']['tmp_name'],'assets/uploads/'. $fname);

			if($move){
				$file = $_FILES['upload']['name'];
				$file = explode('.',$file);
				$chk = $this->db->query("SELECT * FROM file_list where SUBSTRING_INDEX(name,' ||',1) = '".$file[0]."' and folder_id = '".$folder_id."' and file_type='".$file[1]."' ");
				if($chk->num_rows > 0){
					$file[0] = $file[0] .' ||'.($chk->num_rows);
				}
				$data = " name = '".$file[0]."' ";
				$data .= ", folder_id = '".$folder_id."' ";
				$data .= ", description = '".$description."' ";
				$data .= ", user_id = '".$_SESSION['login_id']."' ";
				$data .= ", file_type = '".$file[1]."' ";
				$data .= ", file_path = '".$fname."' ";
				if(isset($is_public) && $is_public == 'on')
				$data .= ", is_public = 1 ";
				else
				$data .= ", is_public = 0 ";

				$save = $this->db->query("INSERT INTO file_list set ".$data);
				if($save)
				return json_encode(array('status'=>1));

			}

		}
	}*/
	function delete_files(){
		extract($_POST);
		$del = $this->conn->query("DELETE FROM `file_list` where id = '{$id}'");
		if($del){
			$resp['status'] = 'success';
			$this->settings->set_flashdata('success'," File successfully deleted.");
		}else{
			$resp['status'] = 'failed';
			$resp['error'] = $this->conn->error;
		}
		return json_encode($resp);

	}
	function save_archive(){
		$this->conn->query("SELECT * from `archive` ")->fetch_array()[0];
		
		extract($_POST);
		$data = "";
		foreach($_POST as $k =>$v){
			if(!in_array($k,array('id'))){
				if(!empty($data)) $data .=",";
				$v = $this->conn->real_escape_string($v);
				$data .= " `{$k}`='{$v}' ";
			}
		}
		$check = $this->conn->query("SELECT * FROM `archive` where `req_id` = '{$req_id}' ".($id > 0 ? " and id != '{$id}' " : '')." ")->num_rows;
		if($check > 0){
			$resp['status'] = 'failed';
			$resp['msg'] = 'Archive already exists.';
			return json_encode($resp);
		}
		if(empty($id)){
			$sql = "INSERT INTO `archive` set {$data} ";
		}else{
			$sql = "UPDATE `archive` set {$data} where id = '{$id}' ";
		}
			$save = $this->conn->query($sql);
		if($save){
			$aid = !empty($id) ? $id : $this->conn->insert_id;
			$resp['status'] = 'success';
			$resp['aid'] = $aid;

			if(empty($id))
				$resp['msg'] = "New Archive successfully saved.";
			else
				$resp['msg'] = " Archive successfully updated.";
			
		}else{
			$resp['status'] = 'failed';
			$resp['err'] = $this->conn->error."[{$sql}]";
		}
		if($resp['status'] == 'success')
			$this->settings->set_flashdata('success',$resp['msg']);
			return json_encode($resp);
	}
	function delete_archive(){
		extract($_POST);
		$del = $this->conn->query("DELETE FROM `archive` where id = '{$id}'");
		if($del){
			$resp['status'] = 'success';
			$this->settings->set_flashdata('success'," Archive successfully deleted.");
		}else{
			$resp['status'] = 'failed';
			$resp['error'] = $this->conn->error;
		}
		return json_encode($resp);

	}
	function save_students(){
		$this->conn->query("SELECT * from `student_info` ")->fetch_array()[0];
		
		extract($_POST);
		$data = "";
		foreach($_POST as $k =>$v){
			if(!in_array($k,array('id'))){
				if(!empty($data)) $data .=",";
				$v = $this->conn->real_escape_string($v);
				$data .= " `{$k}`='{$v}' ";
			}
		}
		$check = $this->conn->query("SELECT * FROM `student_info` where `student_id` = '{$student_id}' ".($id > 0 ? " and id != '{$id}' " : '')." ")->num_rows;
		if($check > 0){
			$resp['status'] = 'failed';
			$resp['msg'] = 'Student ID No. already exists.';
			return json_encode($resp);
		}
		if(empty($id)){
			$sql = "INSERT INTO `student_info` set {$data} ";
		}else{
			$sql = "UPDATE `student_info` set {$data} where id = '{$id}' ";
		}
			$save = $this->conn->query($sql);
		if($save){
			$aid = !empty($id) ? $id : $this->conn->insert_id;
			$resp['status'] = 'success';
			$resp['aid'] = $aid;

			if(empty($id))
				$resp['msg'] = "New Student successfully saved.";
			else
				$resp['msg'] = " Student Details successfully updated.";
			
		}else{
			$resp['status'] = 'failed';
			$resp['err'] = $this->conn->error."[{$sql}]";
		}
		if($resp['status'] == 'success')
			$this->settings->set_flashdata('success',$resp['msg']);
			return json_encode($resp);
	}
	function delete_students(){
		extract($_POST);
		$del = $this->conn->query("DELETE FROM `student_info` where id = '{$id}'");
		if($del){
			$resp['status'] = 'success';
			$this->settings->set_flashdata('success'," Student successfully deleted.");
		}else{
			$resp['status'] = 'failed';
			$resp['error'] = $this->conn->error;
		}
		return json_encode($resp);

	}
	function delete_employee(){
		extract($_POST);
		$del = $this->conn->query("DELETE FROM `employee_list` where id = '{$id}'");
		if($del){
			$resp['status'] = 'success';
			$this->settings->set_flashdata('success'," Employee successfully deleted.");
		}else{
			$resp['status'] = 'failed';
			$resp['error'] = $this->conn->error;
		}
		return json_encode($resp);

	}
}

$Master = new Master();
$action = !isset($_GET['f']) ? 'none' : strtolower($_GET['f']);
$sysset = new SystemSettings();
switch ($action) {
	case 'delete_img':
		echo $Master->delete_img();
	break;
	case 'save_students':
		echo $Master->save_students();
	break;
	case 'delete_students':
		echo $Master->delete_students();
	break;
	case 'save_requirements':
		echo $Master->save_requirements();
	break;
	case 'delete_requirements':
		echo $Master->delete_requirements();
	break;
	case 'save_college':
		echo $Master->save_college();
	break;
	case 'delete_college':
		echo $Master->delete_college();
	break;
	case 'save_department':
		echo $Master->save_department();
	break;
	case 'delete_department':
		echo $Master->delete_department();
	break;
	case 'save_program':
		echo $Master->save_program();
	break;
	case 'delete_program':
		echo $Master->delete_program();
	break;
	case 'save_files':
		echo $Master->save_files();
	break;
	case 'delete_files':
		echo $Master->delete_files();
	break;
	case 'save_archive':
		echo $Master->save_archive();
	break;
	case 'delete_archive':
		echo $Master->delete_archive();
	break;
	case 'delete_employee':
		echo $Master->delete_employee();
	break;
	default:
		echo $sysset->index();
		break;
}