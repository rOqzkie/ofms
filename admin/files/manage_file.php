<?php

require_once('../../config.php');
if(isset($_GET['id']) && $_GET['id'] > 0){
    $qry = $conn->query("SELECT * from `file_list` where id = '{$_GET['id']}'");
    if($qry->num_rows > 0){
        foreach($qry->fetch_assoc() as $k => $v){
            $$k=$v;
        }
    }
}
?>
<div class="container-fluid">
	<form action="" id="file-form">
		<input type="hidden" name ="id" value="<?php echo isset($id) ? $id : '' ?>">
		<div class="form-group">
			<label for="student_id" class="control-label">Student ID No.</label>
			<input type="text" name="student_id" id="student_id" class="form-control form-control-sm rounded-0" value="<?php echo isset($student_id) ? $student_id : ''; ?>"  required/>
		</div>
		<div class="form-group">
            <label for="file_name" class="control-label">File Name</label>
                <select name="file_name" id="file_name" class="form-control form-control-sm rounded-0" required>
                    <?php 
                        $file = $conn->query("SELECT * FROM `requirements` order by `req_name` asc");
                            while($row = $file->fetch_assoc()):
                    ?>
                    <option value="<?= $row['id'] ?>"><?= ucwords($row['req_name']) ?></option>
                    <?php endwhile; ?>
                </select>
        </div>
		<div class="form-group">
			<label for="upload" class="control-label">File</label>
			<input type="file" name="upload" id="upload" accept=".pdf" class="form-control form-control-sm rounded-0" value="<?php //echo isset($file) ? $file : ''; ?>" />
		</div>
	</form>
</div>
<script>
	$(document).ready(function(){
		$('#file-form').submit(function(e){
			e.preventDefault();
            var _this = $(this)
			 $('.err-msg').remove();
			start_loader();
			$.ajax({
				url:_base_url_+"classes/Master.php?f=save_files",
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