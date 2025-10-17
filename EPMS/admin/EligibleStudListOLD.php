<?
ob_start();
session_start();
include('../MPDF/mpdf.php');
$mpdf=new mPDF('win-1252','A4-L','','',5,5,56,15,5,6);
$mpdf->useSubstitutions = false; 
$mpdf->simpleTables = true;
$mpdf->SetDisplayMode('fullpage');
require_once("../shared/shared_files.php");
extract($_POST);

if($_SESSION['CgId']!='')
{
    $sel_college=$_SESSION['CgId'];
    $CgName=$_SESSION['CgName'];
}
$CgName=$_SESSION['CgName'];echo $F;
$Flag=base64_decode($_REQUEST['F']);
if($Flag=='Y')
{
    $ReportLabel="Provisional";
}
elseif($Flag=='N')
{
    $ReportLabel="Granted";
}
$faculty_name=get_val("select FcDesc from Faculty where CfFacId='$sel_faculty' limit 1","FcDesc");
$session_year=get_val("select SnYear from Sessions where SnNo='$m_sel_session' limit 1","SnYear");
date_default_timezone_set("Asia/Kolkata"); 
$date=date("d-m-y h:i:s A");

$header='
	<table border="1" width="100%" style="border-collapse: collapse;font-size:14px !important;">
	<tbody>
		<tr>
			<td align="center"><img src="'.UNIVERSITY_LOGO.'" height="08%" width="08%" /></td>
			<td align="center" colspan=""><h3>'.UNIVERSITY_NAME_HALLTICKET.'</h3></td>
		</tr>
		<tr>
			<td colspan="2" align="center"> <h2> <b> ' . $ReportLabel. ' Eligible Student List Report </b></h2></td>
		</tr>
		<tr>
			<td><b>Academic Year :</b>'.$session_year.'</td>
			<td><b>Faculty :</b>'.$faculty_name.'</td>
		</tr>
	</tbody>
    </table>';
    
$footer = '<table width="100%" style="border:0px !important;margin-top:15%;"><tr><td width="33.33%" align="left" style="font-size:11px !important; border:0px !important;">Print Date:'.$date.'</td><td width="33.33%"  style="font-size:11px !important; border:0px !important;">Page {PAGENO} of {nb}</td><td width="33.33%" style="font-size:11px !important; border:0px !important;"></td></tr></table>';

$mpdf->SetHTMLHeader($header);
$mpdf->SetHTMLFooter($footer);

$Arrsel_college=array_filter(explode("|",$sel_college));
$m_sel_course=array_filter(explode('|', $sel_course));
?>
<!DOCTYPE html>
<html>
<head>
	<style>
table, th, td {
    border: 1px solid black;
    border-collapse: collapse;
    padding: 5px;
}
table tr td{font-size:12px;}
</style>
</head>
<body>
    <?
    $PageBrk=0;$m_count=0;
    $ArrQuotaId=array();
    $ArrQuotaName=array();
    $ImplCgId="'".implode("','",$Arrsel_college)."'";
    $ImplCoId="'".implode("','",$m_sel_course)."'";
    $SqlEnt="select distinct EntName,EntId from ". TABLE_EntranceExm ." where EntId in (select distinct CfCetType from icrregnforms where CgId in ($ImplCgId) and CfCoId in($ImplCoId) and BatchNo='$sel_session' ) ";
    $ResSqlEnt=fexecute($SqlEnt);
    $ArrEntName=array();
    while($GetEnt=farray_fetch($ResSqlEnt))
    {
        extract($GetEnt);
        $ArrEntName[$EntId]=$EntName;
    }

    $SqlCat="select CatCode,CatId from ". TABLE_CATEMASTER;
    $ResSqlCat=fexecute($SqlCat);
    $ArrCasteName=array();
    while($GetCat=farray_fetch($ResSqlCat))
    {
        extract($GetCat);
        $ArrCasteName[$CatId]=$CatCode;

    }
    
    $SqlQuot="Select QuotaName,QuotaId from " . TABLE_QUOTA;
    $ResSqlQuot=fexecute($SqlQuot);
    $ArrQuotaName=array();
    while($GetQuota=farray_fetch($ResSqlQuot))
    {
        extract($GetQuota);
        $ArrQuotaName[$QuotaId]=$QuotaName;

    }

    $QuotaName=get_val("Select QuotaName from " . TABLE_QUOTA . " where QuotaId='$CfQuotaId' limit 1","QuotaName"); 
    foreach($Arrsel_college as $CgId)
    {
        $clg_name=get_val("select concat(CgCode,'-',CgName) as clg from Colleges where CgId='$CgId' limit 1","clg");
        foreach($m_sel_course as $CoId)
        {
            $course_name=get_val("select CoName from Courses where CfCoId='$CoId' limit 1","CoName");
            $intake=get_val("select sum(Intake) as Intake from cocolleges where SnNo='$sel_session' And CfCoId='$CoId' And CfCgId='$CgId'","Intake");

            $SqlGetStud="select RgNo,Name,Father,CfLastName,Sex,Caste,CfAdmiCate,CfCetType,CfQuotaId,CfIsProv,CfAdmiDate,CfEligiDate,FullName,CfApprovStat from icrregnforms where CgId='$CgId' and CfCoId='$CoId' and BatchNo='$sel_session'   $ElgDtCondi order by FullName ,Name asc";
            $ResGetStud=fexecute($SqlGetStud);
            $IsData=mysqli_num_rows($ResGetStud);
            //if($IsData!=0)
            {
                $PageBrk++;
                if($PageBrk!='1'){ ?><pagebreak></pagebreak><?}
                $ArrIntake[]=$intake;

                $ArrAdmited[]=$IsData;?>
                <table id="" class="table mytable table-hover table-bordered">
                    <thead>
                    <tr>
                        <th colspan="7" style="text-align:left;font-size:14px !important;">College Name: <? echo $clg_name;?> </th>
                        <th colspan="4" style="text-align:left;font-size:14px !important;">Course Name: <? echo $course_name;?> </th>
                    </tr>
                    <tr style="background-color: #d8d6d4; color: Black;font-family:arial;font-size:10px !important;">
                        <td style="text-align: center;" >Sr.No.</td>
                        <td style="text-align: center;">PR No.</td>
                        <td>Name of the Student as per Last Qualifying Degree</td>
                        <td>CET Type</td>
                        <td style="text-align: center;">Date of Admission</td>
                        <td>Admitted Category</td>
                        <td style="text-align: center;">Gender</td>
                        <td>Student Category</td>
                        <td>Quota</td>
                        <td style="text-align: center;">Eligibility Granted Date</td>
                        <td  style="text-align: center;">Eligibility</td>
                    </tr>
                    </thead>
                    <?
                    $i=1;$CountOfGrant=0;$NotGrantedCount=0; $CounterForPending=0;
                    while($GetResult=farray_fetch($ResGetStud))
                    {
                        extract($GetResult);
                        $CfEligiDate=date("Y-m-d",strtotime($CfEligiDate));
                        
                        if(empty($RgNo))
                        {
                            $NotGrantedCount++;    
                        }
                        if($CfApprovStat=='NE')
                        {
                            $CounterForNotEligible++;
                        }
                        if($CfApprovStat!='NE' and $CfApprovStat!='H' )//not approved by hod
                        {
                            $CounterForPending++;
                        }
                        if($CfIsProv=='N')
                        {
                            $CountOfGrant++;
                        }
                        if(($CfApprovStat=='H' and $RgNo!='' and $ElgDt=='') or ($CfApprovStat=='H' and $RgNo!='' and $ElgDt==$CfEligiDate))
                        {
                            if($CfIsProv==$Flag)
                            {
                                $CfCetTypeName=$ArrEntName[$CfCetType];
                                $AdmiCatName=$ArrCasteName[$CfAdmiCate];
                                $CasteName=$ArrCasteName[$Caste];
                                $QuotaName=$ArrQuotaName[$CfQuotaId];
                                $CfAdmiDate = date("d-m-y", strtotime($CfAdmiDate));
                                $CfEligiDate = date("d-m-Y", strtotime($CfEligiDate));
                                if($CfEligiDate=='01-01-1970'){$CfEligiDate='';}
                                
                                if($CfIsProv=='Y')
                                {
                                    $CfIsProv='Provisional';
                                }
                                elseif($CfIsProv=='N')
                                {
                                    $CfIsProv='Grant';
                                }
                                ?>
                                <tr>
                                    <td style="text-align: center"><?echo ++$m_count; ?></td>
                                    <td style="text-align: center;"><?echo $RgNo; ?></td>
                                    <td><? if(empty($FullName)){echo $CfLastName.' '. $Name .' '.$Father;}else{ echo $FullName;}?></td>
                                    <td><?echo $CfCetTypeName; ?></td>
                                    <td style="text-align: center;"><?echo $CfAdmiDate; ?></td>
                                    <td><?echo $AdmiCatName; ?></td>
                                    <td style="text-align:center"><?php 
                                        if($Sex=='M'){ echo "Male";}elseif($Sex=='F'){echo "Female";}elseif($Sex=='T'){echo "TransGender";}?>
                                    </td>
                                    <td><?echo $CasteName; ?></td>
                                    <td><?echo $QuotaName; ?></td>
                                    <td style="text-align: center;"><?echo $CfEligiDate; ?></td>
                                    <td style="text-align: center;"><? echo $CfIsProv;?></td>
                                </tr> <?   
                            }
                        }
                    }
                    ?>
                 </table>
                 <table width="100%" border="1" id="myTable" class="table mytable table-hover table-bordered table-inverse" style="margin-top:10px;">
                    <tr style="font-weight:bold">
                        <td>Intake : <?echo $intake;?></td>
                        <td>Admitted : <?echo $IsData;?></td>
                        <td>Vacant Seats : <?echo $vacant=($intake - $IsData);?></td>
                        <td>Pending Seats : <?echo $CounterForPending;?></td>
                        <td>Granted : <?echo $CountOfGrant;?></td>
                        <td>Eligibility Not Granted : <?echo $CounterForPending;?></td>
                    </tr>
                </table>
                
                <?
                $ArrCountOfGrant[]=$CountOfGrant;
                $ArrNotGrantedCount[]=$NotGrantedCount;
            }
        }
    } 
     $Vacant= (array_sum($ArrIntake) - array_sum($ArrAdmited));
     
    ?>
    <br><br>
    <table width="100%" border="1" id="myTable" class="table mytable table-hover table-bordered table-inverse" style="margin-top:10px;font-weight:bold">
        <tr><td colspan="2" width="50%">Summary Report</td></tr>
        <tr> 
            <td width="50%">College Intake : </td>
            <td width="50%" align="center"><?echo array_sum($ArrIntake);?></td>
        </tr>
        <tr> 
            <td width="50%">College Admitted Student : </td>
            <td width="50%" align="center"><?echo array_sum($ArrAdmited);?></td>
        </tr>
        <tr> 
            <td width="50%">Vacant Seats : </td>
            <td width="50%" align="center"><?echo $Vacant;?></td>
        </tr>
        <tr> 
            <td width="50%">Eligibility Granted : </td>
            <td width="50%" align="center"><?echo array_sum($ArrCountOfGrant);?></td>
        </tr>
        <tr> 
            <td width="50%">Admission Cancelled :</td>
            <td width="50%" align="center">0</td>
        </tr>
        <tr> 
            <td width="50%">Pending Eligibility : </td>
            <td width="50%" align="center"><?echo $Pending=" ".(array_sum($ArrAdmited) - array_sum($ArrCountOfGrant));?></td>
        </tr>
        <tr> 
            <td width="50%">Eligibility Cancelled : </td>
            <td width="50%" align="center">0</td>
        </tr>
        <tr> 
            <td width="50%">Eligibility Not Granted : </td>
            <td width="50%" align="center"><?echo array_sum($ArrNotGrantedCount);?></td>
        </tr>
        <tr> 
            <td width="50%">Eligibility Proposal accepted as per Court Order :</td> 
            <td width="50%" align="center">0</td>
        </tr>
    </table>
</body>
</html>

<?
$html = ob_get_contents();
ob_end_clean();
$mpdf->WriteHTML($html);
$mpdf->Output(); 
exit;
?>