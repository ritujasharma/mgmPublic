<?
require_once("../shared/shared_files.php");
extract($_POST);
$login_id=$_SESSION['login_id'];
$TimeStamp=date('Y-m-d h:i:sa');
$del_id=$_REQUEST['del_id'];

if($_REQUEST['spcl_value']=='EntLevel')
{
	$ArrayDisable=["sel_session","sel_course","sel_faculty","sel_branch","SelCet","EntrName","EntrShName"];
    foreach($ArrayDisable as $Element)
    {
    	?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    ?><script type="text/javascript">$(".abc").hide(); </script>  <?
    $onclick='ajax_combo3("EntranceExmSave.php","#EntrExmMaster","#DivFaculty","",".body_overlay","Faculty");';
    select_session('1','1',$size,'form-control input-sm','0','',$onclick,"1");
}
if($_REQUEST['spcl_value']=='Faculty')
{
	$ArrayDisable=["sel_course","sel_faculty","EntrName","EntrShName","sel_course","sel_branch","SelCet"];
	?><script type="text/javascript">$(".abc").hide(); </script>  <?
    foreach($ArrayDisable as $Element){?><script>$("#<?echo $Element;?>").val("");</script><?}
	select_faculty($condition,"1","1",$size,'form-control input-sm','0','ajax_combo3("EntranceExmSave.php","#EntrExmMaster","#DivCourse","",".body_overlay","Courses");',"",$name,$value,'1');
}
if($_REQUEST['spcl_value']=='LisEntranceExm')
{
	if($SelCet=='') 
	{
		$ArrayDisable=["EntrName","EntrShName","EntTotMarks","CoCapRounds","CoCapPref","MinPref","MaxPref","ThresholdPref"];
	    foreach($ArrayDisable as $Element)
	    {
	    	?><script>$("#<?echo $Element;?>").val("");</script><?
	    }
	}
	if($EntLevel!="" and $sel_session!="" and $sel_faculty!="" and $sel_course!="")
	{
    	?><script type="text/javascript">$(".abc").show();</script> <?
    	include 'EntranceExmTbl.php';
    }
}
if($_REQUEST['spcl_value']=='Courses')
{
	$ArrayDisable=["sel_branch","SelCet"];
	?><script type="text/javascript">$(".abc").hide(); </script>  <?
    foreach($ArrayDisable as $Element){?><script>$("#<?echo $Element;?>").val("");</script><?}
	select_course(" and CoAdmMode like '%|3|%'","1","1",$size,"form-control input-sm chosen",$disabled,'ajax_combo3("EntranceExmSave.php","#EntrExmMaster","#td_branch","",".body_overlay","ShowBranch");','','','','1');	
}
if($_REQUEST['spcl_value']=='ShowBranch')
{
	if($EntLevel=='1')
    {
	  ?><script type="text/javascript">
			$("#sel_branch").attr("disabled",true);
			ajax_combo3("EntranceExmSave.php","#EntrExmMaster","#LisEntranceExm","",".body_overlay","LisEntranceExm");
			ajax_combo3("EntranceExmSave.php","#EntrExmMaster","#cet","",".body_overlay","SCET");
			$(".abc").show();
		</script><?
		select_branch("1","","","form-control input-sm","","",'ajax_combo3("EntranceExmSave.php","#EntrExmMaster","#cet","",".body_overlay","SCET");',"","1");
	}
	elseif ($EntLevel=='2') 
    {
    	 ?><script type="text/javascript">
			$("#sel_branch").attr("disabled",false);$(".abc").show();
		</script><?
		select_branch("1","","","form-control input-sm","","",'ajax_combo3("EntranceExmSave.php","#EntrExmMaster","#cet","",".body_overlay","SCET");',"","1");
    }
}
if($_REQUEST['spcl_value']=='SCET')
{
	$ArrEntId=array('0');
	$ArrEntName=array('Add New CET');
	if ($EntLevel==1) 
	{
		$cond="and CfBrId='0'";
	}
	elseif($EntLevel==2)
	{
		$cond="";
	}
	
	$SqlEntExam="select EntName,EntId from CtEntranceExm  where ParentEntId='0' and FacId='$sel_faculty' and EntLevel='$EntLevel' order by EntId";
	$ResExam=fexecute($SqlEntExam);
	while($ExamData=farray_fetch($ResExam)) 
	{
		$ArrEntName[]=$ExamData['EntName'];
		$ArrEntId[]=$ExamData['EntId'];
	}
	?>
	<script type="text/javascript">
		function AddNewCet()
		{
			ajax_combo3("EntranceExmSave.php","#EntrExmMaster","#LisEntranceExm","",".body_overlay","ShowAll");
		}
	</script>
	<label>Select CET <span style="color:red">*</span></label>
		<select name="SelCet" id="SelCet" class="form-control input-sm" onchange="return  AddNewCet()">
			<option value="">Select</option>
			<?
			foreach($ArrEntId as $index => $EntId)
			{
			?>
			<option value="<? echo $EntId;?>" <? if($SelCet==$EntId) {?> Selected <?}?> ><? echo $ArrEntName[$index];?></option>
			<?	
			}
			?>
		</select>
		<script type="text/javascript">
			ajax_combo3("EntranceExmSave.php","#EntrExmMaster","#LisEntranceExm","",".body_overlay","LisEntranceExm");
			$(".abc").show();
		</script>
	<?
}
if($_REQUEST['spcl_value']=='ShowAll')
{
	if ($SelCet!="") 
	{
		$DvArray=['DivEntrName','DivEntrShName','DivEntTotMarks','DivMinPref','DivMaxPref','DivThresholdPref'];
		foreach ($DvArray as $key => $Div) 
		{?>
			<script type="text/javascript">
				$("#<?echo $Div;?>").removeAttr("style");
			</script>
		<?}
	}
	if ($SelCet!='0' and $SelCet!='') 
	{
		?><!-- <script type="text/javascript">$("#AddExm").attr("disabled",true); </script> -->  <?
	}elseif($SelCet=='0' or $SelCet==''){
		$HtmlEleArray=['EntrName','EntrShName','MinPref','MaxPref','ThresholdPref','EntTotMarks','CoCapPref'];
		foreach($HtmlEleArray as $HtmlEle)
		{
			?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
		}
		?><script type="text/javascript">$("#AddExm").attr("disabled",false); </script>  <?}
	if($SelCet!='0') 
	{
		$SqlEdit="select * from ".TABLE_EntranceExm." where EntId='$SelCet' limit 1";
		$ResEdit=fexecute($SqlEdit); 
		$DataEdit=farray_fetch($ResEdit);
		extract($DataEdit);
		$CoCapRounds=get_val("select CoCapRounds from Courses where CfCoId='$CfCoId' limit 1","CoCapRounds");
		$CoCapPref=get_val("select CoCapPref from Courses where CfCoId='$CfCoId' limit 1","CoCapPref");
		$ValidArray=['EntrName','EntrShName','EntTotMarks','CoCapRounds','CoCapPref','MinPref','MaxPref','ThresholdPref'];
		$TableArr=[$EntName,$EntShName,$EntTotMarks,$CoCapRounds,$CoCapPref,$EntMinPref,$EntMaxPref,$EntThresholdPref];
		foreach($ValidArray as $key => $HtmlEle)
		{
			?><script>$("#<? echo $HtmlEle;?>").val("<? echo $TableArr[$key]; ?>");</script><?
	    }
    }elseif ($SelCet=='0') 
    {
    	$SqlCourse="select CoCapRounds,CoCapPref,CoMinPrefCnt,CoMaxPrefCnt,CoThPrefCnt from Courses where CfCoId='$sel_course' and CoStat='1'";
    	$ResCourse=fexecute($SqlCourse);
    	$CoData=farray_fetch($ResCourse);
		extract($CoData);//'EntrName','EntrShName','EntTotMarks',
		$ValidArray=['CoCapRounds','CoCapPref','MinPref','MaxPref','ThresholdPref'];
		$CoArr=[$CoCapRounds,$CoCapPref,$CoMinPrefCnt,$CoMaxPrefCnt,$CoThPrefCnt];
		foreach($ValidArray as $key => $HtmlEle)
		{
			?><script>$("#<? echo $HtmlEle;?>").val("<? echo $CoArr[$key]; ?>");</script><?
	    }
    }
    ?>
    <script type="text/javascript">
		ajax_combo3("EntranceExmSave.php","#EntrExmMaster","#LisEntranceExm","",".body_overlay","LisEntranceExm");
		$(".abc").show();
	</script>
	<?
}
if($_REQUEST['spcl_value']=='DelExam')
{
	$del_id=$_REQUEST['del_id'];
	$ChkAsignedExm=get_val("select FormNo from ". TABLE_ICRREGN ." where CfCetType='$del_id' limit 1","FormNo");
	if(!empty($ChkAsignedExm)){
		new_alert('fa fa-check','WARNING','Exam Is In Used.Unable to Delete...!', 'red', 'close','','','');
		include 'EntranceExmTbl.php';exit();
	}
	//$sqldel="DELETE FROM ". TABLE_EntranceExm ." WHERE `EntId`='$del_id'";
	$sqldel= "update CtEntranceExm set EntryStat='0' where EntId='$del_id' limit 1";
	$del=fexecute($sqldel);
	
	if($del)
	{
		new_alert('fa fa-check','WARNING','Entrance Exam  Deleted Sucessfully...!', 'red', 'close','','','');
		include 'EntranceExmTbl.php';exit();
	}
}
if($_REQUEST['spcl_value']=='AddEntranceExm')
{
	if ($EntLevel==1 or $EntLevel=='') 
	{
		$ValidArray=['EntLevel','sel_session','sel_faculty','sel_course','EntrName','EntrShName','SelCet'];
	}
	elseif($EntLevel==2 or $EntLevel==''){
		$ValidArray=['EntLevel','sel_session','sel_faculty','sel_course','sel_branch','EntrName','EntrShName','SelCet'];
	}
	
	foreach($ValidArray as $Element)
    {
        if($$Element=='')
        {
            new_alert('fa fa-check', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$Element);
            exit();
        }
	}
	$SnSrNo=GetSnSrNo($sel_session);
	$sql="INSERT INTO ". TABLE_EntranceExm ." (`EntId`, `EntLevel`, `EntName`, `EntShName`, `SnNo`, `SnSrNo`, `FacId`, `CfCoId`, `CfBrId`, `EntryUser`, `EntryTime`,`EntMinPref`,`EntMaxPref`,`EntThresholdPref`,`EntTotMarks`,`ParentEntId`,`EntCapRounds`) VALUES ('','$EntLevel','$EntrName','$EntrShName','$sel_session','$SnSrNo','$sel_faculty','$sel_course','$sel_branch','$login_id','$TimeStamp','$MinPref','$MaxPref','$ThresholdPref','$EntTotMarks','$SelCet','$CoCapRounds')";
	$Res=fexecute($sql);	
	if($Res)
	{
		$ArrayDisable=["EntLevel","sel_session","sel_faculty","sel_course","sel_branch","SelCet","EntrName","EntrShName","EntTotMarks","CoCapRounds","CoCapPref","MinPref","MaxPref","ThresholdPref"];
	    foreach($ArrayDisable as $Element)
	    {
	    	?><script>$("#<?echo $Element;?>").val("");</script><?
	    }
		new_alert('fa fa-check', 'SUCCESS', 'Entrance Exam Save Successfully...!', 'Green', 'close','','','');
		?><script type="text/javascript">/*$('#EntrName').val('');$('#EntrShName').val('');$('#MinPref').val('');$('#MaxPref').val('');$('#ThresholdPref').val('');$("#EntTotMarks").val('');$("#SelCet").val('');*/
		ajax_combo3("EntranceExmSave.php","#EntrExmMaster","#LisEntranceExm","",".body_overlay","LisEntranceExm");
		$(".abc").show();
		</script><?
		exit();

	}
	else
	{
		new_alert('fa fa-warning', 'WARNING', 'Something Went Wrong, Please Try Again...!', 'Red', 'close','','','');
		include 'EntranceExmTbl.php';
		exit();
	}
}

if($_REQUEST['spcl_value']=='EditExam')
{
	$SqlEdit="select * from ".TABLE_EntranceExm." where EntId='$del_id' limit 1";
	$ResEdit=fexecute($SqlEdit);
	$DataEdit=farray_fetch($ResEdit);
	extract($DataEdit);
	$CoCapRounds=get_val("select CoCapRounds from Courses where CfCoId='$CfCoId' limit 1","CoCapRounds");
	$CoCapPref=get_val("select CoCapPref from Courses where CfCoId='$CfCoId' limit 1","CoCapPref");
	$ValidArray=['EntLevel','sel_session','sel_faculty','sel_course','sel_branch','SelCet','EntrName','EntrShName','EntTotMarks','CoCapRounds','CoCapPref','MinPref','MaxPref','ThresholdPref'];
	$TableArr=[$EntLevel,$SnNo,$FacId,$CfCoId,$CfBrId,$ParentEntId,$EntName,$EntShName,$EntTotMarks,$CoCapRounds,$CoCapPref,$EntMinPref,$EntMaxPref,$EntThresholdPref];
	foreach($ValidArray as $key => $HtmlEle)
	{
		?><script>$("#<? echo $HtmlEle;?>").val("<? echo $TableArr[$key]; ?>");</script><?
    }
    ?>
    <script>$("#AddExm").val("Update");$("#EntLevel").attr("disabled",true);$("#sel_faculty").attr("disabled",true);$("#AddExm").attr("disabled",false);
    $("#sel_session").attr("disabled",true);$(".chosen").attr('disabled', true).trigger("chosen:updated");
    $("#sel_branch").attr("disabled",true);$("#SelCet").attr("disabled",true);
    $("#CoCapRounds").attr("disabled",true);$("#CoCapPref").attr("disabled",true);
	$('#AddExm').attr('onclick','return ajax_combo3("EntranceExmSave.php","#EntrExmMaster","#LisEntranceExm","",".body_overlay","Update_Min","<? echo $EntId; ?>");');
	</script><?
	$DvArray=['DivEntrName','DivEntrShName','DivEntTotMarks','DivMinPref','DivMaxPref','DivThresholdPref'];
	foreach ($DvArray as $key => $Div) 
	{?>
		<script type="text/javascript">
			$("#<?echo $Div;?>").removeAttr("style");
		</script>
	<?}
	include("EntranceExmTbl.php");
    exit();
}
if($_REQUEST['spcl_value']=='Update_Min')
{
	$ValidArray=['EntrName','EntrShName','MinPref','MaxPref','ThresholdPref','EntTotMarks'];
		
	foreach($ValidArray as $key => $HtmlEle)
	{
		if($$HtmlEle=='')
		{
			new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$HtmlEle);
			include("EntranceExmTbl.php");
			exit();
		}
    }
    $del_id=$_REQUEST['del_id'];
    $SqlUpdate="update ".TABLE_EntranceExm." set EntName='$EntrName', EntShName='$EntrShName',EntMinPref='$MinPref',EntMaxPref='$MaxPref',EntThresholdPref='$ThresholdPref',EntTotMarks='$EntTotMarks', EntryUser='$login_id' ,EntryTime='$TimeStamp' where EntId='$del_id' limit 1";
    $ResUpdate=fexecute($SqlUpdate);
	$HtmlEleArray=['EntrName','EntrShName','MinPref','MaxPref','ThresholdPref','EntTotMarks','CoCapPref'];
    foreach($HtmlEleArray as $HtmlEle)
	{
		?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
	}
	/*$SqlEdit="select * from ".TABLE_EntranceExm." where EntId='$del_id' limit 1";
	$ResEdit=fexecute($SqlEdit);
	$DataEdit=farray_fetch($ResEdit);
	extract($DataEdit);
	$ValidArray=['EntLevel','sel_session','sel_faculty','sel_course','sel_branch'];
	$TableArr=[$EntLevel,$SnNo,$FacId,$CfCoId,$CfBrId];
	foreach($ValidArray as $key => $HtmlEle)
	{
		?><script>$("#<? echo $HtmlEle;?>").val("<? echo $TableArr[$key]; ?>");</script><?
    }*/
	?><script>$("#AddExm").val("Save");
	$("#EntLevel").attr("disabled",false);$("#sel_faculty").attr("disabled",false);
    $("#sel_session").attr("disabled",false);$(".chosen").attr('disabled', false).trigger("chosen:updated");$("#sel_branch").attr("disabled",false);$("#CoCapPref").attr("disabled",false);$("#CoCapRounds").attr("disabled",false);
    $(".abc").show();
	ajax_combo3("EntranceExmSave.php","#EntrExmMaster","#LisEntranceExm","",".body_overlay","LisEntranceExm");
	</script><?
	if($ResUpdate)
    {
    	$ArrayDisable=["EntLevel","sel_session","sel_faculty","sel_course","sel_branch","SelCet","EntrName","EntrShName","EntTotMarks","CoCapRounds","CoCapPref","MinPref","MaxPref","ThresholdPref"];
	    foreach($ArrayDisable as $Element)
	    {
	    	?><script>$("#<?echo $Element;?>").val("");</script><?
	    }
        include("EntranceExmTbl.php");
        new_alert('fa fa-success', 'Success', 'Entrance Exam Details  Updated successfully...!', 'Green', 'close','','','','');
        exit();
    }
    else {
        include("EntranceExmTbl.php");
        new_alert('fa fa-warning', 'WARNING', 'Unable To Update Entrance Exam Details...!', 'Red', 'close','','','','');
        exit();
    }
}

?>
<script type="text/javascript">
    $(".chosen").chosen();
</script>


