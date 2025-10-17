<?
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
$CgId=$_SESSION['CgId'];
$CfFcId=$_SESSION['CfFcId'];
?>
<html>
<head>
<link rel="stylesheet" href="../css/styles.css">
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
</head>
<body>
<form method="post" name="GraceMaster" id="GraceMaster" autocomplete="off" class="form-group">
    <div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
    <div class="container-fluid">
        <div class="panel panel-default">
            <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;">
                <div class="row">
                    <div class="form-group col-md-11" style="margin-bottom:0px;">
                        <strong>Grace Master</strong>
                    </div>
                </div>
            </div>
            <div class="panel-body" style="background-color:#eeeeee;">
                <div class="row">
                    <div class="form-group col-md-2">
                        <? select_session("1","","","","form-control input-sm",$disabled,'return ajax_combo3("GraceMasterSave.php","#GraceMaster","#TdExmName","",".body_overlay","Session");'); ?>
                    </div>

                    <div class="form-group col-md-2" id="TdExmName">
                        <? select_exm_def("1",$required,$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("GraceMasterSave.php","#GraceMaster","#TdFaculty","",".body_overlay","ExamName")'); ?>
                    </div>

                    <div class="form-group col-md-2" id="TdFaculty">
                        <? select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("GraceMasterSave.php","#GraceMaster","#TdCourse","",".body_overlay","Faculty")'); ?>
                    </div>

                    <div class="form-group col-md-2" id="TdCourse">
                        <? select_course("","1","0","","form-control input-sm",$disabled,'ajax_combo3("GraceMasterSave.php","#GraceMaster","#TdBranch","",".body_overlay","Course2")'); ?>
                    </div>

                    <div class="form-group col-md-2" id="TdBranch">
                        <? select_branch("1","0","","form-control input-sm",$disabled,'','ajax_combo3("GraceMasterSave.php","#GraceMaster","#TdExam","",".body_overlay","Branch")'); ?>
                    </div>

                    <div class="form-group col-md-2" id="TdExam">
                        <? select_exam("1","0","","form-control input-sm",$disabled,'','ajax_combo3("GraceMasterSave.php","#GraceMaster","#TdSubject","",".body_overlay","ShowData")'); ?>
                    </div>
					
					<div class="form-group col-md-2">
						<label>Subject Count</label>
						<input type="text" name="GrSubCnt" id="GrSubCnt" class="form-control input-sm" />
					</div>
					
					<div class="form-group col-md-2">
						<label>Grace Limit</label>
						<input type="text" name="GrLimit" id="GrLimit" class="form-control input-sm" />
					</div>
					
					<div class="form-group col-md-2">
						<label>Student Type</label>
						<select name="ArrStudType[]" id="ArrStudType" class="form-control input-sm" multiple="multiple" style="height:40px;">
						<?  
							$sql="select CdId, CdDesc from codes where CdType='StudType'";
							global $conn;
							$result1 = $conn->query($sql);
							
							while($orow1 = $result1->fetch_assoc())
							{
								$a1 = $orow1['CdId'];
								$a2 = $orow1['CdDesc']; ?>
								<option <? if(in_array($a1,$StudType)){?> selected <?}?> value="<?=$a1;?>"><?=$a2;?></option>
						<? 	} ?>
						<select>
					</div>
					
					<div class="form-group col-md-4">
						<label>Ordinance Description</label>
						<input type="text" name="GrOrdinance" id="GrOrdinance" class="form-control input-sm" />
					</div>

                    <div class="form-group col-md-1" id="SaveBtn">
                        <div style="margin-top:25px;">  
                            <input class="btn btn-primary btn-sm" type="button" name="btn_save" id="btn_save" value="Save" onclick='ajax_combo3("GraceMasterSave.php","#GraceMaster","#SaveGraceMsg","",".body_overlay","SaveGraceConfig")' style="width:100%;"/>
                        </div>
                    </div>
                    <div class="col-md-1">
                         <a href="univ_home.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back" style="margin-top:25px; width:100%;" /></a>
                     </div>
                </div>
            </div>
        </div>
    </div>
    <div id="ShowData" class='abc container-fluid'></div>
    <div id="SaveGraceMsg"></div>
</form>
</body>
</html>