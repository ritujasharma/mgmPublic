<?
session_start();
$login_id=$_SESSION['login_id'];
$Session_CgId=$_SESSION['CgId'];
$UserDeptVal=$_SESSION['UserDeptVal'];
require_once("../shared/shared_files.php");
extract($_POST);
if($_GET['spcl_value']=='UserType')
{
	?><script>$("#UsrDeptId").val("");</script><?
	?><script>$("#UsrDeptId").attr("disabled",false);</script><?
	if($user_type=='R78')
	{
		?><script>ajax_combo3("ViewNewUserList.php","#ViweFrm","#ShowList","",".body_overlay","ShowUserList")</script><?
		select_udept("1","","","form-control input-sm",$disabled,"",'ajax_combo3("ViewNewUserList.php","#ViweFrm","#ShowList","",".body_overlay","ShowUserList")');
		?><script>$("#UsrDeptId").attr("disabled",true);</script><?
	}
	elseif($user_type!='R78')
	{
		select_udept("1","","","form-control input-sm",$disabled,"",'ajax_combo3("ViewNewUserList.php","#ViweFrm","#ShowList","",".body_overlay","ShowUserList")');
	}
}
elseif($_GET['spcl_value']=='ShowUserList')
{
	?><table id="myTable" class="table table-hover">
		<thead>
			<tr>
				<th style="text-align:center;">Sr No.</th>
				<th>Full Name</th>
				<th>Gender</th>
				<th>Mobile No.</th>
				<th>User Name</th>
				<th width="07%" style="text-align:center">
				<input type="button" style="width:100px;" id="toggle" value="Select All" class="btn btn-primary btn-xs" onClick="AssignRightsDoThis()" />
				</th>
			</tr>
		</thead>
	<?
	$SqlCtUser="SELECT * FROM `CtUserInfo` where UsrRole='$user_type' and `UsrDeptId` LIKE '%|$UsrDeptId|%'";
	if($user_type=='R78' or $user_type=='OAE1')
	{
		$SqlCtUser="SELECT * FROM `CtUserInfo` where UsrRole='$user_type'";
	}

	$ResCtUser=fexecute($SqlCtUser);
	while($GetCtUser=farray_fetch($ResCtUser))
	{
		extract($GetCtUser);
		if($Gender=='M'){$Gender="Male";}elseif($Gender=='F'){$Gender="Female";}
		?>
		<tbody>
		<tr>
			<td style="text-align:center;"><? echo ++$i;?></td>
			<td><? echo $Fname." ".$Mname." ".$Lname;?></td>
			<td ><? echo $Gender;?></td>
			<td><? echo $MobNo;?></td>
			<td><? echo $UsrName;?></td>
			<td align="center">
				<a href="NewUserCreation.php?mode=edit&user_type=<? echo $user_type;?>&id=<? echo $Id;?>">
					<i class="fa fa-pencil-square" aria-hidden="true" style="color:black;font-size:18px;"></i>
				</a>
            </td>
		</tr>
		</tbody>
		<?
	}
	?></table><?
}

?>


