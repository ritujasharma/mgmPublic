<?
session_start();
$login_id=$_SESSION['login_id'];
$Session_CgId=$_SESSION['CgId'];
$UserDeptVal=$_SESSION['UserDeptVal'];
require_once("../shared/shared_files.php");
extract($_POST);
if($_GET['spcl_value']=='colleges')
{
	if(COLLEGE_MASTER_MODE=='HELATH_SCIENCE')
    {
        $condition=" where CfFcId='$sel_faculty' and CfCgAffStat='CA'";
    }
    elseif(COLLEGE_MASTER_MODE=='TECHNICAL')
    {
        $condition=" where CfFcId like '%|$sel_faculty|%' and CfCgAffStat='CA'";
    }
	select_college("1","","","form-control input-sm chosen","",$condition,"",'ajax_combo3("view_user_list.php","#user_list","#show_list","",".body_overlay","show_list");',"","","","1");
	?>
	<script type="text/javascript">
		$(".chosen").chosen();
	</script>
	<?
    exit();
}

if($_GET['spcl_value']=='send_msg')
{
	if(sizeof($usr_id)==0)
	{
		new_alert('fa fa-warning', 'WARNING', 'Please Select Atleast One User...!', 'Red', 'close');
	}
	else
	{
		foreach($usr_id as $index => $user)
		{
			$text_mob_user=$_POST['text_mob_'.$user];
			$text_email_user=$_POST['text_email_'.$user];
			$text_uname_user=$_POST['text_uname_'.$user];
			$text_pass=$_POST['text_pass_'.$user];
			if(PARAM_CONFIG_MODE=="MGM")
			{
			 $text_pass_user=PasswordDecryption($text_pass,PWDKEY);
			}
			else{
				$text_pass_user=base64_decode($_POST['text_pass_'.$user]);
			}
			
			if($text_uname_user!='' and $text_pass_user!='')
			{
				if($user_type=="R5")
				{
					$Message=rawurlencode("Dear user, your username for teacher login is ". $text_uname_user ." and password is ". $text_pass_user .". From: ". MSG_SENDER .".");
					TEXT_MSG($text_mob_user,$Message);
					
					$RecipientEmail=$text_email_user;
					$Subject="Login Credentials ( ".$CurrentTime." )";
					$Message=
					"Dear user,

					Greetings from ". UNIVERSITY_TITLE .".
					Your username for teacher login is ". $text_uname_user ." and password is ". $text_pass_user .".

					From,
					". EMAIL_SENDER .".";

					//Function To Send Email...
					EMAIL_MSG($RecipientEmail,$SenderEmail,$SenderName,$Subject,$Message,$Path,$FileName);
				}
				else
				{
					$Message=rawurlencode("Dear user, your username for administrative login is ". $text_uname_user ." and password is ". $text_pass_user .". From: ". MSG_SENDER .".");
					TEXT_MSG($text_mob_user,$Message);
					
					$RecipientEmail=$text_email_user;
					$Subject="Login Credentials ( ".$CurrentTime." )";
					$Message=
					"Dear user,

					Greetings from ". UNIVERSITY_TITLE .".
					Your username for administrative login is ". $text_uname_user ." and password is ". $text_pass_user .".

					From,
					". EMAIL_SENDER .".";

					//Function To Send Email...
					EMAIL_MSG($RecipientEmail,$SenderEmail,$SenderName,$Subject,$Message,$Path,$FileName);
				}
			}
		}
		?><script>$("#user_list").trigger('reset');</script><?
		new_alert('fa fa-check', 'SUCCESS', 'Message Sent Successfully...!', 'Green', 'close');
		exit();
	}
}

if($_GET['spcl_value']=='show_list')
{
	unset($ArrUsrIds);
	if($user_type!='R5' and $user_type!='R25')
	{
		if($user_type=='R2' or $user_type=='R3')
		{
			$condition="and FcId like '%|$sel_faculty|%'";
		}
		elseif($user_type=='R1')
		{
			
			foreach($UserDeptVal as $DeptId)
			{
				if ($sel_college!="") 
				{
					$cond="and CgId='$sel_college'";
				}else{$cond="";}
				$SqlCtUserInfo="select Id from CtUserInfo where UsrRole='$user_type' and FcId like '%|$sel_faculty|%' $cond and UsrDeptId like '%|$DeptId|%'";
				$ResCtUserInfo=fexecute($SqlCtUserInfo);
				while($DataCtUserInfo=farray_fetch($ResCtUserInfo))
				{
					extract($DataCtUserInfo);
					if(!in_array($Id,$ArrUsrIds))
					{
						$ArrUsrIds[]=$Id;
					}
				}
			}
			$condition=" and Id IN ( '" . implode($ArrUsrIds, "', '") . "' )";
		}
		$sql_role="select * from CtUserInfo where UsrRole='$user_type' and IsActive!='2' $condition";
		$res_role=fexecute($sql_role);
	?>
		<div class="col-md-10 col-md-offset-1 abc table-responsive" style="margin-top:10px; padding:0px;">
			<table id="myTable" class="table table-hover">
				<thead>
					<tr>
						<th style="text-align:center;">Sr No.</th>
						<th>Full Name</th>
						<th>Gender</th>
						<th>Mobile No.</th>
						<th>User Name</th>
						<th>Status</th>
						<th style="text-align:center;">
							<input type="button" style="width:100px;" id="toggle" value="Select All" class="btn btn-primary btn-xs" onClick="SelectAll()" />
						</th>
					</tr>
				</thead>
				<tbody>
				<?
					while($data_role=farray_fetch($res_role))
					{
						$Id=$data_role['Id'];
						$Fname=$data_role['Fname'];
						$Mname=$data_role['Mname'];
						$Lname=$data_role['Lname'];
						$Gender=$data_role['Gender'];
						$MobNo=$data_role['MobNo'];
						$EmailId=$data_role['EmailId'];
						$UsrName=$data_role['UsrName'];
						$EncPass=$data_role['EncPass'];
						$FcId=$data_role['FcId'];
						$CgId=$data_role['CgId'];
						$IsActive=$data_role['IsActive'];
						$UsrStat="Active";
						if($IsActive=="0")
						{
							$UsrStat="Deactive";
						}
				?>
						<tr>
							<td style="text-align:center;"><? echo ++$i;?></td>
							<td><? echo $Fname." ".$Mname." ".$Lname;?></td>
							<td><? echo $Gender;?></td>
							<td><? echo $MobNo;?></td>
							<td><? echo $UsrName;?></td>
							<td><? echo $UsrStat;?></td>
							<td style="text-align:center">
								<input type="checkbox" id="usr_id[]" name="usr_id[]" value="<? echo $Id;?>">
								<? echo " | ";?>
								<a href="create_user.php?mode=edit&user_type=<? echo $user_type;?>&id=<? echo $Id;?>">
									<i class="fa fa-pencil-square" aria-hidden="true" style="color:black;font-size:18px;"></i>
								</a>
								<? echo " | ";?>
								<a href="#" onclick="DelUser(<?echo $Id;?>);"><i class="fa fa-trash-o" aria-hidden="true" style="color:red;font-size:18px;"></i></a>
							</td>
							<input type="hidden" name="<? echo "text_mob_".$Id;?>" id="<? echo "text_mob_".$Id;?>" value="<? echo $MobNo;?>">
							<input type="hidden" name="<? echo "text_email_".$Id;?>" id="<? echo "text_email_".$Id;?>" value="<? echo $EmailId;?>">
							<input type="hidden" name="<? echo "text_uname_".$Id;?>" id="<? echo "text_uname_".$Id;?>" value="<? echo $UsrName;?>">
							<input type="hidden" name="<? echo "text_pass_".$Id;?>" id="<? echo "text_pass_".$Id;?>" value="<? echo $EncPass;?>">
						</tr>
				<?
					}
				?>
				</tbody>
			</table>
		</div>
<?
	}

	if($user_type=='R5')
	{
		if(!$_SESSION['CgId'])
		{
			$condition="where CfFacId is NULL";
			if($sel_faculty!='')
			{
				$condition="where CfFacId='$sel_faculty'";
				if($sel_college!='')
				{
					$condition=$condition." and CgId='$sel_college'";
				}
			}
		}elseif ($_SESSION['CgId']) {
			$condition=" where CgId='$Session_CgId' ";
		}
		$sql_role="select * from TeacherProfile $condition";
		$res_role=fexecute($sql_role);
	?>
		<div class="col-md-10 col-md-offset-1 abc table-responsive" style="margin-top:10px; padding:0px;">
			<table id="myTable" class="table table-hover">
				<thead>
					<tr>
						<th style="text-align:center;">Sr No.</th>
						<th>Full Name</th>
						<th>Gender</th>
						<th>Mobile No.</th>
						<th>Email Id</th>
						<th>Teacher Type</th>
						<th style="text-align:center;">
							<input type="button" style="width:100px;" id="toggle" value="Select All" class="btn btn-primary btn-xs" onClick="SelectAll()" />
						</th>
						<th style="text-align:center;">Action</th>
					</tr>
				</thead>
				<tbody>
				<?
					while($data_role=farray_fetch($res_role))
					{
						extract($data_role);
						$TeacherType="New";
						if($TeacherTyp=="O")
						{
							$TeacherType="Old";
						}
						$uname='';
						$upass='';
						$SqlCtLogin="select uname, upass from CtLogin where login_id='$LoginId' limit 1";
						$ResCtLogin=fexecute($SqlCtLogin);
						$DataCtLogin=farray_fetch($ResCtLogin);
						extract($DataCtLogin);
				?>
						<tr>
							<td style="text-align:center;"><? echo ++$i;?></td>
							<td><? echo $FullName." ".$MiddleName." ".$LastName;?></td>
							<td><? echo $Gender;?></td>
							<td><? echo $Mobile;?></td>
							<td><? echo $EmailId;?></td>
							<td><? echo $TeacherType;?></td>
							<td style="text-align:center"><input type="checkbox" id="usr_id[]" name="usr_id[]" value="<? echo $TId;?>"></td>
							<td style="text-align:center">
								<a href="create_user.php?mode=edit&user_type=<? echo $user_type;?>&id=<? echo $TId;?>">
									<i class="fa fa-pencil-square" aria-hidden="true" style="color:black;font-size:18px;"></i>
								</a>
							</td>
							<input type="hidden" name="<? echo "text_mob_".$TId;?>" id="<? echo "text_mob_".$TId;?>" value="<? echo $Mobile;?>">
							<input type="hidden" name="<? echo "text_uname_".$TId;?>" id="<? echo "text_uname_".$TId;?>" value="<? echo $uname;?>">
							<input type="hidden" name="<? echo "text_pass_".$TId;?>" id="<? echo "text_pass_".$TId;?>" value="<? echo $upass;?>">
						</tr>
				<?
					}
				?>			
				</tbody>
			</table>
		</div>	
	<?
	}
	if($i!=0){
?>
		<script>$('#btn_msg').show();</script>
<?
	}
}

if($_GET['spcl_value']=='DelUser')
{
	$DelId=$_GET['del_id'];
	$UsrName=get_val("select UsrName from CtUserInfo where Id='$DelId' limit 1","UsrName");

	$DelCtLogin="Delete from CtLogin where uname='$UsrName' limit 1";
	$ResCtLogin=fexecute($DelCtLogin);

	if($ResCtLogin)
	{
		$UpdCtUserInfo="update CtUserInfo set IsActive='2' where Id='$DelId' limit 1";
		$ResCtUserInfo=fexecute($UpdCtUserInfo);
		if($ResCtUserInfo)
		{
			?><script> ajax_combo3("view_user_list.php","#user_list","#show_list","",".body_overlay","show_list"); </script><?
			new_alert('fa fa-check', 'SUCCESS', 'User Record Deleted Successfully...!', 'Green', 'close');
			exit();
		}
		else
		{
			new_alert('fa fa-warning', 'WARNING', 'Unable To Delete User Record...!', 'Red', 'close');
			exit();
		}
	}
}
?>


