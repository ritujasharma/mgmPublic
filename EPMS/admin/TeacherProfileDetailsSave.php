<style>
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
.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: fixed;left: 0;top: 0;width: 100%;height: 100%;display: none;}
.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
</style>
<?
require_once("../shared/shared_files.php");
extract($_POST);
if($_REQUEST['spcl_value']=='searchTeacher')
{
	
	if($Mobile!='')
		{
			if(mob_no_validation($Mobile)=='False')
			{
				new_alert('fa fa-warning', 'WARNING', 'Please Enter Valid Mobile Number...!', 'Red', 'close','','','','Mobile');
				exit();
			}
		}
	?>
	<table width="100%">
		<thead>
			<tr>
				<th>Sr No.</th>
				<th>Name</th>
				<th>Mobile No.</th>
				<th>Email Id</th>
				<th>Faculty</th>
				<th>College</th>
				<th>Username</th>
				<th>Password</th>
			</tr>
		</thead>
		<tbody>
	<?
	$count=1;
	if($EmailId!='' and $Mobile=='')
	{
		 $SqlFetch="select * from TeacherProfile where EmailId LIKE '%$EmailId%'";
	}
	elseif($Mobile!='' and $EmailId=='')
	{
		 $SqlFetch="select * from TeacherProfile where Mobile='$Mobile'";
	}
	elseif($EmailId!='' and $Mobile!='')
	{
		 $SqlFetch="select * from TeacherProfile where EmailId LIKE '%$EmailId%' OR Mobile='$Mobile'";
	}
	$ResFetch=fexecute($SqlFetch);
	while($GetData=farray_fetch($ResFetch))
	{
		extract($GetData);
		$faculty_name=get_val("select FcDesc from Faculty where CfFacId='$CfFacId' limit 1","FcDesc");
		$colg_name=get_val("select CgName from Colleges where CgId='$CgId' limit 1", "CgName");
		$Username=get_val("select uname from CtLogin where login_id='$LoginId' limit 1","uname");
		$Pass=get_val("select upass from CtLogin where login_id='$LoginId' limit 1","upass");
		
		if(PARAM_CONFIG_MODE=="MGM")
		{
			 $Pass=PasswordDecryption($Pass,PWDKEY);
		}
		else{
			$Pass=base64_decode($Pass);
		}
		?>
		<tr>
			<td><?echo $count++;?></td>
			<td><?echo $FullName ;?></td>
			<td><?echo $Mobile ;?></td>
			<td><?echo $EmailId ;?></td>
			<td><?echo $faculty_name ;?></td>
			<td><?echo $colg_name ;?></td>
			<td><?echo $Username ;?></td>
			<td><?echo $Pass ;?></td>
		</tr>
		<?
	}
	?></tbody>
	</table><?
}
?>
