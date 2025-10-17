
<?
require_once("../shared/shared_files.php");

$SnNo=$_SESSION['SnNo'];
$eid=$_SESSION['RoleId'];
$tid=$_SESSION['LoginId'];
extract($_POST);
$spcl_value=$_GET['spcl_value'];
$id=$_GET['del_id'];
$loginId=$_SESSION['login_id'];

if($spcl_value=="FM_SFac")
{
    ?><script>
        $('#FcCode').val('');
        $('#FcDesc').val('');
    </script><?
    require("AjaxFacultyTbl.php");
    
}
if ($sel_sup_fact) 
{
    ?> 
    <script type="text/javascript">
        ajax_combo3("AjaxSaveFaculty.php","#faculty_master","#spnew","",".body_overlay","abc");
        $('#spnew').replaceWith(function(){
            return $('<a href="FacultyMasterXls.php?a=<? echo $sel_sup_fact; ?>"><i style="color:#006600;" class="fa fa-file-excel-o" aria-hidden="true"></i></a>', {html: $(this).html()});
        });
    </script>
    <?
}
if($spcl_value=="FM_BtnSave")
{
	$FcCode=trim($FcCode);
    $FcCode = mysqli_real_escape_string($conn, $FcCode);
	$FcDesc=trim($FcDesc);
    $FcDesc = mysqli_real_escape_string($conn, $FcDesc);

    if (PARAM_CONFIG_MODE=='KIMS_KARAD') 
    {
        $ValidArray=['sel_sup_fact','FcCode','FcDesc'];
    }
    else
    {
        $ValidArray=['FcCode','FcDesc'];
    }
	foreach($ValidArray as $Element)
	{
		if($$Element=='')
		{
			new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$Element);
            die();
		}
    }
    
    $SFacCode=get_val("select SFacCode from CtSuperFaculty where SFacId='$sel_sup_fact' limit 1","SFacCode");
    $Chk_CfFacId=get_val("select CfFacId from Faculty where FcCode='$FcCode'  and EntryStat='1' limit 1","CfFacId");
    
    if($Chk_CfFacId!="")
    {
        ?><script>$('#FcCode').val("");</script><?
        new_alert('fa fa-warning', 'WARNING', 'Faculty Code Already Exists...!', 'Red', 'close');
        die();
    }
    $ins_Faculty="insert into ". TABLE_FACULTY ." (FcCode,FcDesc,SFacId,SFacCode,EntryBy,EntryStat,EntryTime) values ('$FcCode','$FcDesc','$sel_sup_fact','$SFacCode','$loginId','1','$CurrentTime')";
    $resins_Faculty=fexecute($ins_Faculty);
    $LastInsId = $conn->insert_id;

    if($resins_Faculty)
    {
        new_alert('fa fa-check', 'SUCCESS', 'Faculty Details Added Successfully...!', 'Green', 'close');
        ?><script>
            ajax_combo3("AjaxSaveFaculty.php","#faculty_master","#showfaculty","",".body_overlay","FM_SFac");
        </script><?
        die();
    }
    else
    {
        new_alert('fa fa-warning', 'WARNING', 'Something Went Wrong, Please Try Again...!', 'Red', 'close');
        die();
    }
}

if($spcl_value=="FacEdit1")
{
    $sel_sup_fact=get_val("select SFacId from Faculty where CfFacId='$id' limit 1","SFacId");
    $disabled="disabled";
    select_Sfaculty("1","","","form-control input-sm",$disabled,'','ajax_combo3("AjaxSaveFaculty.php","#faculty_master","#showfaculty","",".body_overlay","FM_SFac")');
    $disabled="";
}
if($spcl_value=="FacEdit2")
{
    $FcCode=get_val("select FcCode from Faculty where CfFacId='$id' limit 1","FcCode");
?>
    <label>Faculty Code<font style="color:red;"> *</font></label>
    <input type="text" name="FcCode" id="FcCode" value="<?echo $FcCode;?>" class="form-control input-sm" onkeypress="return IsAlphaNumeric(event);" ondrop="return false;" onpaste="return false;" disabled>
<?
}
if($spcl_value=="FacEdit3")
{
    $FcDesc=get_val("select FcDesc from Faculty where CfFacId='$id' limit 1","FcDesc");
?>
    <label>Faculty Name<font style="color:red;"> *</font></label>
    <input type="text" name="FcDesc" id="FcDesc" value="<?echo $FcDesc;?>" class="form-control input-sm">
<?
}
if($spcl_value=="FacEdit4")
{
?>
    <input class="btn btn-primary btn-sm" type="button" name="btn_upd" value="Update" style="margin-top:22px; width:100%;" onclick='ajax_combo3("AjaxSaveFaculty.php","#faculty_master","#SaveMsg","",".body_overlay","FM_BtnUpd",<?echo $id;?>);'/>
<?
}

if($spcl_value=="FM_BtnUpd")
{
	$FcDesc=trim($FcDesc);
    $FcDesc = mysqli_real_escape_string($conn, $FcDesc);
    $ValidArray=['FcDesc'];
	foreach($ValidArray as $Element)
	{
		if($$Element=='')
		{
			new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$Element);
            die();
		}
    }
	
	$SFacCode=get_val("select SFacCode from CtSuperFaculty where SFacId='$sel_sup_fact' limit 1","SFacCode");
    $Chk_CfFacId=get_val("select CfFacId from Faculty where FcCode='$FcCode' and CfFcId!='$id'  and EntryStat='1' limit 1","CfFacId");
    if($Chk_CfFacId!="")
    {
        new_alert('fa fa-warning', 'WARNING', 'Faculty Code Already Exists...!', 'Red', 'close');
        die();
    }	
	
    $upd_Faculty="update Faculty set FcDesc='$FcDesc' where CfFacId='$id' limit 1";
    $resupd_Faculty=fexecute($upd_Faculty);
    if($resupd_Faculty)
    {
        ?><script>
            $('#FcCode').val('');
            $('#FcDesc').val('');
            $('#sel_sup_fact').prop("disabled",false);
			$('#FcCode').prop("disabled",false);
            ajax_combo3("AjaxSaveFaculty.php","#faculty_master","#td_btn","",".body_overlay","FacAftrUpd");
            ajax_combo3("AjaxSaveFaculty.php","#faculty_master","#showfaculty","",".body_overlay","FM_SFac");
        </script><?
        new_alert('fa fa-check', 'SUCCESS', 'Faculty Details Updated Successfully...!', 'Green', 'close');
        die();
    }
    else
    {
        new_alert('fa fa-warning', 'WARNING', 'Something Went Wrong, Please Try Again...!', 'Red', 'close');
        die();
    }
}

if($spcl_value=="FacAftrUpd")
{
?>
    <input class="btn btn-primary btn-sm" type="button" name="btn_save" value="Save" style="margin-top:22px; width:100%;" onclick='ajax_combo3("AjaxSaveFaculty.php","#faculty_master","#SaveMsg","",".body_overlay","FM_BtnSave")'/>
<?
}

if($spcl_value=="FacDel")
{
    $CheckDependency=ReferentialIntegrity("Courses","CfCoId","CfFcId","$id","1"," and EntryStat='1'");
    if($CheckDependency=="True")
    {
        new_alert('fa fa-warning', 'WARNING', 'Referential Integrity : Unable To Delete Faculty Master Record...!', 'Red', 'close');
        die();
    }

    $del_Faculty="update " . TABLE_FACULTY . " set EntryStat='0' where CfFacId='$id' limit 1";
    $resdel_Faculty=fexecute($del_Faculty);

    if($resdel_Faculty)
    {
        ?><script>
            ajax_combo3("AjaxSaveFaculty.php","#faculty_master","#showfaculty","",".body_overlay","FM_SFac");
        </script><?
        change_log($tid,$del_Faculty,$activity_id,'Faculty');
        new_alert('fa fa-check', 'SUCCESS', 'Faculty Details Deleted Successfully...!', 'Green', 'Close');
        die();
    }
    else
    {
        new_alert('fa fa-warning', 'WARNING', 'Something Went Wrong, Please Try Again...!', 'Red', 'close');
        die();
    }
}
$TblArray[]='Faculty';
$InfoSchem=GetINFORMATION_SCHEMA($TblArray,$TabFields,$mysql_database);
?>
