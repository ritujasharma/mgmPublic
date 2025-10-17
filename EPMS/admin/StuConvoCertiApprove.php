
<?php
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
$StuType = 'standalone';
$StuType = CONVO_CERTI;
$CertId = get_val("SELECT CdId FROM codes WHERE CdType='CERT_MAST' AND CdCode='CONC' LIMIT 1","CdId");
?>
<html>
<head>
<style type="text/css">
    table thead tr {
        background-color:#d8d6d4;
    }
    table thead th {
        font-size:12px;
        padding:3px !important;
        padding-left:05px !important;
    }
    table tbody td {
        font-size:12px;
        padding:2px !important;
        padding-left:05px !important;
    }
	.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: fixed;left: 0;top: 0;width: 100%;height: 100%;width: 100%;height: 100%;display: none;}
	.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
</style>
<link rel="stylesheet" href="../css/styles.css">
<script src="../js/choosen.js"></script>
</head>
<body>
<form method="post" name="ConvoApplication" id="ConvoApplication" autocomplete="off" class="form-group" enctype="multipart/form-data">
    <div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
    <div class="container-fluid">
        <div class="panel panel-default">
            <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;">
                <div class="row">
                    <div class="col-md-10">
                        <strong>Convocation Certificate Approval</strong>
                    </div>
                </div>
            </div>
            
            <div class="panel-body" style="background-color:#eeeeee;">
            	<?php if ($StuType != 'standalone') 
            	{
	            	?>
	            	<div class="col-md-2 form-group" id="DivSession">
			            <? select_session("1","","","","form-control input-sm",$disabled,'ajax_combo3("StuConvoCertiApproveSave.php","#ConvoApplication","#DivExamination","",".body_overlay","Session")',"1"); ?>
			        </div>

			        <div class="col-md-2 form-group" id="DivExamination">
			            <? select_exm_def("1","1",$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("StuConvoCertiApproveSave.php","#ConvoApplication","#DivFaculty","",".body_overlay","Examination")',"","1"); ?>
			        </div>

			        <div class="col-md-2 form-group" id="DivFaculty">
			            <? select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("StuConvoCertiApproveSave.php","#ConvoApplication","#DivCourse","",".body_overlay","Faculty")',"","","","0"); ?>
			        </div>

			        <div class="col-md-2 form-group" id="DivCourse">
			            <? select_course("","1","0","","form-control input-sm",$disabled,'ajax_combo3("StuConvoCertiApproveSave.php","#ConvoApplication","#DivCollege","",".body_overlay","Course")'); ?>
			        </div>
			        <?php if ($_SESSION['CgId']=='') { ?>
			        <div class="col-md-4 form-group" id="DivCollege">
			            <? select_college("1","","","form-control input-sm chosen",$disabled,"","",'ajax_combo3("StuConvoCertiApproveSave.php","#ConvoApplication","#DivBranch","",".body_overlay","College")'); ?>
			        </div>
			    	<?php } ?>
		    	<?php } ?>
		    	<div class="row">
                	<div class="form-group col-md-1" style="margin-top:25px;">
	                		<input class="btn btn-info btn-sm" type="button" id="btn_view" name="btn_view" value="View" style="width:100%; border-radius: 3px;" 
	                        onclick='ajax_combo3("StuConvoCertiApproveSave.php","#ConvoApplication","#ShowTbl","",".body_overlay","ShowApplication","<?php echo $CertId; ?>");' />
	                </div>
                	<div class="form-group col-md-1" style="margin-top:25px;">
	                		<input class="btn btn-success btn-sm" type="button" id="btn_save" name="btn_save" value="Approve" style="width:100%; border-radius: 3px;" 
	                        onclick='ajax_combo3("StuConvoCertiApproveSave.php","#ConvoApplication","#ajax_response","",".body_overlay","ApproveApplication");' />
	                </div>
		            <div class="form-group col-md-1">
		                <div style="margin-top:25px;">
		                    <button style="width:100%;" class="btn btn-danger btn-sm" type="button" name="BtnBack" onclick="window.location.assign('<?php echo 'stu_home.php';?>');">Back</button>
		                </div>
		            </div>
                </div>
		    </div>
		</div>
		<div class="row" id="ShowTbl" style="margin-top:25px;"> </div>

		<?php if ($StuType != 'standalone'){ ?> <div class="row" id="ShowTbl"></div> <?php } ?>
            </div>
        </div>
        <div id="ajax_response"></div>
</form>
<?php if ($StuType == 'standalone') 
{
?>
<script type="text/javascript">
	ajax_combo3("StuConvoCertiApproveSave.php","#ConvoApplication","#ShowTbl","",".body_overlay","ShowApplication","<?php echo $CertId; ?>");
</script>
<?php } ?>
<script type="text/javascript">
    $(".chosen").chosen();
</script>
</body>
</html>