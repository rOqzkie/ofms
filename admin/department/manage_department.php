<?php

require_once('../../config.php');
if(isset($_GET['id']) && $_GET['id'] > 0){
    $qry = $conn->query("SELECT * from `department` where id = '{$_GET['id']}'");
    if($qry->num_rows > 0){
        foreach($qry->fetch_assoc() as $k => $v){
            $$k=$v;
        }
    }
}
?>
<div class="container-fluid">
	<form action="" id="department-form">
		<input type="hidden" name ="id" value="<?php echo isset($id) ? $id : '' ?>">
		<div class="form-group">
			<label for="dept_abbreviation" class="control-label">Abbreviation</label>
			<input type="text" name="dept_abbreviation" id="dept_abbreviation" class="form-control form-control-sm rounded-0" value="<?php echo isset($dept_abbreviation) ? $dept_abbreviation : ''; ?>"  required/>
		</div>
		<div class="form-group">
			<label for="dept_description" class="control-label">Department Name</label>
			<input type="text" name="dept_description" id="dept_description" class="form-control form-control-sm rounded-0" value="<?php echo isset($dept_description) ? $dept_description : ''; ?>"  required/>
		</div>
		<div class="form-group">
			<label for="c_id" class="control-label">College Name</label>
                <select name="c_id" id="c_id" class="form-control form-control-sm rounded-0" required>
                    <?php 
                        $college = $conn->query("SELECT * FROM `college` order by `abbreviation` asc");
                            while($row = $college->fetch_assoc()):
                    ?>
                    <option value="<?= $row['id'] ?>"><?= ucwords($row['abbreviation']) ?></option>
                    <?php endwhile; ?>
                </select>
		</div>
		<div class="form-group">
			<label for="status" class="control-label">Status</label>
			<select name="status" id="status" class="form-control form-control-sm rounded-0" required>
			<option value="1" <?php echo isset($status) && $status == 1 ? 'selected' : '' ?>>Active</option>
			<option value="0" <?php echo isset($status) && $status == 0 ? 'selected' : '' ?>>Inactive</option>
			</select>
		</div>
	</form>
</div>
<script>
	$(document).ready(function(){
		$('#department-form').submit(function(e){
			e.preventDefault();
            var _this = $(this)
			 $('.err-msg').remove();
			start_loader();
			$.ajax({
				url:_base_url_+"classes/Master.php?f=save_department",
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