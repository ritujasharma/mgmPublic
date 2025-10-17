<?
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
$CgId=$_SESSION['CgId'];
$CfFcId=$_SESSION['CfFcId'];

$StuAppNo = base64_decode($_REQUEST['A']);
$sel_faculty = base64_decode($_REQUEST['B']);
$sel_course = base64_decode($_REQUEST['C']);
$StuFeePId = base64_decode($_REQUEST['D']);
$ExmId = base64_decode($_REQUEST['E']);
$FeeFormType = base64_decode($_REQUEST['F']);
if ($CgId!='') 
{
    $ColgCondi = " and acad.StuAcadCgId='$CgId'";    
}

$SqlStudDetails="select per.StuFirstNameEng,per.StuMidNameEng,per.StuLastNameEng,per.StuRgNo,per.StuUniqId,per.StuId,per.StuAppNo,per.StuSnNo,per.StuGender, res.StuPhyHand,res.StuSocialRes,res.StuConstiCate,res.StuAdmScheme,res.StuNonCrmCert,acad.StuAcadFacId,acad.StuAcadCoId,acad.StuAcadBrId,acad.StuAcadEmId,acad.StuAcadCgId from  TabStuPersonal as per join TabStuReservation as  res ON per.StuId = res.StuId join TabStuAcademic as acad ON per.StuId = acad.StuId where per.StuAppNo='$StuAppNo' and acad.StuAcadFacId='$sel_faculty' and acad.StuAcadCoId='$sel_course' and acad.StuStat='1'  $ColgCondi";
$ResStudDetails=fexecute($SqlStudDetails);
$RowStudDetails=farray_fetch($ResStudDetails);
$FirstName = $RowStudDetails['StuFirstNameEng'];
$MidName = $RowStudDetails['StuMidNameEng'];
$LastName = $RowStudDetails['StuLastNameEng'];
$FullName = $FirstName." ".$MidName." ".$LastName;
$StuRgNo = $RowStudDetails['StuRgNo'];
$StuUniqId = $RowStudDetails['StuUniqId'];
$StuId = $RowStudDetails['StuId'];
$StuAppNo = $RowStudDetails['StuAppNo'];
$Gender = $RowStudDetails['StuGender'];
$StudentCategory = $RowStudDetails['StuConstiCate'];
$IsHandicap = $RowStudDetails['StuPhyHand'];
$SocialReservation = $RowStudDetails['StuSocialRes'];
$StuFacId = $RowStudDetails['StuAcadFacId'];
$StuCoId = $RowStudDetails['StuAcadCoId'];
$CoName=GetMasterName("Courses",$sel_course);
$StuBrId = $RowStudDetails['StuAcadBrId'];
$BrName=GetMasterName("branch",$sel_branch);
$StuEmId = $RowStudDetails['StuAcadEmId'];
$StuCgId = $RowStudDetails['StuAcadCgId'];
$StuClgType = get_val("select CfCgType from Colleges where CgId='$StuCgId' limit 1","CfCgType");
$StuClgStat = get_val("select CfCgStat from Colleges where CgId='$StuCgId' limit 1","CfCgStat");
$StuSnNo = $RowStudDetails['StuSnNo'];
$StuAdmScheme = $RowStudDetails['StuAdmScheme'];
$StuNonCrmCert = $RowStudDetails['StuNonCrmCert'];
$SnSrNo=GetSnSrNo($StuSnNo);
$SnName=GetSnName($StuSnNo);
$EmName=GetEmName($StuEmId);
$StuNationality = get_val("SELECT StuNationality from TabStuAddress where StuId='$StuId' and StuUniqId='$StuUniqId' limit 1","StuNationality");
$StuQualLvl = get_val("SELECT MAX(StuQualLvl) as StuQualLvl from TabStuQualification where StuId='$StuId' and StuUniqId='$StuUniqId' limit 1","StuQualLvl");
$StuQualUni = get_val("SELECT StuQualUni from TabStuQualification where StuId='$StuId' and StuUniqId='$StuUniqId' and StuQualLvl='$StuQualLvl' limit 1","StuQualUni");

$UnivBoardSql = "SELECT UnivBoardIsHome,UnivBoardState,UnivBoardDist from UnivBoardMaster where UnivBoardId='$StuQualUni' and UnivBoardStat='1' and EntryStat='E' limit 1";
$ResUnivBoard = fexecute($UnivBoardSql);
$RowUnivBoard = farray_fetch($ResUnivBoard);
$IsHomeUniv = $RowUnivBoard['UnivBoardIsHome'];
$IsHomeState = $RowUnivBoard['UnivBoardState'];
$UnivDist = $RowUnivBoard['UnivBoardDist'];

$IsHomeDist=get_val("SELECT DsHome FROM `Districts` WHERE `CfDsId` = '$UnivDist' and DsStat='1' and EntryStat='E' limit 1","DsHome");

$FeesParentSql = "SELECT * FROM `StuAdmFeesParent` where StuAdmFeesSnNo='$StuSnNo' and StuAdmFeesEmId='$StuEmId' and StuAdmFeesStuId='$StuId' and  StuAdmFeesAppNo='$StuAppNo' and StuAdmFeesStat='1' and EntryStat='E' limit 1";
$ResFeesParent = fexecute($FeesParentSql);
$RowFeesParent = farray_fetch($ResFeesParent);

$GetStuAdmFeesId = $RowFeesParent['StuAdmFeesId'];
$GetStuAdmFeesHeadPayStat = get_val("SELECT StuAdmFeesHeadPayStat FROM `StuAdmFeesChild` where StuAdmFeesId='$GetStuAdmFeesId' and StuAdmFeesHeadStat='1' and EntryStat='E' limit 1","StuAdmFeesHeadPayStat");
$GetStudTotFees = $RowFeesParent['StuAdmFeesTot'];
$ExpodeTotFees = array_filter(explode('|', $GetStudTotFees));
foreach ($ExpodeTotFees as $key => $Fees) 
{
    $TotFees+= $Fees;
}
$GetPartialUnviFees = $ExpodeTotFees[1];
$GetStudDueFees = $RowFeesParent['StuAdmFeesDue'];
$GetStudFeesPaid = $RowFeesParent['StuAdmFeesPaid'];

?>
<html>
<head>
<link rel="stylesheet" href="../css/styles.css">
<script src="../js/choosen.js"></script>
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
<script>
    function UploadPayRcptFile(){
    $.ajax({
        url: "AdmFeesOfflinePaymentDetailsSave.php?spcl_value=Save",
        type: "POST",
        data:  new FormData(AdmFeesOfflinePaymentDetailsForm),
        contentType: false,
        processData:false,
        beforeSend: function() {
            $(".body_overlay").show();
        },
        success: function(response) {
            $("#SaveMessage").html(response);
            $(".body_overlay").hide();
        }           
    });
}
</script>
</head>
<body>
<form method="post" name="AdmFeesOfflinePaymentDetailsForm" id="AdmFeesOfflinePaymentDetailsForm" autocomplete="off" class="form-group" action="" enctype="multipart/form-data">
    <div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
    <div class="container-fluid">
        <div class="panel panel-default">
            <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;">
                <div class="row">
                    <div class="form-group col-md-11" style="margin-bottom:0px;">
                        <strong>Add Student Fees Payment Details</strong>
                    </div>
                </div>
            </div>
            <div class="panel-body" style="background-color:#eeeeee;">
                <div class="row">
                    <div class="form-group col-md-2">
                        <label>Academic Year</label>
                        <input type="text" class="form-control input-sm" value="<?echo $SnName;?>" readonly/>
                    </div>
                    <div class="form-group col-md-3">
                        <label>Course</label>
                        <input type="text" class="form-control input-sm" value="<?echo $CoName;?>" readonly/>
                    </div>
                    <div class="form-group col-md-2">
                        <label>Exam</label>
                        <input type="text" class="form-control input-sm" value="<?echo $EmName;?>" readonly/>
                    </div>
                    <div class="form-group col-md-3">
                        <label>Student Name</label>
                        <input type="text" class="form-control input-sm" value="<?echo $FullName;?>" readonly/>
                    </div>
                    <div class="form-group col-md-2">
                        <label>Form No</label>
                        <input type="text" class="form-control input-sm" value="<?echo $StuAppNo;?>" readonly/>
                    </div>
                </div>

                <div class="row">
                    <div class="form-group col-md-2">
                        <?
                        $DispalyCondition = " and CdSpFlag LIKE '%|N|%'";
                        SelectCodes($DispalyCondition,"1","form-control input-sm","PayMode",'ajax_combo3("AdmFeesOfflinePaymentDetailsSave.php","#AdmFeesOfflinePaymentDetailsForm","#SaveMessage","",".body_overlay","PayMode")',"","Payment Mode",'PayModeOf');
                        $DispalyCondition="";
                        ?>
                    </div> 
                    <div class="form-group col-md-2">
                        <label id="RefNoLbl">Reference No</label>
                        <input type="text" name="RefNo" id="RefNo" class="form-control input-sm" value=""/>
                    </div> 
                    <div class="form-group col-md-4">
                        <label>Bank Name</label>
                        <input type="text" name="BnkName" id="BnkName" class="form-control input-sm" value=""/>
                    </div> 
                    <div class="form-group col-md-2">
                        <label>Branch Name</label>
                        <input type="text" name="BrnName" id="BrnName" class="form-control input-sm" value=""/>
                    </div> 
                    <div class="form-group col-md-2">
                        <label id="PayDtLbl">Date</label>
                        <input type="date" name="PayDt" id="PayDt" class="form-control input-sm" value="" />
                    </div>
                    <div class="form-group col-md-2">
                        <label>Total Fees Amount</label>
                        <input type="text" name="TotAmnt" id="TotAmnt" class="form-control input-sm" value="<?php echo $TotFees;?>" readonly/>
                        <input type="hidden" name="HiddTotAmnt" id="HiddTotAmnt" class="form-control input-sm" value="<?php echo $GetStudTotFees;?>" readonly/>
                        <input type="hidden" name="HiddPaidAmnt" id="HiddPaidAmnt" class="form-control input-sm" value="<?php echo $GetStudFeesPaid;?>" readonly/>
                    </div> 
                    <div class="form-group col-md-2">
                        <label>Due Fees Amount</label>
                        <input type="text" name="DueAmnt" id="DueAmnt" class="form-control input-sm" value="<?php echo $GetStudDueFees;?>" readonly/>
                    </div>
                    <div class="form-group col-md-2">
                        <label>Pay Fees Amount <!-- <span style="color:red;">(Minimum Paid Amount - <?php //echo $InitialPayAmnt;?>)</span> --></label><span style="color:red">*</span>
                        <?
                            /*Old Version*
                            $ListOfArrays = GetSchemeWiseFee($SnSrNo,$StuFacId,$StuCoId,$StuBrId,$StuEmId,$Gender,$StudentCategory,$IsHandicap,'',$SocialReservation,$StuClgType,$StuAppNo,$StuNationality,'0','0',$IsHomeUniv,$IsHomeState,$IsHomeDist,True);

                            $HeadArray = $ListOfArrays['ChildFeesHead'];
                            $CompHeadIdArray = $ListOfArrays['ArrCompulsoryFeeHeads'];
                            $HeadIdArray = $ListOfArrays['ArrFeeHeadId'];
                            $HeadTypeArray = $ListOfArrays['ArrFeeHeadType'];
                            $HeadAmountArray = $ListOfArrays['ArrFeeHeadAmount'];
                            $TotalAdmFees = $ListOfArrays['TotalAdmFees'];
                            $MinInstAmount = $ListOfArrays['MinInstAmount'];
                            *Old Version*/

                            $ArrOfData = GetSchemeWiseFeeDetails($SnSrNo,$StuFacId,$StuCoId,$StuBrId,$StuEmId,$Gender,$StudentCategory,$IsHandicap,$StuClgStat,$SocialReservation,$StuClgType,$StuAppNo,$StuNationality,$IsHomeUniv,$IsHomeState,$IsHomeDist,$StuAdmScheme,$StuNonCrmCert);

                            $FeeSchmId = $ArrOfData['FeeSchmId'];
                            $FeeSchm = $ArrOfData['FeeSchm'];

                            $FeesFor = $ArrOfData['ParentFeesHead'];
                            $HeadArray = $ArrOfData['ChildFeesHead'];
                            $CompHeadIdArray = $ArrOfData['ArrCompulsoryFeeHeads'];
                    
                            $FeeIdArray = $ArrOfData['ArrFeeId'];
                            $HeadIdArray = $ArrOfData['ArrFeeHeadId'];
                            $HeadTypeArray = $ArrOfData['ArrFeeHeadType'];
                            $HeadAmountArray = $ArrOfData['ArrFeeHeadAmount'];

                            $CombineHeadAmnt = $ArrOfData['ArrOfCombineHeadAmnt'];
                            $TotalAdmFees = $ArrOfData['TotalAdmFees'];
                            $MinInstAmount = $ArrOfData['MinInstAmount'];

                            ///$MiniPayAmnt = GetModeWiseInitialFeeAmount($HeadArray,$CompHeadIdArray,$HeadIdArray,$HeadTypeArray,$HeadAmountArray,$TotalAdmFees,$MinInstAmount);

                            foreach ($HeadIdArray as $key => $EachHeadIdArray) 
                            {
                                foreach ($EachHeadIdArray as $key1 => $EachHeadId) 
                                { 
                                    $All_HeadId[] = $EachHeadId;
                                }
                            }

                            foreach ($HeadArray as $key1 => $EachHeadArray) 
                            {
                                foreach ($EachHeadArray as $key2 => $EachHead) 
                                { 
                                    $All_HeadArray[] = $EachHead;
                                }
                            }

                            foreach ($HeadTypeArray as $key => $EachHeadTypeArray) 
                            {
                                foreach ($EachHeadTypeArray as $key1 => $EachHeadType) 
                                { 
                                    $All_HeadTypeArray[] = $EachHeadType;
                                }
                            }

                            foreach ($HeadAmountArray as $key => $EachHeadAmountArray) 
                            {
                                foreach ($EachHeadAmountArray as $key1 => $EachHeadAmount) 
                                { 
                                    $All_HeadAmountArray[] = $EachHeadAmount;
                                }
                            }

                            $MiniPayAmnt = GetModeWiseInitialFeeAmount($All_HeadArray,$CompHeadIdArray,$All_HeadId,$All_HeadTypeArray,$All_HeadAmountArray,$TotalAdmFees,$MinInstAmount);


                            $InitialPayAmnt = min($MiniPayAmnt,$GetStudDueFees);

                            $OnBlurFunct = "return CalInitialFeeAmount('".$GetStudDueFees."','".$InitialPayAmnt."',this.value,'PayAmnt')";

                            /*if ($GetStudFeesPaid==0) 
                            {
                                if(ALLOW_PARTIAL_PAYMENT=="1") //0:Not Allowed | 1:Allowed
                                {
                                    $InitialPayAmnt = $GetPartialUnviFees; 
                                }
                                else
                                {
                                    $InitialPayAmnt = $TotFees; 
                                }
                                $OnBlurFunct = "return CalInitialFeeAmount('".$TotFees."','".$InitialPayAmnt."',this.value,'PayAmnt')";
                            }
                            else
                            {
                                ///$InitialPayAmnt = '0';
                                $InitialPayAmnt = $GetStudDueFees;
                                $OnBlurFunct = "return CalBalanceFeeAmount('".$GetStudDueFees."','".$InitialPayAmnt."',this.value,'PayAmnt')";
                            }*/
                        ?>
                        <input type="text" name="PayAmnt" id="PayAmnt" class="form-control input-sm" value="" onblur="<?php echo $OnBlurFunct;?>"/>
                    </div>
                    <div class="form-group col-md-2">
                        <label id="PayRcptLbl">Receipt </label> <span style="color:red">*</span>
                        <?if ($StuAdmPayRcpt=='') {?>
                            <input type="file" class="form-control input-sm" name="PayRcpt" id="PayRcpt" value="<?echo $StuAdmPayRcpt;?>" />
                        <?
                        }
                        else
                        {
                        ?>  
                        <button type="button" class="open-AddBookDialog btn btn-success btn-sm" data-toggle="modal" data-target="#myModal" data-prod-id="<? echo "Challan Photo";?>" data-id="<? echo "../uploads/".$MasterChallanType."/".$StuAdmPayRcpt; ?>" title="View Challan Photo" style="width:100%;">View Challan Photo</button>
                        <?}?>
                    </div> 
                    <? $OnClick = 'return UploadPayRcptFile()';?>
                    <?if ($StuId!=""){?>
                    <div class="form-group col-md-1">
                        <div style="margin-top:25px;">
                            <input class="btn btn-primary btn-sm" type="button" name="Save" id="Save" value="Pay" onclick='<?echo $OnClick;?>' style="width:100%;"/>
                        </div>
                    </div>
                    <?}?>

                    <div class="form-group col-md-1">
                        <div style="margin-top:25px;">
                            <button style="width:100%;" class="btn btn-danger btn-sm" type="button" name="BtnBack" onclick="window.location.assign('AdmFeesOfflinePaymentList.php?A=<?php echo base64_encode($StuSnNo)?>&B=<?echo base64_encode($ExmId)?>&C=<?echo base64_encode($StuFacId)?>&D=<?echo base64_encode($StuCoId)?>&E=<?echo base64_encode($FeeFormType)?>');">Back</button>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="form-group col-md-8 col-md-offset-2">
                    <?php
                        ///GetSchemeWiseFee($SnSrNo,$StuFacId,$StuCoId,$StuBrId,$StuEmId,$Gender,$StudentCategory,$IsHandicap,'',$SocialReservation,$StuClgType,$StuAppNo,$StuNationality,'0','0',$IsHomeUniv,$IsHomeState,$IsHomeDist);

                        $TdColSpan = 4;
                    ?>
                    <table class="table table-bordered">
                        <thead>
                            <tr><th colspan="<?php echo $TdColSpan;?>"><?php echo $FeeSchm;?></th></tr>
                            <tr>
                            <th width="5%">SrNo.</th>
                            <th>Fees Label</th>
                            <th align='center' colspan='2'>Fees Amount</th>
                            <?php
                                /*foreach ($ArrCompHeadNm as $ComHeadkey => $CompHeadNm) 
                                {
                                    echo "<th align='center' colspan='2'>".$CompHeadNm." Fees</th>";
                                }*/
                            ?>
                            </tr>
                        </thead>
                        <tbody>
                        <?php
                            if ($TotalAdmFees==0) 
                            {
                        ?>
                                <tr>
                                    <td colspan="<?php echo $TdColSpan;?>" align="center">
                                        <p style="color:red;padding: 3px;margin:0px;">No Fees Configuration Suitable For This Student Profile...</p>
                                    </td>
                                </tr>
                        <?php
                            }
                            else
                            {
                        ?>
                                <!-- <tr>
                                    <td colspan="<?php //echo $TdColSpan;?>"><?php //echo $FeesFor;?></td>
                                </tr> -->
                        <?php
                                $SqlFeeHeadMaster="SELECT CdId,CdDesc FROM `codes` WHERE `CdType` LIKE '%FormType%'";
                                $ResFeeHeadMaster=fexecute($SqlFeeHeadMaster);
                                unset($ArrHeadMId); unset($ArrHeadMDesc);
                                while($GetFeeHeadMaster=farray_fetch($ResFeeHeadMaster))
                                {
                                    extract($GetFeeHeadMaster);
                                    $ArrHeadMId[]=$CdId;
                                    $ArrHeadMDesc[]=$CdDesc;
                                }

                                foreach ($ArrHeadMId as $key => $HeadMId) 
                                {
                                    $FinalFeesFor = $FeesFor[$key];
                                    $FinalFeeIdArray = $FeeIdArray[$key];
                                    $FinalHeadArray = $HeadArray[$key];
                                    $FinalHeadTypeArray = $HeadTypeArray[$key];
                                    $FinalHeadAmountArray = $HeadAmountArray[$key];

                                    if ($FinalFeesFor!="" and !empty($FeeIdArray[$key])) 
                                    {
                                        ?>
                                        <tr>
                                            <td colspan="<?php echo $TdColSpan;?>"><?php echo $FinalFeesFor;?></td>
                                        </tr>
                                        <?php
                                        foreach ($FinalFeeIdArray as $key => $EachId) 
                                        {   
                                            $EachHeadAmnt = array_filter(explode("|", $FinalHeadAmountArray[$EachId]));

                                            $ArrEachHeadAmnt[$EachId]=$EachHeadAmnt;
                                            ?>
                                            <tr>
                                                <td align="center">
                                                    <?php echo ++$HCount;?>
                                                </td>
                                                <td>
                                                    <?php echo $FinalHeadArray[$EachId];?>
                                                </td>
                                                <?php 
                                                    /*foreach ($ArrCompHeadNm as $ComHeadkey => $CompHeadNm) 
                                                    {
                                                        $Amnt = $EachHeadAmnt[$ComHeadkey];
                                                        if ($Amnt=="") 
                                                        {
                                                            $Amnt = "0";
                                                        }
                                                        echo"<td style='border-right:0px;width:10px;text-align:right'><i class='fa fa-inr'></i></td>
                                                        <td style='border-left:0px;text-align:left'>".$Amnt."</td>";
                                                    }*/
                                                ?>

                                                <?php 
                                                    $Amnt = $CombineHeadAmnt[$EachId];
                                                    if ($Amnt=="") 
                                                    {
                                                        $Amnt = "0";
                                                    }
                                                    echo"<td style='border-right:0px;width:10px;text-align:right'><i class='fa fa-inr'></i></td>
                                                    <td style='border-left:0px;text-align:left'>".$Amnt."</td>";
                                                ?>
                                            </tr>
                                            <?   
                                        } 
                                    }
                                }
                                $TotalAmnt = array_sum($CombineHeadAmnt);
                            ?>
                                <tr>
                                    <td colspan="2">Total</td>
                                    <td align="center" colspan="<?php echo $TdColSpan;?>"><i class='fa fa-inr'></i> <?php echo $TotalAmnt;?></td>
                                </tr>
                        <?php
                            }
                        ?>
                        </tbody>
                    </table>
                    </div>
                </div>

                <div class="row">
                    
                </div>
            </div>   
        </div>
        <div id="ShowList" class="table_responsive abc"></div>
        <div id="SaveMessage"></div>
        <input type="hidden" name="StuUniqId" value="<?echo $StuUniqId;?>">
        <input type="hidden" name="StuAppNo" value="<?echo $StuAppNo;?>">
        <input type="hidden" name="StuId" value="<?echo $StuId;?>">
        <input type="hidden" name="sel_session" value="<?echo $StuSnNo;?>">
        <input type="hidden" name="SnSrNo" value="<?echo $SnSrNo;?>">
        <input type="hidden" name="sel_faculty" value="<?echo $StuFacId;?>">
        <input type="hidden" name="sel_course" value="<?echo $StuCoId;?>">
        <input type="hidden" name="sel_branch" value="<?echo $StuBrId;?>">
        <input type="hidden" name="EmId" value="<?echo $StuEmId;?>">
        <input type="hidden" name="ExmId" value="<?echo $ExmId;?>">
        <input type="hidden" name="sel_college" value="<?echo $StuCgId;?>"> 
        <input type="hidden" name="FeesParentId" value="<?echo $StuFeePId;?>"> 
        <input type="hidden" name="FeeFormType" value="<?echo $FeeFormType;?>"> 
    </div>
</form>
<script>
    $(".abc").hide();
    $("#Entpdf").prop("disabled", true);
    $("#Save").prop("disabled", true);
</script>
<script type="text/javascript">
function CalInitialFeeAmount(TotalAmnt,InitialPayAmnt,PayAmnt,TxtId)
{
    if (isNaN(PayAmnt)) 
    {
        alert('Please Enter Number...!');
        //new_alert('fa fa-warning', 'WARNING', 'Please Enter Number...!', 'Red', 'close','','','',$Element);

        document.getElementById(TxtId).value = '';
        return false;
    }
    else if (InitialPayAmnt!= 0)
    {
        InitialPayAmnt = parseInt(InitialPayAmnt);
        TotalAmnt = parseInt(TotalAmnt);
        PayAmnt = parseInt(PayAmnt);
        
        if (InitialPayAmnt == PayAmnt || TotalAmnt == PayAmnt) 
        {
            return true;
        } 
        else if (InitialPayAmnt > PayAmnt) 
        {
            alert('Please enter minimum amount of Rupees '+InitialPayAmnt);
            ///new_alert('fa fa-warning', 'WARNING', 'You have to pay atleast '+InitialPayAmnt+'  ...!', 'Red', 'close','','','',$Element);
            document.getElementById(TxtId).value = '';
            return false;
        }  
        else if (TotalAmnt < PayAmnt) 
        {
            alert('Amount should not be greater than '+TotalAmnt);
            ///new_alert('fa fa-warning', 'WARNING', 'You have to pay atleast '+InitialPayAmnt+'  ...!', 'Red', 'close','','','',$Element);
            document.getElementById(TxtId).value = '';
            return false;
        }
        else 
        {
            return true;
        }
    }
}

function CalBalanceFeeAmount(DuePayAmnt,InitialPayAmnt,PayAmnt,TxtId)
{
    ///var InitialPayAmnt = parseInt('500');
    var InitialPayAmnt = parseInt(InitialPayAmnt);
    if (isNaN(PayAmnt)) 
    {
        alert('Please Enter Number...!');
        //new_alert('fa fa-warning', 'WARNING', 'Please Enter Number...!', 'Red', 'close','','','',$Element);

        document.getElementById(TxtId).value = '';
        return false;
    }
    else if (InitialPayAmnt!= 0)
    {
        DuePayAmnt = parseInt(DuePayAmnt);
        PayAmnt = parseInt(PayAmnt);

        if (InitialPayAmnt == PayAmnt || DuePayAmnt == PayAmnt) 
        {
            return true;
        } 
        else if (InitialPayAmnt > PayAmnt) 
        {
            alert('Please enter minimum amount of Rupees '+InitialPayAmnt);
            ///new_alert('fa fa-warning', 'WARNING', 'You have to pay atleast '+InitialPayAmnt+'  ...!', 'Red', 'close','','','',$Element);
            document.getElementById(TxtId).value = '';
            return false;
        }  
        else if (DuePayAmnt < PayAmnt) 
        {
            alert('Amount should not be greater than '+DuePayAmnt);
            ///new_alert('fa fa-warning', 'WARNING', 'You have to pay atleast '+InitialPayAmnt+'  ...!', 'Red', 'close','','','',$Element);
            document.getElementById(TxtId).value = '';
            return false;
        }
        else 
        {
            return true;
        }
    }
}
</script>
</body>
</html>