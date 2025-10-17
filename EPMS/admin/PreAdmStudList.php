<?
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
?>
<html>
<head>
<script>

   function PrintPdf()
{
    document.getElementById("MeritStu").target = "_blank";
    document.MeritStu.action = "PreAdmStudListTbl.php";
    document.MeritStu.submit();
}
</script>
<style type="text/css">
	.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: fixed;left: 0;top: 0;width: 100%;height: 100%;width: 100%;height: 100%;display: none;}
	.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
</style>
</head>
<body>
<form method="post" name="MeritStu" id="MeritStu" autocomplete="off" class="form-group">
<div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
<div class="container-fluid">
  	<div class="panel panel-default">
		<div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><strong>Pre Admission Student List</strong></div>
		<div class="panel-body" style="background-color:#eeeeee;">
			<div class="table-responsive">
                <div class="form-group col-md-2" id="TdSession">
                        <? select_session("1","","","","form-control input-sm",$disabled,'return ajax_combo3("PreAdmStudListSave.php","#MeritStu","#Res","",".body_overlay","Session");',"1"); ?>
                </div>
                <div class="col-md-4 form-group" id="TdAdmModeType">
                    <? SelectAdmModeType(" and AdmModeType='2'",'1',"form-control input-sm","AdmModeId",'return ajax_combo3("PreAdmStudListSave.php","#MeritStu","#Res","",".body_overlay","AdmModeTyp");','1',"Admission Mode Child") ?>
                </div>
                <div class="form-group col-md-2" id="TdFaculty">
                    <? select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("PreAdmStudListSave.php","#MeritStu","#TdCourse","",".body_overlay","Faculty")',"","","","1"); ?>
                </div>
                <div class="form-group col-md-2" id="TdCourse">
                    <? select_course("","1","0","","form-control input-sm",$disabled,'ajax_combo3("PreAdmStudListSave.php","#MeritStu","#TdBranch","",".body_overlay","Course")',"","","","1"); ?>
                </div>
                <div class="form-group col-md-2" id="TdBranch">
                    <? select_branch("1","0","","form-control input-sm",$disabled,'','ajax_combo3("PreAdmStudListSave.php","#MeritStu","#TdInHouse","",".body_overlay","Branch")',"","1"); ?>
                </div>
                <? if($_SESSION['CgId']=='')
                {?>
                    <div class="form-group col-md-3 col-sm-12" id="DivCollege"> 
                    <?
                        $Condition=" where CfFcId like '%|$FacId|%' and CgId in (select CfCgId from cocolleges where SnNo='$sel_session' and CfIntkLvl='2' and CfCoId='$sel_course' and CfBrId='$sel_branch' and CfLevelId='$sel_level')";
                        select_college("1","","","form-control input-sm",$disabled,$Condition,"",'ajax_combo3("PreAdmStudListSave.php","#MeritStu","#ShowStudList","",".body_overlay","ShowStudList");','1',$AllId,$AllLabel,$IncludeCgCode,"","");
                        $Condition="";
                    ?>
                    </div>
                <?}?>
               
				<div class="col-md-1">
					<input class="btn btn-success btn-sm" type="button" name="btn_view" id="btn_view" value="View" style="margin-top:25px; width:100%;" onclick='PrintPdf();'/>
				</div>
                
              
				<div class="col-md-1">
					 <a href="univ_home.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back" style="margin-top:25px; width:100%;" /></a>
				</div>
			</div>
		</div>
        
	</div>
    <div id="ListView"></div>
	<div id="Res"></div>
</div>
</form>
</body>
</html>