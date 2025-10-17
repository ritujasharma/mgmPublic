<?
session_start();
$login_id=$_SESSION['login_id'];

date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('Y-m-d h:i:sa');
require_once("../shared/shared_files.php");
extract($_POST);
$del_id=$_REQUEST['del_id'];
$ArrOfStuUniqId=$_SESSION['ArrOfStuUniqId'];
$ArrOfStuRgNo=$_SESSION['ArrOfStuRgNo'];
$ArrOfStuAcadCgId=$_SESSION['ArrOfStuAcadCgId'];
$ArrOfStuAcadFacId=$_SESSION['ArrOfStuAcadFacId'];
$ArrOfStuAcadCoId=$_SESSION['ArrOfStuAcadCoId'];
$ArrOfStuAcadEmId=$_SESSION['ArrOfStuAcadEmId'];
$SnNo=get_val("select SnNo from Sessions where SnStatus='O' limit 1","SnNo");
$QuerySh="select ShStatus,ShExmId from Schedules where ShSnNo='$SnNo' and ShStatus > '4' and ShStatus < '8' ";
$ResSh=fexecute($QuerySh);
while ($DataCh=farray_fetch($ResSh)) 
{
	extract($DataCh);
	$ArrShExmId[]=$ShExmId;
}
$SchCon=" and ExmId in ( '" . implode($ArrShExmId, "', '") . "' )";
$FetchQuery="select * from CtStuExamAttend where RgNo in ( '" . implode($ArrOfStuRgNo, "', '") . "' ) and AtndFlag='3' and EntryFlag='E' and SnNo='$SnNo' $SchCon ";
$ResFetch=fexecute($FetchQuery);$Srno=0;
while ($FetchData=farray_fetch($ResFetch)) 
{
	extract($FetchData);
	$ArrEmId[]=$EmId;
	$ArrEsId[]=$EsId;
}
if ($_REQUEST['spcl_value']=='TdSubject') 
{
	$ValidArray=["Subject","remk","Desc"];
    foreach($ValidArray as $Element)
    {
        ?> <script type="text/javascript">$("#<? echo $Element ?>").val(""); </script> <?
    }
    $sqlsub="select EsId, EsName from ". TABLE_EXAMSUB . " where EsParent='0' and EsThPr='S' and EntryStat='1' and EsEmId='$EmId' and EsId in ( '" . implode($ArrEsId, "', '") . "' )";
	$ResSub=fexecute($sqlsub);
    ?>
    <script type="text/javascript">$(".abc").hide(); </script>
    <label>Subject <span style="color:red">*</span> </label>
    <select class="form-control input-sm" name="Subject" id="Subject" onchange='ajax_combo3("CopyCaseUnSave.php","#CopyCase","#Remark","",".body_overlay","Remark")'>
    	<option >Select</option>
    	<?
    		while ($DataSub=farray_fetch($ResSub)) 
    		{
    			$EsId=$DataSub['EsId'];
    			$EsName=$DataSub['EsName'];
    			?> 
    				<option value="<?echo $EsId; ?>"> <? echo $EsName; ?></option>
    			<?
    		}
    	?>
    </select>
    <?
}

$SchCon=" and ExmId in ( '" . implode($ArrShExmId, "', '") . "' )";
if ($_REQUEST['spcl_value']=='Remark') 
{
	$Remark=get_val("select Remark from CtStuExamAttend where EmId='$EmId' and EsId='$Subject' and RgNo in ( '" . implode($ArrOfStuRgNo, "', '") . "' ) and AtndFlag='3' and EntryFlag='E' and SnNo='$SnNo' $SchCon","Remark");
    // mamta
    $getDesc = get_val("SELECT UnfairType from CtUnfairTypeMaster where Ut_Id='$Remark'","UnfairType");
    ?>
    <label>Remark Of <span style="color:red">*</span> </label>

   <!--  <input type="text" name="remk" value="<? echo $Remark; ?>" class="form-control input-sm" disabled=""> -->

    <textarea name="remk" class="form-control input-sm" disabled=""
     rows="3"><? echo $getDesc; ?></textarea>

    <script type="text/javascript">ajax_combo3("CopyCaseUnSave.php","#CopyCase","#ShowGlist","",".body_overlay","ShowList");</script>
    <?
}
if ($_REQUEST['spcl_value']=='SaveDetails') 
{
    $ValidArray=["EmId","Subject","Desc"];
    foreach($ValidArray as $Element)
    {
        if($$Element=='')
        {
            new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$Element);
            exit();
        }
    }
    $SnNo=get_val("select SnNo from Sessions where SnStatus='O' limit 1","SnNo");   
    $ExmFormSql="select ExmId,EfStrId,EfEmId from ExamForms where EfEmId='$EmId' and EfRgId in ( '" . implode($ArrOfStuRgNo, "', '") . "' ) and EfAprEsId like '%|$Subject|%'";
    $ResExamSql=fexecute($ExmFormSql);
    $ExmFormData=farray_fetch($ResExamSql);
    extract($ExmFormData);
    foreach ($ArrOfStuRgNo as $key => $RgNo) 
    {
        $GIns="INSERT INTO `CopyCaseUnFair`(`SnNo`, `ExmId`, `BrId`, `EmId`, `FormNo`, `RgNo`, `EsId`, `uniq_id`, `CQuery`, `EntryStat`, `EntryBy`, `EntryTime`) VALUES ('$SnNo','$ExmId','$EfStrId','$EmId','$FormNo','$RgNo','$Subject','$ArrOfStuUniqId[$key]','$Desc','1','$login_id','$TimeStamp')";
        $ResG=fexecute($GIns);
    }
    if ($ResG) 
    {
    	$ValidArray=["Desc"];
	    foreach($ValidArray as $Element)
	    {
	        ?> <script type="text/javascript">$("#<? echo $Element ?>").val(""); </script> <?
	    }
        ?>
        <script type="text/javascript">
        ajax_combo3("CopyCaseUnSave.php","#CopyCase","#ShowGlist","",".body_overlay","ShowList");</script>
        <?
        new_alert('fa fa-check', 'SUCCESS',' Deta Saved Successfully...!', 'green', 'close','','','');
        exit();
    }
    else
    {
        ?>
        <script type="text/javascript">
        ajax_combo3("CopyCaseUnSave.php","#CopyCase","#ShowGlist","",".body_overlay","ShowList");</script>
        <?
        new_alert('fa fa-warning', 'WARNING', 'SomeThing WentWrong...!', 'Red', 'close','','','');
        exit();
    }
}
if ($_REQUEST['spcl_value']=='ShowList') 
{
    if ($Subject!='') 
    {
    	?><script type="text/javascript">$(".abc").show(); </script> <?
    	require_once("CopyCaseUnTbl.php");
    }  
}
?>