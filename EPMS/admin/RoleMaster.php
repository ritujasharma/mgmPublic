<?php
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
$CgId=$_SESSION['CgId'];
$CfFcId=$_SESSION['CfFcId'];
/*$ShowStudListFunc='ajax_combo3("AssignBlockStudSave.php","#AssignBlock","#TdCollege","",".body_overlay","Course1")';
if($_SESSION['CgId']!="")
{
    $ShowStudListFunc='ajax_combo3("AssignBlockStudSave.php","#AssignBlock","#TdBranch","",".body_overlay","Course2")';
}*/
?>
<!DOCTYPE html>
<html>
<head>
<style>
table thead tr {
        background-color:#d8d6d4;
    }
    table thead tr th {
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
	
label { font-size:12px; }
</style>
<script type="text/javascript">
function PrintAtnd()
{
    document.StudAttend.action="AssignBlockPrint.php";
    document.getElementById("RoleMaster").submit();
}
</script>
</head>
<body>
<div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
<form name="RoleMaster" id="RoleMaster" method="POST" autocomplete="off">
<div class="container-fluid">
	<div class="panel panel-default">
		<div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><strong>Role Master</strong></div>
		<div class="panel-body" style="background-color:#EEEEEE;">
			<div class="row">
				<div class="col-md-2">
				<? select_session("1","0","","form-control input-sm",$disabled,"",'ajax_combo3("RoleMasterSave.php","#RoleMaster","#Exam","",".body_overlay","Exam")'); ?>
				</div>
				<div class="col-md-2" id="Exam">
				<?	select_exm_def("1",0,"","form-control input-sm",$disabled," where ExmStat='1' and SnNo='$sel_session'",
				'ajax_combo3("RoleMasterSave.php","#RoleMaster","#TypeHead","",".body_overlay","TypeHead")');?>
				</div>
				<div class="col-md-2" id="TypeHead">
				<? SelectCodes("","1","form-control input-sm","TypeHead",'ajax_combo3("RoleMasterSave.php","#RoleMaster","#Level","",".body_overlay","Level")',"1","Type Of Head","HeadTRole",$disabled); ?>
				</div>
				<div class="form-group col-md-2" id="Level">
				   <? $sql="select CdId, CdDesc from codes where CdType='LvelRole'";?>
				<label for="DeptType">Level</label>
				<select name="LevelId[]" id="LevelId" class="form-control input-sm" multiple="multiple" required="">
					<!-- <option value="">Select</option>  style="height: 30px; line-height: 30px;" -->
					<?  
						global $conn;
						$result1 = $conn->query($sql);
						
						while($orow1 = $result1->fetch_assoc())
						{
							$a1 = $orow1['CdId'];
							$a2 = $orow1['CdDesc']; ?>
							<option <? if(in_array($a1,$LevelId)){?> selected <?}?> value="<?=$a1;?>"><?=$a2;?></option>
					<? } 
					?>
				</select>
                </div>
                <div class="form-group col-md-2" id="TdBranch">
                    <label>Type Of Role</label>
                    <input type="text" name="TypeRole" id="TypeRole" class="form-control input-sm">
                </div>
                
				<div class="col-md-1">
					<input class="btn btn-primary btn-sm" type="button" name="btn_save" value="Save" style="margin-top:22px; width:100%;" onclick='return ajax_combo3("RoleMasterSave.php","#RoleMaster","#ShowList","",".body_overlay","Btn_save")'>
                </div>
                <div class="col-md-1">
					<a href="univ_home.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back" style="margin-top:22px; width:100%;"/></a>
				</div>
			</div>	
		</div>
	</div>
	</div>
</div>

<div id="ShowList">

</div>
</form>
<footer id="main">
<?include("../shared/footer.php");?>	
</footer>

</body>
</html>