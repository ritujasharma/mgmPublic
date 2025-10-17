<?
require_once("../shared/shared_files.php");
$login_id=$_SESSION['login_id'];
extract($_POST);
$spcl_value=$_GET['spcl_value'];
$id=$_GET['del_id'];

if($spcl_value=="UserType")
{
    ?><script>
        $("#UsrDeptId").prop("disabled",false);
    </script><?
    $NoDeptRole=['R21','R22','R78'];
    if(in_array($user_type,$NoDeptRole))
    {
        ?><script>
            $("#UsrDeptId").val("");
            $("#UsrDeptId").prop("disabled",true);
        </script><?
    }
    ?><script>ajax_combo3("AssignRightsSave.php","#AssignRight","#AssignRightList","",".body_overlay","ShowMenuList");</script><?
}

if($spcl_value=="ShowMenuList" and $user_type!="")
{
    require("AssignRightsTbl.php");
}

if($spcl_value=="BtnSave")
{
    $ValidArray=['user_type'];
    $UsrType=['R1','R2','R3','R4','R23','R24','R77'];
    if(in_array($user_type,$UsrType))
    {
        $ValidArray=['user_type','UsrDeptId'];
    }
    foreach($ValidArray as $Element)
    {
        if($$Element=='')
        {
            new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$Element);
            exit();
        }
    }

    $Condition=" where UserRole='$user_type'";
    $Condition1='NULL';
    if(in_array($user_type,$UsrType))
    {
        $Condition=$Condition." and UserDept='$UsrDeptId'";
        $Condition1="'$UsrDeptId'";
    }

    $DelCtAssignRight="delete from CtAssignRight $Condition";
    $ResDel=fexecute($DelCtAssignRight);

    foreach($Menu as $value)
    {
        $InsCtAssignRight="insert into CtAssignRight (UserRole, UserDept, MenuId, AsignBy) values ('$user_type',$Condition1,'$value','$login_id')";
        $ResCtAssignRight=fexecute($InsCtAssignRight);
    }

    if($ResDel and !$ResCtAssignRight)
    {
        new_alert('fa fa-check', 'SUCCESS', 'Rights Removed Successfully...!', 'Green', 'close');
		exit();
    }
    elseif($ResCtAssignRight)
	{
		new_alert('fa fa-check', 'SUCCESS', 'Rights Assigned Successfully...!', 'Green', 'close');
		exit();
	}
	else
	{
		new_alert('fa fa-warning', 'WARNING', 'OOPS, Something Went Wrong...!', 'Red', 'close');
		exit();
	}
}
?>