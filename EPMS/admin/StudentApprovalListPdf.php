<?
ob_start();
require_once("../shared/shared_files.php");
$login_id=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('d-m-Y h:i:s A');
extract($_POST);
include('../MPDF/mpdf.php');
$mpdf=new mPDF('win-1252','A4','','',5,5,55,25,15,10);
$mpdf->SetDisplayMode('fullpage');
//$mpdf->setFooter("||Print Date: $TimeStamp");

$UsrRoleId=$_SESSION['UsrRoleId'];
$SnName=GetSnName($sel_session);
$SnSrNo=GetSnSrNo($sel_session);
$ExmSrNo=GetExmSrNo($ExmId);
$ExmName=GetExmName($ExmId);
$EmName=GetEmName($EmId);
$CoName=GetMasterName("Courses",$sel_course);
$BrName=GetMasterName("branch",$sel_branch);
$SnYear=get_val("select SnYear from Sessions where SnNo='$sel_session' limit 1","SnYear");
$FacName=GetMasterName('Faculty',$sel_faculty);
$ShId=GetShId($sel_session,$ExmId,$EmId);
if($_SESSION['CgId']!="")
{
    $CgId=$_SESSION['CgId'];  
}
else
{
    $CgId=$sel_college;
}

$CollegeSql="select CfPinCod,DsName,CfAdd1,CfAdd2,CgName,TnCode,TnName,CgCode from Colleges where CgId='$CgId' limit 1";
$ResCollege=fexecute($CollegeSql);
$CollData=farray_fetch($ResCollege);
extract($CollData);
$CenterName=$CgName;
if(NAAC_CAPTION=='True')
{
   $NaacDesc= NaacCaption($sel_session); 
}
$SqlCodes="SELECT CdDesc,CdId FROM `codes` WHERE `CdType`='StudAppr'";
$ResSqlCodes=fexecute($SqlCodes);
while($DataCodes=farray_fetch($ResSqlCodes))
{
    extract($DataCodes);
    $ArrCodes[$CdId]=$CdDesc;
}
$role_description=get_val("SELECT role_description FROM `RoleMaster`where role_id='$UsrRoleId' limit 1","role_description");
$ArrApproveStat=array("1"=>"Approval Completed Student List","2"=>"Approval Pending Student List","3"=>"Approval Rejected Student List");
$header='
    <table border="1" width="100%" style="border-collapse: collapse;">
        <tbody>
            <tr>
                <td align="center" width="15%"><img src="'.UNIVERSITY_LOGO.'" height="08%" width="08%" /></td>
                <td align="center" ><h2>'.UNIVERSITY_NAME_HALLTICKET.'</h2><h5>'.$NaacDesc.'</h5>
                '.UNIVERSITY_ADDRESS.'<br>
                </td>
            </tr>
        </tbody>
    </table>
    <table border="1" width="100%" style="border-collapse: collapse;">
    <tbody>        
            <tr>  <td colspan="3" align="center" ><h3>'.$ArrApproveStat[$ApproveStat].' </h3> </td> </tr>
            <tr>
                <td><b>Academic Year</b> : '.$SnYear.'</td>
                <td><b>Faculty </b> : '.$FacName.'</td>
                <td><b>Course </b> : '.$CoName.'</td>
            </tr>
            <tr>
                <td ><b>Branch </b> : '.$BrName.'</td>
                <td colspan="2"><b>Exam </b> : '.$EmName.'</td>
            </tr>
            <tr>
                <td colspan="2" padding="20px;" ><b>College Name : </b>'.$CenterName.' ['.$CgCode.']</td>
                <td> <b>'.$ArrCodes[$ApproveStat] .' By : </b>'.$role_description.'</td>
            </tr>
        </tbody>
    </table>
';
$mpdf->SetHTMLHeader($header);

$footer='
<table width="100%" style="border:0px !important;">
    <tr>
        <td width="33.33%" align="left" style="font-size:12px !important; border:0px;">Print Date:'.$TimeStamp.'</td>
        <td width="13.33%"  style="font-size:12px; border:0px !important; text-align:center;">&nbsp;&nbsp;Page {PAGENO} of {nb}</td> 
    </tr>
</table>
';
$mpdf->SetHTMLFooter($footer);
?>
<html>
<head>
<style type="text/css">
table thead tr {
        background-color:#d8d6d4;
    }
    table thead th {
        font-size:10px;
        padding:3px !important;
        padding-left:05px !important;
    }
    table tbody tr td {
        font-size:10px;
        padding:2px !important;
        padding-left:05px !important;
    }
</style>
</head>
<body>
<?
if(PARAM_CONFIG_MODE=="SSUHS")
{
    $ArrTblHead=array("No","Student Name","PR No.","Fees Paid","LAST ATTANDED UNIVERSITY/COUNCIL/BOARD/ (MIGRATED FROM)","Remark");
    $ArrTblHAlign=array("center","left","center","center","left","left");
    $ArrTblHWidth=array("10%","30%","15%","15%","15%","15%");
}
else
{
    $ArrTblHead=array("No","Student Name","Eligibility No.","PR No.","Admission Type","Status","User Name","Date & Time","Remark");
    $ArrTblHAlign=array("center","left","center","center","left","left","left","left","left");
}
?>
<table border="1" style="border-collapse: collapse;" width="100%">
    <thead>
        <tr><?
        foreach($ArrTblHead as $HeadKey => $TblHead)
        {
            ?><th width="<?php echo $ArrTblHWidth[$HeadKey]; ?>" style="text-align:<? echo $ArrTblHAlign[$HeadKey];?>;"> <?echo $TblHead;?></th> <? 
        }
        ?></tr>
    </thead>
    <tbody>
    <?
       $SqlAdmTyp="select CdDesc,CdId from codes where CdType='StuAdmType'";
        $ResSqlAdmTyp=fexecute($SqlAdmTyp);
        $ArrAdmissionTyp=array();
        while($DataAdm=farray_fetch($ResSqlAdmTyp))
        {
            extract($DataAdm);
            $ArrAdmissionTyp[$CdId]=$CdDesc;
        }
        
        $SqlCodesPrn="select CdDesc,CdId from codes where CdType='PRNRES'";
        $ResSqlCodesPrn=fexecute($SqlCodesPrn);
        $ArrPRNRES=array();
        while($DataPrn=farray_fetch($ResSqlCodesPrn))
        {
            extract($DataPrn);
            $ArrPRNRES[$CdId]=$CdDesc;
        }
       
        $WrkFlwId='2';
        $UsrRoleId=$_SESSION['UsrRoleId'];
        $UsrRoleAutoId=get_val("select id from RoleMaster where role_id='$UsrRoleId' and role_type='LOGIN' limit 1","id");
        $LogInWrkFlwPid=get_val("select WrkFlwPId from CtWrkFlwProcess where WrkFlwId='$WrkFlwId' and WrkFlwRole='$UsrRoleAutoId' limit 1","WrkFlwPId");
        $WrkOrdRole=get_val("select WrkFlwOrder from CtWrkFlwProcess where WrkFlwId='$WrkFlwId' and WrkFlwPId='$LogInWrkFlwPid' limit 1","WrkFlwOrder");

        $SubSelectionCond='';
        if(SHOW_SUB_IN_TAB_FORM=='True')
        {
            $SubSelectionCond=" and b.StuAcadEsId IS NOT NULL and b.StuAcadEsId!='' and b.StuAcadOpCode IS NOT NULL and b.StuAcadOpCode!=''";
        }

        $AdmFeeCond='';
        if(BYPASS_ADM_FEE_MODULE!='True')
        {
            $AdmFeeCond="and a.StuId IN (select StuId from PaymentResponse where Module='AF' and SnNo='$sel_session' and EmId='$EmId')";
        }

        if (PARAM_CONFIG_MODE == 'SSUHS') 
        {
            $PayedFeesStu = "SELECT StuId AS PayStuId, PaymentAmnt from PaymentResponse where Module='AF' and SnNo='$sel_session' and EmId='$EmId'";
            $ResPayedFeesStu=fexecute($PayedFeesStu);
            while($GetPayedFeesStu=farray_fetch($ResPayedFeesStu))
            {
                extract($GetPayedFeesStu);
                $ArrPayedStu[$PayStuId] = $PaymentAmnt;
                $ArrStuIds[] = $PayStuId;
            }

            $StuLastQualiDetail = "SELECT StuId AS QualiStuId, StuQualName FROM `TabStuQualification` WHERE StuStat = 1 AND StuId IN ( '" . implode($ArrStuIds, "', '") . "' )  ORDER BY `StuQualPassYr` ASC";
            $ResLastQualiDetail=fexecute($StuLastQualiDetail);
            while($GetLastQualiDetail=farray_fetch($ResLastQualiDetail))
            {
                extract($GetLastQualiDetail);
                $ArrQualiStuId[$QualiStuId] = $StuQualName;
                $ArrQualiName[] = $StuQualName;
            }
            $FinalQualiArr = array_filter($ArrQualiName);

            $SqlPreQualiDetail = "SELECT ElgCoId, ElgCoName FROM `CoursesElg` WHERE ElgCoId IN ( '" . implode($FinalQualiArr, "', '") . "' )";
            $ResPreQualiDetail=fexecute($SqlPreQualiDetail);
            while($GetPreQualiDetail=farray_fetch($ResPreQualiDetail))
            {
                extract($GetPreQualiDetail);
                $ArrQualiNameMast[$ElgCoId] = $ElgCoName;
            }
        }
        // echo "<pre>";print_r($ArrPayedStu);die();
        $ShowStudRecord=0;
        $SqlStudentList="select distinct(a.StuUniqId), b.StuAdmType, a.EntryTime, a.StuId, a.StuAppNo, a.StuRgNo, a.StuFirstNameEng, a.StuMidNameEng, a.StuLastNameEng, a.StuFullNameEng, a.StuGender, a.StuBirthDate, a.EntryStat, a.RejectStat, a.StuWrkFlwMode , a.StuEnrollNo,a.EntryRemark from TabStuPersonal as a inner join TabStuAcademic as b on a.StuId=b.StuId and a.StuUniqId=b.StuUniqId and a.StuStat=b.StuStat and a.StuSnNo='$sel_session' and a.StuStat='1' and b.StuAcadFacId='$sel_faculty' and b.StuAcadCoLvl='$sel_level' and b.StuAcadCoId='$sel_course' and b.StuAcadBrId='$sel_branch' and b.StuAcadEmId='$EmId' and b.StuAcadCgId='$CgId' and a.StuStat='1' and b.StuStat='1'  $AdmFeeCond $SubSelectionCond ";
        $ResStudentList=fexecute($SqlStudentList);
        $Count=0;
        while($GetStudentList=farray_fetch($ResStudentList))
        {
            extract($GetStudentList);
            $ShowStudRecord=0;
            
            $CfIsProv=get_val("select CfIsProv from icrregnforms where RgNo='$StuRgNo' and CfCoId='$sel_course' limit 1","CfIsProv");
            $PROV_PRN_IDENTIFIER='';
            
            if(SHOW_PROV_PRN_IDENTIFIER=='True' and $CfIsProv=='Y')
            {
                $PROV_PRN_IDENTIFIER=PROV_PRN_IDENTIFIER;
            }

            $CWrkOrdPid=get_val("select WrkFlwOrder from CtWrkFlwProcess where WrkFlwId='$WrkFlwId' and WrkFlwPId='$EntryStat' limit 1","WrkFlwOrder");
            $RWrkOrdPid=get_val("select WrkFlwOrder from CtWrkFlwProcess where WrkFlwId='$WrkFlwId' and WrkFlwPId='$RejectStat' limit 1","WrkFlwOrder");

            if($ApproveStat==1)
            { 
                if($CWrkOrdPid>$WrkOrdRole or $EntryStat=='A')
                {
                    $ShowStudRecord=1;
                }
            }
            elseif($ApproveStat==2)
            {
               
                if($CWrkOrdPid==$WrkOrdRole AND $RWrkOrdPid!=$WrkOrdRole )
                {
                    $ShowStudRecord=1;
                }
            }
            elseif($ApproveStat==3)
            {
                if($RWrkOrdPid==$CWrkOrdPid AND $CWrkOrdPid<=$WrkOrdRole and $EntryStat!='A'and $RWrkOrdPid==$WrkOrdRole)
                {
                    $ShowStudRecord=1;
                }
            }
            elseif($ApproveStat==4)
            {
                if($CWrkOrdPid<$WrkOrdRole and $EntryStat!='A')
                {
                    $ShowStudRecord=1;
                }
            }

            if($ShowStudRecord==1)
            {
                $StudentName=$StuFirstNameEng." ".$StuMidNameEng." ".$StuLastNameEng;
                if(PARAM_CONFIG_MODE=='SSUHS'){
                    $StudentName=$StuFullNameEng;
                }
                if ($CfIsProv=='Y') { $Provisional="Provisional"; }elseif($CfIsProv=='N'){$Provisional="Permanent";}
               
                $CtUserInfo="select Fname, Lname from CtUserInfo where UsrName in (select uname from CtLogin where login_id='$login_id') and IsActive='1' limit 1";
                $ResCtUserInfo=fexecute($CtUserInfo);
                $DataOfCtUserInfo=farray_fetch($ResCtUserInfo);
                extract($DataOfCtUserInfo); 
                $Counter=++$Count;
                $Rmk='';
                if(PARAM_CONFIG_MODE=="SSUHS")
                {
                    $Rmk=$EntryRemark;
                    $StuFess = $ArrPayedStu[$StuId];
                    $StuLastPassUnivId = $ArrQualiStuId[$StuId];
                    $StuLastPassUniv = $ArrQualiNameMast[$StuLastPassUnivId];
                    $ArrTblHdVal=array($Counter,$StudentName,$PROV_PRN_IDENTIFIER.$StuRgNo,$StuFess,$StuLastPassUniv,$Rmk);
                    $ArrTblHVAlign=array("center","left","center","center","left","left");
                   
                }
                else
                {
                    if($ApproveStat=='3')
                    {
                        $Rmk=$EntryRemark;
                    }
                    elseif ($CfApprovStat=='R') 
                    {
                        $Remark=array_filter(explode("/", $CfProvPrnRmk));
                        foreach ($Remark as $key => $value) 
                        {
                            $Rmk=$Rmk.$ArrPRNRES[$value];echo "<br>";
                        }
                    }
                    else
                    {
                        $Rmk=$CfProvPrnRmk;
                    }
                    $ArrTblHdVal=array($Counter,$StudentName,$StuEnrollNo,$PROV_PRN_IDENTIFIER.$StuRgNo,$ArrAdmissionTyp[$StuAdmType],$Provisional,$Fname." ".$Lname,$EntryTime,$Rmk);
                    $ArrTblHVAlign=array("center","left","center","center","left","left","left","left","left");
                }?>
                <tr><?
                    foreach($ArrTblHdVal as $HeadKey => $TblHVal)
                    {
                        ?><td style="text-align:<? echo $ArrTblHVAlign[$HeadKey];?>"> <?echo $TblHVal;?></td> <? 
                    }?>
                </tr><?
            } 
        }
       ?>
    </tbody>
</table>
<?
 if($Count==0)
 {?>
 <table border="1" style="border-collapse: collapse;" width="100%">
     <tr>
         <td style="text-align:center;color:red; vertical-align:middle;" align="center">No Records Found...!</td>
     </tr></table><?
 }?>
</body>
</html>
<?

$html=ob_get_contents();
ob_end_clean();
$mpdf->WriteHTML($html);
$mpdf->Output();
?>