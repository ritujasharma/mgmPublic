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
        document.getElementById("ApplyUnivDeptForm").target = "_blank";
        document.ApplyUnivDeptForm.action = "ApplyUnivDeptFormPdf.php";
        document.ApplyUnivDeptForm.submit();
    }
</script>
</head>
<body>
	<form method="post" name="ApplyUnivDeptForm" id="ApplyUnivDeptForm" autocomplete="off" class="form-group">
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
                            <? select_faculty($condition,"1","","","form-control input-sm",$disabled,'ajax_combo3("ApplyUnivDeptFormSave.php","#ApplyUnivDeptForm","#DivCourse","",".body_overlay","Faculty");',"","StuFacId","StuFacId",$compl,"1"); ?>
                        </div>

						<div class="form-group col-md-4 col-sm-12">
                            <label style="padding-left:0;" class="control-label" for="textinput">Course</label><span style="color:red"> *</span>
                            <div id="DivCourse">
                                <?
                                    $condition="where CfFcId='$StuFacId'";
                                    select_course($condition,"1","","","form-control input-sm",$disabled,'ajax_combo3("ApplyUnivDeptFormSave.php","#ApplyUnivDeptForm","#DivBranch","",".body_overlay","Course");',"","StuCoId","StuCoId",$compl,$IsAcad,$IsExam,$IsBoth,$IsLevel,$AllId,$AllLabel,$NoDept,"1");
                                    $condition="";
                                ?>
                            </div>
                        </div>

						<div class="form-group col-md-2 col-sm-12">
							<label style="padding-left:0;" class="control-label" for="textinput">Branch</label><span style="color:red"> *</span>
                            <div id="DivBranch">
								<? select_branch("1","0","","form-control input-sm",$disabled,'','ajax_combo3("ApplyUnivDeptFormSave.php","#ApplyUnivDeptForm","#DivCollege","",".body_overlay","Branch")','','','1','StuBrId'); ?>
                            </div>
						</div>

						<div class="form-group col-md-4 col-sm-12">
							<label style="padding-left:0;" class="control-label" for="textinput">College</label><span style="color:red"> *</span>
                            <div id="DivCollege">
								<?
									$StuSnNo = get_val("select SnNo from Sessions where SnStatus='O' limit 1","SnNo");
									$Condition=" where CfFcId like '%|$StuFacId|%' and CgId in (select CfCgId from cocolleges where SnNo='$StuSnNo' and CfIntkLvl='2' and CfCoId='$StuCoId' and CfBrId='$StuBrId')";
									select_college("1","","","form-control input-sm",$disabled,$Condition,"",'ajax_combo3("ApplyUnivDeptFormSave.php","#ApplyUnivDeptForm","#DivUniversity","",".body_overlay","College");',$compl,$AllId,$AllLabel,$IncludeCgCode,"StuCgId","1");
									$Condition="";
								?>
                            </div>
						</div>
					</div>
				</div>
			</div>

			<div class="panel panel-default">
				<div class="panel-heading" style="padding-top:3px;padding-bottom:3px;">
					<div class="row">
						<div class="form-group col-md-11" style="margin-bottom:0px;">
							<strong>Qualification Details</strong>
						</div>
					</div>
				</div>
				<div class="panel-body" style="background-color:#eeeeee;">
					<div class="row">
						<div class="form-group col-md-2 col-sm-12">
							<label style="padding-left:0;" class="control-label" for="textinput">University</label><span style="color:red"> *</span>
							<div id="DivUniversity">
								<? SelectCodes(" and CdId in (select distinct(QualUniType) from MarkCaptQualMaster where MCaptSchmId='$MCaptSchmId')","1","form-control input-sm","QualUniType",'ajax_combo3("ApplyUnivDeptFormSave.php","#ApplyUnivDeptForm","#DivPattern","",".body_overlay","University")',$compl,"","PRE_UNI"); ?>
							</div>
						</div>

						<div class="form-group col-md-2 col-sm-12">
							<label style="padding-left:0;" class="control-label" for="textinput">Pattern</label><span style="color:red"> *</span>
							<div id="DivPattern">
								<? SelectCodes(" and CdId in (select distinct(QualUniType) from MarkCaptQualMaster where MCaptSchmId='$MCaptSchmId')","1","form-control input-sm","QualPattern",'ajax_combo3("ApplyUnivDeptFormSave.php","#ApplyUnivDeptForm","#DivQualification","",".body_overlay","Pattern");',$compl,"","PAT"); ?>
							</div>
						</div>

						<div class="col-md-4">
							<label style="padding-left:0;" class="control-label" for="textinput">Qualification</label><span style="color:red"> *</span>
							<div id="DivQualification">
								<? SelectMarkCaptQualification(" and MCaptSchmId='$MCaptSchmId' and QualUniType='$QualUniType' and QualPattern='$QualPattern'","1","form-control input-sm","QualId",'ajax_combo3("ApplyUnivDeptFormSave.php","#ApplyUnivDeptForm","#SaveMsg","",".body_overlay","Qualification")'); ?>
							</div>
						</div>
						<div class="col-md-2">
							<label style="padding-left:0;" class="control-label" for="textinput">Exam</label><span style="color:red"> *</span>
							<div id="DivExam">
								<? SelectMarkCaptExam(" and MCaptSchmId='$MCaptSchmId' and QualId='$QualId'","1","form-control input-sm","ExmId",'ajax_combo3("ApplyUnivDeptFormSave.php","#ApplyUnivDeptForm","#SaveMsg","",".body_overlay","Exam")'); ?>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
		<input type="hidden" name="StuSnNo" id="StuSnNo" value="<? echo $StuSnNo; ?>" />
		<input type="hidden" name="MCaptSchmId" id="MCaptSchmId" value="<? echo $MCaptSchmId; ?>" />
		<div id='SaveMsg'></div>
		<div id='DivEnterMarks' class="abc"></div>
	</form>
</body>
</html>