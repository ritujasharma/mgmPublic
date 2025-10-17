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
    select_college("","","","form-control input-sm",""," where CfFcId='$sel_faculty'","",'');
    exit();
}
if($_GET['spcl_value']=='save_user')
{
    $HtmlEleArray=['user_type','fname','mname','lname','sel_gender','mob','emailid'];
    $HtmlAlrtArray=['Select User Type','Enter First Name','Enter Middle Name','Enter Last Name','Select Gender','Enter Mobile Number','Enter Email Id'];
    foreach($HtmlEleArray as $key => $PhpVar)
    {
        if($$PhpVar=='')
        {
            $Alert=$HtmlAlrtArray[$key];
            new_alert('fa fa-warning', 'WARNING', 'Please '.$Alert.'...!', 'Red', 'close');
		    exit();
        }
    }
        
    if(strlen($mob)>10)
    {
        ?><script>$('#mob').val('');</script><?
        new_alert('fa fa-warning', 'WARNING', 'Please Enter Valid Mobile No...!', 'Red', 'close');
        exit();
    }
    
    $ChkDup=get_val("select MobNo from CtUserInfo where MobNo='$mob' or EmailId='$emailid' limit 1","MobNo");
    if($ChkDup!='')
    {
        ?><script>$('#mob').val(''); $('#emailid').val('');</script><?
        new_alert('fa fa-warning', 'WARNING', 'Mobile No. / Email Id Already In Use...!', 'Red', 'close');
        exit();
    }

    //$enoded_pass=base64_encode($password);
    $SqlInsert="insert into CtUserInfo (`Fname`, `Mname`, `Lname`, `Gender`, `MobNo`, `EmailId`, `FcId`, `CgId`, `UsrRole`, `CreatedBy`) values('$fname','$mname','$lname','$sel_gender','$mob','$emailid','$hid_facid','$hid_cgid','$user_type','$login_id')";
    $ResInsert=fexecute($SqlInsert);
    
    if($ResInsert)
    {
        ?><script>$("#create_user").trigger('reset');</script><?
        new_alert('fa fa-check', 'SUCCESS', 'User Created Successfully...!', 'Green', 'close');
        exit();
    }
    else
    {
        ?><script>$("#create_user").trigger('reset');</script><?
        new_alert('fa fa-warning', 'WARNING', 'Something Went Wrong, Please Try Again...!', 'Red', 'close');
        exit();
    }
}
?>