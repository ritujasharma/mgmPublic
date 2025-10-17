<?php
$ShowHeader='1';
$ShowFooter='1';
require("../shared/shared_files.php");

if($_SESSION['uniq_id']=='')
{
    $StuUniqId=base64_decode($_REQUEST['A']);
}

$DualMode=base64_decode($_REQUEST['DPA']);
$ReqStuId=base64_decode($_REQUEST['DD']);
$ApprovMode=base64_decode($_REQUEST['Z']);
$AdmModeId=base64_decode($_REQUEST['AMD']);


$SQL_PERSONAL_STAT="SELECT StuAdmMode, StuWrkFlwMode, EntryRemark, EntryStat, RejectStat,StuId,StuSnNo  from TabStuPersonal where StuUniqId='$StuUniqId'  and StuId='$ReqStuId' limit 1";
$RES_PERSONAL_STAT=fexecute($SQL_PERSONAL_STAT);
$ROW_PERSONAL_STAT=farray_fetch($RES_PERSONAL_STAT);
$WrkFlwId=$StuWrkFlwMode=$ROW_PERSONAL_STAT['StuWrkFlwMode'];
$StuAdmMode=$ROW_PERSONAL_STAT['StuAdmMode'];
$StuId=$ROW_PERSONAL_STAT['StuId'];
$StuSnNo=$ROW_PERSONAL_STAT['StuSnNo'];
$EntryRemark=$ROW_PERSONAL_STAT['EntryRemark'];
$EntryStat=$ROW_PERSONAL_STAT['EntryStat'];
$RejectStat=$ROW_PERSONAL_STAT['RejectStat'];
if($StuAdmMode=='0')
{
    if(!empty($AdmModeId))
    {
        $ConditionForAdmId=" and `StudReqAdmModeId`='$AdmModeId' ";
        $SqlPreAdmStudRequest="SELECT `EntryStat`,`EntryRemark`,`RejectStat` FROM `PreAdmStudRequest` WHERE `StudReqSnNo`='$StuSnNo' $ConditionForAdmId and `StudReqStuId`='$StuId' and `StudReqPayStat`='1' and `StudReqStat`='1' ";
    }
    else
    {
        $SqlPreAdmStudRequest="SELECT StudReqAdmModeId as AdmModeId FROM `PreAdmStudRequest` WHERE `StudReqSnNo`='$StuSnNo' and `StudReqStuId`='$StuId' and `StudReqPayStat`='1' and `StudReqStat`='1' and EntryStat='$EntryStat' and RejectStat='$RejectStat' and EntryRemark='$EntryRemark'";
    }
    
    $ResPreAdmStudRequest=fexecute($SqlPreAdmStudRequest);
    $DataPreAdmStudRequest=farray_fetch($ResPreAdmStudRequest);
    extract($DataPreAdmStudRequest);
}



$Mode=$_REQUEST['Mode'];

if($WrkFlwId=='' and $StuWrkFlwMode=='')
{
    $WrkFlwId=$StuWrkFlwMode=2;
}

if($Mode=="DirectEnroll" )
{
    $sel_session=$_REQUEST['sel_session'];
    $FacId=$_REQUEST['FacId'];
    $sel_level=$_REQUEST['sel_level'];
    $sel_course=$_REQUEST['sel_course'];
    $sel_branch=$_REQUEST['sel_branch'];
    $EmId=$_REQUEST['EmId'];
    $sel_college=$_REQUEST['sel_college'];
	$StuAdmMode=1; // Direct Admission...
	$WrkFlwId=$StuWrkFlwMode=2; // Post Admission Approval Workflow...
}
elseif($DualMode=='DUALFORM')
{
    $StuAdmMode=1; // Direct Admission...
    $WrkFlwId=$StuWrkFlwMode=2; // Post Admission Approval Workflow...
    
    $sel_session=$_REQUEST['sel_session'];
    $FacId=$_REQUEST['FacId'];
    $sel_level=$_REQUEST['sel_level'];
    $sel_course=$_REQUEST['sel_course'];
    $sel_branch=$_REQUEST['sel_branch'];
    $EmId=$_REQUEST['EmId'];
    $sel_college=$_REQUEST['sel_college'];
}

$UsrRoleId=$_SESSION['UsrRoleId'];
$UsrRoleAutoId=get_val("SELECT id from RoleMaster where role_id='$UsrRoleId' and role_type='LOGIN' limit 1","id");

$SqlWrkFlwMasterT="select WrkFlwPId as TWrkFlwPId, WrkFlwOrder as TWrkFlwOrder, WrkFlwStatus as TWrkFlwStatus, WrkFlwRole as TWrkFlwRole, WrkFlwDisEditBS, WrkFlwDisEditAS, WrkFlwBackUrl from CtWrkFlwProcess where WrkFlwId='$StuWrkFlwMode'";
$ResWrkFlwMasterT=fexecute($SqlWrkFlwMasterT);
while($GetWrkFlwMasterT=farray_fetch($ResWrkFlwMasterT))
{
    extract($GetWrkFlwMasterT);
    $ArrOfTWrkFlwPId[]=$TWrkFlwPId;
    $ArrOfTWrkFlwOrder[]=$TWrkFlwOrder;
    $ArrOfTWrkFlwStatus[]=$TWrkFlwStatus;
    $ArrOfTWrkFlwRole[]=$TWrkFlwRole;

    if($TWrkFlwOrder>1)
    {
        $ArrLockForStudLogin[]=$TWrkFlwPId;
    }

    if($TWrkFlwOrder==1 and $_SESSION['uniq_id']!='')
    {
        $FirstWrkFlwPid=$TWrkFlwPId;
    }

    if($TWrkFlwRole==$UsrRoleAutoId)
    {
        $LogInWrkFlwPid=$TWrkFlwPId;
        $WrkFlwDisEditBS1=$WrkFlwDisEditBS;
        $WrkFlwDisEditAS1=$WrkFlwDisEditAS;
        $WrkFlwBackUrl1=$WrkFlwBackUrl;
    }
}

$ArrWrkFlwDisEditBS=array_filter(explode("|", $WrkFlwDisEditBS1));
$ArrWrkFlwDisEditAS=array_filter(explode("|", $WrkFlwDisEditAS1));
if($_SESSION['uniq_id']=="" and ($Mode=="DirectEnroll" or $DualMode=='DUALFORM'))
{
	$WrkFlwBackUrl="DirectStudentEnrollment.php?A=".base64_encode($sel_session)."&B=".base64_encode($FacId)."&C=".base64_encode($sel_level)."&D=".base64_encode($sel_course)."&E=".base64_encode($sel_branch)."&F=".base64_encode($EmId)."&G=".base64_encode($sel_college);
}
$ArrStuAcademicFields=['StuAcadId', 'StuAdmType', 'StuAcadFacId', 'StuAcadCoLvl', 'StuAcadCoId', 'StuAcadBrId', 'StuAcadEmId', 'StuAcadCgId', 'StuAcadEsId', 'StuAcadOpCode','StuType'];
$SqlTabStuAcademic="SELECT `" . implode($ArrStuAcademicFields, "`, `") . "` FROM `TabStuAcademic` WHERE `StuUniqId`='$StuUniqId' AND StuStat='1' and  StuId='$ReqStuId' LIMIT 1";
$ResSqlTabStuAcademic=fexecute($SqlTabStuAcademic);
$RowSqlTabStuAcademic=farray_fetch($ResSqlTabStuAcademic);
extract($RowSqlTabStuAcademic);

if($StuWrkFlwMode=='2' and $Mode!="DirectEnroll" and  $DualMode!='DUALFORM') 
{
    $WrkFlwBackUrl=$WrkFlwBackUrl1."?A=".base64_encode($StuSnNo)."&B=".base64_encode($StuAcadFacId)."&C=".base64_encode($StuAcadCoLvl)."&D=".base64_encode($StuAcadCoId)."&E=".base64_encode($StuAcadBrId)."&F=".base64_encode($StuAcadEmId)."&G=".base64_encode($StuAcadCgId);
}
elseif($StuWrkFlwMode=='3') 
{
    $WrkFlwBackUrl=$WrkFlwBackUrl1."?A=".base64_encode($AdmModeId)."&B=".base64_encode($StuSnNo);
}

//if($_SESSION['uniq_id']!='' AND $StuWrkFlwMode=='3' AND ($StuAdmMode=='2' OR $StuAdmMode=='3'))
if($_SESSION['uniq_id']!='' AND $StuWrkFlwMode=='3')
{
    if(PARAM_CONFIG_MODE=='HBSU')
    {
        $ProceedUrl="MeritCourseColgPreference.php";
    }
    elseif(PARAM_CONFIG_MODE=='PAHSU')
    {
        $ProceedUrl="ApplyForPgCet.php?DD=".base64_encode($ReqStuId);
    }
    else
    {
        $ProceedUrl="stu_home.php";
    }
}

$ArrLockForStudLogin[]='A';
$_SESSION['StuWrkFlwMode']=$StuWrkFlwMode;
$_SESSION['ArrLockForStudLogin']=$ArrLockForStudLogin;
$_SESSION['ApprovMode']=$ApprovMode;
$_SESSION['LogInWrkFlwPid']=$LogInWrkFlwPid;
$_SESSION['StuSnNo']=$StuSnNo;
$_SESSION['AdmModeId']=$AdmModeId;
?>
<!DOCTYPE html>
<html>
    <head>
		<title>Registration Form</title>
		<meta http-equiv="X-UA-Compatible" content="IE=9; IE=8; IE=7; IE=edge,chrome=1" />
		<meta name="author" content="SMB" />
        <meta name="dc.title" CONTENT="Registration Form" />
        <meta itemprop="headline" content="Registration Form" />
        <meta property="og:headline" content="Registration Form" />
        <meta property="og:title" content="Registration Form" />
        <meta http-equiv="Content-Style-Type" content="text/css" />
        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
		<link href=" ../resources/css/stylesheet.min.css?ver=5" type="text/css" rel="Stylesheet" />
		<link href=" ../resources/css/font-awesome.css" rel="stylesheet" />
		<script type="text/javascript" src="../js/jsapi.js"></script>
        <script type="text/javascript" src="../js/moment.min.js"></script>
        <style>
            .body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: fixed;left: 0;top: 0;width: 100%;height: 100%;width: 100%;height: 100%;display: none;}
	        .body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}

            .body_overlay1 {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: fixed;left: 0;top: 0;width: 100%;height: 100%;width: 100%;height: 100%;display: none;}
	        .body_overlay1 div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}

            .table>tbody>tr>td.active{background:#818181 !important; color:white !important;}
            a.active{color:white !important;}
            .table>tbody>tr>td{border:1px solid #ddd;}
            input:invalid{ color: red; }
            .compul{ color: red; }
            .PrintApp{ display: none;}
        </style>
    </head>
	<body>
        <div id="wrapper" style="min-height:auto !important;">
            <div id="page-content-wrapper" style="background-color: transparent;">   <!-- min-height:100%; -->
                <div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
                <div class="body_overlay1"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
				<div class="page-content inset" style="min-height:auto !important; padding:0px 20px 0px 20px !important;">
					<div class="col-md-12" id="startOfPage">
                        <form name="FormTabMenu" id="FormTabMenu" method="post" enctype="multipart/form-data" autocomplete="off">
                            <!-- Tabbed Menu Start -->
                            <?
                                $ArrTabOrder=[1, 2, 3, 4, 5, 6, 7];
                                $ArrSpclVal=['TabStudPersDetails','TabStudAddrDetails','TabStudResDetails','TabStudEduDetails','TabStudAddDetails','TabStudPhotoDetails','TabStudDocDetails'];
                                $ArrTab=['Personal Details', 'Contact Details', 'Reservation Details', 'Qualification Details', 'Additional Details', 'Photo & Signature', 'Document Upload'];
                                $ArrTabTdId=['TabStudPersDetailsTd','TabStudAddrDetailsTd','TabStudResDetailsTd','TabStudEduDetailsTd','TabStudAddDetailsTd','TabStudPhotoDetailsTd' ,'TabStudDocDetailsTd'];
                                $ArrTabHtmlId=['TabStudPersDetails','TabStudAddrDetails','TabStudResDetails','TabStudEduDetails','TabStudAddDetails','TabStudPhotoDetails','TabStudDocDetails'];
                                $ArrTabPanelId=['PanelPersDets','PanelAddrDets','PanelResDets','PanelEduDets','PanelAddDets','PanelPhotoDets','PanelDocDets']; 
                                $ArrPhpPages=['TabStudPersDetails.php','TabStudAddrDetails.php','TabStudResDetails.php','TabStudEduDetails.php','TabStudAddDetails.php','TabStudPhotoDetails.php','TabStudDocDetails.php'];
                                $ArrSaveBtnClass=['BtnPersDetails','BtnAddrDetails','BtnResDetails','BtnEduDetails','BtnAddDetails','BtnPhotoDetails','BtnDocDetails'];
                                $TblArray=array('TabStuPersonal','TabStuAddress','TabStuQualification','TabStuExtraInfo');
                                $TabFields=array('StuFirstNameEng','StuFirstNameMar','StuMidNameEng','StuMidNameMar','StuLastNameEng','StuLastNameMar','StuMothNameEng','StuMothNameMar','StuFullNameEng','StuFullNameMar','StuBirthPlace','StuMobNo','StuEmailId','StuAddrC','StuCityC','StuAddrP','StuCityP','StuQualName','StuQualUni','StuQualClg','StuQualRgNo','StuQualSeatNo','StuQualCgpi','StuQualPlace','StuVoteId','StuAadhaarNo','StuPanNo','StuVisa','StuDriLiceNo','StuFmlyInc','StuPassPort','EntryRemark');

                                if(PARAM_CONFIG_MODE=='SSUHS')
                                {
                                    $ArrTabOrder=[1, 2, 3, 4];
                                    $ArrSpclVal=['TabStudPersDetails','TabStudAddrDetails','TabStudEduDetails','TabStudPhotoDetails','TabStudDocDetails'];
                                    $ArrTab=['Personal Details', 'Contact Details', 'Qualification Details', 'Photo & Signature', 'Document Upload'];
                                    $ArrTabTdId=['TabStudPersDetailsTd','TabStudAddrDetailsTd','TabStudEduDetailsTd','TabStudPhotoDetailsTd','TabStudDocDetailsTd'];
                                    $ArrTabHtmlId=['TabStudPersDetails','TabStudAddrDetails','TabStudEduDetails','TabStudPhotoDetails','TabStudDocDetails'];
                                    $ArrTabPanelId=['PanelPersDets','PanelAddrDets','PanelEduDets','PanelPhotoDets','PanelDocDets']; 
                                    $ArrPhpPages=['TabStudPersDetails.php','TabStudAddrDetails.php','TabStudEduDetails.php','TabStudPhotoDetails.php','TabStudDocDetails.php'];
                                    $ArrSaveBtnClass=['BtnPersDetails','BtnAddrDetails','BtnEduDetails','BtnAddDetails','BtnPhotoDetails','BtnDocDetails'];
                                    $TblArray=array('TabStuPersonal','TabStuAddress','TabStuQualification');

                                    $TabFields=array('StuFirstNameEng','StuFirstNameMar','StuMidNameEng','StuMidNameMar','StuLastNameEng','StuLastNameMar','StuMothNameEng','StuMothNameMar','StuFullNameEng','StuFullNameMar','StuBirthPlace','StuMobNo','StuEmailId','StuAddrC','StuCityC','StuAddrP','StuCityP','StuQualName','StuQualUni','StuQualClg','StuQualRgNo','StuQualSeatNo','StuQualCgpi','StuQualPlace','EntryRemark');
                                }
                                if(PARAM_CONFIG_MODE=='SEBA')
                                {
                                    $ArrTabOrder=[1, 2, 3, 4, 5, 6];
                                    $ArrSpclVal=['TabStudPersDetails','TabStudAddrDetails','TabStudResDetails','TabStudPhotoDetails','TabStudDocDetails'];
                                    $ArrTab=['Personal Details', 'Contact Details', 'Reservation Details', 'Photo & Signature', 'Document Upload'];
                                    $ArrTabTdId=['TabStudPersDetailsTd','TabStudAddrDetailsTd','TabStudResDetailsTd','TabStudPhotoDetailsTd' ,'TabStudDocDetailsTd'];
                                    $ArrTabHtmlId=['TabStudPersDetails','TabStudAddrDetails','TabStudResDetails','TabStudPhotoDetails','TabStudDocDetails'];
                                    $ArrTabPanelId=['PanelPersDets','PanelAddrDets','PanelResDets','PanelPhotoDets','PanelDocDets']; 
                                    $ArrPhpPages=['TabStudPersDetails.php','TabStudAddrDetails.php','TabStudResDetails.php','TabStudPhotoDetails.php','TabStudDocDetails.php'];
                                    $ArrSaveBtnClass=['BtnPersDetails','BtnAddrDetails','BtnResDetails','BtnPhotoDetails','BtnDocDetails'];
                                    $TblArray=array('TabStuPersonal','TabStuAddress','TabStuExtraInfo');
                                    $TabFields=array('StuFirstNameEng','StuFirstNameMar','StuMidNameEng','StuMidNameMar','StuLastNameEng','StuLastNameMar','StuMothNameEng','StuMothNameMar','StuFullNameEng','StuFullNameMar','StuBirthPlace','StuMobNo','StuEmailId','StuAddrC','StuCityC','StuAddrP','StuCityP','StuQualName','StuQualUni','StuQualClg','StuQualRgNo','StuQualSeatNo','StuQualCgpi','StuQualPlace','StuVoteId','StuAadhaarNo','StuPanNo','StuVisa','StuDriLiceNo','StuFmlyInc','StuPassPort','EntryRemark');
                                }
                                if($StuWrkFlwMode==2)
                                {
                                    $OrdAcad=array_search('TabStudDocDetails', $ArrSpclVal);
                                    array_splice($ArrTabOrder, $OrdAcad, 0, $OrdAcad+1);
                                    array_splice($ArrSpclVal, $OrdAcad, 0, "TabStudAcadDetails");
                                    array_splice($ArrTab, $OrdAcad, 0, "Admission Details");
                                    array_splice($ArrTabTdId, $OrdAcad, 0, "TabStudAcadDetailsTd");
                                    array_splice($ArrTabHtmlId, $OrdAcad, 0, "TabStudAcadDetails");
                                    array_splice($ArrTabPanelId, $OrdAcad, 0, "PanelAcadDets");
                                    array_splice($ArrPhpPages, $OrdAcad, 0, "TabStudAcadDetails.php");
                                    array_splice($ArrSaveBtnClass, $OrdAcad, 0, "BtnAcadDetails");
                                    
                                }
                                if($StuAdmMode==7)
                                {
                                    $OrdExp=array_search('TabStudAddDetails', $ArrSpclVal);
                                    array_splice($ArrTabOrder, $OrdExp, 0, $OrdExp+1);
                                    array_splice($ArrSpclVal, $OrdExp, 0, "TabStudExpDetails");
                                    array_splice($ArrTab, $OrdExp, 0, "Experience Details");
                                    array_splice($ArrTabTdId, $OrdExp, 0, "TabStudExpDetailsTd");
                                    array_splice($ArrTabHtmlId, $OrdExp, 0, "TabStudExpDetails");
                                    array_splice($ArrTabPanelId, $OrdExp, 0, "PanelExpDets");
                                    array_splice($ArrPhpPages, $OrdExp, 0, "TabStudExpDetails.php");
                                    array_splice($ArrSaveBtnClass, $OrdExp, 0, "BtnExpDetails");
                                    array_push($TblArray,'TabStuExpDetails');
                                    
                                    $OrdPub=array_search('TabStudExpDetails', $ArrSpclVal);
                                    array_splice($ArrTabOrder, $OrdPub, 0, $OrdPub+1);
                                    array_splice($ArrSpclVal, $OrdPub, 0, "TabStudPubDetails");
                                    array_splice($ArrTab, $OrdPub, 0, "Publication Details");
                                    array_splice($ArrTabTdId, $OrdPub, 0, "TabStudPubDetailsTd");
                                    array_splice($ArrTabHtmlId, $OrdPub, 0, "TabStudPubDetails");
                                    array_splice($ArrTabPanelId, $OrdPub, 0, "PanelPubDets");
                                    array_splice($ArrPhpPages, $OrdPub, 0, "TabStudPubDetails.php");
                                    array_splice($ArrSaveBtnClass, $OrdPub, 0, "BtnPubDetails");
                                    array_push($TabFields,'StuExpDesignation','StuExpOrgName','StuExpSubject','StuExpTot');
                                    array_push($TabFields,'StuPubJournal','StuPubPlace');
                                    array_push($TblArray,'TabStuPubDetails');
                                }
                                if(PARAM_CONFIG_MODE=='SUK')
                                {
                                    $OrdBank=array_search('TabStudPhotoDetails', $ArrSpclVal);
                                    array_splice($ArrTabOrder, $OrdBank, 0, $OrdBank+1);
                                    array_splice($ArrSpclVal, $OrdBank, 0, "TabStudBankDetails");
                                    array_splice($ArrTab, $OrdBank, 0, "Bank Details");
                                    array_splice($ArrTabTdId, $OrdBank, 0, "TabStudBankDetailsTd");
                                    array_splice($ArrTabHtmlId, $OrdBank, 0, "TabStudBankDetails");
                                    array_splice($ArrTabPanelId, $OrdBank, 0, "PanelBankDets");
                                    array_splice($ArrPhpPages, $OrdBank, 0, "TabStudBankDetails.php");
                                    array_splice($ArrSaveBtnClass, $OrdBank, 0, "BtnBankDetails");
                                    array_push($TblArray,'TabStuBank');
                                    array_push($TabFields,'StuPubJournal','StuBankAcntNo','StuBankIfsc','StuBankAddr','StuBankName','StuBankBrName','StuBankMIcr','StuBankPanNo','StuBankAcntHoldName','StuNomineeName','StuNomineeDOB','StuNomineeRelation');
                                   
                                    $OrdGuard=array_search('TabStudPhotoDetails', $ArrSpclVal);
                                    array_splice($ArrTabOrder, $OrdGuard, 0, $OrdGuard+1);
                                    array_splice($ArrSpclVal, $OrdGuard, 0, "TabStudInsuranceGuardianDetails");
                                    array_splice($ArrTab, $OrdGuard, 0, "Insurance / Guardian Details");
                                    array_splice($ArrTabTdId, $OrdGuard, 0, "TabStudInsuranceGuardianDetailsTd");
                                    array_splice($ArrTabHtmlId, $OrdGuard, 0, "TabStudInsuranceGuardianDetails");
                                    array_splice($ArrTabPanelId, $OrdGuard, 0, "PanelInsuranceGuardianDetails");
                                    array_splice($ArrPhpPages, $OrdGuard, 0, "TabStudInsuranceGuardianDetails.php");
                                    array_splice($ArrSaveBtnClass, $OrdGuard, 0, "BtnInsuranceGuardianDetails");
                                    array_push($TabFields,'StuGuardName','StuGuardOccupation','StuGuardMob','StuGuardRelation');
                                }
                                if(PARAM_CONFIG_MODE=='RS')
                                {
                                    $OrdGuard=array_search('TabStudPhotoDetails', $ArrSpclVal);
                                    // array_splice($ArrTabOrder, $OrdGuard, 0, $OrdGuard+1);
                                    array_splice($ArrSpclVal, $OrdGuard, 0, "TabStudInsuranceGuardianDetails");
                                    array_splice($ArrTab, $OrdGuard, 0, "Guardian Details");
                                    array_splice($ArrTabTdId, $OrdGuard, 0, "TabStudInsuranceGuardianDetailsTd");
                                    array_splice($ArrTabHtmlId, $OrdGuard, 0, "TabStudInsuranceGuardianDetails");
                                    array_splice($ArrTabPanelId, $OrdGuard, 0, "PanelInsuranceGuardianDetails");
                                    array_splice($ArrPhpPages, $OrdGuard, 0, "TabStudInsuranceGuardianDetails.php");
                                    array_splice($ArrSaveBtnClass, $OrdGuard, 0, "BtnInsuranceGuardianDetails");
                                    array_push($TabFields,'StuGuardName','StuGuardOccupation','StuGuardMob','StuGuardRelation');
                                }
                            ?>
                            <div class="row">
                                <div class="resummain mb0 hidden-xs col-md-12">
                                    <table class="table table-responsive reslis pd0 mb0">
                                        <tr>
                                        <?
                                            foreach($ArrTab as $TabKey => $Tab)
                                            {
                                                $TabOrder=$ArrTabOrder[$TabKey];
                                                $SpclVal=$ArrSpclVal[$TabKey];
                                                $TabHtmlId=$ArrTabHtmlId[$TabKey];
                                                $TabTdId=$ArrTabTdId[$TabKey];
                                                $TabPanelId=$ArrTabPanelId[$TabKey];
                                                $PhpPages=$ArrPhpPages[$TabKey];
                                                $SaveBtnClass=$ArrSaveBtnClass[$TabKey];
                                                
                                                $SpclValSetting="return NavigateTab('".$SpclVal."');";
                                                if($EntryStat=='' or $EntryStat=='6' or $EntryStat=='11')
                                                {
                                                    $SpclValSetting="alert('Please Fill Complete Form First...!');";
                                                }
                                        ?>
                                                <td align="center" id="<? echo $TabTdId; ?>">
                                                    <a href="#" onclick="<? echo $SpclValSetting; ?>" id="<? echo $TabHtmlId; ?>" style="text-decoration:none !important;">
                                                        <? echo $Tab; ?>
                                                    </a>
                                                </td>
                                                <input type="hidden" name="ArrTabOrder[]" value="<? echo $TabOrder; ?>" />
                                                <input type="hidden" name="ArrSpclVal[]" value="<? echo $SpclVal; ?>" />
                                                <input type="hidden" name="ArrTabHtmlId[]" value="<? echo $TabHtmlId; ?>" />
                                                <input type="hidden" name="ArrTabTdId[]" value="<? echo $TabTdId; ?>" />
                                                <input type="hidden" name="ArrTabPanelId[]" value="<? echo $TabPanelId; ?>" />
                                                <input type="hidden" name="ArrPhpPages[]" value="<? echo $PhpPages; ?>" />
                                                <input type="hidden" name="ArrSaveBtnClass[]" value="<? echo $SaveBtnClass; ?>" />
                                        <?
                                            }        
                                        ?>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                            <!-- Tabbed Menu End -->
                            <!-- Response Div Start -->
                            <div id="ListOfTab">
                            <?
                                require("TabStudPersDetails.php");
                                require("TabStudAddrDetails.php");

                                if($StuWrkFlwMode==2)
                                {
                                    require("TabStudAcadDetails.php");
                                }

                                require("TabStudResDetails.php");
                                require("TabStudAddDetails.php");
                                require("TabStudEduDetails.php");

                                if(PARAM_CONFIG_MODE=='SUK')
                                {
                                    require("TabStudBankDetails.php");
                                    require("TabStudInsuranceGuardianDetails.php");
                                }

                                if(PARAM_CONFIG_MODE=='RS')
                                {
                                    require("TabStudInsuranceGuardianDetails.php");
                                }

                                if(PARAM_CONFIG_MODE=='HBSU')
                                {
                                    require("TabStudBankDetails.php");
                                }

                                require("TabStudPhotoDetails.php");
                                require("TabStudPubDetails.php");
                                require("TabStudExpDetails.php");
                                require("TabStudDocDetails.php");
                            ?>
                            </div>
                            <!-- Response Div End -->
                            <input type="hidden" name="StuUniqId" id="StuUniqId" value="<? echo $StuUniqId; ?>" />
                            <input type="hidden" name="HidEntryRemark" id="HidEntryRemark" value="<? echo $EntryRemark; ?>" />
                            <input type="hidden" name="EntryStat" id="EntryStat" value="<? echo $EntryStat; ?>" />
                            <input type="hidden" name="RejectStat" id="RejectStat" value="<? echo $RejectStat; ?>" />
                            <input type="hidden" name="WrkFlwId" id="WrkFlwId" value="<? echo $StuWrkFlwMode; ?>" />
                            <input type="hidden" name="StuAdmMode" id="StuAdmMode" value="<? echo $StuAdmMode; ?>" />
                            <input type="hidden" name="UsrRoleAutoId" id="UsrRoleAutoId" value="<? echo $UsrRoleAutoId; ?>" />
                            <input type="hidden" name="LogInWrkFlwPid" id="LogInWrkFlwPid" value="<? echo $LogInWrkFlwPid; ?>" />
                            <input type="hidden" name="FirstWrkFlwPid" id="FirstWrkFlwPid" value="<? echo $FirstWrkFlwPid; ?>" />
							<?
								if($Mode=="DirectEnroll")
								{	?>
									<input type="hidden" name="Mode" id="Mode" value="<? echo $Mode; ?>" /><?
								}?>
							<input type="hidden" name="HidStuId" id="HidStuId" value="<? echo $StuId;?>">
							<input type="hidden" name="DualMode" id="DualMode" value="<? echo $DualMode;?>">
							<input type="hidden" name="ReqStuId" id="ReqStuId" value="<? echo $ReqStuId;?>">
                        </form>
					</div>
				</div>
			</div>
		</div>
		
        <div id="DivResponse"></div>

		<script type="text/javascript">
            function NavigateTab(SpclVal,Loader)
            {
                var LoaderClass=".body_overlay";
                if(Loader==0)
				{
                    LoaderClass="";
                }
                ajax_combo3("TabStudRegFormSave.php","#FormTabMenu","#DivResponse","",LoaderClass,SpclVal);
            }
            NavigateTab('TabStudPersDetails',0);
        </script>
	</body>
</html>
<?
    require("TabStudFetchData.php");
    
$isSubmitted = get_val("SELECT EntryStat FROM `TabStuPersonal` WHERE StuId = '$StuId' LIMIT 1","EntryStat");
if ($isSubmitted != 6) 
{
    ?><script>$(".PrintApp").show();</script><?php
}
?>
<script>
    $(".body_overlay").show();
    $(".body_overlay1").show();
    setTimeout(function(){ $(".body_overlay").hide(); }, 10000);
    setTimeout(function(){ $(".body_overlay1").hide(); }, 2000);

    function CalPercent()
    {
        var Obt=$("#StuQualMarksObt").val();
        var Tot=$("#StuQualMarksTot").val();
        Obt=parseFloat(Obt);
        Tot=parseInt(Tot);
        $("#StuQualPercent").val('');
        $("#StuQualPercent").prop('readonly',false);
        if(Obt!='' && Tot!='')
        {
            if(Obt>Tot)
            {
                $("#StuQualMarksTot").val("");
                $("#StuQualPercent").val("");
                $("#StuQualMarksTot").focus();
                $.alert({
                    icon: 'fa fa-warning',
                    title: 'Warning',
                    content: 'Obtained Marks Must Be Less Than Total Marks...!',
                    type: 'red',
                    typeAnimated: true,
                    buttons: {
                        close: function () {
                        }
                    }
                });
                return false;
            }
            else if(Obt<=Tot)
            {
                var percent=(Obt/Tot) * 100;
                percent=percent.toFixed(2);
                $("#StuQualPercent").val(percent);
                $("#StuQualPercent").prop('readonly',true);
            }
        }
    }
</script>
<?
if(PARAM_CONFIG_MODE!='SSUHS')
{
    if(in_array($EntryStat,$ArrLockForStudLogin) and $_SESSION['uniq_id']!='' and $DualMode=='')
    {
        if($_SESSION['uniq_id']!='' AND $StuWrkFlwMode=='3' AND ($StuAdmMode=='2' OR $StuAdmMode=='3'))
        {
            $StuProfFilledStat = get_val("select EntryStat from TabStuPersonal where StuUniqId='$StuUniqId' and StuStat='1' limit 1","EntryStat");
            ?><script>$('#BtnProceed').attr('disabled',false);</script><?
        }
        ?><script>$('.ApprovDisable').hide();</script><?
        ?><script>$('#BtnSubmitProf').hide();</script><?
        ?><script>$('#AcceptChkBox').attr('checked',true);</script><?
        ?><script> $('#Printpdf').show(); </script><?
    }
    elseif($StuWrkFlwMode=='3' AND $_SESSION['uniq_id']=='')
    {
        ?><script>$('.ApprovDisable').show();</script><?
        ?><script>$('#BtnSubmitProf').hide();</script><?
        ?><script>$('#AcceptChkBox').attr('checked',false);</script><?
        ?><script> $('#Printpdf').hide(); </script><?
        ?><script> $('#BtnDocDetsSave').show(); </script><?
    }
    elseif($ApprovMode!='Approval' and $EntryStat=='A' and $_SESSION['uniq_id']=='')
    {
        ?><script>$('.ApprovDisable').hide();</script><?
        ?><script>$('#BtnSubmitProf').hide();</script><?
        ?><script>$('#AcceptChkBox').attr('checked',true);</script><?
        ?><script> $('#Printpdf').show();</script><?
    }
    elseif($ApprovMode=='Approval' and PARAM_CONFIG_MODE=='BATU' and $_SESSION['CgId']!='' and $EntryStat!='A')
    {
        ?><script>$('.ApprovDisable').show();</script><?
        ?><script>$('#BtnSubmitProf').show();</script><?
        ?><script>$('#AcceptChkBox').attr('checked',false);</script><?
    }
    elseif($ApprovMode=='Approval')
    {
        ?><script>$('.ApprovDisable').hide();</script><?
        ?><script>$('#BtnSubmitProf').hide();</script><?
        ?><script>$('#AcceptChkBox').attr('checked',true);</script><?
        ?><script> $('#Printpdf').show();</script><?
    }
    elseif(in_array($EntryStat,$ArrLockForStudLogin))
    {
    ?><script> $('#Printpdf').show();</script><?
    }
}
elseif(PARAM_CONFIG_MODE=='SSUHS' and $_SESSION['uniq_id']!='')
{
    $StuProfFilledStat = get_val("select EntryStat from TabStuPersonal where StuUniqId='$StuUniqId' and StuStat='1' limit 1","EntryStat");
    if($StuProfFilledStat=='A'){
        ?><script>$('.ApprovDisable').hide();</script><?
        ?><script>$('#BtnSubmitProf').hide();</script><?
        ?><script>$('#AcceptChkBox').attr('checked',true);</script><?
        ?><script> $('#Printpdf').show();</script><?
    }
}

if($EntryStat=='-22'  AND $_SESSION['uniq_id']!='')
{
    ?><script>$('.ApprovDisable').hide();</script><?
    ?><script>$('#BtnSubmitProf').hide();</script><?
    ?><script>$('#AcceptChkBox').attr('checked',false);</script><?
    ?><script> $('#Printpdf').hide(); </script><?
    ?><script> $('#BtnDocDetsSave').show(); </script><?
}

$InfoSchem=GetINFORMATION_SCHEMA($TblArray,$TabFields,$mysql_database);
if($CheckNationality=='')
{
    ?><script>$('.NextAddrTab').hide();</script><?
}

if($CheckStuFullNameEng=='')
{
    ?><script>$('.NextPersTab').hide();</script><?
}

if(PARAM_CONFIG_MODE!='YCMOU')
{
    ?><script>$('#ScholarshipDiv').hide();</script><?php
}
else
{
    ?><script>$('#ScholarshipDiv').show();</script><?php
}

//if session is previous session, then disable saving of academic details
if(PARAM_CONFIG_MODE=='HBSU' and $StuSnNo=='1')
{
	?><script>$(".BtnAcadDetails").hide();</script><?php
}
// mamta
if ($RejectStat == 'D') 
{
    ?><script type="text/javascript">$('.ApprovDisable').hide();alert('Your Admission Is Cancelled By College...!');</script><?
}
?>