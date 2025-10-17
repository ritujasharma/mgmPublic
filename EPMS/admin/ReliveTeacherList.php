<?php
ini_set("display_errors","0");
require_once("../shared/config.php");
require_once("../shared/funclib/func_chklogs.php");
$fact_login=$_SESSION['froleid'];
$scrut_login=$_SESSION['scroleid'];
$hod_login=$_SESSION['hroleid'];
require_once("../shared/funclib/func_fetch.php");
require_once("../shared/funclib/func_combobox.php");
require_once("../shared/table_config.php");
require_once("../shared/header_menu2.php");
require_once("../shared/combo.php");
require_once("form_post.php");
$m_fac=$_SESSION['fac_id'];
$m_fac=explode(',',$m_fac);
if($sel_faculty==""){$m_sel_course="";}
$session_cgid=$_SESSION['CgId'];
?>
<!DOCTYPE html>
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
<script>
$(document).ready(function(){
  $("#myInput").on("keyup", function() {
    var value = $(this).val().toLowerCase();
    $("#myTable tr").filter(function() {
      $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
    });
  });
});
</script>
</head>
<body oncontextmenu="return false">
<form name="exam_list" method="post" autocomplete="off">
	<div class="container-fluid">
        <div class="panel panel-default">
            <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;">
                <div class="row">
                    <div class="form-group col-md-9" style="margin-bottom:0px;">
                        <strong>Relieved Teachers List</strong>
                    </div>
					<div class="form-group col-md-3" style="margin-bottom:0px;text-align:right;">
						<input style="height:22px;width:150px;" id="myInput" type="text" placeholder="Enter To Search...">
						<a href="list_teacher.php" class="btn btn-danger btn-xs" >Back</a>
					</div>
                </div>
            </div>
            <div class="panel-body" style="background-color:#eeeeee;">
                <table id="myTable" class="table table-hover table-bordered">
					<thead>
						<tr>
							<th style="padding: 2px;text-align:center;">No</th>
							<th style="padding: 2px; padding-left:5px;">Full Name</th>
							<th style="padding: 2px; padding-left:5px;">Mobile No.</th>
							<th style="padding: 2px; padding-left:5px;">Email Id</th>
							<th style="padding: 2px;text-align:center;">View Profile</th>
							<!--<th style="padding: 2px;text-align:center;" width="10%">Add Teaching Experience</th>-->
						</tr>
					</thead>
					<tbody>
					<?
						if ($_SESSION['CgId']) {
							$sql_get="select TId from TeacherStatusTrack where PrevCgId='$session_cgid' and TStatTyp='1'";
							$Arr_fetch=fexecute($sql_get);
							while ($tdata=farray_fetch($Arr_fetch)) 
							{
								//extract($tdata);
								$TId[]=$tdata['TId'];
							}
							$condition=" Tid in( '" . implode($TId, "', '") . "' ) ";
						}else{
							$condition=" IsRelieved='1'";
						}
						$m_count=0;
						$SqlTeacherProfile="select * from TeacherProfile where $condition order by FullName";
						$ResTeacherProfile=fexecute($SqlTeacherProfile);
						while ($Data=farray_fetch($ResTeacherProfile))
						{
							$m_count++;
							extract($Data);
					?>
						<tr style="font-size: 13px;">
							<td style="padding:2px;padding-top: 5px;text-align:center;"> <?php echo $m_count;?></td>
							<td style="padding:2px; padding-left:5px;"><?php echo $FullName." ".$MiddleName." ".$LastName;?></td>
							<td style="padding:2px; padding-left:5px;"><?php echo $Mobile;?></td>
							<td style="padding:2px; padding-left:5px;"><?php echo $EmailId;?></td>
							<td style="padding:2px;text-align:center;"><a href='teacher_profile.php?mode=edit&TId=<?echo base64_encode($TId);?>&TeacherId=<?echo base64_encode($TeacherId);?>&Rel=1'><i class="fa fa-pencil-square" aria-hidden="true" style="color:black;font-size:18px;"></i></a></td>
						</tr>
					<? 
						} 
						if($m_count==0){
					?>
						<tr style="font-size: 13px;">
							<td colspan="5" style="padding:2px;padding-top: 5px;text-align:center; color:red;">No Records Found...!</td>
						</tr>
					<?
						}			
					?>
					</tbody>
				</table>
            </div>
        </div>
    </div>
</form>
<?php include("../shared/footer.php");?>
</body>
</html>