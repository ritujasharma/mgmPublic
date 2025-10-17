<?
// $ShowHeader='1';
// $ShowFooter='1';
ob_start();
require_once("../shared/shared_files.php");
$login_id=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('d-m-Y h:i:s A');
extract($_POST);
$CgId=$_SESSION['CgId'];
include('../MPDF/mpdf.php');
$mpdf=new mPDF('win-1252','A4','','',15,15,50,25,15,10);
$mpdf->SetDisplayMode('fullpage');
//$mpdf->setFooter("||Print Date: $TimeStamp");


$SnName=GetSnName($sel_session);
$SnSrNo=GetSnSrNo($sel_session);
$ExmSrNo=GetExmSrNo($ExmId);
$ExmName=GetExmName($ExmId);
$EmName=GetEmName($EmId);
$CoName=GetMasterName("Courses",$sel_course);
$BrName=GetMasterName("branch",$sel_branch);
$ShId=GetShId($sel_session,$ExmId,$EmId);
if($_SESSION['CgId']==""){
    $CgId=$sel_college;  
}
$CgName=get_val("select CgName from Colleges where CgId='$CgId' limit 1","CgName");
$CenterName=get_val("select CgName from Colleges where CgId='$sel_center' limit 1","CgName");
$SubjectName="";
if($sel_subject!="")
{
    $EsName=get_val("select EsName from ExamSub where EsId='$sel_subject' limit 1","EsName");
    $SubjectName=$EsName;
}

$header='
<table border="1" width="100%" style="border-collapse: collapse;">
<tbody>
<tr>
    <td align="center"><img src="'.UNIVERSITY_LOGO.'" height="08%" width="08%" /></td>
    <td align="center" colspan="3"><h3>'.UNIVERSITY_NAME_HALLTICKET.'</h3><br><h4>Attendance Sheet</h4></td>
</tr>
<tr>
    <td width="20%" ><b>Academic Year: </b>'.$SnName.'</td>
    <td width="30%" ><b>Name Of Examination: </b>'.$ExmName.'</td>
    <td width="40%" ><b>Course: </b>'.$CoName.'</td>
    <td width="10%" ><b>Branch: </b>'.$BrName.'</td>
</tr>

<tr>
    <td colspan="2" ><b>Exam : </b>'.$EmName.'</td>
    <td colspan="2"><b>Subject Name : </b>'.$SubjectName.'</td>
</tr>
<tr>
	<td  colspan="4"><b>Centr Name : </b>'.$CenterName.'</td>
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
    table tbody td {
        font-size:10px;
        padding:2px !important;
        padding-left:05px !important;
    }
</style>
</head>
<body>
<br>
<?
$sql="select distinct(BlockId) from CtAssignBlock where SnNo='$sel_session' and ExmId='$ExmId' and FcId='$sel_faculty' and CoId='$sel_course' and BrId='$sel_branch' and EmId='$EmId' and CentreId='$sel_center'";
$res=fexecute($sql);unset($ArrBlockId);
while ($data=farray_fetch($res)) 
{
   $ArrBlockId[]=$data['BlockId'];
}
?>
	<table border="1" width="100%" style="border-collapse: collapse;">
    <?
    foreach ($ArrBlockId as $key => $BlockId) 
    {
        $sql_query="select BlockName,BolckCapacity from CtAssiColgThExChild where id='$BlockId' and EntryFlag='E' and EntryStat='1' limit 1";
        $res_query=fexecute($sql_query);
        $dataquery=farray_fetch($res_query);
        $BlockName1=$dataquery['BlockName'];
        $BlockCapacity1=$dataquery['BolckCapacity'];
        ?>
        <tr>
            <td colspan="6"><b>Block Name : </b><? echo $BlockName1; ?>&nbsp;&nbsp;&nbsp;<b>Block Capacity : </b><?echo $BlockCapacity1; ?></td>
        </tr>
        <thead>
        <tr style="background-color: #d8d6d4; color: Black;font-family:arial;">
            <th width="" style="text-align:center;">Sr. No</th>
            <th width="" style="text-align:left;">Student Name</th>
            <th width="" style="text-align:center;">Student PRN No</th>
            <th width="" style="text-align:center;">Student Seat No</th>
            <th width="" style="text-align:center;">Attendance</th>
            <th width="" style="text-align:center;">Remark</th>
        </tr>
        </thead>
        <?
        $sqlreg="select RgNo,RollNo from CtAssignBlock where BlockId='$BlockId' and SnNo='$sel_session' and ExmId='$ExmId' and FcId='$sel_faculty' and CoId='$sel_course' and BrId='$sel_branch' and EmId='$EmId' and CentreId='$sel_center'";
        $resreg=fexecute($sqlreg);$cnt=0;
        while ($data1=farray_fetch($resreg)) 
        {
            $RgNo=$data1['RgNo'];
            $RollNo=$data1['RollNo'];
            $StudName=get_val("select concat(Name,' ',Father,' ',CfLastName) as FullName from icrregnforms where RgNo='$RgNo' limit 1","FullName");
            $AtndFlag=get_val("select AtndFlag from CtStuExamAttend where SnNo='$sel_session' and ExmId='$ExmId' and EmId='$EmId' and EsId='$sel_subject' and BlockId='$BlockId' and CgId='$sel_center' and RgNo='$RgNo' order by AtndId desc limit 1","AtndFlag");
            $Remark=get_val("select Remark from CtStuExamAttend where SnNo='$sel_session' and ExmId='$ExmId' and EmId='$EmId' and EsId='$sel_subject' and BlockId='$BlockId' and CgId='$sel_center' and RgNo='$RgNo' order by AtndId desc limit 1","Remark");  
            ?>
            <tbody>
            <tr>
                <td style="text-align: center;"><? echo ++$cnt; ?></td>
                <td style="text-align:left;"><? echo $StudName; ?></td>
                <td style="text-align:center;"><? echo $RgNo; ?></td>
                <td style="text-align:center;"><? echo $RollNo; ?></td>
                <td style="text-align:center;">
                    <? if ($AtndFlag==1) {echo "Present";}elseif ($AtndFlag==2) {echo "Absent";}
					elseif ($AtndFlag==3) {echo "Unfair Means";} ?>
                    
                </td>
                <td style="text-align:center;">
                    <? echo  $Remark; ?>
                </td>
            </tr>
            </tbody>
            <input type="hidden" name="ArrRgNo[]" id="ArrRgNo" value="<?echo $RgNo;?>" />
            <input type="hidden" name="ArrOldVal[]" id="ArrOldVal" value="<?echo $AtndFlag;?>" />
        <?
        }
    }
?>
</table>
<table border="0" width="100%" style="border-collapse: collapse;">
	<tr>
		<td>Dear Sir/Madam</td>
	</tr><br><br>
	<tr>
		<td>
			1.  I am pleased to inform you that the Board of examination has appointed you to jointly act as Paper-setter,Moderator & Examiner in the subject Regulatory Framework For Shipping at the Post Graduate Advanced Diploma in Naval Architecture & Shipbuilding (SEMESTER-II) examination which will commence from 13.05.2013
		</td>
	</tr><br><br>
	<tr>
		<td>
			2.  Prof.S.M.Mukherjee is the Chaiman in the subject.
				<br><br>
			a)  The chairman & Paper-setters meeting is fixed between 18th April,2013 and 25th April,2013 in Examination House, University of Mumbai, Vidyanagar Campus, Santacruz(E), Mumbai-400098, positively so as to enable the examination section to plan for setting the manuscript well in advance for smooth conduct of examination.	
		</td>
	</tr><br><br>
	<tr>
		<td>
			3.  A copy of each of the pamphlet entitled 'General instructions to paper-setters and examiners' and 'special instructions to paper-setters and examiners' is encloseed.
		</td>
	</tr><br><br>
	<tr>
		<td>
			4.  I am to inform you that as per clause 32 (5) (g) of M.U. Act 1994, it shall be obligatory on every teacher and on the non-teaching employee of the university,affilliated,conducted or autonomous college or recognized institution to render necessary assistance and service in respect of examination of university. If any teacher or non-teaching employee fails to comply with the order of the university or college or institution, in this respect, it shall be treated, as misconduct and the employee shall be liable for disciplinary action.
		</td>
	</tr><br><br>
	<tr>
		<td>
			5.  I am further to request you to kindly report to the Central Assessment Programme(CAP) from the thrid day of conduct of the examination in which your appointment has been made and complete the assessment work in all respect under the supervision of Chairperson/Chairman as early as possible, so as to enable this office to declare the result of the said examination within 30 days as stipulated in section 72 of Maharashtra universities Act,1994 which is mandatory. 
		</td>
	</tr><br><br>
	<tr>
		<td>
			6.  You are requested to communicate amongst yourself immediately on respect of this letter to conduct the meeting for question paper in the said subject.
		</td>
	</tr><br><br>	
	<tr>
		<td>
			7.  You are requested to communicate any change in your service (change of college), address for communication and contact numbers immediately to the Appointment Unit of Examination House of University. 
		</td>
	</tr><br><br>
	<tr>
		<td>
			8.  You are requested to communicate University if your relative is appearing at the examination. (The term relative includes:-"Wife,husband,son,Daughter,grand-son,grand-daughter,father,mother,brother,sister,nephew,nice,uncle,aunt,first   cousing,son-in-law,daughter-in-laws,mother-in-law,brother-in-law and sister-in-law") 
		</td>
	</tr><br><br>
	<tr>
		<td>
			9.  The utmost care should be taken while setting the question paper and to ascertain that there is no erratum in questioin paper. The question paper must be set within the prescribed syllabus and the examination scheme of the said subject at the examination, and the paper will be sent only in the authorized meeting of the paper-setters, which shall be held in the examination house. 
		</td>
	</tr><br><br>
	<tr>
		<td>
			10.  The Chairman/Chairperson are requested to submit <u>THREE DIFFERENT SETS</u> of question papers along with answer key in a separate sealed envelope to the MSS UNIT, Room No. 60, 3rd Floor, M.J.Phule Bhavan, Examination House, Vidyanagari, Santacruz(East) Mumbai-98. If the necessary they should also submit Marathi/Gujarathi/Hindhi version of the question-paper in seated envelope wherever required along with the same.
		</td>
	</tr><br><br>
	<tr>
		<td>
			11.  <u>As far as possibke the paper-setters should avoid to set the questions verbatim similar of the question paper set at college prelim examination if he/she is also paper setter for their college prelim examination in the said subject.</u>
		</td>
	</tr><br><br>
	<tr>
		<td>
			12.  For future correspondence you are requested to give e-mail address and Mobile Nos.
		</td>
	</tr><br><br>
	<tr>
		<td align="right">
			Yours faithfully,<br><br>Offg.CONTROLLER OF EXAMINATION
		</td>
</table>
<?

$html=ob_get_contents();
ob_end_clean();
$mpdf->WriteHTML($html);
$mpdf->Output();
?>