<?
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
require_once("numtoword.php");

$SqlPersonal="select StuSnNo, StuId from TabStuPersonal where StuUniqId='$StuUniqId' limit 1";
$ResPersonal=fexecute($SqlPersonal);
$GetPersonal=farray_fetch($ResPersonal);
extract($GetPersonal);
$SnSrNo=GetSnSrNo($StuSnNo);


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


$SqlCourses="SELECT CoName,CfCoId,CoCode FROM `Courses` where CfCoId in($ImpArrAdmCoId)";
$ResSqlCourses=fexecute($SqlCourses);
$ArrCourses=array();
while($CourseData=farray_fetch($ResSqlCourses))
{
    extract($CourseData);
    $ArrCourses[$CfCoId] = $CoName;
    /*$ArrCourses= array('Id'=> $CfCoId,'Code'=>$CoCode,'Name'=>$CoName);*/
}

$Sqlbranch="SELECT branch_name,CfBrId FROM `branch` where CfBrId in($ImpArrAdmBrId)";
$ResSqlbranch=fexecute($Sqlbranch);
$ArrBranch=array();
while($branchData=farray_fetch($ResSqlbranch))
{
    extract($branchData);
    $ArrBranch[$CfBrId]=$branch_name;
}

$SqlCoCollege="SELECT CfCgId FROM `cocolleges` where CfCoId in($ImpArrAdmCoId) and CfBrId in($ImpArrAdmBrId)";
$ResSqlCoCollege=fexecute($SqlCoCollege);
$ArrCollege=array();
while($CoCollegeData=farray_fetch($ResSqlCoCollege))
{
    extract($CoCollegeData);
    $ArrCollege[$CfCgId]=get_val("select CgName from Colleges where CgId='$CfCgId' limit 1","CgName");
}


$CommomInQuery="SELECT  PrefAdmCgId,PrefAdmModeId,PrefAdmCoId,PrefAdmBrId FROM `AdmModePref` where PrefSnNo='$StuSnNo' and PrefAdmMode='$AdmModeType' and PrefAdmModeId='$AdmModeId' and PrefAdmCoId in($ImpArrAdmCoId) and PrefAdmBrId in($ImpArrAdmBrId) and PrefAdmEmSrNo in ($ImpArrAdmEmSrNo) and PrefAdmStat='1'";
$ResCommomInQuery=fexecute($CommomInQuery);
unset($ArrPrefAdmModeId); unset($ArrPrefAdmCoId);
while($PrefAdmModeIdData=farray_fetch($ResCommomInQuery))
{
    extract($PrefAdmModeIdData);
    $ArrPrefAdmModeId[]=$PrefAdmModeId;

    $ArrPrefAdmCgId[]=$PrefAdmCgId;
    $ArrPrefAdmCollege[] = $ArrCollege[$PrefAdmCgId];

    $ArrPrefAdmCoId[]=$PrefAdmCoId; 
    $ArrPrefAdmCoName[]=$ArrCourses[$PrefAdmCoId];

    $ArrPrefAdmBrId[]=$PrefAdmBrId;  
    $ArrPrefAdmBrName[]=$ArrBranch[$PrefAdmBrId];
}

// $ImpArrPrefAdmCoId="'".implode("','",$ArrPrefAdmCoId)."'";
// $ImpArrPrefAdmBrId="'".implode("','",$ArrPrefAdmBrId)."'";
// $SqlExam="SELECT EmId,EmName FROM `Exams` where CfCoId in($ImpArrPrefAdmCoId) and CfBrId in($ImpArrPrefAdmBrId) and EmSrNo in($ImpArrAdmEmSrNo) and EntryStat='1'";
// $ResSqlExam=fexecute($SqlExam);
// $ArrExam=array();
// while($ExamData=farray_fetch($ResSqlExam))
// {
//     extract($ExamData);
//     $ArrEmId[] = $EmId;
//     $ArrExam[$EmId]=$EmName;
// }
// $ImpArrEmId="'".implode("','",$ArrEmId)."'";

// $SqlExamSub="SELECT EsId ,EsName FROM `ExamSub` where EsEmId in($ImpArrEmId) and EntryStat='1'";
// $ResSqlExamSub=fexecute($SqlExamSubSub);
// $ArrExamSub=array();
// while($ExamSubData=farray_fetch($ResSqlExamSub))
// {
//     extract($ExamSubData);
//     $ArrExamSub[$EsId]=$EsName;
// }

$StudReqId = get_val("SELECT StudReqId from PreAdmStudRequest where StudReqSnNo='$StuSnNo' and StudReqAdmMode='$AdmModeType' and StudReqAdmModeId='$AdmModeId' and StudReqStuId='$StuId' and StudReqUniqId='$StuUniqId' and StudReqStat='1' and EntryStat='E' limit 1","StudReqId");

$StudReqPayStat = get_val("SELECT StudReqPayStat from PreAdmStudRequest where StudReqSnNo='$StuSnNo' and StudReqAdmMode='$AdmModeType' and StudReqAdmModeId='$AdmModeId' and StudReqStuId='$StuId' and StudReqUniqId='$StuUniqId' and StudReqStat='1' and EntryStat='E' limit 1","StudReqPayStat");

$GetPrefSql = "SELECT * from PreAdmStudPref where StudPreStudId='$StuId' and  StudPrefUniqId='$StuUniqId' and StudPrefSnNo='$StuSnNo' and StudPrefAdmMode='$AdmModeType' and StudPrefAdmModeId='$AdmModeId' and StudPrefStat='1' and EntryStat='E'";
$ResPrefSql = fexecute($GetPrefSql);
while($RowPrefSql = farray_fetch($ResPrefSql))
{
    extract($RowPrefSql);
    $ArrStuPrefId[] = $StudPrefId;
}

if (sizeof($ArrStuPrefId)>0) 
{
    ?>
    <!-- <script type="text/javascript">
        $('#btn_apply').attr('disabled',true);
        $('#btn_apply').attr('onclick','#');
    </script> -->
    <?

}

$CapConfigAdmModeId = "|".$AdmModeId."|";

$PipeMinPref = get_val("SELECT CapConfigPrefMin FROM `PreAdmCapConfig` WHERE `CapConfigSnNo`='$StuSnNo' and `CapConfigAdmModeType` = '$AdmModeType' AND `CapConfigAdmModeId` like '%$CapConfigAdmModeId%' and CapConfigStat='1' and EntryStat='E' limit 1","CapConfigPrefMin");
$PipeMaxPref = get_val("SELECT CapConfigPrefMax FROM `PreAdmCapConfig` WHERE `CapConfigSnNo`='$StuSnNo' and `CapConfigAdmModeType` = '$AdmModeType' AND `CapConfigAdmModeId` like '%$CapConfigAdmModeId%' and CapConfigStat='1' and EntryStat='E' limit 1","CapConfigPrefMax");

$ArrOfMinPref=explode("|",$PipeMinPref);
$ArrOfMaxPref=explode("|",$PipeMaxPref);

$MinPref=$ArrOfMinPref[1];
$MaxPref=$ArrOfMaxPref[1];

$GetDateType = get_val("SELECT SnCalDtType  FROM `PreAdmSnCalChild` WHERE SnCalSnNo='$StuSnNo' and SnCalAdmModeId = '$AdmModeId' and SnCalForId='5' and ('$CurrentDate' between SnCalAdmFrmDt AND SnCalAdmEndDt) and SnCalAdmStat='1' and EntryStat='E' limit 1","SnCalDtType");

$StuCast = get_val("SELECT StuConstiCate from TabStuReservation where StuUniqId='$StuUniqId' and StuId='$StuId' limit 1","StuConstiCate");

$StuPhyHand = get_val("SELECT StuPhyHand from TabStuReservation where StuUniqId='$StuUniqId' and StuId='$StuId' limit 1","StuPhyHand");

if($StuPhyHand=="-11")
{
    $FeeConfCondi = $StuCast;
}
elseif($StuPhyHand!="-11")
{
    $FeeConfCondi = "-11";
}

$GetAdmModeWiseAmount = get_val("SELECT FeeConfAmount1 FROM `PreAdmFeeConfig` WHERE FeeConfSnNo='$StuSnNo' and FeeConfAdmModeId = '$AdmModeId' and FeeConfDtType='$GetDateType' and FeeConfFor='$FeeConfCondi' and FeeConfStat='1' and FeeConfCoId ='NULL' and EntryStat='E' limit 1","FeeConfAmount1");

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
        /*.fixed_header{
        table-layout: fixed;
        border-collapse: collapse;
    }

    .fixed_header tbody{
      display:block;
      width: 100%;
      overflow: auto;
      height: 100px;
    }

    .fixed_header thead tr {
       display: block;
    }

    .fixed_header thead {
      background: black;
      color:#fff;
    }

    .fixed_header th, .fixed_header td {
      padding: 5px;
      text-align: left;
      width: 200px;
    }*/
    .amnt-in-words{text-transform: capitalize;}
    .body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: fixed;left: 0;top: 0;width: 100%;height: 100%;width: 100%;height: 100%;display: none;}
    .body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
</style>
<?
if ($MinPref=="" OR $MaxPref=="")
    {
        ?>
            <p>Threshold Preference Value Not Set...!</p>
        <?
    }
else
    {
        ?>
            <!-- <p>Select the Preferred Course+College Combinations from List Below and click Apply to proceed payment. ( Min : <?php //echo $MinPref;?> | Max : <?php// echo $MaxPref;?> )</p> -->
            <p style="color:red">Click on check box to select the preferences and also click on “Apply” to proceed for payment. ( Min : <?php echo $MinPref;?> )</p>
        <?
    }
?>
<table class="table table-bordered table-hover fixed_header">
    <thead>
        <tr>
            <th style="text-align: center;">Sr No.</th>
            <th>Course Name</th>
            <th>Branch Name</th>
            <th>Subjects</th>
            <th>College</th>
            <?php if($GetAdmModeWiseAmount==""){?>
            <th>Fees</th>
            <?}?>
            <th style="text-align: center;">Apply</th>
        </tr>
    </thead>
    <tbody>
        <?php 
        foreach($ArrPrefAdmCoId  as $Key => $SingleCoId)
            {
                $CoName = $ArrPrefAdmCoName[$Key];
                $CoId = $ArrPrefAdmCoId[$Key];
                $BrName = $ArrPrefAdmBrName[$Key];
                $BrId = $ArrPrefAdmBrId[$Key];
                $College = $ArrPrefAdmCollege[$Key];
                $CgId = $ArrPrefAdmCgId[$Key];
                $PrefCode = $CoId."_".$BrId."_".$CgId;

                $PrefId = get_val("SELECT PrefId from AdmModePref where PrefSnNo='$StuSnNo' and PrefAdmMode='$AdmModeType' and PrefAdmModeId='$AdmModeId' and PrefAdmCoId='$CoId' and PrefAdmBrId='$BrId' and PrefAdmCgId='$CgId' and PrefAdmStat='1' and EntryStat='E' limit 1","PrefId");

                $GetCoWiseAmount = get_val("SELECT FeeConfAmount1 FROM `PreAdmFeeConfig` WHERE FeeConfSnNo='$StuSnNo' and FeeConfAdmModeId = '$AdmModeId' and FeeConfCoId='$CoId' and FeeConfDtType='$GetDateType' and FeeConfFor='$FeeConfCondi' and FeeConfStat='1' and EntryStat='E' limit 1","FeeConfAmount1");
                $GetAmount ="";
                if($GetCoWiseAmount!="")
                {
                    $GetAmount = $GetCoWiseAmount;
                }
                else
                {
                    $GetAmount = '';
                }
               

                $Checked = ""; $ChkDisabled = "";
                if (in_array($PrefId, $ArrStuPrefId))
                {  
                    $Checked = "checked";
                    $ChkDisabled = "disabled";
                }

                if(!in_array($BrId,$SubjectFetchedForBrId))
                {
                    unset($ArrOfSubjecName);
                    $SqlSubjectMaster="select EsName from ExamSub where EsEmId IN (select EmId from Exams where EmSrNo='1' and CfBrId='$BrId' and CfCoId='$CoId' and EntryStat='1') and EsType='S' and EntryStat='1'";
                    $ResSubjectMaster=fexecute($SqlSubjectMaster);
                    while($GetSubjectMaster=farray_fetch($ResSubjectMaster))
                    {
                        extract($GetSubjectMaster);
                        $ArrOfSubjecName[]=$EsName;
                    }

                    $PipeSubjectName[]=$a=implode("|",$ArrOfSubjecName);
                    $SubjectFetchedForCoId[]=$CoId;
                    $SubjectFetchedForBrId[]=$BrId;
                }

                if(in_array($BrId,$SubjectFetchedForBrId))
                {
                    $ShowSubjectName=$PipeSubjectName[array_search($BrId,$SubjectFetchedForBrId)];
                }
                else
                {
                    $ShowSubjectName="Not Defined...!";
                }
                
        ?>
            <tr>
                <td align="center"><?php echo ++$Count;?></td>
                <td><?php echo $CoName;?></td>
                <td><?php echo $BrName;?></td>
                <td>
                    <?php echo $ShowSubjectName;?>
                    <!-- <a href="#"class="open-AddBookDialog btn btn-sm view_data" id="<?php echo $Count; ?>" >View Subject</a> -->
                    <!-- <a href="#" class="ModalDocumentViewer1 btn btn-sm btn-primary"
                       data-toggle="modal" data-target="#ModalView1"
                       data-prod-id="Subjects"
                       data-id="<?php echo $ShowSubjectName;?>"
                       title="View Details">
                        View Details
                    </a> -->
                </td>
                <td><?php echo $College;?></td>
                <?php if($GetAdmModeWiseAmount==""){?>
                    <td align="center" width="5%" style="vertical-align: middle!important;">
                        <?php if ($GetAmount!="") 
                        {
                            ?><i class='fa fa-inr'></i> <?php echo $GetAmount;?><?php
                        }?>
                    </td>
                <?}?>
                <td align="center">
                    <?php if (in_array($PrefId, $ArrStuPrefId)){?>
                        <i class="fa fa-check-square-o" aria-hidden="true" style="color: green;"></i>
                        <input type="hidden" name="PrevArrPrefIdAmount[<?php echo $PrefId;?>]" id="PrevArrPrefIdAmount" value="<?php echo $GetAmount;?>">
                    <?
                	}
                	else
                	{
						if ($GetAdmModeWiseAmount=="") 
						{
							$OnChngeCondi = 'ajax_combo3("MeritCourseColgPreferenceSave.php","#MeritCourseColgPreference","#SaveMsg","",".body_overlay","FetchFees","'.$AdmModeId.'")';
						}
						else
						{
							$OnChngeCondi ="#";
						}
                    ?>
                        <input type="checkbox" name="ArrPref[<?php echo $PrefId;?>]" id="ArrPref_<?php echo $PrefId;?>" value="<?php echo $PrefCode;?>" <?php echo $Checked;?> <?php echo $ChkDisabled;?> onchange='<?php echo $OnChngeCondi;?>'> 
                        <input type="hidden" name="ArrPrefId[]" id="ArrPrefId" value="<?php echo $PrefId;?>">
                        <input type="hidden" name="ArrPrefIdAmount[<?php echo $PrefId;?>]" id="ArrPrefIdAmount" value="<?php echo $GetAmount;?>">
                    <?}?>
                </td>
            </tr>
        <?
            }
        ?>
        <?php
        
            $Module=get_val("SELECT CdCode From codes where CdType='ADM_TYPE' and CdId='$AdmModeType' limit 1","CdCode");

            if ($GetAdmModeWiseAmount=="") 
            {
            	$GetTotalAmount = get_val("SELECT StudReqAmnt from PreAdmStudRequest where StudReqSnNo='$StuSnNo' and StudReqAdmMode='$AdmModeType' and StudReqAdmModeId='$AdmModeId' and StudReqStuId='$StuId' and StudReqUniqId='$StuUniqId' and StudReqStat='1' and EntryStat='E' limit 1","StudReqAmnt");

	            if ($GetTotalAmount!="") 
	            {
	                $GetPaidAmount = get_val("SELECT  SUM(PaymentAmnt) as PaymentAmnt from PaymentResponse where EsId='$AdmModeId' and  Module='$Module' and UniqId='$StuUniqId' and StuId='$StuId' and PaymentStat='1' limit 1","PaymentAmnt");
	                if($GetPaidAmount!="")
	                {
	                    $GetBalanceAmount = $GetTotalAmount - $GetPaidAmount;
	                }
	                else
	                {
	                    $GetBalanceAmount = $GetTotalAmount;
	                }
	            }
            ?>
		        <tr>
		            <td colspan="3" style="vertical-align: middle!important;">
		                <b>Balance Fees Amount (<i class='fa fa-inr'></i>)</b></td>
		            <td colspan="4" style="vertical-align: middle!important;">
		                <span><?php echo $GetBalanceAmount;?></span>
		            </td>
		        </tr> 
		        <tr>
		            <td colspan="3" style="vertical-align: middle!important;">
		                <b>Fees Amount To Be Pay (<i class='fa fa-inr'></i>)</b></td>
		            <td colspan="4" style="vertical-align: middle!important;">
		                <span id= "PrefPayAmount"><?php echo $GetBalanceAmount;?></span>
		            </td>
		        </tr>
		        <tr>
		            <td colspan="3" style="vertical-align: middle!important;">
		                <b>Total Fees Amount (<i class='fa fa-inr'></i>)</b></td>
		            <td colspan="4" style="vertical-align: middle!important;">
		                <span id= "PrefTotalAmount"><?php echo $GetTotalAmount;?></span>
		                <input type="hidden" name="PrefTotalAmountTxt" id="PrefTotalAmountTxt">
		            </td>
		        </tr>
		<?php
		    }
            else
            {
            	$GetAdmModeWiseAmount;
            }
        ?>
        <?php 
        if (sizeof($ArrStuPrefId)>0)
        {
        	if ($GetAdmModeWiseAmount!="") 
            {
            	$GetBalanceAmount = $GetAdmModeWiseAmount;
        	}
            //if($GetBalanceAmount>0){?>
            <tr>
                <td colspan="3" style="vertical-align: middle!important;">
                    <b><p> Registration Fees : <i class='fa fa-inr'></i> <?php echo $GetBalanceAmount;?> <span class="amnt-in-words">( <?echo "Rupees ".numberToWords($GetBalanceAmount)." only.";?> )</span></p></b>
                </td>
                <td align="left" colspan="4" style="vertical-align: middle!important;">
                    <?php
                    $OnClick ="";$BtnDisable="";
                    //if ($StudReqPayStat!="1") 
                    {      
                        $StuContactSql ="SELECT StuMobNo, StuEmailId from TabStuAddress where StuUniqId='$StuUniqId' and StuId='$StuId' and StuStat='1' limit 1";
                        $ResStuContactSql = fexecute($StuContactSql);
                        $GetStuContactSql = farray_fetch($ResStuContactSql);

                        $Mobile = $GetStuContactSql['StuMobNo'];
                        $Email = $GetStuContactSql['StuEmailId'];

                        $Amount=$GetBalanceAmount;
                        $MasterId=$AdmModeId;
                        /*$Module=get_val("SELECT CdCode From codes where CdType='ADM_TYPE' and CdId='$AdmModeType' limit 1","CdCode");*/

                        $ArrPayInfoHeaders=["Module","PaymentAmnt","SnNo","UniqId","StuId","MasterId","Email","Mobile"];
                        $ArrPayInfoValues=[$Module,$Amount,$StuSnNo,$StuUniqId,$StuId,$MasterId,$Email,$Mobile];

                        $StrPayInfoHeaders=implode("*", $ArrPayInfoHeaders);
                        $StrPayInfoValues=implode("*", $ArrPayInfoValues);

                        $ArrPayInfo=[$StrPayInfoHeaders, $StrPayInfoValues];
                        $StrPayInfo=implode("^", $ArrPayInfo);

                        /*$StuSnNo=CheckSessCal($AdmModeType,'5');
                        if ($StuSnNo!="")
                        {*/
                            if($Amount>0)
                            {
                                $OnClick = "../MOPG/PayRequest.php?A=".base64_encode($StrPayInfo);
                                $BtnLable = "Pay Online";
                                $BtnDisable ="";
                            }
                            else
                            {
                                $OnClick = "#";
                                $BtnLable = "Pay Online";
                                $BtnDisable = "disabled";
                            }
                        /*}
                        else
                        {
                            $OnClick = "#";
                            $BtnLable = "Payment Facility Not Available";
                            $BtnDisable = "disabled";
                        }*/
                    }
                   /* else
                    {
                        $OnClick = "#";
                        $BtnLable = "Paid";
                        $BtnDisable = "disabled";
                        ?>
                            <script type="text/javascript">
                                $('#RegPrefFormPdf').attr('style','display:block;margin-top: 25px;');
                            </script>
                        <?
                    } */ 

                    if ($GetAdmModeWiseAmount!="" and $StudReqPayStat=="1") 
                    {
                      	$OnClick = "#";
                        $BtnLable = "Paid";
                        $BtnDisable = "disabled";
                    }

                    if ($StudReqPayStat=="1")
                    {
                        ?>
                            <script type="text/javascript">
                                $('#RegPrefFormPdf').attr('style','display:block;margin-top: 25px;');
                            </script>
                        <?
                    }
                    ?>
                    <a class="btn btn-primary btn-sm" name="btn_payonline" id="btn_payonline" href="<?echo $OnClick;?>"  <?php echo $BtnDisable ;?>><?php echo $BtnLable;?></a>
                </td>
            </tr>
        <?php //}?>
        <!-- <input type="hidden" name="GetDateType" id="GetDateType" value="<?php ///echo $GetDateType;?>">
        <input type="hidden" name="GetAmount" id="GetAmount" value="<?php ///echo $GetAmount;?>"> -->
        <?}?>
        <input type="hidden" name="StudReqId" id="StudReqId" value="<?php echo $StudReqId;?>">
        <input type="hidden" name="MinPref" id="MinPref" value="<?php echo $MinPref;?>">
        <input type="hidden" name="MaxPref" id="MaxPref" value="<?php echo $MaxPref;?>">
        <?php
        if ($GetAdmModeWiseAmount!="") 
            {
        ?>
            <input type="hidden" name="GetAdmModeWiseAmount" id="GetAdmModeWiseAmount" value="<?php echo $GetAdmModeWiseAmount;?>">
        <?php
            }
        ?>
    </tbody>
</table>
<!-- <div id="dataModal" class="modal fade container">  
    <div class="modal-dialog col-md-12" style="width:100%!important;">  
        <div class="modal-content">  
            <div class="modal-header">  
                <h4 class="modal-title">Subject List</h4>  
                <button type="button" class="close" data-dismiss="modal">&times;</button>  
            </div>  
            <div class="modal-body" id="document_detail" style="display: inline-block!important;width:100%!important;height: 300px!important">
            </div>  
            <div class="modal-footer">  
                <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>  
            </div>  
        </div>  
    </div>  
</div> -->

<!-- <div class="modal fade container" id="ModalView1">
    <div class="modal-dialog modal-lg" style="width:100%!important;">
        <div class="modal-content">
           
            <div class="modal-header">
                <h4 class="modal-title"><p id="Title" style="margin-bottom:0px;"></p></h4>
                <button style="position: absolute;right: 18px;top: 18px" type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
           
            <div class="modal-body" style="display: inline-block!important;width:100%!important;height: 300px!important">
                <div id="Show"></div>
            </div>
        </div>
    </div>
</div> -->

<script>
    /*$(document).on('click', '.view_data', function() 
    {
        var Id = $(this).attr("id");
        $('#dataModal').modal('show');
        if (Id != '') 
        {
            $.ajax({
            url: "MeritCourseSubject.php",
            method: "POST",
            data: {
            Id: Id
            },
            success: function(data) 
            {
                $('#document_detail').html(data);
                $('#dataModal').modal('show');
            }
            });
        }
    });*/

    /*$(document).on("click", ".ModalDocumentViewer1", function () {
        var Data = $(this).data('id');
        var ar = Data.split('|');
        ar.forEach(myFunction);
        
        var Title = $(this).data('prod-id');
        // $('div#Show').html(Data);
        $('p#Title').text(Title)
    });

    function myFunction(item, index) {
        if(item!=""){
            document.getElementById("div#Show").innerHTML += index + ":" + item + "<br>"; 
        }
    }*/
</script>


