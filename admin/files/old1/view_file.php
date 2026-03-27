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
<style>
    #uni_modal .modal-footer{
        display:none;
    }
</style>
<div class="container-fluid">
	<dl>
        <dt class="text-muted">File Name</dt>
        <dd class="pl-4">
            <?php if($row['file_name'] == 1): ?>
                <span>PSA Birth Certificate</span>
            <?php elseif($row['file_name'] == 2): ?>
                <span>Form 137-A</span>
            <?php elseif($row['file_name'] == 3): ?>
                <span>Diploma</span>
            <?php elseif($row['file_name'] == 4): ?>
                <span>TOR (for Transferee)</span>
            <?php endif; ?>
        </dd>
        <dt class="text-muted">File Type</dt>
        <dd class="pl-4"><?= isset($file_type) ? $file_type : "" ?></dd>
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