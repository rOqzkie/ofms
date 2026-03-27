<?php

require_once('../../config.php');
if(isset($_GET['id']) && $_GET['id'] > 0){
    $qry = $conn->query("SELECT * from `program` where id = '{$_GET['id']}'");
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
        <dt class="text-muted">Abbreviation</dt>
        <dd class="pl-4"><?= isset($prog_abbreviation) ? $prog_abbreviation : "" ?></dd>
        <dt class="text-muted">Program Name</dt>
        <dd class="pl-4"><?= isset($prog_description) ? $prog_description : "" ?></dd>
        <dt class="text-muted">Department Name</dt>
        <dd class="pl-4">
            <?php if($d_id == 1): ?>
                <span>DOL</span>
            <?php elseif($d_id == 2): ?>
                <span>DBM</span>
            <?php elseif($d_id == 3): ?>
                <span>DCS</span>
            <?php elseif($d_id == 4): ?>
                <span>DGTT</span>
			<?php elseif($d_id == 5): ?>
                <span>DHM</span>
            <?php endif; ?>
        </dd>
        <dt class="text-muted">College Name</dt>
        <dd class="pl-4">
            <?php if($c_id == 2): ?>
                <span>CAS</span>
            <?php elseif($c_id == 3): ?>
                <span>CBM</span>
            <?php elseif($c_id == 4): ?>
                <span>CET</span>
            <?php elseif($c_id == 5): ?>
                <span>CITE</span>
			<?php elseif($c_id == 6): ?>
                <span>CTE</span>
            <?php endif; ?>
        </dd>
        <dt class="text-muted">Status</dt>
        <dd class="pl-4">
            <?php if($status == 1): ?>
                <span class="badge badge-navy bg-gradient-navy px-3 rounded-pill">Active</span>
            <?php else: ?>
                <span class="badge badge-light bg-gradient-light border text-dark px-3 rounded-pill">Inactive</span>
            <?php endif; ?>
        </dd>
    </dl>
    <div class="clear-fix my-3"></div>
    <div class="text-right">
        <button class="btn btn-sm btn-dark bg-gradient-dark btn-flat" type="button" data-dismiss="modal"><i class="fa fa-times"></i> Close</button>
    </div>
</div>