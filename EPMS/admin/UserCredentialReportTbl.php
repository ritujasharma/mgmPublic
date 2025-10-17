<?
ob_start();
require_once("../shared/shared_files.php");
$login_id=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('d-m-Y h:i:s A');
extract($_POST);
$sel_course;
if($_SESSION['CgId']!='')
{
    $sel_college=$_SESSION['CgId']; // For College Login...
}
?>
<table id="myTable" class="table table-hover abc">
	<thead>
		<tr>
			<th>Sr.No</th>
			<th>Full Name</th>
			<th>Mobile No.</th>
			<th>Eamil</th>
			<th>UserName</th>
			<th>Password</th>
		</tr>
	</thead>
	<tbody>
		<?
		$SqlGetStudents="select distinct(a.StuUniqId), a.StuId, a.StuLoginId, a.StuFirstNameEng, a.StuMidNameEng, a.StuLastNameEng, a.StuGender, a.StuMothNameEng, a.StuRgNo, a.StuMotherTongue, a.StuAdmDate, a.EntryStat, a.RejectStat, a.StuWrkFlwMode from TabStuPersonal as a inner join TabStuAcademic as b on a.StuId=b.StuId and a.StuUniqId=b.StuUniqId and a.StuStat=b.StuStat and a.StuSnNo='$sel_session' and a.StuStat='1' and b.StuAcadFacId='$sel_faculty' and b.StuAcadCoId='$sel_course' and b.StuAcadBrId='$sel_branch' and b.StuAcadEmId='$EmId' and b.StuAcadCgId='$sel_college' and a.StuStat='1' and b.StuStat='1'";
		$ResGetStudents=fexecute($SqlGetStudents);
		$Count=0;
		while($Row=farray_fetch($ResGetStudents))
		{
			extract($Row);
			$SqlGetLoginDetail="select uname, upass from CtLogin where login_id='$StuLoginId' and uname!='' and upass!=''";
			$ResGetLoginDetail=fexecute($SqlGetLoginDetail);
			while($RowGetLoginDetail=farray_fetch($ResGetLoginDetail))
			{
				extract($RowGetLoginDetail);
				
				if(PARAM_CONFIG_MODE=="MGM")
				{
					$upass_d=PasswordDecryption($upass,PWDKEY);
				}
				else{
					$upass_d=base64_decode($upass);
				}
				$GetMobile=get_val("select StuMobNo from TabStuAddress where StuId='$StuId' limit 1","StuMobNo");
				$GetEmail=get_val("select StuEmailId from TabStuAddress where StuId='$StuId' limit 1","StuEmailId");
    	?>
    	<tr>
    		<td><?= ++$Count;?></td>
			<td><?= $StuFirstNameEng." ".$StuMidNameEng." ".$StuLastNameEng ; ?></td>
			<td><?= $GetMobile; ?></td>
			<td><?= $GetEmail; ?></td>
			<td><?= $uname; ?></td>
			<td><?= $upass_d; ?></td>
		</tr>
		<?
			}
		}
		?>
	</tbody>
</table>