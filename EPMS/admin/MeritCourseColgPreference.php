<?
$ShowHeader='1';
$ShowFooter='1';

require_once("../shared/shared_files.php");
$AdmModeId = base64_decode($_REQUEST['A']);
$PayTrnDone = base64_decode($_REQUEST['B']);
$PayTrnAlertId = base64_decode($_REQUEST['C']);
$SqlPersonal="select StuSnNo, StuId from TabStuPersonal where StuUniqId='$StuUniqId' limit 1";
$ResPersonal=fexecute($SqlPersonal);
$GetPersonal=farray_fetch($ResPersonal);
extract($GetPersonal);
$SnSrNo=GetSnSrNo($StuSnNo);
$AdmModeType = "2";//Merit Based Admission Mode

$ArrToUnset=array('ArrAdmCoId','','ArrAdmBrId','ArrAdmEmSrNo','MasterINfo','MasterElgCoPId','MasterElgCoGrpCode','ArrStuQualName','ArrPrefAdmModeId','ArrPrefAdmCoId');
foreach($ArrToUnset as $aa)
{
    unset($$aa);
}

$SqlQualStream="SELECT AdmCoId,AdmBrId,AdmEmSrNo,ElgCoGrpCode,ElgCoPId FROM `CoursesElg` WHERE  ElgCoSnNo='$StuSnNo' and ElgCoAdmMode like '%|2|%' and ElgCoStat='1'";//and ElgCoStat='1'
$ResQualStream=fexecute($SqlQualStream);
while($GetQualStream=farray_fetch($ResQualStream))
{
    extract($GetQualStream);
    $MasterINfo[]='|'.$AdmCoId.'|'.$AdmBrId.'|'.$AdmEmSrNo.'|';
    $MasterElgCoPId[]=$ElgCoPId;
    $MasterElgCoGrpCode[]=$ElgCoGrpCode;
    $MasterElgCoGrpCode1[]=array_filter(explode('|',$ElgCoGrpCode));
}
$AssociativeElg=array();
$UniqMasterINfo=array_unique($MasterINfo);
$ArrGroupCode=array_unique(array_filter(explode('|',implode('',$MasterElgCoGrpCode)))) ;


foreach($UniqMasterINfo as $index =>$MInfo)
{
    unset($TempArr);unset($GroupWiseINfo);
    foreach($MasterINfo as $index1 =>$MChildInfo)
    {
        if($MChildInfo==$MInfo)
        {
           foreach($ArrGroupCode as $Grpindex =>$Group)
           {
                if(in_array($Group,$MasterElgCoGrpCode1[$index1]))
                {
                    $GroupWiseINfo[]=$Group.'=>'.$MasterElgCoPId[$index1];
                }
           }
        }
    }
    foreach($ArrGroupCode as $Grpindex =>$Group)
    {
        UNSET($GroupWisePId);
        foreach($GroupWiseINfo as $Grpindex =>$TempVal)
        {  
            $TempArrGrp=explode('=>',$TempVal);
            if($TempArrGrp[0]==$Group)
            {
                $GroupWisePId[]=$TempArrGrp[1];
            }
        }
        $TempArr[$Group]=implode('|',$GroupWisePId);
    }
    $AssociativeElg[$MInfo]=$TempArr;
}

$SqlTabStuQualification="select StuQualName from TabStuQualification where StuUniqId='$StuUniqId' and StuId='$StuId' and StuStat='1' and EntryStat='E'";
$ResSqlTabStuQualification=fexecute($SqlTabStuQualification);
while($GetTabStuQualification=farray_fetch($ResSqlTabStuQualification))
{
    extract($GetTabStuQualification);
    $ArrStuQualName[]=$StuQualName;
}
/*print_r($ArrStuQualName); echo "<br>";
print_r($AssociativeElg); echo "<br>";*/
foreach($AssociativeElg as $MasterInfoIndex => $ArrGrpWiseElg)
{
    foreach($ArrGrpWiseElg as $Index => $GrpWiseElg)
    {
        $GrpWiseElgArr=explode('|',$GrpWiseElg);
        $result = array_intersect($GrpWiseElgArr, $ArrStuQualName);
        //echo "intersect";print_r($result);echo "count Check ".count($result)."==".count($GrpWiseElgArr) ."<br>";
        if(count($result)==count($GrpWiseElgArr))
        {
            $MasterInfoInArray=explode('|',$MasterInfoIndex);
            $ArrAdmCoId[]=$MasterInfoInArray[1];
            $ArrAdmBrId[]=$MasterInfoInArray[2];
            $ArrAdmEmSrNo[]=$MasterInfoInArray[3];
        }
    }
}
$ImpArrAdmCoId="'".implode("','",array_unique($ArrAdmCoId))."'";
$ImpArrAdmBrId="'".implode("','",array_unique($ArrAdmBrId))."'";
$ImpArrAdmEmSrNo="'".implode("','",array_unique($ArrAdmEmSrNo))."'";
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
    .body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: fixed;left: 0;top: 0;width: 100%;height: 100%;width: 100%;height: 100%;display: none;}
    .body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
</style>
<script type="text/javascript">
function ToPdf()
{
    document.getElementById("MeritCourseColgPreference").target = "_blank";
    document.MeritCourseColgPreference.action = "MeritCourseColgPreferencePdf.php";
    document.MeritCourseColgPreference.submit();
}
</script>
<div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
<form name="MeritCourseColgPreference" id="MeritCourseColgPreference" method="POST" autocomplete="off">
<div class="container-fluid">
    <div class="panel panel-default">
        <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;">
            <strong>Merit Based Admission Prefernces List</strong>
        </div>
        <div class="panel-body" style="background-color:#EEEEEE;">
            <div class="row">
                <div class="col-md-4 form-group" id="TdAdmModeType">
                   <? SelectAdmModeType(" and  AdmModeType='$AdmModeType' and AdmModeId in (SELECT CShAdmModeId FROM `CoSchedules` where CShSnNo='$StuSnNo' and CShStatus>='1') and  AdmModeId in (SELECT PrefAdmModeId FROM `AdmModePref` WHERE PrefAdmCoId in($ImpArrAdmCoId) and PrefAdmBrId in($ImpArrAdmBrId) and PrefAdmEmSrNo in ($ImpArrAdmEmSrNo))",'1',"form-control input-sm",'AdmModeId','ajax_combo3("MeritCourseColgPreferenceSave.php","#MeritCourseColgPreference","#ShowList","",".body_overlay","ShowList")','1',"Available Courses Applicable"); ?>
                </div>
                <div class="col-md-1">
                    <input class="btn btn-success btn-sm" type="button" name="btn_apply" id="btn_apply" value="Apply" style="margin-top:22px; width:100%;" onclick='return ajax_combo3("MeritCourseColgPreferenceSave.php","#MeritCourseColgPreference","#SaveMsg","",".body_overlay","Apply")' disabled>
                </div>
                <div class="col-md-1">
                    <a href="stu_home.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back" style="margin-top:22px; width:100%;"/></a>
                </div>
                <div class="col-md-3">
                    <a style="color:green; text-decoration:none;float: right;display: none;" href="TabStudRegFormPdf.php?A=<? echo base64_encode($StuUniqId); ?>&DD=<? echo base64_encode($StuId);?>" id="RegPrefFormPdf" target="_blank">Click Here To Download Application Form<i class="fa fa-file-pdf-o" aria-hidden="true" style="color:red; height: 15px; font-size: 18px; float: right;"></i></a>
                </div>
            </div>
        </div>
    </div>
</div>
<input type="hidden" name="AdmModeType" value="2"/>
<div id="SaveMsg"></div>
<div id="ShowList"></div>
<?php if($AdmModeId!=""){?>
<script>
    ajax_combo3("MeritCourseColgPreferenceSave.php","#MeritCourseColgPreference","#ShowList","",".body_overlay","ShowList");
</script>
<?}?>
<?php if($PayTrnDone=="TD"){?>
<script>              
    ajax_combo3("MeritCourseColgPreferenceSave.php","#MeritCourseColgPreference","#SaveMsg","",".body_overlay","ShowAlert",'<? echo $PayTrnAlertId;?>');
</script>
<?}?>
</form>
        
