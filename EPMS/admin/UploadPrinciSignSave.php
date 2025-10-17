<?
session_start();
$login_id=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('Y-m-d h:i:sa');
require_once("../shared/shared_files.php");
extract($_POST);

$upload_date=$CurrentTime;
if($_GET['spcl_value']=='Session')
{
    $ArrBlank=["ExmId","AuthFileType","sel_college","AuthFileName"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_exm_def("1",$required,$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("UploadPrinciSignSave.php","#UpldSignFrm","#UpldTyp","",".body_overlay","Exam")',"","1");
    ?><script type="text/javascript">
        ajax_combo3("UploadPrinciSignSave.php", "#UpldSignFrm","#Show_list","", ".body_overlay", "ShowList");
    </script><?
}
if($_GET['spcl_value']=='Exam')
{
    $ArrBlank=["AuthFileType","sel_college","AuthFileName"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    SelectCodes($condition,"1","form-control input-sm","AuthFileType",'ajax_combo3("UploadPrinciSignSave.php","#UpldSignFrm","#DivCollege","",".body_overlay","UploadType")',"1","Document Type",'UpDocTyp');
    ?><script type="text/javascript">
        ajax_combo3("UploadPrinciSignSave.php", "#UpldSignFrm","#Show_list","", ".body_overlay", "ShowList");
    </script><?
}
if($_GET['spcl_value']=='UploadType')
{
    $ArrBlank=["sel_college","AuthFileName"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
	
    select_college("1","1","","form-control input-sm chosen","",$condition,"College Name",'ajax_combo3("UploadPrinciSignSave.php", "#UpldSignFrm","#Show_list","", ".body_overlay", "College")',"1");
    ?><script type="text/javascript">
        ajax_combo3("UploadPrinciSignSave.php", "#UpldSignFrm","#Show_list","", ".body_overlay", "ShowList");
    </script><?
}
if($_GET['spcl_value']=='College')
{
    $ArrBlank=["AuthFileName"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    include("UploadTbl.php");
}
if($_GET['spcl_value']=='SaveFile')
{
    $ValidArray=["sel_session","ExmId","AuthFileType","sel_college"];
    foreach($ValidArray as $HtmlEle)
	{
        if($$HtmlEle=='')
        {
            new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$HtmlEle);
            $SaveDetails="False";
            include("UploadTbl.php");
            exit();
        }
    }
    $ArrBlank=["sel_session","ExmId","AuthFileType","sel_college","AuthFileName"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }

   $GetExistFile=get_val("select AuthFileId from AuthFileMaster where SnNo='$sel_session' and ExmId='$ExmId' and AuthFileType='$AuthFileType' and CgId ='$sel_college' limit 1","AuthFileId");

   if($GetExistFile!='')
   {
        new_alert('fa fa-warning', 'WARNING', 'Selected Document Already Exist...!', 'Red', 'close','','','');
        include("UploadTbl.php");
        exit();
   }
   else
   {
       //echo "do opration";
       $GetId=get_val("select AuthFileId from AuthFileMaster","AuthFileId");
       $path="../uploads/AuthFile/".$upload_date;
       if(!file_exists($path))
       {
           mkdir($path,0777);
       }
       $DocProfile=$_FILES['AuthFileName']['name'];
       if($DocProfile!="")
       {
           $ext=pathinfo($DocProfile, PATHINFO_EXTENSION);
           if($ext!='')
           {
               $FileName="Princ_".$GetId.".".$ext;
           }
           else
           {
               $FileName='';
           }
           $FileName_Final="../uploads/AuthFile/".$FileName;
           move_uploaded_file($_FILES['AuthFileName']['tmp_name'], $FileName_Final);
   
           $AuthFileName=$FileName; 
           $ExmSrNo=GetExmSrNo($ExmId);
           $SqlInsert="INSERT INTO `AuthFileMaster` (`AuthFileId`, `AuthFileType`, `SnNo`, `ExmId`, `ExmSrNo`, `CgId`, `AuthFileName`, `AuthFileStat`, `EntryStat`, `EntryBy`, `EntryTime`) VALUES ('','$AuthFileType','$sel_session','$ExmId','$ExmSrNo','$sel_college','$AuthFileName','1','E','$login_id','$TimeStamp')";  
           $ResInsert=fexecute($SqlInsert);
           if($ResInsert)
           {
               new_alert('fa fa-check', 'SUCCESS',' Details Saved Successfully...!', 'green', 'close','','','');
               include("UploadTbl.php");
               exit();
           }
           else
           {
               new_alert('fa fa-warning', 'WARNING', 'Unable To Save Details...!', 'Red', 'close','','','');
               include("UploadTbl.php");
               exit();
            }
       }
       else
       {
               new_alert('fa fa-warning', 'WARNING', 'Please Upload Doc..!', 'Red', 'close','','','','AuthFileName');
               include("UploadTbl.php");
               exit();
       }
   }
 
}

if($_GET['spcl_value']=='delete_file')
{
    $del_id=$_REQUEST['del_id'];
    $SqlDlt="update AuthFileMaster set AuthFileStat='0', EntryBy='$login_id' ,EntryTime='$TimeStamp' where AuthFileId='$del_id'";
    $ResDlt=fexecute($SqlDlt);
    $ValidArray=["sel_session","ExmId","AuthFileType","sel_college","AuthFileName"];
	foreach($ValidArray as $HtmlEle)
	{
	    ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
    }
    if($ResDlt)
    {
        include("UploadTbl.php");
        new_alert('fa fa-success', 'Success', 'Deleted Successfully...!', 'Green', 'close','','','','');
        exit();
    }
    else {
        include("UploadTbl.php");
        new_alert('fa fa-warning', 'WARNING', 'Unable To Delete Details...!', 'Red', 'close','','','','');
        exit();
    }
    
}
if($_GET['spcl_value']=='ShowList')
{
    include("UploadTbl.php");
}
?>
<script type="text/javascript">
$(".chosen").chosen();
</script><?