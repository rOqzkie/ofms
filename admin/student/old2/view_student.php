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
<style>
    #uni_modal .modal-footer{
        display:none;
    }
</style>
<div class="container-fluid">
	<dl>
        <dt class="text-muted">Student ID No.</dt>
        <dd class="pl-4"><?= isset($student_id) ? $student_id : "" ?></dd>
        <dt class="text-muted">First Name</dt>
        <dd class="pl-4"><?= isset($first_name) ? $first_name : "" ?></dd>
        <dt class="text-muted">Middle Name</dt>
        <dd class="pl-4"><?= isset($middle_name) ? $middle_name : "None" ?></dd>
        <dt class="text-muted">Last Name</dt>
        <dd class="pl-4"><?= isset($last_name) ? $last_name : "" ?></dd>
        <dt class="text-muted">Extension</dt>
        <dd class="pl-4"><?= isset($extension) ? $extension : "None" ?></dd>
        <!--
        <dt class="text-muted">Status</dt>
        <dd class="pl-4">
            <?php if($status == 1): ?>
                <span class="badge badge-navy bg-gradient-navy px-3 rounded-pill">Complete Requirements</span>
            <?php else: ?>
                <span class="badge badge-light bg-gradient-light border text-dark px-3 rounded-pill">Incomplete Requirements</span>
            <?php endif; ?>
        </dd>
            -->
    </dl>
    <div class="clear-fix my-3"></div>
    <div class="text-right">
        <button class="btn btn-sm btn-dark bg-gradient-dark btn-flat" type="button" data-dismiss="modal"><i class="fa fa-times"></i> Close</button>
    </div>
</div>