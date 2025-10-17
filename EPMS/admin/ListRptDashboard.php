<?php
//$ShowHeader='1';
//$ShowFooter='1';
require_once("../shared/shared_files.php");
require_once("../shared/header_menu2.php");
extract($_REQUEST);

$CfCoId=base64_decode($_REQUEST['DIOC']);
if(in_array($CfCoId,$HidCfCoId))
{
    $IndexD=array_search($CfCoId,$HidCfCoId);
    $Intake=$HidInake[$IndexD];
    $AdmCount=$HidStuCou[$IndexD];
}
// $SqlCtDefExam="select ExmFullName,SnNo,ExmId from CtDefExam where ExmStat='1' and ExmId='$HidExmId' limit 1";
// $ResCtDefExam=fexecute($SqlCtDefExam);
// $DataDefExm=farray_fetch($ResCtDefExam);
// extract($DataDefExm);
$SnNo=$HidSnNo;
$CoName=get_val("select CoName from Courses where CoStat='1' and CfCoId='$CfCoId' limit 1","CoName");
?>
<style>
    .body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: fixed;left: 0;top: 0;width: 100%;height: 100%;width: 100%;height: 100%;display: none;}
	.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
	.panel-body{padding: 15px 0px;}
	.panel-heading{padding: 10px 0px;}
	.VCbtn.active{
		color: #fff;
		background-color: #204d74;
		border-color: #122b40;
	}
</style>
<script>
function ToRedirect(Para)
{
    document.getElementById("VcDash").target = "_blank";
    document.VcDash.action = "ListRptClgnSemWiseStu.php?Para="+Para;
    document.VcDash.submit();
}
</script>
<form name="VcDash" id="VcDash" method="POST" autocomplete="off">
<div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
<body onload="changeHashOnLoad();">
<div class="container-fluid">
<div class="col-md-12">  
<div class="col-md-12" >
    <div class="row">
            <div>
            <div class="col-md-12" >
                <div class="col-md-12" > 
                    <button type='button' class="btn btn-primary VCbtn" onclick='ajax_combo3("VC_DashboardSave.php","#VcDash","#res","",".body_overlay","ShowStuCasteRpt",<? echo $CfCoId; ?>)'>Caste Wise Report </button>
                    
                    <button type='button' class="btn btn-primary VCbtn" onclick='ajax_combo3("VC_DashboardSave.php","#VcDash","#res","",".body_overlay","ClgWiseSemDiff",<? echo $CfCoId; ?>)'>College Wise Term Wise </button>

                    <button type='button' class="btn btn-primary VCbtn" onclick='ajax_combo3("VC_DashboardSave.php","#VcDash","#res","",".body_overlay","ClgWiseResStat",<? echo $CfCoId; ?>)'>College Wise Result Statistics </button>
                </div>
                <div class="col-md-12" style='padding-top:10px;'>
                    <h5><span style='font-size:16px;'><span>Course : <? echo $CoName;?></span><span style="float:right">Intake : <? echo $Intake;?> <span style="float:right;padding-left:15px;"> # Students : <? echo $AdmCount;?> </span></span> </span></h5>
                </div>
            </div>
            <div class="col-md-12" id="res"></div>
        </div>
        <input type="hidden" name="SnNo" id="SnNo" value="<? echo $SnNo; ?>">
        <input type="hidden" name="CoName" id="CoName" value="<? echo $CoName; ?>">
        <input type="hidden" name="Intake" id="Intake" value="<? echo $Intake; ?>">
        <input type="hidden" name="AdmCount" id="AdmCount" value="<? echo $AdmCount; ?>">
        <!-- <input type="hidden" name="ExmId" id="ExmId" value="<? echo $HidExmId; ?>"> -->
    </div>
</div>
</div>
</div>
</body>
</form>

	<script>
	$(document).ready(function(){
	   $('.VCbtn').on('click', function(){
		 $('.VCbtn').removeClass('active');
		 $(this).addClass('active');
	   })
       
	});
	</script>