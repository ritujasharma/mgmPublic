<?
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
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
    .Print{
	border: none;
    background-color: #f5f5f5;
	float: right;
	font-size: 20px;
	}
	.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: fixed;left: 0;top: 0;width: 100%;height: 100%;width: 100%;height: 100%;display: none;}
	.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
</style>
<script type="text/javascript">
function ToPdf()
{
    document.getElementById("StudentApprovalList").target = "_blank";
    document.StudentApprovalList.action = "StudentApprovalListPdf.php";
    document.StudentApprovalList.submit();
}
function ToExcl()
{
    document.getElementById("StudentApprovalList").target = "_blank";
    document.StudentApprovalList.action = "StudentApprovalListExcel1.php";
    document.StudentApprovalList.submit();
}

function PrintPdf()
{
    document.getElementById("StudentApprovalList").target = "_blank";
    document.StudentApprovalList.action = "StudentApprovalRegistrationCerti.php";
    document.StudentApprovalList.submit();
}

function SelectAll()
{
	var checkboxes = document.getElementsByName('StudentList[]');
	var button = document.getElementById('SelectAll');

	if(button.value == 'Select All'){
		button.value = 'Deselect All';
		for (var i in checkboxes){
			checkboxes[i].checked = 'FALSE';
		}
	}
	else{
		button.value = 'Select All';
		for (var i in checkboxes){
			checkboxes[i].checked = '';
		}
	}
}
</script>
</head>
<body>
<form method="post" name="StudentApprovalList" id="StudentApprovalList" autocomplete="off">
    <div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
    <div class="container-fluid">
        <div class="panel panel-default">
            <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><strong>Post - Admission Profile Approval</strong>
            <?if(PARAM_CONFIG_MODE=="SSUHS"){?>
           <input class="btn btn-primary btn-xs" onclick="return ToExcl();" type="button" name="Excel1" id="Excel1" value="Excel : Bulk Registration List" style="margin-left:50%;"/>
           <input class="btn btn-primary btn-xs" onclick="return PrintPdf();" type="button" name="PrintPdf1" id="PrintPdf1" value="PDF : Bulk Registration Certificate" style="float:right;margin-left:20px;"/>
            <?}?>
            </div>
            <div class="panel-body" style="background-color:#eeeeee; font-size:14px !important;">
                <div class="row">
                    <div class="col-md-2 form-group" id="DivSession">
                        <? select_session("1","","","","form-control input-sm",$disabled,'ajax_combo3("StudentApprovalListSave.php","#StudentApprovalList","#SaveMessage","",".body_overlay","Session")',"1"); ?>
                    </div>

                    <div class="col-md-2 form-group" id="DivFaculty">
                        <? select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("StudentApprovalListSave.php","#StudentApprovalList","#SaveMessage","",".body_overlay","Faculty")',"","","","1"); ?>
                    </div>
                    
                    <div class="col-md-2 form-group" id="DivCoLevel">
                        <? select_level("","1","","","form-control input-sm",$disabled,"","","",'ajax_combo3("StudentApprovalListSave.php","#StudentApprovalList","#DivCourse","",".body_overlay","CoLevel");',"1","","","","1"); ?>
                    </div>
                    
                    <div class="col-md-4">
                        <div id="DivCourse">
                            <? select_course("","1","","","form-control input-sm",$disabled,'ajax_combo3("StudentApprovalListSave.php","#StudentApprovalList","#DivBranch","",".body_overlay","Course");',"","","","1",$IsAcad,$IsExam,$IsBoth,"1",$AllId,$AllLabel,"1","1",$selectAllActive); ?>
                        </div>
                    </div>

                    <div class="col-md-2" id="DivBranch">
                            <? select_branch("1","","","form-control input-sm",$disabled,"",'ajax_combo3("StudentApprovalListSave.php","#StudentApprovalList","#DivExam","",".body_overlay","Branch");',"",'1',"1",""); ?>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-2">
                        <label style="padding-left:0;" class="control-label" for="textinput">Exam</label><span style="color:red"> *</span>
                        <div id="DivExam">
                            <? 
                                select_exam("1","","","form-control input-sm",$disabled,"",'ajax_combo3("StudentApprovalListSave.php","#StudentApprovalList","#SaveMessage","",".body_overlay","Exam");',$label,"","1");
                            ?>
                        </div>
                    </div>
                    
                    <? if($_SESSION['CgId']==''){?>
                        <div class="col-md-4">
                            <div id="DivCollege">
                            <?
                                $Condition=" where CfFcId like '%|$sel_faculty|%' and CgId in (select CfCgId from cocolleges where SnNo='$sel_session' and CfIntkLvl='2' and CfCoId='$sel_course' and CfBrId='$sel_branch' and CfLevelId='$sel_level')";
                                select_college("1","","","form-control input-sm",$disabled,$Condition,"",'ajax_combo3("StudentApprovalListSave.php","#StudentApprovalList","#SaveMessage","",".body_overlay","Exam1");','1',$AllId,$AllLabel,$IncludeCgCode,"","");
                                $Condition="";
                            ?>
                            </div>
                        </div>
                    <?}?>

                    <div class="col-md-2">
                        <label style="padding-left:0;" class="control-label" for="textinput">Approve Status</label><span style="color:red"> *</span>
                        <? SelectCodes("","1","form-control input-sm","ApproveStat",'ajax_combo3("StudentApprovalListSave.php","#StudentApprovalList","#ShowStudList","",".body_overlay","ShowStudList");',$compl,"","StudAppr"); ?>
                    </div>
                    
                    <div class="col-md-1">
                        <div style="padding-top:22px;">
                            <input type="button" name="BtnApproveAll" id="BtnApproveAll" value="Approve" class="btn btn-primary btn-sm" onclick='ajax_combo3("StudentApprovalListSave.php","#StudentApprovalList","#SaveMessage","",".body_overlay","ApproveAll")' style="width:100%;" />
                        </div>
                    </div>

                    <div class="col-md-1">
                        <a href="univ_home.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back" style="margin-top:22px; width:100%;" /></a>
                    </div>
                    <div class="col-md-2">
                        <input class="btn btn-primary btn-sm"  onclick="return ToPdf();" type="button" name="btn_pdf" id="btn_pdf" value="Eligibility Status Report" style="margin-top:22px; width:100%;" />
                    </div>
                </div>
                <div class="row" style="margin-top:22px;">
                    <div class="form-group col-md-3 col-sm-12" id="CutoffErrMsg" style="margin-bottom:0px;">
                        
                    </div>
                    
                    <div class="form-group col-md-3 col-sm-12" id="TotalStudMsg" style="margin-bottom:0px; color:green;">
                        
                    </div>

                    <div class="form-group col-md-3 col-sm-12" id="EnrollStudMsg" style="margin-bottom:0px; color:green;">
                        
                    </div>

                    <div class="form-group col-md-3 col-sm-12" id="VacantStudMsg" style="margin-bottom:0px; color:green;">
                        
                    </div>
                </div>
            </div>
        </div>
        <div id="ShowStudList"  class="table-responsive abc"></div>
    </div><?
    if($_REQUEST['A']!='')
    {
        $A=base64_decode($_REQUEST['A']);//session
        $B=base64_decode($_REQUEST['B']);//faculty
        $C=base64_decode($_REQUEST['C']);//courselevel
        $D=base64_decode($_REQUEST['D']);//course
        $E=base64_decode($_REQUEST['E']);//branch
        $F=base64_decode($_REQUEST['F']);//emid
        $G=base64_decode($_REQUEST['G']);//college
    
        ?>
        <script>
            $(".body_overlay").show();
            setTimeout(function(){ $(".body_overlay").hide(); }, 10000);
            ajax_combo3("StudentApprovalListSave.php","#StudentApprovalList","#DivCourse","","","CoLevel","<? echo '|'.$B.'|'.$C.'|'; ?>","#sel_course","");
            ajax_combo3("StudentApprovalListSave.php","#StudentApprovalList","#DivExam","","","Branch","<? echo $E; ?>","#EmId","");
            ajax_combo3("StudentApprovalListSave.php","#StudentApprovalList","#DivBranch","","","Course","<? echo $D.'|'.$A; ?>","#sel_branch","");
            ajax_combo3("StudentApprovalListSave.php","#StudentApprovalList","#DivCollege","","","ShowCollege","<? echo '|'.$A.'|'.$D.'|'.$E.'|'.$B.'|'; ?>","#sel_college","");
            setTimeout(function(){
                
                $("#sel_session").val("<? echo $A; ?>");
                $("#sel_faculty").val("<? echo $B; ?>");
                $("#sel_level").val("<? echo $C; ?>");
                $("#sel_course").val("<? echo $D; ?>");
                $("#EmId").val("<? echo $F; ?>");
                $("#sel_branch").val("<? echo $E; ?>");
                $("#sel_college").val("<? echo $G; ?>");
             }, 10000);
            
        </script>
		<?
    }?>
    <div id="SaveMessage"></div>
    <input type="hidden" name="VacantSeat" id="VacantSeat" />
</form>
</body>
</html>
<script>
//$(".abc").hide();
$("#Entpdf").prop("disabled", true);
$("#Entexcl").prop("disabled", true);
$("#BtnApproveAll").prop("disabled", true);
$("#PrintPdf1").prop("disabled", true);
//$("#Excel1").prop("disabled", true);
</script>