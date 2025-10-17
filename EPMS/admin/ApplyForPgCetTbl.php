<?

$SqlPreAdmStudRequest="SELECT StudReqAdmModeId,StudReqAmnt,StudReqPayStat,StudReqSeq FROM `PreAdmStudRequest` where StudReqSnNo='$StuSnNo' and StudReqStuId='$StuId' and StudReqUniqId='$StuUniqId' and StudReqStat='1' and StudReqAdmMode='3'";
$ResSqlPreAdmStudRequest=fexecute($SqlPreAdmStudRequest);
$NumRows=mysqli_num_rows($ResSqlPreAdmStudRequest);
if($NumRows>0){ $mode='edit';}else{$mode='fresh';}
unset($ArrStudReqAdmModeId); $ArrStudReqAmnt=array(); $ArrStudReqPayStat=array();$ArrStudReqSeq=array();
while($StudRequestData=farray_fetch($ResSqlPreAdmStudRequest))
{
    extract($StudRequestData);
    $ArrStudReqAdmModeId[]=$StudReqAdmModeId;
    $ArrStudReqAmnt[$StudReqAdmModeId]=$StudReqAmnt;
    $ArrStudReqSeq[$StudReqAdmModeId]=$StudReqSeq;
    if($StudReqPayStat=='1')
    {
        $ArrStudReqPayStat[$StudReqAdmModeId]=$StudReqAdmModeId;
    }
}
?>
<!-- To Hide & Show Vide PDF button -->
<input type="hidden" id="paycount" name="paycount" value="<?php echo count($ArrStudReqPayStat);?>">
<script type="text/javascript">
    var paycnt = $('#paycount').val();
    if (paycnt>0) { $('#RegFormPdf').show(); }
</script>
<!-- To Hide & Show Vide PDF button -->
<?php

$ArrToUnset=array('ArrAdmCoId','','ArrAdmBrId','ArrAdmEmSrNo','MasterINfo','MasterElgCoPId','MasterElgCoGrpCode','ArrStuQualName','ArrPrefAdmModeId','ArrPrefAdmCoId');
foreach($ArrToUnset as $aa)
{
    unset($$aa);
}

$SqlQualStream="SELECT AdmCoId,AdmBrId,AdmEmSrNo,ElgCoGrpCode,ElgCoPId FROM `CoursesElg` WHERE  ElgCoSnNo='$StuSnNo' and ElgCoAdmMode like '%|3|%' and ElgCoStat='1'";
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


$CurrentDt=date('Y-m-d');
$SnSrNo=GetSnSrNo($StuSnNo);
$SqlCourses="SELECT CoName,CfCoId FROM `Courses` where CfCoId in($ImpArrAdmCoId)";
$ResSqlCourses=fexecute($SqlCourses);
$ArrCourses=array();
while($CourseData=farray_fetch($ResSqlCourses))
{
    extract($CourseData);
    $ArrCourses[$CfCoId]=$CoName;
}

$Sqlbranch="SELECT branch_name,CfBrId FROM `branch` where CfBrId in($ImpArrAdmBrId)";
$ResSqlbranch=fexecute($Sqlbranch);
$ArrBranch=array();
while($branchData=farray_fetch($ResSqlbranch))
{
    extract($branchData);
    $ArrBranch[$CfBrId]=$branch_name;
}

$CommomInQuery="SELECT  distinct PrefAdmModeId,PrefAdmCoId,PrefAdmBrId FROM `AdmModePref` where PrefSnNo='$StuSnNo' and PrefAdmMode='3' and PrefAdmCoId in($ImpArrAdmCoId) and PrefAdmBrId in($ImpArrAdmBrId) and PrefAdmEmSrNo in ($ImpArrAdmEmSrNo) and PrefAdmStat='1'";
$ResCommomInQuery=fexecute($CommomInQuery);
while($PrefAdmModeIdData=farray_fetch($ResCommomInQuery))
{
    extract($PrefAdmModeIdData);
    $ArrPrefAdmModeId[]=$PrefAdmModeId;
    $ArrPrefAdmCoId[]=$PrefAdmCoId."*".$PrefAdmBrId;
}

$UniqArrPrefAdmModeId=array_unique($ArrPrefAdmModeId);
$ImploUniqArrPrefAdmModeId="'".implode("','",$UniqArrPrefAdmModeId)."'";
?>
<!-- Input field added (Mamta) 30-11-2020 -->
    <input type="hidden" name="StuAdmModId" value="<?php echo $ImploUniqArrPrefAdmModeId; ?>">
<?
$AdmModeWiseCourse=array();
foreach($UniqArrPrefAdmModeId as $PrefAdmModeId)
{
    $PrefAdmCoId='';
    foreach($ArrPrefAdmModeId as $KeyValue=>$Value)
    {
        if($Value==$PrefAdmModeId)
        {
            $PrefAdmCoId=$PrefAdmCoId."|".$ArrPrefAdmCoId[$KeyValue];
        }
    }
    $AdmModeWiseCourse[$PrefAdmModeId]=$PrefAdmCoId;

    $FeeDetails=''; 
    $SqlPreAdmSnCalChild="SELECT SnCalDtType FROM `PreAdmSnCalChild` where SnCalSnNo='$StuSnNo' and SnCalAdmModeId='$PrefAdmModeId' and SnCalForId='3' and SnCalAdmStat='1' and EntryStat='E' and SnCalAdmFrmDt <= '$CurrentDt' and SnCalAdmEndDt >= '$CurrentDt' order by SnCalChildId desc limit 1";
    $SnCalDtType=get_val($SqlPreAdmSnCalChild,"SnCalDtType");

    if($StuPhyHand=='-11')//pwd=no
    {
        $ParamForFeeCon=$StuConstiCate;
    }
    elseif($StuPhyHand!='-11')
    {
        $ParamForFeeCon='-11';
    }
    $SqlPreAdmFeeConfig="SELECT FeeConfFor,FeeConfAmount2,FeeConfAmount1 FROM `PreAdmFeeConfig` where FeeConfSnNo='$StuSnNo' and FeeConfStat='1' and EntryStat='E' and FeeConfAdmModeId='$PrefAdmModeId' and FeeConfDtType='$SnCalDtType' and FeeConfFor in ($ParamForFeeCon) and FeeConfCoId='0'";
    $ResSqlPreAdmFeeConfig=fexecute($SqlPreAdmFeeConfig);
    while($DataFeeConfig=farray_fetch($ResSqlPreAdmFeeConfig))
    {
        extract($DataFeeConfig);
        $FeeDetails=$FeeDetails."*".$FeeConfFor."*".$FeeConfAmount1."*".$FeeConfAmount2."*";
    }

    $AdmModeIdWiseFeeDet[$PrefAdmModeId]=$FeeDetails;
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
	.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: fixed;left: 0;top: 0;width: 100%;height: 100%;width: 100%;height: 100%;display: none;}
	.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
</style>
<table class="table table-bordered table-hover">
    <thead>
        <tr>
            <th style='text-align:center' width="5%" >Sr No.</th>
            <th style='text-align:center'>Action</th>
            <th style="padding-left:15px!important;">Apply For</th>
            <th style='text-align:center'>Application Fees</th>
            <th style="padding-left:15px!important;">Paid Status</th>
            <th style="padding-left:15px!important;<?if($CenterPrefCount==0 ){?> display:none;<?}?>" >Choose Exam Center</th>
            <th style="padding-left:15px!important;">Applicable For</th>
            
        </tr>
    </thead>
    <tbody> <?
        
        $SqlCoSchedules="SELECT CShAdmModeId  FROM `CoSchedules` WHERE `CShSnNo` = '$StuSnNo' and CShStatus!='1'";
        $ResSqlCoSchedules=fexecute($SqlCoSchedules); unset($ArrCShAdmModeId);
        while($DataCoSchedules=farray_fetch($ResSqlCoSchedules))
        {
            extract($DataCoSchedules);
            $ArrCShAdmModeId[]=$CShAdmModeId;
        }
        $SqlAdmModeConfig="SELECT AdmModeId,AdmModeName,AdmModeType,AdmModeExtra FROM `AdmModeConfig` where AdmModeType='3' and AdmModeStat='1' and AdmModeId in ($ImploUniqArrPrefAdmModeId) ";
        $ResAdmModeConfig=fexecute($SqlAdmModeConfig);
        $NumRows=mysqli_num_rows($ResAdmModeConfig);
        $C=1;
        if($NumRows > 0)
        {
            while($AdmModeData=farray_fetch($ResAdmModeConfig))
            {
                extract($AdmModeData);
                $DecodeAdmModeExtra=json_decode($AdmModeExtra);
                $CenterPrefCount=$DecodeAdmModeExtra->CenterPrefCount;
             
                $AdmIdWiseFeesSet=$AdmModeIdWiseFeeDet[$AdmModeId];
                $PaymentStat=0;
                $AdmIdWiseCourse=array_unique(array_filter(explode('|',$AdmModeWiseCourse[$AdmModeId])));?>
                <tr>
                    <td align="center" rowspan="<? echo count($AdmIdWiseCourse)+1;?>" ><? echo $C++;?></td>
                    <td align="center" rowspan="<? echo count($AdmIdWiseCourse)+1;?>"><?
                        if(in_array($AdmModeId,$ArrStudReqPayStat))
                        {
                            $PaymentStat=1;?>
                            <i class="fa fa-check" aria-hidden="true" style="color:green;font-size:16px !important;"></i>
                            <input type="hidden" name="HidChk[]" id="HidChk_<? echo $AdmModeId;?>" value="<?echo $AdmModeId; ?>"> <?
                        }
                        elseif(in_array($AdmModeId,$ArrCShAdmModeId))
                        {
                            echo "<span style='color:red'>Session Closed</span>";
                        }
                        else 
                        {
                           ?>
                            <input type="checkbox" name="Chk[]" id="Chk_<? echo $AdmModeId;?>" onchange='ajax_combo3("ApplyForPgCetSave.php","#ApplyForPgCet","#SaveMsg","",".body_overlay","ShowSeqForId","<?echo $AdmModeId; ?>")' value="<?echo $AdmModeId; ?>" <? if(in_array($AdmModeId,$ArrStudReqAdmModeId)){?> checked <? }?> ><?
                        }?>   
                    </td>
                    <td rowspan="<? echo count($AdmIdWiseCourse)+1;?>" style="padding-left:15px!important;"><? echo $AdmModeName;?></td>
                        
                    <td align="right" id="Fees_<?echo $AdmModeId;?>" width="10%" rowspan="<? echo count($AdmIdWiseCourse)+1;?>"> 
                        <? echo $ArrStudReqAmnt[$AdmModeId];?> 
                    </td>
                   
                    <input type="hidden" name="HidFees_<?echo $AdmModeId; ?>" id="HidFees_<?echo $AdmModeId; ?>" value="<? echo $ArrStudReqAmnt[$AdmModeId];?>">
                    <input type="hidden" name="AdmMnode<?echo $AdmModeId; ?>" id="AdmMnode<?echo $AdmModeId; ?>" value="<? echo $AdmModeType;?>">

                    <td width="8%" rowspan="<? echo count($AdmIdWiseCourse)+1;?>" align="center"> 
                        <? if(in_array($AdmModeId,$ArrStudReqPayStat))
                        { echo "Paid";}?>
                    </td>
                    
                    <? 
                    if($CenterPrefCount > 0 )
                    {?>
                       
                        <td  rowspan="<? echo count($AdmIdWiseCourse)+1;?>" align="center"> 
                            <a href="#" class="ModalCentPref" style="color:green; text-decoration:none;" data-toggle="modal" data-target="#ModalCentPref<? echo $AdmModeId; ?>" data-prod-id="ShowTblView<? echo $AdmModeId; ?>" data-id="<? echo $CenterPrefCount.'|'.$PaymentStat.'|'.$StuId.'|'.$AdmModeId.'|'.$StuSnNo; ?>" title="View Details"><i class="fa fa-eye" style="font-size:15px;padding-right:2px;" aria-hidden="true"></i></a>

                            <div id="ModalCentPref<? echo $AdmModeId; ?>" class="modal fade" role="dialog">
                                <div class="modal-dialog" style="left:auto !important; width:70% !important; height:70% !important; padding-top:0px;">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <button type="button" class="close " data-dismiss="modal">&times;</button>
                                            <h4 class="modal-title"><p id="Title<? echo $AdmModeId; ?>" style="margin-bottom:0px;"> Select Exam Center Preferences For <? echo $AdmModeName;?> </p></h4>
                                        </div>
                                        <div class="row modal-body" id="ShowTblView<? echo $AdmModeId; ?>"></div>
                                    </div>
                                </div>
                            </div>
                        </td>
                    <?}
                    ?>  
                    
                </tr>
                
                <?
				
                foreach($AdmIdWiseCourse as $CourseBranch)
                {
                    $ArrCourseBranch=explode('*',$CourseBranch);?> 
                    <tr>
                        <td style="padding-left:15px!important;">
                            <? echo $ArrCourses[$ArrCourseBranch[0]].' ( '.$ArrBranch[$ArrCourseBranch[1]].' ) ';?>
                        </td>
                    </tr><?
                } ?>
         
                
                <input type="hidden" value="<? echo $AdmIdWiseFeesSet; ?>" name="AdmIdWiseFeesSet_<?echo $AdmModeId; ?>">
               
                <input type="hidden" value="<? echo $AdmModeId; ?>" name="AdmModeId[]"> 
                <input type="hidden"  name="AdmModeIdSeqWise[<? echo $AdmModeId; ?>]" id="AdmModeIdSeqWise<?echo $AdmModeId; ?>" value="<?echo $ArrStudReqSeq[$AdmModeId]; ?>"> 
                <?
            }?>
            <tr>
                <td  colspan="3" align="right" style="padding-right:20px!important;"><b>Total Fees</b></td>
                <td align="right" id="TotFees"> </td>
                <td align="right" colspan="3">  </td>
            </tr>
            <tr>
                <td  colspan="3" align="right" style="padding-right:20px!important;"><b>Due Pay Fees</b></td>
                <td align="right" id="TotPayFees">0</td>
                <td align="right" colspan="3"> </td>
            </tr>
            <input type="hidden" name="Amount" id="Amount" value="" >
           
            <?
        }
        else
        {
            ?><tr><td  colspan="6" align="center" style='color:red'><b>Please Fill and Submit The Form OR Entrance Exams is Not Defined Please contact to Examination Department</b></td></tr><?
        }?>
       <input type="hidden" name="Seq" id="Seq" value="<? echo max($ArrStudReqSeq);?>" >
    </tbody>
</table><?

if(count(array_unique($ArrStudReqAdmModeId))==count(array_unique($ArrStudReqPayStat)))
    {?>
        <script>
        $("#BtnPay").prop("disabled",true);
	    $('#BtnPay').attr('onclick','');
        </script><?    
    }
    else
    {?>
        <script>
        $("#BtnPay").prop("disabled",false);
	    $('#BtnPay').attr('onclick','ajax_combo3("ApplyForPgCetSave.php","#ApplyForPgCet","#ShowTbl","",".body_overlay","PayAppFees");');
        </script><?
    }
  
    if(!empty($ArrStudReqPayStat))
    {  ?>
        <script>
             $("#FeeReciept").prop("disabled",false);
        </script><?
    }
    else
    {?>
        <script>
            $("#FeeReciept").prop("disabled",true);
        </script><?
    }?>
