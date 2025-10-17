<?
ob_start();
require_once("../shared/shared_files.php");
$login_id=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('d-m-Y h:i:s A');
extract($_POST);
if($_SESSION['CgId']!='')
{
    $sel_college=$_SESSION['CgId']; // For College Login...
}

$GetSnYear=get_val("select SnYear from  Sessions where SnNo='$sel_session' limit 1","SnYear");
$GetClgName=get_val("select CgName from  Colleges where CgId='$sel_college' limit 1","CgName");
$GetClgCode=get_val("select CgCode from  Colleges where CgId='$sel_college' limit 1","CgCode");
$GetCourseName=get_val("select CoName from  Courses where CfCoId='$sel_course' limit 1","CoName");
$GetExamName=get_val("select EmName from  Exams where EmId='$EmId' limit 1","EmName");

include('../MPDF/mpdf.php');
$mpdf=new mPDF('win-1252','A4','','',5,5,50,10,10,10);
$mpdf->SetDisplayMode('fullpage');
$header='
<table border="1" width="100%" style="border-collapse: collapse;">
    <tbody>
        
		<tr>
			<td align="center"><img src="'.UNIVERSITY_LOGO.'" height="08%" width="08%" /></td>
			<td align="center" colspan="2"><h3 style="margin-bottom: 15px;">'.UNIVERSITY_NAME_HALLTICKET.'</h3>
			<h3>Form-A Report</h3></td>
		</tr>
		<tr>
			<td><b>Academic Year: </b>'.$GetSnYear.'</td>
			<td><b>Course: </b>'.$GetCourseName.'</td>
			<td><b>Exam Name: </b>'.$GetExamName.'</td>
		</tr>
		<tr>
			<td><b>College Code : </b>'.$GetClgCode.'</td>
			<td colspan="2"><b>College Name: </b>'.$GetClgName.'</td>
		</tr>
       
    </tbody>
</table>
';
$mpdf->SetHTMLHeader($header);

$footer='
<table width="100%" style="border:0px !important;">
    <tr>
		<td width="33.33%" align="left" style="font-size:12px !important; border:0px;"></td>
        <td width="33.33%"  style="font-size:12px; border:0px !important; text-align:center;">&nbsp;&nbsp;Page {PAGENO} of {nb}</td>
		<td width="33.33%" align="right" style="font-size:12px !important; border:0px;">Print Date:'.$TimeStamp.'</td>
    </tr>
</table>
';
$mpdf->SetHTMLFooter($footer);
$img_photo="height:120px; width:120px;";
$img_sign="height:100px; width:220px;";
?>

<!DOCTYPE html>
<html>
<head>
	<title></title>
	<style>
		table tr td{padding: 5px; font-size:15px;}
		table tr th{padding: 5px; font-size:16px;}
	</style>
</head>
<body>
<table border="1" width="100%" style="border-collapse: collapse;">
	<thead>
		<tr>
			<th>Sr.No</th>
			<th>PRN No</th>
			<th>Full Name</th>
			<th>Mother Name</th>
			<th>Gender</th>
			<th>Medium</th>
			<th>Category</th>
			<th>Admit Date</th>
			<th>Qualifing Exam</th>
			<th>Roll No</th>
			<th>Pass Yr</th>
		</tr>
	</thead>
	<tbody>
		<?
		//$SqlGetStudents="select distinct(a.StuUniqId), a.StuFirstNameEng, a.StuMidNameEng, a.StuLastNameEng, a.StuGender, a.StuMothNameEng, a.StuRgNo, a.StuMotherTongue, a.StuAdmDate from TabStuPersonal as a inner join TabStuAcademic as b on a.StuUniqId=b.StuUniqId and a.StuStat=b.StuStat and a.StuSnNo='$sel_session' and a.StuStat='1' and b.StuAcadFacId='$FacId' and b.StuAcadCoLvl='$sel_level' and b.StuAcadCoId='$sel_course' and b.StuAcadBrId='$sel_branch' and b.StuAcadEmId='$EmId' and b.StuAcadCgId='$sel_college' and a.StuStat='1' and b.StuStat='1'";
		$SqlGetStudents="select distinct(a.StuUniqId), a.StuId, a.StuFirstNameEng, a.StuMidNameEng, a.StuLastNameEng, a.StuGender, a.StuMothNameEng, a.StuRgNo, a.StuMotherTongue, a.StuAdmDate, a.EntryStat, a.RejectStat, a.StuWrkFlwMode from TabStuPersonal as a inner join TabStuAcademic as b on a.StuId=b.StuId and a.StuUniqId=b.StuUniqId and a.StuStat=b.StuStat and a.StuSnNo='$sel_session' and a.StuStat='1' and b.StuAcadFacId='$FacId' and b.StuAcadCoLvl='$sel_level' and b.StuAcadCoId='$sel_course' and b.StuAcadBrId='$sel_branch' and b.StuAcadEmId='$EmId' and b.StuAcadCgId='$sel_college' and a.StuStat='1' and b.StuStat='1'";
		$ResGetStudents=fexecute($SqlGetStudents);
		$Count=0;
		while($Row=farray_fetch($ResGetStudents))
		{
			extract($Row);
			if ($StuGender == 'F') {
    			$Gender="Female";
    		}elseif ($StuGender == 'M') {
    			$Gender="Male";
    		}
    		
    		$StuCaste=get_val("select CatCode from CtCatMaster where CatId=(select StuConstiCate from TabStuReservation where StuId='".$StuId."' limit 1) limit 1","CatCode");
			$GetLang=get_val("select LangName from LanguageMaster where LangId='".$StuMotherTongue."' limit 1","LangName");

			$JoinQualSql="SELECT * FROM `TabStuQualification` as a join `CtCourseLevel` as b on a.StuQualLvl = b.LevelId where a.StuId LIKE '$StuId' and a.StuStat='1'  ORDER BY b.LevelSeq DESC limit 1";
			$ResJoinQual=fexecute($JoinQualSql);
    	?>
    	<tr>
    		<td><?= ++$Count;?></td>
			<td><?= $StuRgNo; ?></td>
			<td><?= $StuFirstNameEng." ".$StuMidNameEng." ".$StuLastNameEng ; ?></td>
			<td><?= $StuMothNameEng; ?></td>
			<td><?= $Gender; ?></td>
			<td><?= $GetLang; ?></td>
			<td><?= $StuCaste; ?></td>
			<td><? if($StuAdmDate=='0000-00-00'){echo '-';}else{$date=date_create($StuAdmDate); 
			echo date_format($date,"d/m/Y");} ?></td>
			
			<?
				$CountRow= fnum_rows($ResJoinQual);
				if($CountRow=='0'){
			?>
				<td>-</td>
				<td>-</td>
				<td>-</td>
			<? 
				}else{
					while($GetJoinQual=farray_fetch($ResJoinQual))
					{
						extract($GetJoinQual);
			?>
						<td><?= $LevelDesc; ?></td>
						<td><?= $StuQualRgNo; ?></td>
						<td><?= $StuQualPassYr; ?></td>
			<?
					}
				}
			?>
		</tr>
		<?
		}
		?>
	</tbody>
</table>

</body>
</html>
<?
$html=ob_get_contents();
ob_end_clean();
$mpdf->WriteHTML($html);
$mpdf->Output();
?>