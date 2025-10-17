<link rel="stylesheet" href="../css/styles.css">
<?php
require_once("../shared/shared_files.php");
require_once("../shared/header_menu2.php");
extract($_REQUEST);
$Para=base64_decode($Para);
$ArrPara=explode('|',$Para);
$ExmId=$ArrPara[1];
$BrId=$ArrPara[2];
$CoId=$ArrPara[3];
$CgId=$ArrPara[4];
$ClgPara="|".$ExmId."|".$BrId."|".$CoId."|".$CgId."|".$SnNo."|";
$ExmFullName=get_val("select ExmFullName from CtDefExam where ExmStat='1' and ExmId='$ExmId' limit 1","ExmFullName");
$SnName=get_val("select concat(SnYear,'-',SnName) as SnName from Sessions where SnNo='$SnNo' limit 1","SnName");
$branch_name=get_val("select concat('Branch : ', branch_name,' - Pattern : ',pattern_name) as branch_name from " . TABLE_BRANCH . " where CfBrId='$BrId' and EntryStat='1'","branch_name");
$CgName=get_val("select  CgName From Colleges where CgId='$CgId' and EntryStat='1' limit 1","CgName");
$ExmSrNo=GetExmSrNo($ExmId);
$SqlExams="SELECT EmName,EmId FROM `Exams` where CfCoId='$CoId' and EntryStat='1' and CfBrId='$BrId' order by EmSrNo asc";
$ResExams=fexecute($SqlExams);
unset($ArrEmName); unset($ArrEmId);
$ExamWiseCondiValue=array();
$ExamWiseCondiOperator=array();
while($GetExams=farray_fetch($ResExams))
{
    extract($GetExams);
    $ArrEmName[]=$EmName;
    $ArrEmId[]=$EmId;
    
    $GetRecentElgExmSrNo=get_val("select Id from CtExmElgMaster where WrkFlwId='2' and CondEmId='$EmId' and CondId='3' and ExmSrNo<='$ExmSrNo' and EntryStat='1' order by Id desc limit 1","Id");
    if($GetRecentElgExmSrNo!='')
    {	 
        $SqlAtKtCrit="select CondCriteria, CondValue from CtExmElgMaster where Id='$GetRecentElgExmSrNo' and EntryStat='1' limit 1";
        $ResAtKtCrit=fexecute($SqlAtKtCrit);
        $GetAtKtCrit=farray_fetch($ResAtKtCrit);
        extract($GetAtKtCrit);

        $CondiOperator=get_val("SELECT CdSpFlag FROM `codes` WHERE `CdType`='OPRTR' and CdId='$CondCriteria' limit 1","CdSpFlag");
        $ExamWiseCondiValue[$EmId]=$CondValue;
        $ExamWiseCondiOperator[$EmId]=$CondiOperator;
    }
}
?>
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
    .dropdown-menu
    {
        right:auto !important;
    }
	.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: fixed;left: 0;top: 0;width: 100%;height: 100%;width: 100%;height: 100%;display: none;}
	.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
</style>
<html>
<body>
<form method="post" name="ExmMksDash" id="ExmMksDash" autocomplete="off" class="form-group" target="_blank" >
    <div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
    <div class="container-fluid">
        <div class="panel panel-default">
            <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;">
                <div class="row">
                    <div class="form-group col-md-10" style="margin-bottom:0px;font-size:17px;"><strong> Exam Wise Marks DashBoard</strong></div>
                </div>
            </div>
            <div class="panel-body" style="background-color:#eeeeee;">
                <div class="row">
                    <div class="col-md-12" ><?
                        foreach($ArrEmId as $Index => $EmId)
                        {?>
                            <button type='button' class="btn btn-primary VCbtn" onclick='ajax_combo3("VC_DashboardSave.php","#VcDash","#ShowDash","",".body_overlay","ShowMarksDash","<? echo $ClgPara.$EmId."|"; ?>")'><?echo $ArrEmName[$Index]; ?> </button><?
                        }?>
                        
                    </div>
                    <div class="col-md-12" style='padding-top:10px;'>
                        
                        <table width="100%" style="padding-top:10px !important;padding-bottom:10px !important;" >
                            <tr>
                                <td style="font-size:17px;padding-top:10px !important;padding-bottom:10px !important;"><b>Course : </b><? echo $CoName;?> </td>
                                <td style="font-size:15px;"><b>Branch : </b><? echo $branch_name;?> </td>
                                <td align="right" style="font-size:15px;"><b>Intake : </b><? echo $Intake;?> <b># Students : </b><? echo $AdmCount;?> </td>
                            </tr>
                            <tr>
                                <td style="font-size:15px;padding-top:10px !important;padding-bottom:10px !important;"><b >Session : </b><? echo $SnName;?></td>
                                <td style="font-size:15px;"><b>Examination : </b><? echo $ExmFullName;?></td>
                                <td style="font-size:15px;" ><b>College : </b><? echo $CgName;?></td>
                            </tr>
                        </table>
                    </div>
                    <div id="ShowDash" ></div>
                   <?// include 'MarksDashBoardNCommon.php';?>
                </div>
            </div>
        </div>
    </div>
</form>
</body>
</html>