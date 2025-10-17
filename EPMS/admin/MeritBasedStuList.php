<?
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");

?>
<html>
<head>
<script>
function getresult(Url,FormId,ResponseId,LoaderClass) {
        
        $.ajax({
            url: Url,
            type: "POST",
            data: $(FormId).serialize(),
            beforeSend: function(){$(LoaderClass).show();},
            success: function(data){
                $(ResponseId).html(data);
                $(LoaderClass).hide();
            },
            error: function() 
            {}          
        });
    }
   function FuncSave()
   {
        var result = confirm("Are You Sure You Want To Update The Status?");
        if (result) 
        {
            ajax_combo3("MeritBasedStuListSave.php","#MeritStu","#Res","",".body_overlay","SaveAdmInfo");
        }
   }
   function PrintPdf()
{
    document.getElementById("MeritStu").target = "_blank";
    document.MeritStu.action = "MeritBasedStuListPdf.php";
    document.MeritStu.submit();
}
function PrintExl()
{
    document.getElementById("MeritStu").target = "_blank";
    document.MeritStu.action = "MeritBasedStuListPdf.php?A=X";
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
		<div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><strong>Merit Based Admission Student List</strong> 
        <input class="btn btn-primary btn-xs" type="button" name="BtnPrint" id="BtnPrint" value="Excel"  onclick='PrintExl();' style='float:right;margin-right:25px;'/>
        <input class="btn btn-success btn-xs" type="button" name="BtnPrint" id="BtnPrint" value="Print" onclick='PrintPdf();' style='float:right;margin-right:25px;'/></div>
		<div class="panel-body" style="background-color:#eeeeee;">
			<div class="table-responsive">
                <div class="form-group col-md-2" id="TdSession">
                        <? select_session("1","","","","form-control input-sm",$disabled,'return ajax_combo3("MeritBasedStuListSave.php","#MeritStu","#Res","",".body_overlay","Session");',"1"); ?>
                </div>
                <div class="col-md-4 form-group" id="TdAdmModeType">
                    <? SelectAdmModeType(" and AdmModeType='2'",'1',"form-control input-sm","AdmModeId",'return ajax_combo3("MeritBasedStuListSave.php","#MeritStu","#Res","",".body_overlay","AdmModeTyp");','1',"Admission Type") ?>
                </div>
                <div class="form-group col-md-2" id="TdFaculty">
                    <? select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("MeritBasedStuListSave.php","#MeritStu","#TdCourse","",".body_overlay","Faculty")',"","","","1"); ?>
                </div>
                <div class="form-group col-md-2" id="TdCourse">
                    <? select_course("","1","0","","form-control input-sm",$disabled,'ajax_combo3("MeritBasedStuListSave.php","#MeritStu","#TdBranch","",".body_overlay","Course")',"","","","1"); ?>
                </div>
                <div class="form-group col-md-2" id="TdBranch">
                    <? select_branch("1","0","","form-control input-sm",$disabled,'','ajax_combo3("MeritBasedStuListSave.php","#MeritStu","#TdInHouse","",".body_overlay","Branch")',"","1"); ?>
                </div>
                <? if($_SESSION['CgId']=='')
                {?>
                    <div class="form-group col-md-3 col-sm-12" id="DivCollege"> 
                    <?
                        $Condition=" where CfFcId like '%|$FacId|%' and CgId in (select CfCgId from cocolleges where SnNo='$sel_session' and CfIntkLvl='2' and CfCoId='$sel_course' and CfBrId='$sel_branch' and CfLevelId='$sel_level')";
                        select_college("1","","","form-control input-sm",$disabled,$Condition,"",'ajax_combo3("MeritBasedStuListSave.php","#MeritStu","#ShowStudList","",".body_overlay","ShowStudList");','1',$AllId,$AllLabel,$IncludeCgCode,"","");
                        $Condition="";
                    ?>
                    </div>
                <?}?>
                <div class="form-group col-md-2" id="MeritListNo">
                    <label>Merit List No. <font color="red">*</font> </label>
                    <select name="MeritListNo" id="MeritListNo" class="form-control input-sm" onchange='ajax_combo3("MeritBasedStuListSave.php","#MeritStu","#ListView","",".body_overlay","ShowMeritPart");'>
                        <option value="">Select</option>
                        <? 
                        $SqlMeritNO="SELECT distinct `MeritListNo` FROM `TempAllotMaster` where MeritListNo!='0' and MeritListNo=3";
                        $ResMeritNo=fexecute($SqlMeritNO);
                        while($MeritNoData=farray_fetch($ResMeritNo))
                        {
                            extract($MeritNoData);
                            echo '<option value="'.$MeritListNo.'"> Spot Admission </option>';
                        }
                        ?>
                    </select>
                </div>
                <!-- <div class="form-group col-md-2" id="TdInHouse">
                    <? //select_yesno('In House <font color="red">*</font>','InHouse','InHouse','','ajax_combo3("MeritBasedStuListSave.php","#MeritStu","#ListView","",".body_overlay","ShowAdmStatus"); ','','','','1'); ?>
                      <label> Merit List Part <font color="red">*</font> </label>
                      <select name="InHouse" id="InHouse" class="form-control input-sm" onchange='ajax_combo3("MeritBasedStuListSave.php","#MeritStu","#ListView","",".body_overlay","ShowAdmStatus");'>
                        <option value="">Select</option>
                        <option value="1"> Part - A </option>
                        
                        <option value="0"> Part - B</option>
                    </select>
                </div> -->
                <div class="form-group col-md-2" id="TdAdmMode">
                    <? SelectCodes("","1","form-control input-sm","AdmModeStatus",'ajax_combo3("MeritBasedStuListSave.php","#MeritStu","#ListView","",".body_overlay","ShowTbl");',$compl,"Status<font color='red'>*</font>","ADM_STATUS"); ?>
                </div>
				<div class="col-md-1">
					<input class="btn btn-success btn-sm" type="button" name="btn_view" id="btn_view" value="View" style="margin-top:25px; width:100%;" onclick='ajax_combo3("MeritBasedStuListSave.php","#MeritStu","#ListView","",".body_overlay","ShowView");'/>
				</div>
                <div class="col-md-1">
					<input class="btn btn-primary btn-sm" type="button" name="btn_save" id="btn_save" value="Save" style="margin-top:25px; width:100%;" disabled/>
				</div>
				<div class="col-md-1">
					 <a href="univ_home.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back" style="margin-top:25px; width:100%;" /></a>
				</div>
			</div>
            <div class="col-md-12" id="ShowCount">  </div>
            <span id="InhouseDiv" style="color:red;"> </span>
            <span style="color:red;"><b> ** The Decision To Send More 'Elgible To Admit ' Invite To Students Is At The Discretion Of The College</b> </span>
		</div>
        
	</div>
    <div id="ListView">
    
	</div>
	<div id="Res">
	</div>
    <input type="hidden" name="rowcount" id="rowcount" />
</div>
<script> // $("#InHouse option[value='0']").remove(); </script>
</form>
</body>
</html>