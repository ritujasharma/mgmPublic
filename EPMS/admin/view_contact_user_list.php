<?
session_start();
$login_id=$_SESSION['login_id'];
require_once("../shared/config.php");
require_once("../shared/funclib/func_fetch.php");
require_once("../shared/funclib/func_alert.php");
require_once("../shared/funclib/func_combobox.php");
require_once("../shared/combo.php");
extract($_POST);

if($_GET['spcl_value']=='colleges')
{
	select_college("1","","","form-control input-sm",""," where CfFcId='$sel_faculty'","",'ajax_combo3("view_user_list.php","#user_list","#show_list","",".body_overlay","show_list");');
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
			$text_uname_user=$_POST['text_uname_'.$user];
			$text_pass_user=base64_decode($_POST['text_pass_'.$user]);
			
			$encodedMessage="Dear User, Your Username for MUHS Administrative Login is: ".$text_uname_user." and Password is: ".$text_pass_user." From: MUHS, Nashik.";
			$encodedMessage=urlencode($encodedMessage);
			$url = "http://49.50.67.32/smsapi/httpapi.jsp?username=muhsnktr&password=muhsnktr&from=MUHSNK&to=".$text_mob_user."&text=".$encodedMessage."&coding=0";
			$api = file_get_contents($url);
		}
		?><script>$("#user_list").trigger('reset');</script><?
		new_alert('fa fa-check', 'SUCCESS', 'Message Sent Successfully...!', 'Green', 'close');
		exit();
	}
}

if($_GET['spcl_value']='show_list')
{
    ?>
    <script>
        $(document).ready(function()
        {
            $('.abc').show();
        });
    </script>
    <?
	$sql_role="select * from CtUserInfo where UsrRole='$user_type' and FcId='$hid_facid' and CgId='$hid_cgid'";
	$res_role=fexecute($sql_role);
?>
<div class="row abc" style="margin-top:10px;">
    <div class="col-md-8 col-md-offset-2 table-responsive" style="padding:0px;">
        <table id="myTable" class="table table-hover">
            <thead>
                <tr>
                    <th style="text-align:center">Sr No.</th>
                    <th>Full Name</th>
                    <th>Gender</th>
                    <th>Mobile No.</th>
                    <th>Email Id</th>
                </tr>
            </thead>
            <tbody>
        <?
            $m_cnt=0;
            while($data_role=farray_fetch($res_role)){
                $Id=$data_role['Id'];
                $Fname=$data_role['Fname'];
                $Mname=$data_role['Mname'];
                $Lname=$data_role['Lname'];
                $Gender=$data_role['Gender'];
                $Gender=get_val("select CdDesc from codes where CdType='SX' and CdCode='$Gender' limit 1","CdDesc");
                $MobNo=$data_role['MobNo'];
                $EmailId=$data_role['EmailId'];
        ?>
                <tr>
                    <td style="text-align:center"><?echo ++$m_cnt; ?></td>
                    <td><? echo $Fname." ".$Mname." ".$Lname; ?></td>
                    <td><? echo $Gender; ?></td>
                    <td><? echo $MobNo; ?></td>
                    <td><? echo $EmailId; ?></td>
                </tr>
        <?
            }
            if($m_cnt==0){
        ?>
                <tr>
                    <td colspan="5" style="text-align:center; color:red;">No Records Found...!</td>
                </tr>
        <?
            }
        ?>  
            </tbody>
        </table>
    </div>
</div>

<? if($i!=0){?><script>$('#btn_msg').show();</script><?}?>
<? } ?>