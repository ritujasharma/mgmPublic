<?php
ob_start();
require_once("../shared/shared_files.php");
$login_id=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('d-m-Y h:i:s A');
extract($_POST);
$GetSnYear = GetSnName($sel_session);

$Faculty = GetMasterName('Faculty',$sel_faculty);
include('../MPDF/mpdf.php');
$mpdf=new mPDF('win-1252','A4-L','','',5,5,55,20,10,10);
$mpdf->SetDisplayMode('fullpage');
if($_SESSION['CgId']!='')
{
    $sel_college=$_SESSION['CgId'];
    $CgName=$_SESSION['CgName'];
}
$RmkByName=get_val("select CdDesc from " . TABLE_CODES . " WHERE CdType='RB' and  CdCode not in ('CF') and CdCode='$sel_rmkby' order by CdSeq","CdDesc");

$header='
	<table border="1" width="100%" style="border-collapse: collapse;font-size:14px !important;">
	<tbody>
		<tr>
			<td align="center"><img src="'.UNIVERSITY_LOGO.'" height="08%" width="08%" /></td>
			<td align="center" colspan="2"><h3>'.UNIVERSITY_NAME_HALLTICKET.'</h3></td>
		</tr>
		<tr>
			<td colspan="3" align="center"> <h2> <b>Approved Student List Report </b></h2></td>
		</tr>
		<tr>
			<td><b>Academic Year :</b>'.$GetSnYear.'</td>
			<td colspan="2"><b>Faculty :</b>'.$Faculty.'</td>
			
		</tr>
	</tbody>
	</table>';

$footer = '<table width="100%" style="border:0px !important;margin-top:15%;"><tr><td width="33.33%" align="left" style="font-size:11px !important; border:0px !important;">Print Date:'.$date.'</td><td width="33.33%"  style="font-size:11px !important; border:0px !important;">Page {PAGENO} of {nb}</td><td width="33.33%" style="font-size:11px !important; border:0px !important;"></td></tr></table>';
$mpdf->SetHTMLHeader($header);
$mpdf->SetHTMLFooter($footer);

$Arrsel_college=explode("|",$sel_college);
$m_sel_course=explode('|', $sel_course);
//<td><b>Approved By :</b>'.$RmkByName.'</td>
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
  
    <? $SqlState="Select StateName,StateId from " . TABLE_STATE . " where StateId in (select distinct CfState from icrregnforms where BatchNo='$m_sel_session' and  CfCoId IN ('" . implode($m_sel_course, "', '") . "') )";
    $ResSqlState=fexecute($SqlState);
    $ArrStateName=array();
    while($DataResSqlState=farray_fetch($ResSqlState))
    {
        extract($DataResSqlState);
        $ArrStateName[$StateId]=$StateName;
    }
  
    $SqlCate="select CatCode,CatId from ". TABLE_CATEMASTER ." ";
    $ResSqlCate=fexecute($SqlCate);
    $ArrCatCode=array();
    while($DataResSqlCate=farray_fetch($ResSqlCate))
    {
        extract($DataResSqlCate);
        $ArrCatCode[$CatId]=$CatCode;
    }

    if(COLLEGE_MASTER_MODE=="TECHNICAL")
    {
        $CfApprovStat="CfApprovStat='H'";
        $Colspan='6';
    }
    if(COLLEGE_MASTER_MODE=="HELATH_SCIENCE")
    {
        
        $SqlEnt="select EntName,EntId from ". TABLE_EntranceExm ." where EntId in (select distinct CfCetType from icrregnforms where BatchNo='$m_sel_session' and  CfCoId IN ('" . implode($m_sel_course, "', '") . "') )";
        $ResSqlEnt=fexecute($SqlEnt);
        $ArrEntName=array();
        while($DataResSqlEnt=farray_fetch($ResSqlEnt))
        {
            extract($DataResSqlEnt);
            $ArrEntName[$EntId]=$EntName;
        }
        
        $SqlQuota="Select QuotaName,QuotaId from " . TABLE_QUOTA ."";
        $ResSqlQuota=fexecute($SqlQuota);
        $ArrQuotaName=array();    
        while($DataResSqlQuota=farray_fetch($ResSqlQuota))
        {
            extract($DataResSqlQuota);
            $ArrQuotaName[$QuotaId]=$QuotaName;
        }
        if($sel_rmkby=='C'){$CfApprovStat="(CfApprovStat='C' or CfApprovStat='F' or CfApprovStat='S' or CfApprovStat='H')";}
        if($sel_rmkby=='F'){$CfApprovStat="(CfApprovStat='F' or CfApprovStat='S' or CfApprovStat='H')";}
        if($sel_rmkby=='S'){$CfApprovStat="(CfApprovStat='S' or CfApprovStat='H')";}
        if($sel_rmkby=='H'){$CfApprovStat="CfApprovStat='H'";}
        $Colspan='7';
    }
    $PageBrk=0;$i=1;
    $ArrGender=array("M"=>"Male","F"=>"Female","T"=>"TransGender");
    foreach($Arrsel_college as $CgId)
    {
        foreach($m_sel_course as $CoId)
        {
            if(COLLEGE_MASTER_MODE=="HELATH_SCIENCE")
            {
                $sql="select RgNo,CfIsProv,Name,Father,CfLastName,Sex,BirthDate,Caste,CfAdmiCate,CfCetType,CfCetMk, CfAdmiDate, CfQuotaId,CfState,Branch,FullName from " . TABLE_ICRREGN . " where BatchNo='$m_sel_session' and CfCoId='$CoId' and CgId='$CgId' and $CfApprovStat";
            }
            else 
            {
                 $sql="select RgNo,FormNo,Name,Father,CfLastName,Sex,uniq_id,BirthDate,Caste,CfAdmiCate,CfCetType,CfCetMk,app_date, CfAdmiDate, CfQuotaId,CfState,Branch,CfIsProv,EMail,Mobile from " . TABLE_ICRREGN . " where BatchNo='$m_sel_session' and CfFcId='$sel_faculty' and CfCoId='$CoId' and CgId='$CgId' and EmId='$EmId' and Branch in (select branch_code from branch where CfBrId='$sel_branch') and  $CfApprovStat";
            }
         
        
            $result=fexecute($sql);
            $IsData=mysqli_num_rows($result);
            if($IsData!=0)
            {
                $PageBrk++;
                if($PageBrk!='1'){ ?><pagebreak></pagebreak><?}
                $clg_name=get_val("select concat(CgCode,'-',CgName) as clg from Colleges where CgId='$CgId' limit 1","clg");
                $course_name=get_val("select CoName from Courses where CfCoId='$CoId' limit 1","CoName");
                $intake=get_val("select sum(Intake) as Intake from cocolleges where SnNo='$sel_session' And CfCoId='$CoId' And CfCgId='$CgId' and EntryStat='1'","Intake");
            ?>
			
            <table id="" class="table mytable table-hover table-bordered">
                <tr>
                    <th colspan="<? echo $Colspan;?>" style="text-align:left;font-size:14px !important;">College Name: <? echo $clg_name;?> </th>
                    <th colspan="<? echo $Colspan;?>" style="text-align:left;font-size:14px !important;">Course Name: <? echo $course_name;?> </th>
                </tr><?
                if(COLLEGE_MASTER_MODE=="TECHNICAL")
                {?>
                    <tr style="background-color: #d8d6d4; color: Black;font-family:arial;font-size:10px !important;">
                        <td style="text-align:center">Sr. No.</td>
                        <td style="text-align:center">PRN. No.</td>
                        <td colspan="2">Name of the Student</th>
                        <th style="text-align:center; font-weight: normal;">Mobile</th>
                        <th style="text-align:center; font-weight: normal;">Email</th>
                        <td style="text-align:center">Gender</td>
                        <td >Birth Date</td>
                        <td >Admission Date</td>
                        <td>Branch</td>
                        <td>Domicile State</td>
                        <td>Student Category</td>
                        <td>Admitted Category</td>
                        <td width='5%'>Eligibility</td>
                    </tr> <?
                }
                elseif(COLLEGE_MASTER_MODE=="HELATH_SCIENCE")
                {?>
                    <tr style="background-color: #d8d6d4; color: Black;font-family:arial;font-size:10px !important;">
                        <td style="text-align:center">Sr. No.</td>
                        <td style="text-align:center">PRN. No.</td>
                        <td >Name of the Student</th>
                        <th style="text-align:center; font-weight: normal;">Mobile</th>
                        <th style="text-align:center; font-weight: normal;">Email</th>
                        <td >Birth Date</td>
                        <td >Admission Date</td>
                        <? if($LevelId!='8'){?><td >Quota</td><?}?>
                        <td>Branch</td>
                        <td>Domicile State</td>
                        <td>Student Category</td>
                        <td>Admitted Category</td>
                        <td style="text-align:center">Gender</td>
                        <? if($LevelId!='8'){?><td>CET Type</td><td style="text-align:center">CET Marks</td><?}?>
                        <td width='5%'>Eligibility</td>
                    </tr> <?
                }
                $CountOfGrant=0;$NotGrantedCount=0;
                while($fetch=farray_fetch($result))
                {
                    extract($fetch);
                    if(empty($RgNo))
                    {
                        $NotGrantedCount++;    
                    }
                    $admi_date = date("d-m-Y", strtotime($CfAdmiDate));
                    $stu_dob1 = date("d-m-Y", strtotime($BirthDate));
                    
                    if($CfIsProv=='Y')
                    {
                        $CfIsProv='Provision';
                    }
                    elseif($CfIsProv=='N')
                    {
                        $CountOfGrant++;
                        $CfIsProv='Grant';
                    }
                    $AdmiCatName=$ArrCatCode[$CfAdmiCate];
                    $StuCatName=$ArrCatCode[$Caste]; 
                    if(COLLEGE_MASTER_MODE=="TECHNICAL")
                    {?>
                        <tr>
                            <td style="text-align:center"><?php echo $i++;?></td>
                            <td style="text-align:center"><?php echo $RgNo; ?></td>
                            <td colspan="2"><?php  
                                if(empty($FullName))
                                {
                                    echo $CfLastName.' '. $Name .' '.$Father;
                                }
                                else
                                { 
                                    echo $FullName;
                                }  ?>
                            </td>
                            <td align="center"><?php echo $Mobile;?></td>
                            <td align="center"><?php echo $EMail;?></td>
                            <td style="text-align:center"><?php  echo $ArrGender[$Sex]; ?> </td>
                            <td ><?php echo $stu_dob1; ?></td>
                            <td ><?php echo $admi_date; ?></td>
                            <td><?php echo $Branch; ?></td>
                            <td><?php echo $ArrStateName[$CfState]; ?></td>
                            <td><?php echo $StuCatName; ?></td>
                            <td><?php echo $StuCatName; ?></td>
                            <td><?php echo $CfIsProv; ?></td>
                        </tr> <?
                    }
                    elseif(COLLEGE_MASTER_MODE=="HELATH_SCIENCE")
                    {?>
                        <tr>
                            <td style="text-align:center"><?php echo $i++;?></td>
                            <td style="text-align:center"><?php echo $RgNo; ?></td>
                            <td><?php  
                                if(empty($FullName))
                                {
                                    echo $CfLastName.' '. $Name .' '.$Father;
                                }
                                else
                                { 
                                    echo $FullName;
                                }  ?>
                            </td> 
                            <td align="center"><?php echo $Mobile;?></td>
                            <td align="center"><?php echo $EMail;?></td> 
                            <td ><?php echo $stu_dob1; ?></td>
                            <td ><?php echo $admi_date; ?></td>
                            <? if($LevelId!='8'){?> <td><?php echo $ArrQuotaName[$CfQuotaId]; ?></td><?}?>
                            <td><?php echo $Branch; ?></td>
                            <td><?php echo $ArrStateName[$CfState]; ?></td>
                            <td><?php echo $StuCatName; ?></td>
                            <td><?php echo $AdmiCatName; ?></td>
                            <td style="text-align:center"><?php  echo $ArrGender[$Sex]; ?> </td>
                            <? if($LevelId!='8')
                            {?>
                                <td><?php echo $ArrEntName[$CfCetType]; ?></td>
                                <td style="text-align:center"><?php echo $CfCetMk; ?></td>
                            <?}?>
                            <td><?php echo $CfIsProv; ?></td>
                        </tr><?
                    }
                     
                } 
                ?>
            </table>
            <table width="100%" border="1" id="myTable" class="table mytable table-hover table-bordered table-inverse" style="margin-top:10px;">
				<tr style="font-weight:bold">
					<td>Intake : <?echo $intake;?></td>
                    <td>Admitted : <?echo $IsData;?></td>
                    <td>Vacant Seats : <?echo $vacant=($intake - $IsData);?></td>
                    <td>Granted : <?echo $CountOfGrant;?></td>
                    <td>Eligibility Not Granted : <?echo $NotGrantedCount;?></td>
				</tr>
			</table><?
        }
    }
}
   ?>
</body>
</html>
<?
$html=ob_get_contents();
ob_end_clean();
$mpdf->WriteHTML($html);
$mpdf->Output();
?>