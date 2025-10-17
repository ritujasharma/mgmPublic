<?
session_start();
$CgId=$_SESSION['CgId'];
$CfFcId=$_SESSION['CfFcId'];
$login_id=$_SESSION['login_id'];
require_once("../shared/shared_files.php");
extract($_POST);

if($_REQUEST['spcl_value']=='SFaculty')
{
    $ArrBlank=["sel_faculty","CgCode"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_faculty(" and SFacId='$sel_sup_fact'","1","","","form-control input-sm",$disabled,'ajax_combo3("CollegeMasterSave.php","#CollegeMaster","#TdCgCode","",".body_overlay","Faculty")');
    exit();
}

if($_REQUEST['spcl_value']=='Faculty')
{
    $ReadOnly='';
    if(AUTOCLGCODE=='True' or AUTOCLGCODE=='TRUE')
    {
        $ReadOnly='readonly';
        // Function To Auto Generate College Code...
        $CgCounter=get_val("select count(CgId) as Counter from Colleges where CfFcId='$sel_faculty'","Counter");
        $CgCode=GenerateCgCode($sel_faculty, $CgCounter);
        $ChkDupCgCode=get_val("select CgCode from Colleges where CgCode='$CgCode' limit 1","CgCode");
        while($ChkDupCgCode!='')
        {
            $Count=substr($ChkDupCgCode,-4);
            $CgCode=GenerateCgCode($sel_faculty,$Count);
            $ChkDupCgCode=get_val("select CgCode from Colleges where CgCode='$CgCode' limit 1","CgCode");
        }
    }
?>
    <label>College Code</label>
    <input type="text" name="CgCode" id="CgCode" class="form-control input-sm" value="<?echo $CgCode;?>" <? echo $ReadOnly; ?> />
    <script>ajax_combo3("CollegeMasterSave.php","#CollegeMaster","#CollegeList","",".body_overlay","ShowCollegeList");</script>
<?
}

if($_REQUEST['spcl_value']=='ShowCollegeList')
{
    require("CollegeMasterTbl.php");
}

if($_REQUEST['spcl_value']=='DeleteCollege')
{
    $del_id=$_REQUEST['del_id'];
    $DelColleges="update Colleges set CfCgActiveStat='0',EntryStat='0' where CgId='$del_id' limit 1";
    $ResDelColleges=fexecute($DelColleges);

    if($ResDelColleges)
    {
    ?>
        <script>
            ajax_combo3("CollegeMasterSave.php","#CollegeMaster","#CollegeList","",".body_overlay","ShowCollegeList");
        </script>    
    <?
        new_alert('fa fa-check', 'SUCCESS', 'College Details Deleted Successfully...!', 'Green', 'close');
        exit();
    }
    else
    {
        new_alert('fa fa-warning', 'WARNING', 'Failed To Delete College Details...!', 'Red', 'close');
        exit();
    }
}

if($_REQUEST['spcl_value']=='State')
{
    $ArrBlank=["sel_division","sel_district","sel_town"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_division("1","","","form-control input-sm",$disabled," where StateId='$sel_state'",'ajax_combo3("CollegeMasterSave.php","#CollegeMaster","#TdDistrict","",".body_overlay","Division")');
}

if($_REQUEST['spcl_value']=='Division')
{
    $ArrBlank=["sel_district","sel_town"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    if (PARAM_CONFIG_MODE == 'KKH'){ $dep = "1"; $condi = "1"; }
    else{ $condi = " where StateId='$sel_state'"; }

    select_district("1","","","form-control input-sm",$disabled,$condi,'ajax_combo3("CollegeMasterSave.php","#CollegeMaster","#TdTown","",".body_overlay","District")',$dep,"","",$sel_state,"","");
}

if($_REQUEST['spcl_value']=='District')
{
    $ArrBlank=["sel_town"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_town("","","","form-control input-sm",$disabled," where CfTnDsId='$sel_district'","");
}

if($_REQUEST['spcl_value']=='SaveCollege')
{
    $CgName=trim($CgName);
    $CgName = mysqli_real_escape_string($conn, $CgName);

    $ValidArray=['sel_sup_fact','sel_faculty','CgCode','CgName','CgAddress','sel_state','sel_division','sel_district','sel_town','PrincipalName','PrincipalContact','PrincipalEmail','WebAddress','sel_clg_type','sel_affi_type','sel_affi_stat'];
    foreach($ValidArray as $Element)
    {
        if($$Element=='')
        {
            new_alert('fa fa-check', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$Element);
		    exit();
        }
    }

    $DupliCgId=get_val("Select CgId " . TABLE_COLLEGE . " where CgCode='$CgCode' limit 1","CgId");
   
	
	if($DupliCgId!="")
    {
        new_alert('fa fa-warning', 'WARNING', 'College Code Already Exists...!', 'Red', 'close');
		exit();
    }
    $DsCode=get_val("Select DsCode from " . TABLE_DISTRICTS . " where CfDsId='$sel_district'","DsCode");
    $DsName=get_val("select DsName from " . TABLE_DISTRICTS . " where CfDsId='$sel_district'","DsName");
    $TnCode=get_val("select TnCode from " . TABLE_TOWNS . " where CfTnId='$sel_town'","TnCode");
    $TnName=get_val("select TnName from " . TABLE_TOWNS . " where CfTnId='$sel_town'","TnName");
	$CgName=str_replace("'","`",$CgName); 
	$CgAddress=str_replace("'","`",$CgAddress);
	$acad_sel_clg_type=$sel_clg_type;
	$SqlColleges="insert into " . TABLE_COLLEGE . " (CgCode, CgName, CfTnId, TnCode, TnName, CfDsId, DsCode, DsName, CfAdd1, CfDivision, CfCgType, CfCgTypeAcad, CfCgPrinName, CfCgPrinContact, CfCgPrinEmail, CfCgWeb, CfFcId, CfCgAffTo, CfCgAffStat, CgNameMrth, CgAddressMrth, PrincipalNameMrth, PrincipalContactMrth, CfCgMin,EntryBy,EntryStat,EntryTime) values ('$CgCode', '".$CgName."', '$sel_town', '$TnCode', '$TnName', '$sel_district', '$DsCode', '$DsName', '$CgAddress', '$sel_division', '$sel_clg_type', '$acad_sel_clg_type', '$PrincipalName', '$PrincipalContact', '$PrincipalEmail', '$WebAddress', '$sel_faculty', '$sel_affi_type', '$sel_affi_stat', '$CgNameMrth', '$CgAddressMrth', '$PrincipalNameMrth', '$PrincipalContactMrth', '$CfCgMin','$login_id','1','$CurrentTime')";
    $ResColleges=fexecute($SqlColleges);

    if($ResColleges)
    {
    ?>
        <script>$("#CollegeMaster").trigger("reset");$("#CgCode").val("");</script>
    <?
        new_alert('fa fa-check', 'SUCCESS', 'College Details Saved Successfully...!', 'Green', 'close');
		exit();
    }
    else {
        new_alert('fa fa-warning', 'WARNING', 'Failed To Save College Details...!', 'Red', 'close');
		exit();
    }
}

if($_REQUEST['spcl_value']=='SaveCollege2')
{
    $CgName=trim($CgName);
    $CgName = mysqli_real_escape_string($conn, $CgName);
    if(sizeof($FacId)>0)
    {
        $sel_faculty="|".implode("|",$FacId)."|";
    }
    else 
    {
        new_alert('fa fa-warning', 'WARNING', 'Please Select Atleast One Faculty...!', 'Red', 'close','','','','FacId');
		exit();
    }

    if(sizeof($ClgStat)>0)
    {
        $PipeClgStat="|".implode("|",$ClgStat)."|";
    }
    else 
    {
        new_alert('fa fa-warning', 'WARNING', 'Please Select Atleast One College Status...!', 'Red', 'close','','','','ClgStat');
		exit();
    }

    if(sizeof($ClgCate)>0)
    {
        $PipeClgCate="|".implode("|",$ClgCate)."|";
    }
    else 
    {
        new_alert('fa fa-warning', 'WARNING', 'Please Select Atleast One College Category...!', 'Red', 'close','','','','ClgCate');
		exit();
    }

    if(sizeof($ClgType)>0)
    {
        $PipeClgType="|".implode("|",$ClgType)."|";
    }
    else 
    {
        new_alert('fa fa-warning', 'WARNING', 'Please Select Atleast One College Category...!', 'Red', 'close','','','','ClgType');
		exit();
    }


    $ValidArray=['CgCode','CgName','CgAddress','sel_state','sel_division','sel_district','sel_town','PrincipalName','PrincipalContact','PrincipalEmail','WebAddress','sel_affi_type','sel_affi_stat'];

    if (PARAM_CONFIG_MODE == 'KKH') 
    {
        // study learing material status for KKH
        if (isset($isSLM)){ $isSLM = 1; }else{ $isSLM = 0; }

        // Remove element from array
        $RemoveEle = array("sel_division");
        $ValidArray = array_diff($ValidArray, $RemoveEle);
    
        array_push($ValidArray,"CoordiName","CoordiEmail","CoordiContact");

        if(mob_no_validation($CoordiContact)=="False")
        {
            new_alert('fa fa-warning', 'Warning', 'Please Enter Valid Co-ordinator Mobile Number...!', 'Red', 'close','','','','ChkStuMobNo','ChkStuMobNo');
            ?><script>$("#CoordiContact").val("");</script><?
            exit();
        }

        if(email_validation($CoordiEmail)=='False')
        {
            new_alert('fa fa-warning', 'WARNING', 'Invalid Co-ordinator Email Address...!', 'Red', 'close');
            ?><script>$("#CoordiEmail").val("");</script><?
            exit();
        }
    }
    foreach($ValidArray as $Element)
    {
        if($$Element=='')
        {
            new_alert('fa fa-check', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$Element);
		    exit();
        }
    }

    if(web_validation($WebAddress)=='False')
    {
        new_alert('fa fa-warning', 'WARNING', 'Invalid Web Address...!', 'Red', 'close');
		exit();
    }

    if(email_validation($PrincipalEmail)=='False')
    {
        new_alert('fa fa-warning', 'WARNING', 'Invalid Email Address...!', 'Red', 'close');
		exit();
    }
    
    $DupliCgId=get_val("Select CgId from Colleges where CgCode='$CgCode' and EntryStat='1' limit 1","CgId");
	if($DupliCgId!="")
    {
        new_alert('fa fa-warning', 'WARNING', 'College Code Already Exists...!', 'Red', 'close');
		exit();
    }

    $DsCode=get_val("Select DsCode from " . TABLE_DISTRICTS . " where CfDsId='$sel_district'","DsCode");
    $DsName=get_val("select DsName from " . TABLE_DISTRICTS . " where CfDsId='$sel_district'","DsName");
    $TnCode=get_val("select TnCode from " . TABLE_TOWNS . " where CfTnId='$sel_town'","TnCode");
    $TnName=get_val("select TnName from " . TABLE_TOWNS . " where CfTnId='$sel_town'","TnName");
	$CgName=str_replace("'","`",$CgName); 
    $CgAddress=str_replace("'","`",$CgAddress);

    $SqlColleges="insert into " . TABLE_COLLEGE . " (CgCode, CgName, CfTnId, TnCode, TnName, CfDsId, DsCode, DsName, CfAdd1, CfDivision, CfCgType, CfCgTypeAcad, CfCgPrinName, CfCgPrinContact, CfCgPrinEmail, CfCgWeb, CfFcId, CfCgAffTo, CfCgAffStat, CgNameMrth, CgAddressMrth,
        PrincipalNameMrth, PrincipalContactMrth,CfCgStat,CfCgCate,CfCgMin,`EntryBy`,`EntryTime`,`EntryStat`,`isSLM`,`CoordiName`,`CoordiEmail`,`CoordiContact`) values ('$CgCode', '".$CgName."', '$sel_town', '$TnCode', '$TnName', '$sel_district', '$DsCode', '$DsName', '$CgAddress', '$sel_division', '$PipeClgType', '$PipeClgType', '$PrincipalName', '$PrincipalContact', '$PrincipalEmail', '$WebAddress', '$sel_faculty', '$sel_affi_type', '$sel_affi_stat', '$CgNameMrth', '$CgAddressMrth', '$PrincipalNameMrth', '$PrincipalContactMrth','$PipeClgStat','$PipeClgCate','$CfCgMin','$login_id','$CurrentTime','1','$isSLM','$CoordiName','$CoordiEmail','$CoordiContact')";
    $ResColleges=fexecute($SqlColleges);

    if($ResColleges)
    {
    ?>
        <script>$("#CollegeMaster").trigger("reset");$("#CgCode").val("");</script>
    <?
        new_alert('fa fa-check', 'SUCCESS', 'College Details Saved Successfully...!', 'Green', 'close');
		exit();
    }
    else 
    {
        new_alert('fa fa-warning', 'WARNING', 'Failed To Save College Details...!', 'Red', 'close');
		exit();
    }
}

if($_REQUEST['spcl_value']=='UpdateCollege')
{
    $CgName=trim($CgName);
    $CgName = mysqli_real_escape_string($conn, $CgName);
    //$ValidArray=['CgCode','CgName','CgAddress','sel_state','sel_division','sel_district','sel_town','PrincipalName','PrincipalContact','PrincipalEmail','WebAddress','acad_sel_clg_type','sel_affi_type','sel_affi_stat'];
    $ValidArray=['CgName','CgAddress','sel_state','sel_division','sel_district','sel_town','PrincipalName','PrincipalContact','PrincipalEmail','WebAddress','sel_affi_type','sel_affi_stat'];
    foreach($ValidArray as $Element)
    {
        if($$Element=='')
        {
            new_alert('fa fa-check', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$Element);
		    exit();
        }
    }

    $DsCode=get_val("Select DsCode from " . TABLE_DISTRICTS . " where CfDsId='$sel_district'","DsCode");
    $DsName=get_val("select DsName from " . TABLE_DISTRICTS . " where CfDsId='$sel_district'","DsName");
    $TnCode=get_val("select TnCode from " . TABLE_TOWNS . " where CfTnId='$sel_town'","TnCode");
    $TnName=get_val("select TnName from " . TABLE_TOWNS . " where CfTnId='$sel_town'","TnName");
	
	$CgName=str_replace("'","`",$CgName); 
	$CgAddress=str_replace("'","`",$CgAddress); 
	$acad_sel_clg_type=$sel_clg_type;
    $UpdColleges="update Colleges set CgName='$CgName', CfTnId='$sel_town', TnCode='$TnCode', TnName='$TnName', CfDsId='$sel_district', DsCode='$DsCode', DsName='$DsName', CfAdd1='$CgAddress',CfDivision='$sel_division',CfCgTypeAcad='$acad_sel_clg_type', CfCgPrinName='$PrincipalName', CfCgPrinContact='$PrincipalContact', CfCgPrinEmail='$PrincipalEmail', CfCgWeb='$WebAddress', CfCgAffTo='$sel_affi_type', CfCgAffStat='$sel_affi_stat', CgNameMrth='$CgNameMrth', CgAddressMrth='$CgAddressMrth', PrincipalNameMrth='$PrincipalNameMrth', PrincipalContactMrth='$PrincipalContactMrth', CfCgMin='$CfCgMin', CfCgType='$sel_clg_type' where CgId='$CgId' limit 1";
    $UpdResColleges=fexecute($UpdColleges);
    change_log($login_id,"CfCgAffTo='$sel_affi_type', CfCgAffStat='$sel_affi_stat', CfCgType='$sel_clg_type'",$CgId,'CollegeMaster');

    if($UpdResColleges)
    {
       new_alert('fa fa-check', 'SUCCESS', 'College Details Updated Successfully...!', 'Green', 'close','CollegeMasterList.php');
		exit();
    }
    else {
        new_alert('fa fa-warning', 'WARNING', 'Failed To Update College Details...!', 'Red', 'close');
		exit();
    }
}

if($_REQUEST['spcl_value']=='UpdateCollege2')
{
    $CgName=trim($CgName);
    $CgName = mysqli_real_escape_string($conn, $CgName);
    if(sizeof($FacId)>0)
    {
        $sel_faculty="|".implode("|",$FacId)."|";
    }
    else 
    {
        new_alert('fa fa-warning', 'WARNING', 'Please Select Atleast One Faculty...!', 'Red', 'close','','','','FacId');
		exit();
    }

    if(sizeof($ClgStat)>0)
    {
        $PipeClgStat="|".implode("|",$ClgStat)."|";
    }
    else 
    {
        new_alert('fa fa-warning', 'WARNING', 'Please Select Atleast One College Status...!', 'Red', 'close','','','','ClgStat');
		exit();
    }

    if(sizeof($ClgCate)>0)
    {
        $PipeClgCate="|".implode("|",$ClgCate)."|";
    }
    else 
    {
        new_alert('fa fa-warning', 'WARNING', 'Please Select Atleast One College Category...!', 'Red', 'close','','','','ClgCate');
		exit();
    }

    if(sizeof($ClgType)>0)
    {
        $PipeClgType="|".implode("|",$ClgType)."|";
    }
    else 
    {
        new_alert('fa fa-warning', 'WARNING', 'Please Select Atleast One College Category...!', 'Red', 'close','','','','ClgType');
		exit();
    }

    $ValidArray=['CgCode','CgName','CgAddress','sel_state','sel_division','sel_district','sel_town','PrincipalName','PrincipalContact','PrincipalEmail','WebAddress','sel_affi_type','sel_affi_stat'];
    if (PARAM_CONFIG_MODE == 'KKH') 
    {
        // study learing material status for KKH
        if (isset($isSLM)){ $isSLM = 1; }else{ $isSLM = 0; }
                // Remove element from array
        $RemoveEle = array("sel_division");
        $ValidArray = array_diff($ValidArray, $RemoveEle);
        array_push($ValidArray,"CoordiName","CoordiEmail","CoordiContact");

        if(mob_no_validation($CoordiContact)=="False")
        {
            new_alert('fa fa-warning', 'Warning', 'Please Enter Valid Co-ordinator Mobile Number...!', 'Red', 'close','','','','ChkStuMobNo','ChkStuMobNo');
            ?><script>$("#CoordiContact").val("");</script><?
            exit();
        }

        if(email_validation($CoordiEmail)=='False')
        {
            new_alert('fa fa-warning', 'WARNING', 'Invalid Co-ordinator Email Address...!', 'Red', 'close');
            ?><script>$("#CoordiEmail").val("");</script><?
            exit();
        }
    }
    foreach($ValidArray as $Element)
    {
        if($$Element=='')
        {
            new_alert('fa fa-check', 'WARNING', $Element.'Please Select / Enter All Fields...!', 'Red', 'close','','','',$Element);
		    exit();
        }
    }

    $DsCode=get_val("Select DsCode from " . TABLE_DISTRICTS . " where CfDsId='$sel_district'","DsCode");
    $DsName=get_val("select DsName from " . TABLE_DISTRICTS . " where CfDsId='$sel_district'","DsName");
    $TnCode=get_val("select TnCode from " . TABLE_TOWNS . " where CfTnId='$sel_town'","TnCode");
    $TnName=get_val("select TnName from " . TABLE_TOWNS . " where CfTnId='$sel_town'","TnName");
	
	$CgName=str_replace("'","`",$CgName); 
	$CgAddress=str_replace("'","`",$CgAddress);
	
    $UpdColleges="update Colleges set CgName='$CgName', CfTnId='$sel_town', TnCode='$TnCode', TnName='$TnName', CfDsId='$sel_district', DsCode='$DsCode', DsName='$DsName', CfAdd1='$CgAddress', CfCgPrinName='$PrincipalName', CfCgPrinContact='$PrincipalContact', CfCgPrinEmail='$PrincipalEmail', CfCgWeb='$WebAddress', CfCgAffTo='$sel_affi_type', CfCgAffStat='$sel_affi_stat', CgNameMrth='$CgNameMrth', CgAddressMrth='$CgAddressMrth', PrincipalNameMrth='$PrincipalNameMrth', PrincipalContactMrth='$PrincipalContactMrth', CfFcId='$sel_faculty', CfCgType='$PipeClgType', CfCgTypeAcad='$PipeClgType', CfCgStat='$PipeClgStat', CfCgCate='$PipeClgCate', CfCgMin='$CfCgMin', isSLM = '$isSLM', CoordiName = '$CoordiName', CoordiEmail = '$CoordiEmail', CoordiContact = '$CoordiContact' where CgId='$CgId' limit 1";
    $UpdResColleges=fexecute($UpdColleges);

    if($UpdResColleges)
    {
        new_alert('fa fa-check', 'SUCCESS', 'College Details Updated Successfully...!', 'Green', 'close','CollegeMasterList.php');
		exit();
    }
    else {
        new_alert('fa fa-warning', 'WARNING', 'Failed To Update College Details...!', 'Red', 'close');
		exit();
    }
}
?>