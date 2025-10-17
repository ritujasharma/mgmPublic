<?
ob_start();
require_once("../shared/shared_files.php");
extract($_REQUEST);
$login_id=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('d-m-Y h:i:s A');
include('../MPDF/mpdf.php');
$mpdf=new mPDF('win-1252','A4','','',10,10,55,20,10,10);
$mpdf->SetDisplayMode('fullpage');


$SessionName=GetSnName($sel_session);
$ExaminationName=GetExmName($ExmId);
$FacultyName=GetMasterName("Faculty",$sel_faculty);
$CourseName=GetMasterName("Courses",$sel_course);
$BranchName=GetMasterName("branch",$sel_branch);
$ExamName=GetEmName($EmId);
// if(!empty($_SESSION['CgId'])) { $sel_college=$_SESSION['CgId']; $CgId=$_SESSION['CgId']; }
// $CollegeName=GetMasterName("Colleges",$sel_college);

if(COLLEGE_MASTER_MODE=='HELATH_SCIENCE')
{
     $condition=" where CfFcId='$sel_faculty' and CgId In (select CfCgId from ". TABLE_COCOLLEGES ." where CfCoId='$sel_course')";
}
elseif(COLLEGE_MASTER_MODE=='TECHNICAL')
{
     $condition=" where CfFcId like '%|$sel_faculty|%' and CgId In (select CfCgId from ". TABLE_COCOLLEGES ." where CfCoId='$sel_course')";
}
$ArrCgName=array();
$SqlClg="select  CgId,CgName from  ". TABLE_COLLEGE . " "  . $condition . " and EntryStat='1'";
$Result=fexecute($SqlClg);
while($GetClg=farray_fetch($Result))
{
    extract($GetClg);
    $ArrCgName[$CgId]=$CgName;
}

$header='
<table border="1" width="100%" style="border-collapse: collapse;">
    <tbody>
        <tr>
            <td align="center" width="30%"><img src="'.UNIVERSITY_LOGO.'" height="08%" width="08%" /></td>
            <td align="center" colspan="3">
				<h2>'.UNIVERSITY_NAME_HALLTICKET.'</h2>
				<h3>Merit List Report</h3>
			</td>
        </tr>
    </tbody>
</table>
<table border="1" width="100%" style="border-collapse: collapse;margin-top:10px;">
    <tbody>
        <tr> 
        	<td><b>Academic Year : </b>'.$SessionName.'</td>
        	<td colspan="3"><b>Name of Examination : </b>'.$ExaminationName.'</td>
        </tr>
	    <tr> 
	    	<td><b>Faculty : </b>'.$FacultyName.'</td> 
	    	<td colspan="3"><b>Course : </b>'.$CourseName.'</td>
	    </tr> 
	    <tr> 
	    	<td ><b>Branch : </b>'.$BranchName.'</td> 
	    	<td colspan="3"><b>Exam : </b>'.$ExamName.'</td>
	    </tr> 
	  
    </tbody>
</table>
';
$mpdf->SetHTMLHeader($header);

$footer='
<table width="100%" style="border:0px !important;">
    <tr>
		<td width="33.33%" align="left" style="font-size:12px !important; border:0px;"></td>
        <td width="33.33%"  style="font-size:10px; border:0px !important; text-align:center;">&nbsp;&nbsp;Page {PAGENO} of {nb}</td>
		<td width="33.33%" align="right" style="font-size:12px !important; border:0px;">Print Date:'.$TimeStamp.'</td>
    </tr>
</table>
';
$mpdf->SetHTMLFooter($footer);
?>

<!DOCTYPE html>
<html>
<head>
	<style type="text/css">
    table thead tr { background-color:#d8d6d4; }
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
    .text-center{ text-align: center; }
    .text-left{ text-align: left; }
	</style>
</head>
<body>
	<table border="1" style="border-collapse: collapse; width: 100%;">
		<thead>
			
			<tr>
				<th width="5%">Sl No.</th>
				<th width="15%">Rank</th>
				<th width="15%">Roll No.</th>
				<th width="40%" class="text-left">Student Name</th>
				<th width="20%">Obtained Marks</th>
                <th width="10%">Result</th>
				<th width="20%">College Name</th>
				
			</tr>
		</thead>
		<tbody>
		<?php
        $SqlExamFormsChild="SELECT EfId,MarksInfo,MarksType FROM `ExamFormsChild` where `EfId` in (SELECT EfId from ExamForms where ExmId='$ExmId' and EfEmId='$EmId'  and EfStatus='E' and ResProStat='1' and EfResult='P') and MarksType in('4')  ";
        $ResExamFormsChild=fexecute($SqlExamFormsChild); $ArrOfExamFormsChild=array();
        while($DataExamFormsChild=farray_fetch($ResExamFormsChild))
        {
            extract($DataExamFormsChild);
            $ArrOfExamFormsChild[$EfId.'_'.$MarksType]=$MarksInfo;
        }
       
		 $SqlExmForm="SELECT EfRgId, EfRollNo, EfResult,EfObtMarks,EfCgId,EfMaxMark,EfId from ExamForms where ExmId='$ExmId' and EfEmId='$EmId'  and EfStatus='E' and ResProStat='1' and EfResult='P' ORDER BY EfObtMarks desc";
		$ResExmForm=fexecute($SqlExmForm);
		$count=$rank=0;
        $PartLvlEfMaxMark=$PartLvlMarks=$PartLvlEfResult=$PartLvlOthDetails=array();
		while($DataExmForm=farray_fetch($ResExmForm))
		{
			extract($DataExmForm);

            $MarksDetailsFromExamFormsChild=json_decode($ArrOfExamFormsChild[$EfId.'_4'],true);
          
            $CurrentEfObtMarks=$EfObtMarks=$MarksDetailsFromExamFormsChild['MarksObt'];
            $EfMaxMark=$MarksDetailsFromExamFormsChild['MarksTot'];
            $EfPC=$MarksDetailsFromExamFormsChild['Percent'];
            $EfResult=$MarksDetailsFromExamFormsChild['Result'];

			$Queryicrregnforms="SELECT concat(CfLastName,' ',Name,' ',Father) as FullName, FullName as FullNameSsuhs from icrregnforms where RgNo='$EfRgId' and CfCoId='$sel_course' limit 1";
			$ResQueryicrregnforms=fexecute($Queryicrregnforms);
			$DataQueryicrregnforms=farray_fetch($ResQueryicrregnforms);
			extract($DataQueryicrregnforms);
            if(PARAM_CONFIG_MODE=='SSUHS'){
                $FullName=$FullNameSsuhs;
            }

            $PartLvlMarks[$EfId]=$CurrentEfObtMarks;
            $PartLvlEfMaxMark[$EfId]=$EfMaxMark;
            $PartLvlEfResult[$EfId]=$EfResult;
            $PartLvlOthDetails[$EfId]=array('EfRollNo'=>$EfRollNo,"Name"=>$FullName,"CgId"=>$EfCgId);
		}
        arsort($PartLvlMarks);
      
        foreach($PartLvlMarks as $EfId1=> $DescOrderMarks)
        {
            echo $PreiousMarks;
            if($PreiousMarks!=$DescOrderMarks)
            {
                ++$rank;
            } ?>
            <tr>
                <td class="text-center"><? echo ++$count; ?></td>
                <td class="text-center"><? echo $rank; ?></td>
                <td class="text-center"><? echo $PartLvlOthDetails[$EfId1]['EfRollNo']; ?></td>
                <td><? echo $PartLvlOthDetails[$EfId1]['Name']; ?></td>
                <td class="text-center"><? echo $DescOrderMarks.' / '. $PartLvlEfMaxMark[$EfId1]; ?></td>
                <td class="text-center"><? echo  $PartLvlEfResult[$EfId1]; ?></td>
                <td><? echo $ArrCgName[$PartLvlOthDetails[$EfId1]['CgId']]; ?></td>
                
            </tr>
            <?php
            $PreiousMarks=$DescOrderMarks;
        }
		?>
		</tbody>
	</table>
</body>
</html>
<?
$html=ob_get_contents();
ob_end_clean();
// $mpdf->WriteHTML($html);
$mpdf->WriteHTML(utf8_encode($html));
$mpdf->Output();
?>