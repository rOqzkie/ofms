<?php

require_once('../../config.php');
if(isset($_GET['id']) && $_GET['id'] > 0){
    $qry = $conn->query("SELECT * from `student_info` where id = '{$_GET['id']}'");
    if($qry->num_rows > 0){
        foreach($qry->fetch_assoc() as $k => $v){
            $$k=$v;
        }
    }
}
?>
<div class="container-fluid">
	<form action="" id="student-form">
		<input type="hidden" name ="id" value="<?php echo isset($id) ? $id : '' ?>">
		<div class="form-group">
			<label for="student_id" class="control-label">Student ID No.</label>
			<input type="text" name="student_id" id="student_id" class="form-control form-control-sm rounded-0" value="<?php echo isset($student_id) ? $student_id : ''; ?>"  required/>
		</div>
		<div class="form-group">
			<label for="first_name" class="control-label">First Name</label>
			<input type="text" name="first_name" id="first_name" class="form-control form-control-sm rounded-0" value="<?php echo isset($first_name) ? $first_name : ''; ?>"  required/>
		</div>
		<div class="form-group">
			<label for="middle_name" class="control-label">Middle Name</label>
			<input type="text" name="middle_name" id="middle_name" class="form-control form-control-sm rounded-0" value="<?php echo isset($middle_name) ? $middle_name : ''; ?>"  required/>
		</div>
		<div class="form-group">
			<label for="last_name" class="control-label">Last Name</label>
			<input type="text" name="last_name" id="last_name" class="form-control form-control-sm rounded-0" value="<?php echo isset($last_name) ? $last_name : ''; ?>"  required/>
		</div>
		<div class="form-group">
			<label for="extension" class="control-label">Extension</label>
			<input type="text" name="extension" id="extension" class="form-control form-control-sm rounded-0" value="<?php echo isset($extension) ? $extension : ''; ?>"  required/>
		</div>
		<div class="form-group">
			<label for="p_id" class="control-label">Program</label>
                <select name="p_id" id="p_id" class="form-control form-control-sm rounded-0" required>
                    <?php 
                        $program = $conn->query("SELECT * FROM `program` order by `prog_abbreviation` asc");
                            while($row = $program->fetch_assoc()):
                    ?>
                    <option value="<?= $row['id'] ?>"><?= ucwords($row['prog_abbreviation']) ?></option>
                    <?php endwhile; ?>
                </select>
		</div>
		<div class="form-group">
			<label for="d_id" class="control-label">Department</label>
                <select name="d_id" id="d_id" class="form-control form-control-sm rounded-0" required>
                    <?php 
                        $department = $conn->query("SELECT * FROM `department` order by `dept_abbreviation` asc");
                            while($row = $department->fetch_assoc()):
                    ?>
                    <option value="<?= $row['id'] ?>"><?= ucwords($row['dept_abbreviation']) ?></option>
                    <?php endwhile; ?>
                </select>
		</div>
		<div class="form-group">
			<label for="status" class="control-label">Status</label>
			<select name="status" id="status" class="form-control form-control-sm rounded-0" required>
			    <option value="0" <?php echo isset($status) && $status == 0 ? 'selected' : '' ?>>Incomplete Requirements</option>
			    <option value="1" <?php echo isset($status) && $status == 1 ? 'selected' : '' ?>>Complete Requirements</option>
			</select>
		</div>
	</form>
</div>
<script>
	$(document).ready(function(){
		$('#student-form').submit(function(e){
			e.preventDefault();
            var _this = $(this)
			 $('.err-msg').remove();
			start_loader();
			$.ajax({
				url:_base_url_+"classes/Master.php?f=save_students",
				data: new FormData($(this)[0]),
                cache: false,
                contentType: false,
                processData: false,
                method: 'POST',
                type: 'POST',
                dataType: 'json',
				error:err=>{
					console.log(err)
					alert_toast("An error occured",'error');
					end_loader();
				},
				success:function(resp){
					if(typeof resp =='object' && resp.status == 'success'){
						location.reload()
					}else if(resp.status == 'failed' && !!resp.msg){
                        var el = $('<div>')
                            el.addClass("alert alert-danger err-msg").text(resp.msg)
                            _this.prepend(el)
                            el.show('slow')
                            $("html, body, .modal").scrollTop(0)
                            end_loader()
                    }else{
						alert_toast("An error occured",'error');
						end_loader();
                        console.log(resp)
					}
				}
			})
		})

	})
</script>