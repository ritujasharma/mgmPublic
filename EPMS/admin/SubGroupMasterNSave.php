<?
session_start();
$CgId=$_SESSION['CgId'];
$CfFcId=$_SESSION['CfFcId'];
$login_id=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('Y-m-d h:i:sa');
require_once("../shared/shared_files.php");
extract($_POST);

$ShowStudListFunc='ajax_combo3("SubGroupMasterNSave.php","#SubGrpMaster","#TdCollege","",".body_overlay","Course1")';
if($_SESSION['CgId']!="")
{
    $ShowStudListFunc='ajax_combo3("SubGroupMasterNSave.php","#SubGrpMaster","#TdBranch","",".body_overlay","Course2")';
}

if($_REQUEST['spcl_value']=='Faculty')
{
    ?><script>$(".abc").hide();$("#btn_print").prop("disabled",true);</script><?
    $ArrBlank=["sel_course","sel_branch","EmId","GrpNameSelect","GrpName"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_course("","1","0","","form-control input-sm",$disabled,'ajax_combo3("SubGroupMasterNSave.php","#SubGrpMaster","#TdBranch","",".body_overlay","Course2")');
}



if($_REQUEST['spcl_value']=='Course2')
{
    ?><script>$(".abc").hide();$("#btn_print").prop("disabled",true);</script><?
    $ArrBlank=["sel_branch","EmId","GrpNameSelect","GrpName"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_branch("1","0","","form-control input-sm",$disabled,'','ajax_combo3("SubGroupMasterNSave.php","#SubGrpMaster","#TdExam","",".body_overlay","Branch")');
}

if($_REQUEST['spcl_value']=='Branch')
{
    ?><script>$(".abc").hide();$("#btn_print").prop("disabled",true);</script><?
    $ArrBlank=["EmId","GrpNameSelect","GrpName"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_exam("1","0","","form-control input-sm",$disabled,'','ajax_combo3("SubGroupMasterNSave.php","#SubGrpMaster","#GroupId","",".body_overlay","GroupId")');
}
if ($_REQUEST['spcl_value']=='GroupId') 
{
	?><script>$(".abc").hide();$("#btn_print").prop("disabled",true);</script><?
	$ArrBlank=["GrpNameSelect","GrpName"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
	$sqlFetch="select id,GrpName from CtMarksDashGrp where EmId='$EmId' and EntryStat='1'";
    $ResFetch=fexecute($sqlFetch);
	?>
    <label>Group</label>
    <select name="GrpNameSelect" id="GrpNameSelect" class="form-control input-sm" onchange='return ajax_combo3("SubGroupMasterNSave.php","#SubGrpMaster","#NewGrpId","",".body_overlay","NewGrpId") '>
        <option value="">Select</option>
        <option value="N">Add New Group</option>
        <? while ($FetchData=farray_fetch($ResFetch)) 
        {extract($FetchData);
        	?>
        <option value="<?echo $id; ?>"><? echo $GrpName; ?></option>
    	<? }?>
    </select>
    <?
}
if($_REQUEST['spcl_value']=='NewGrpId')
{
    if ($GrpNameSelect=='N') 
    {?>
    	<script>$('#NewGrpId').css('display','block'); ajax_combo3("SubGroupMasterNSave.php","#SubGrpMaster","#ShowData","",".body_overlay","ShowData");</script>
        <label>New Group Name<!-- <span style="color: red;">*</span> --> </label>
        <input type="text" name="GrpName" id="GrpName" class="form-control input-sm">
   <?}
   elseif ($GrpNameSelect=='') 
   {
   	?> <script type="text/javascript">$("#btnsave").css({
    		'margin-top':'10px'});
   			$("#btnback").css({
    		'margin-top':'10px'});
    		ajax_combo3("SubGroupMasterNSave.php","#SubGrpMaster","#ShowData","",".body_overlay","ShowData");
    	</script>
    	
   	<?
   }elseif ($GrpNameSelect!='') 
   {
   	$GrpName=get_val("select GrpName from CtMarksDashGrp where EmId='$EmId' and EntryStat='1' and id='$GrpNameSelect' order by id desc limit 1","GrpName");
   	?> <label>New Group Name<!-- <span style="color: red;">*</span> --> </label>
       <input type="text" name="GrpName" id="GrpName" class="form-control input-sm" value="<? echo $GrpName; ?>"> 
       <script type="text/javascript">$('#NewGrpId').css('display','block');ajax_combo3("SubGroupMasterNSave.php","#SubGrpMaster","#ShowData","",".body_overlay","ShowData");</script>
    <?
   }
   
}
if ($_REQUEST['spcl_value']=='ShowData') 
{
	?><script>$(".abc").show();</script><?
    include("SubGroupMasterNTbl.php");
}
if($_REQUEST['spcl_value']=='SaveGroup')
{
    $ArrBlank=["sel_faculty","sel_course","sel_branch","EmId","GrpNameSelect","GrpName"];
    foreach($ArrBlank as $Element)
    {
        if($$Element=='')
        {
            new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$Element);
            exit();
        }
    }
    if ($GrpNameSelect!='N' and empty($ArrEsidCheck)) 
	{
		$DelQ="update CtMarksDashGrp set EntryStat='0',EntryUser='$login_id',EntryTime='$TimeStamp' where EmId='$EmId' and id='$GrpNameSelect'";
    	$ResDelQ=fexecute($DelQ);
	}
	if ($ResDelQ) 
	{
		?> <script type="text/javascript">ajax_combo3("SubGroupMasterNSave.php","#SubGrpMaster","#GroupId","",".body_overlay","GroupId");</script> <?
	    $ArrBlank=["GrpName"];
	    foreach($ArrBlank as $Element)
	    {
	        ?><script>$("#<?echo $Element;?>").val("");</script><?
	    }
	     new_alert('fa fa-trash', 'WARNING', 'Group Deleted Successfully...!', 'Red', 'close'); 
       	exit();
	}
    if (empty($ArrEsidCheck))
    {

       new_alert('fa fa-warning', 'WARNING', 'Please Select AnyOne CheckBox...!', 'Red', 'close'); 
       exit();
    }
    
    if ($GrpNameSelect=='N') 
    {
	    $SubPipeSep="|".implode("|", $ArrEsidCheck)."|";
	   	$CheckDuplicate=get_val("select count(*) as Cnt from CtMarksDashGrp where EmId='$EmId' and EntryStat='1' and GrpName='$GrpName' or EsId='$SubPipeSep' limit 1","Cnt");
	   	if ($CheckDuplicate > 0) 
	   	{
	   		new_alert('fa fa-warning', 'WARNING', 'Group Already Exist...!', 'Red', 'close');   
      		exit();
	   	}
	    $sqlInsert="INSERT INTO `CtMarksDashGrp`( `EmId`, `EsId`, `GrpName`, `EntryStat`, `EntryUser`, `EntryTime`) VALUES ('$EmId','$SubPipeSep','$GrpName','1','$login_id','$TimeStamp')";
	    $ResIns=fexecute($sqlInsert);
	}
	elseif ($GrpNameSelect!='') 
	{
		$SubPipeSepUp="|".implode("|", $ArrEsidCheck)."|";
		$OldUp="update CtMarksDashGrp set EsId='$SubPipeSepUp',EntryUser='$login_id',GrpName='$GrpName',EntryTime='$TimeStamp' where EmId='$EmId' and id='$GrpNameSelect' and EntryStat='1' ";
    	$ResUp=fexecute($OldUp);
	}
    if ($ResIns) 
    {
	    ?> <script type="text/javascript">ajax_combo3("SubGroupMasterNSave.php","#SubGrpMaster","#GroupId","",".body_overlay","GroupId");</script> <?
	    $ArrBlank=["GrpName"];
	    foreach($ArrBlank as $Element)
	    {
	        ?><script>$("#<?echo $Element;?>").val("");</script><?
	    }
        new_alert('fa fa-check', 'SUCCESS', 'Group Saved Successfully...!', 'Green', 'close');
        exit();
    }elseif ($ResUp) 
    {
    	new_alert('fa fa-check', 'SUCCESS', 'Group Updated Successfully...!', 'Green', 'close');
        exit();
    }
    else
    {
      new_alert('fa fa-warning', 'WARNING', 'Failed To Save Group...!', 'Red', 'close');   
      exit();
    }
    ?><script>$(".abc").show();</script><?
    include("SubGrpMasterConfigTbl.php");
}
?>