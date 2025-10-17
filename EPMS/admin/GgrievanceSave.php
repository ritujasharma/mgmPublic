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

if ($_REQUEST['spcl_value']=='SaveDetails') 
{
    $ValidArray=["Subject","TypeOfG","Query"];
    foreach($ValidArray as $Element)
    {
        if($$Element=='')
        {
            new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$Element);
            exit();
        }
    }
    $SnNo=get_val("select SnNo from Sessions where SnStatus='O' limit 1","SnNo");
    $ExmFormSql="select ExmId,EfStrId,EfEmId from ExamForms where EfRgId in ( '" . implode($ArrOfStuRgNo, "', '") . "' ) and EfAprEsId like '%|$Subject|%'";
    $ResExamSql=fexecute($ExmFormSql);
    $ExmFormData=farray_fetch($ResExamSql);
    extract($ExmFormData);

    $path="../"."GrievanceUploads";
    $name = $_FILES['Gfile']['name'];
    $ext = strtolower(end(explode('.', $_FILES['Gfile']['name'])));
    $type = $_FILES['Gfile']['type'];
    $target_path1=$path."/".$_FILES['Gfile']['name'];
    /*if ($ext=='pdf') 
    {*/
        foreach ($ArrOfStuRgNo as $key => $RgNo) 
        {
           
            $GIns="INSERT INTO `Grievance`(`SnNo`, `ExmId`, `BrId`, `EmId`, `FormNo`, `RgNo`, `EsId`, `uniq_id`, `TypeOfG`, `GQuery`, `EntryStat`, `EntryBy`, `EntryTime`,`GPath`) VALUES ('$SnNo','$ExmId','$EfStrId','$EfEmId','$FormNo','$RgNo','$Subject','$ArrOfStuUniqId[$key]','$TypeOfG','$Query','1','$login_id','$TimeStamp','$name')";
            $ResG=fexecute($GIns);
        }
        if ($ResG) 
        {
            if (!file_exists($path)){mkdir($path, 0777, true);} 
            move_uploaded_file($_FILES['Gfile']['tmp_name'],$target_path1);
        	$ValidArray=["Subject","TypeOfG","Query","Gfile"];
    	    foreach($ValidArray as $Element)
    	    {
    	        ?> <script type="text/javascript">$("#<? echo $Element ?>").val(""); </script> <?
    	    }
            ?>
            <script type="text/javascript">
            ajax_combo3("GgrievanceSave.php","#StudenG","#ShowGlist","",".body_overlay","ShowList");</script>
            <?
            new_alert('fa fa-check', 'SUCCESS',' Deta Saved Successfully...!', 'green', 'close','','','');
            exit();
        }
        else
        {
            ?>
            <script type="text/javascript">
            ajax_combo3("GgrievanceSave.php","#StudenG","#ShowGlist","",".body_overlay","ShowList");</script>
            <?
            new_alert('fa fa-warning', 'WARNING', 'Unable to Save...!', 'Red', 'close','','','');
            exit();
        }
    /*}
    else
    {
        new_alert('fa fa-warning', 'WARNING', 'Please Upload Only PDF File...!', 'Red', 'close');
        exit();
    }*/
}
if ($_REQUEST['spcl_value']=='ShowList') 
{
    require_once("GgrievanceTbl.php");
   
}
?>