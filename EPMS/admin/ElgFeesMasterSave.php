<? 
session_start();
$CgId=$_SESSION['CgId'];
$CfFcId=$_SESSION['CfFcId'];
$login_id=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('Y-m-d h:i:sa');
require_once("../shared/shared_files.php");
extract($_POST);
$loginId=$_SESSION['login_id'];
$GetSnSrNo=GetSnSrNo($sel_session);
$sel_crncy='1';
$CondArr=array('3','8','4');
$condiLevelId=" CfLevelId ='$sel_level'";
if($_REQUEST['spcl_value']=='ShowSession')
{?>
    <script> 
        $('.abc').hide(); $('#sel_course').val('');$('#sel_faculty').val('');$('#sel_level').val(''); $('#sel_quota').val(''); $('#sel_cgtype').val(''); $('#sel_stutype').val(''); $('#sel_feetype').val('');
        var FeesLevel=$('#FeesLevel').val();
		if(FeesLevel=='2')
		{
			$('#sel_course').prop("disabled",false);
			$('#show_course').show();
		}
		else if(FeesLevel=='1')
		{
			//$('#sel_course').prop("disabled",true);
			$('#show_course').hide();

		}
    </script> <?
}
elseif($_REQUEST['spcl_value']=='ShowFaculty')
{?>
    <script> 
        $('.abc').hide(); $('#sel_level').val(''); $('#sel_quota').val(''); $('#sel_cgtype').val(''); $('#sel_stutype').val(''); $('#sel_feetype').val('');
	    ajax_combo3("ElgFeesMasterSave.php","#fees_master","#show_fees","",".body_overlay","ShowTbl");
    </script><?
}
elseif($_REQUEST['spcl_value']=='ShowLevel')
{?>
    <script>
        $('.abc').hide(); $('#sel_quota').val(''); $('#sel_cgtype').val(''); $('#sel_stutype').val(''); $('#sel_feetype').val('');
        var FeesLevel=$('#FeesLevel').val();
        if(FeesLevel=='2')
        {
            ajax_combo3("ElgFeesMasterSave.php","#fees_master","#show_course","",".body_overlay","show_course");
        }
        if(FeesLevel=='1')
        {
            ajax_combo3("ElgFeesMasterSave.php","#fees_master","#show_Quota","",".body_overlay","show_Quota");
        }
      //  ajax_combo3("ElgFeesMasterSave.php","#fees_master","#show_fees","",".body_overlay","ShowTbl");
    </script><?
}
elseif($_GET['spcl_value']=='show_course')
{
	$onclickselect_course='ajax_combo3("ElgFeesMasterSave.php","#fees_master","#show_Quota","",".body_overlay","show_Quota");';
	
	select_course(" and ".$condiLevelId." and CfCoId in (select CfCoId from ". TABLE_COCOLLEGES ." where  CfLevelId ='$sel_level') ","1","","","form-control input-sm chosen","",$onclickselect_course,$label,$name,$value,$compl,$IsAcad,$IsExam,$IsBoth,"",'',"");
	

}
elseif($_GET['spcl_value']=='ShowTbl')
{
	if($sel_stutype!='')
	{
		include 'ElgFeesMasterTbl.php';
	}
	
}

elseif($_GET['spcl_value']=='show_Quota')
{
	
	if(!in_array($sel_level, $CondArr))
	{ 
		select_quota("1","","","",$disabled,"",'ajax_combo3("ElgFeesMasterSave.php","#fees_master","#show_fees","",".body_overlay","ShowTbl");');
	}
	else
	{
		$disabled="disabled";select_quota("","","","",$disabled);
	}

	?><script type="text/javascript">
		 
		ajax_combo3("ElgFeesMasterSave.php","#fees_master","#show_fees","",".body_overlay","ShowTbl");
	</script><?
}
elseif($_GET['spcl_value']=='FeesDetailsSave')
{
	$ValidArray=['FeesLevel','sel_session','sel_faculty','sel_level','sel_cgtype','sel_stutype','sel_crncy'];
	if(!in_array($sel_level, $CondArr)){ array_push($ValidArray,"sel_quota");}
    foreach($ValidArray as $Element)
    {
        if($$Element=='')
        {
            new_alert('fa fa-check', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$Element);
		    exit();
        }
	}
	$ImplodeArrCatId="|".implode("|",$ArrCatId);
	$sel_feetype="|".implode("|",$ArrRegFeeTyp)."|".implode("|",$ArrElgFeeTyp)."|";
	$text_fees="|".implode("|",$RegFees)."|".implode("|",$ElgFees)."|";
	$SelCategory=$ImplodeArrCatId.$ImplodeArrCatId."|";
	
	if(count($ArrCatId) != count(array_filter($RegFees,'strlen')) or  count($ArrCatId) != count(array_filter($ElgFees,'strlen')))
	{
		new_alert('fa fa-close', 'WARNING', 'Please Enter All Registration Fees / Eligibility Fees...!', 'red', 'close','');exit();
	}

	$chk_dup=get_val("select Id from " . TABLE_FEES . " where LevelId='$sel_level' and FcId='$sel_faculty' and QuotaId='$sel_quota' and ClgTypId='$sel_cgtype' and StudTypId='$sel_stutype' and CfCoId='$sel_course' and EntryStat='1'and SnNo='$sel_session' and SnSrNo='$GetSnSrNo' limit 1","Id");
	if($chk_dup!='')
	{
		$SqlUpd="Update  ". TABLE_FEES . "  set EntryStat='0' where Id='$chk_dup' limit 1";
		$ResSqlUpd=fexecute($SqlUpd);
	}
	$sql="insert into " . TABLE_FEES . "(LevelId, FcId, QuotaId, ClgTypId, StudTypId, FeeType, Fees, Currency,CfCoId,EntryStat,SnNo,SnSrNo,CatId,EntryTime) values('$sel_level','$sel_faculty','$sel_quota','$sel_cgtype','$sel_stutype','$sel_feetype','$text_fees','$sel_crncy','$sel_course','1','$sel_session','$GetSnSrNo','$SelCategory','$TimeStamp')";
	$res=fexecute($sql);
	if($res and !$ResSqlUpd)
	{
		new_alert('fa fa-check', 'SUCCESS', 'Fees Details Added Successfully...!', 'Green', 'close','');
	}
	elseif($res and $ResSqlUpd)
	{
		new_alert('fa fa-check', 'SUCCESS', 'Fees Details Updated Successfully...!', 'Green', 'close','');
	}
	else
	{
		new_alert('fa fa-close', 'WARNING', 'Something Went Wrong...!', 'red', 'close','');
	}
	?><script type="text/javascript">
	//	ajax_combo3("fees_master_save.php","#fees_master","#show_fees","",".body_overlay","ShowTbl");
	</script><?
}
?>