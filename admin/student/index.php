<?php if($_settings->chk_flashdata('success')): ?>
<script>
	alert_toast("<?php echo $_settings->flashdata('success') ?>",'success')
</script>
<?php endif;?>
<div class="card card-outline rounded-0 card-navy">
	<div class="card-header">
		<h3 class="card-title"><b>List of Students</b></h3>
		<div class="card-tools">
			<a href="javascript:void(0)" id="create_new" class="btn btn-flat btn-primary"><span class="fas fa-plus-circle"></span>  Add New Student</a>
		</div>
	</div>
	<div class="card-body">
        <div class="container-fluid">
			<table class="table table-hover table-striped table-bordered" id="list">
				<colgroup>
					<col width="5%">
					<col width="10%">
					<col width="10%">
                    <col width="10%">
                    <col width="10%">
                    <col width="10%">
                    <col width="10%">
                    <col width="10%">
					<col width="15%">
					<col width="10%">
				</colgroup>
				<thead>
					<tr>
						<th class="text-center">#</th>
						<th>Date Created</th>
						<th>Student ID No.</th>
                        <th>Last Name</th>
                        <th>First Name</th>
                        <th>Middle Name</th>
                        <th>Program</th>
                        <th>Department</th>
						<th>Status</th>
						<th>Action</th>
					</tr>
				</thead>
				<tbody>
					<?php 
					    $i = 1;
						//$qry = $conn->query("SELECT * from `student_info` s INNER JOIN `program` p on s.p_id = p.id INNER JOIN `department` d on s.d_id = d.id order by `last_name` asc");
						//$qry = $conn->query("SELECT * from `student_info` LEFT JOIN `program` on `student_info`.p_id = `program`.id ");
						$qry = $conn->query("SELECT * from `student_info` ");
						while($row = $qry->fetch_assoc()):
					?>
						<tr>
							<td class="text-center"><?php echo $i++; ?></td>
							<td><?php echo date("Y-m-d H:i",strtotime($row['timestamp'])) ?></td>
							<td><?php echo $row['student_id'] ?></td>
                            <td><?php echo $row['last_name'] ?></td>
                            <td><?php echo $row['first_name'] ?></td>
                            <td><?php echo $row['middle_name'] ?></td>
                            <td>
								<?php if($row['p_id'] == 1): ?>
									<span>BSBA-FM</span>
								<?php elseif($row['p_id'] == 2): ?>
									<span>BSCS</span>
								<?php endif; ?>
							</td>
                            <td>
								<?php if($row['d_id'] == 1): ?>
									<span>DOL</span>
								<?php elseif($row['d_id'] == 2): ?>
									<span>DBM</span>
								<?php elseif($row['d_id'] == 3): ?>
									<span>DMNS</span>
								<?php elseif($row['d_id'] == 4): ?>
									<span>DCS</span>
								<?php endif; ?>
							</td>
							<td class="text-center">
                                <?php if($row['status'] == 1): ?>
                                    <span class="badge badge-success">Complete Requirements</span>
                                <?php else: ?>
                                    <span class="badge badge-danger">Incomplete Requirements</span>
                                <?php endif; ?>
                            </td>
							<td align="center">
								 <button type="button" class="btn btn-flat p-1 btn-default btn-sm dropdown-toggle dropdown-icon" data-toggle="dropdown">
				                  		Action
				                    <span class="sr-only">Toggle Dropdown</span>
				                  </button>
				                  <div class="dropdown-menu" role="menu">
				                    <a class="dropdown-item view_data" href="javascript:void(0)" data-id="<?php echo $row['id'] ?>"><span class="fa fa-eye text-dark"></span> View</a>
				                    <div class="dropdown-divider"></div>
				                    <a class="dropdown-item edit_data" href="javascript:void(0)" data-id="<?php echo $row['id'] ?>"><span class="fa fa-edit text-primary"></span> Edit</a>
				                    <div class="dropdown-divider"></div>
				                    <a class="dropdown-item delete_data" href="javascript:void(0)" data-id="<?php echo $row['id'] ?>"><span class="fa fa-trash text-danger"></span> Delete</a>
				                  </div>
							</td>
						</tr>
					<?php endwhile; ?>
				</tbody>
			</table>
		</div>
	</div>
</div>
<script>
	$(document).ready(function(){
		$('.delete_data').click(function(){
			_conf("Are you sure to delete this Requirement permanently?","delete_requirement",[$(this).attr('data-id')])
		})
		$('#create_new').click(function(){
			uni_modal("<i class='fa fa-plus'></i> Add New Student","student/manage_student.php")
		})
		$('.view_data').click(function(){
			uni_modal("<i class='fa fa-bars'></i> Student Details","student/view_student.php?id="+$(this).attr('data-id'))
		})
		$('.edit_data').click(function(){
			uni_modal("<i class='fa fa-edit'></i> Update Student Details","student/manage_student.php?id="+$(this).attr('data-id'))
		})
		$('.table').dataTable({
			columnDefs: [
					{ orderable: false, targets: [4] }
			],
			order:[0,'asc']
		});
		$('.dataTable td,.dataTable th').addClass('py-1 px-2 align-middle')
	})
	function delete_requirement($id){
		start_loader();
		$.ajax({
			url:_base_url_+"classes/Master.php?f=delete_requirements",
			method:"POST",
			data:{id: $id},
			dataType:"json",
			error:err=>{
				console.log(err)
				alert_toast("An error occured.",'error');
				end_loader();
			},
			success:function(resp){
				if(typeof resp== 'object' && resp.status == 'success'){
					location.reload();
				}else{
					alert_toast("An error occured.",'error');
					end_loader();
				}
			}
		})
	}
</script>