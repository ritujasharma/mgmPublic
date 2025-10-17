<?
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
$StuSnNo = get_val("select SnNo from Sessions where SnStatus='O' limit 1","SnNo");
?>
<html>
<head>
<style>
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
<script type="text/javascript">
    function ToPdf()
    {
        document.getElementById("ApplyUnivDeptForm1").target = "_blank";
        document.ApplyUnivDeptForm1.action = "ApplyUnivDeptForm1Pdf.php";
        document.ApplyUnivDeptForm1.submit();
    }
</script>
</head>
<body>
	<form method="post" name="ApplyUnivDeptForm1" id="ApplyUnivDeptForm1" autocomplete="off" class="form-group">
		<div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
		<div class="container-fluid">
			<div class="panel panel-default">
				<div class="panel-heading" style="padding-top:3px;padding-bottom:3px;">
					<div class="row">
						<div class="form-group col-md-11" style="margin-bottom:0px;">
							<strong>Apply For University Department Admission</strong>
						</div>
					</div>
				</div>
				<div class="panel-body" style="background-color:#eeeeee;">
					<div class="row">
						<div class="form-group col-md-2 col-sm-12">
                            <label style="padding-left:0;" class="control-label" for="textinput">Faculty</label><span style="color:red"> *</span>
                            <? select_faculty($condition,"1","","","form-control input-sm",$disabled,'ajax_combo3("ApplyUnivDeptForm1Save.php","#ApplyUnivDeptForm1","#DivCourse","",".body_overlay","Faculty");',"","StuFacId","StuFacId",$compl,"1"); ?>
                        </div>

						<div class="form-group col-md-4 col-sm-12">
                            <label style="padding-left:0;" class="control-label" for="textinput">Course</label><span style="color:red"> *</span>
                            <div id="DivCourse">
                                <?
                                    $condition="where CfFcId='$StuFacId'";
                                    select_course($condition,"1","","","form-control input-sm",$disabled,'ajax_combo3("ApplyUnivDeptForm1Save.php","#ApplyUnivDeptForm1","#DivCollege","",".body_overlay","Course");',"","StuCoId","StuCoId",$compl,$IsAcad,$IsExam,$IsBoth,$IsLevel,$AllId,$AllLabel,$NoDept,"1");
                                    $condition="";
                                ?>
                            </div>
                        </div>

						<div class="form-group col-md-4 col-sm-12">
							<label style="padding-left:0;" class="control-label" for="textinput">College</label><span style="color:red"> *</span>
                            <div id="DivCollege">
								<?
									$StuSnNo = get_val("select SnNo from Sessions where SnStatus='O' limit 1","SnNo");
									$Condition=" where CfFcId like '%|$StuFacId|%' and CgId in (select CfCgId from cocolleges where SnNo='$StuSnNo' and CfIntkLvl='2' and CfCoId='$StuCoId')";
									select_college("1","","","form-control input-sm",$disabled,$Condition,"",'ajax_combo3("ApplyUnivDeptForm1Save.php","#ApplyUnivDeptForm1","#ShowBranchList","",".body_overlay","ShowBranchList");',$compl,$AllId,$AllLabel,$IncludeCgCode,"StuCgId","1");
									$Condition="";
								?>
                            </div>
						</div>

                        <div class="col-md-1">
                            <div style="padding-top:22px;">
                                <input type="button" name="BtnSave" id="BtnSave" value="Save" class="btn btn-primary btn-sm" onclick='ajax_combo3("ApplyUnivDeptForm1Save.php","#ApplyUnivDeptForm1","#SaveMsg","",".body_overlay","Save")' style="width:100%;" />
                            </div>
                        </div>

                        <div class="col-md-1">
                            <a href="stu_home.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back" style="margin-top:22px; width:100%;" /></a>
                        </div>
					</div>
				</div>
			</div>
		</div>
		<input type="hidden" name="StuSnNo" id="StuSnNo" value="<? echo $StuSnNo; ?>" />
		<div id='ShowBranchList' class="abc"></div>
        <div id='SaveMsg'></div>
	</form>
</body>
</html>