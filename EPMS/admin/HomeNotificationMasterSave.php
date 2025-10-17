<?
session_start();
$CgId=$_SESSION['CgId'];
$CfFcId=$_SESSION['CfFcId'];
$login_id=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('Y-m-d h:i:sa');
// require_once("../shared/shared_files.php");
require_once("../shared/config.php");
require_once("../shared/funclib/func_fetch.php");
require_once("../shared/ParamConfig.php");
require_once("../shared/funclib/func_alert.php");
extract($_POST);

//HomeNotificationMaster
if($_REQUEST['spcl_value']=='Showtbl')
{
   ?><script>$(".abc").show();</script><?
    include("HomeNotificationMasterTbl.php");
}

if($_REQUEST['spcl_value']=='Save')
{

    $ValidArray=['UserType','FromDate','ToDate','Body','Title','OrderBy'];
    foreach($ValidArray as $HtmlEle)
    {
        if($$HtmlEle=='')
        {
            new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$HtmlEle);
            exit();
        }
    }
    /*$chkDupCode=get_val("select Id from HomeNotificationMaster where FromDate='$FromDate' and ToDate='$ToDate' and Session='$Session' and UserType='$UserType' and NotificationStatus='1' limit 1","Id");
    if($chkDupCode!='')
    {
        $ValidArray=['UserType','FromDate','ToDate','Title','Body','Attachments','OrderBy','NotificationStatus'];
        foreach($ValidArray as $HtmlEle)
        {
            ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
        } 
        new_alert('fa fa-warning', 'WARNING', 'Notification For From date and To date is Already In Use...!', 'Red', 'close','','','','');
        exit();
    }*/


    $path="../uploads/NotificationDoc/";
    if(!file_exists($path))
    {
        mkdir($path,0777);
    }
    // Count total files
    $countfiles = count($_FILES['file']['name']);
    for($i=0;$i<$countfiles;$i++){
        $Attachments[] = $_FILES['file']['name'][$i];
        $filename = $_FILES['file']['name'][$i];
        move_uploaded_file($_FILES['file']['tmp_name'][$i],$path.$filename);
    }
    $AttachmentsFiles= implode("|",$Attachments);

    $SqlCntry = "INSERT INTO `HomeNotificationMaster`(`Session`, `UserType`, `FromDate`,`ToDate`, `Title`, `Body`, `Attachments`, `OrderBy`, `NotificationStatus`, `EntryBy`, `EntryTime`) VALUES ('$Session','$UserType','$FromDate','$ToDate','$Title','$Body','$AttachmentsFiles','$OrderBy','$NotificationStatus','$login_id','$TimeStamp')";
    $ResCntry=fexecute($SqlCntry);
    $LastInsId = $conn->insert_id;
    $ValidArray=['UserType','FromDate','ToDate','Title','Body','Attachments','OrderBy','NotificationStatus'];
    foreach($ValidArray as $HtmlEle)
    {
        ?><script>$(".richText-editor").empty();$("#<? echo $HtmlEle;?>").val("");</script><?
    }
    if($ResCntry)
    {   
        include("HomeNotificationMasterTbl.php");
        new_alert('fa fa-success', 'Success', 'Notification Details Saved Successfully...!', 'Green', 'close','','','','');
        exit();
    }
    else {
        include("HomeNotificationMasterTbl.php");
        new_alert('fa fa-warning', 'WARNING', 'Unable To Save Notification Details...!', 'Red', 'close','','','','');
        exit();
    }
}
if($_REQUEST['spcl_value']=='delete')
{
    $del_id=$_REQUEST['del_id'];

    $DelCntry="update `HomeNotificationMaster` set NotificationStatus='0' WHERE `Id`='$del_id'";
    $ResDel=fexecute($DelCntry);
    $ValidArray=['UserType','FromDate','ToDate','Title','Body','OrderBy'];
    foreach($ValidArray as $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
    }
    ?><script>$("#btn_save").val("Save");
    // $('#btn_save').attr('onclick','return ajax_combo3("HomeNotificationMasterSave.php","#HomeNotificationMaster","#ShowList","",".body_overlay","Save");');
    $("#btn_save").attr("onclick","return SaveReqChange()");
    </script><?
    if($ResDel)
    {
        include("HomeNotificationMasterTbl.php");
        new_alert('fa fa-success', 'Success', 'Notification Details Deleted Successfully...!', 'Green', 'close','','','','');
        exit();
    }
    else {
        include("HomeNotificationMasterTbl.php");
        new_alert('fa fa-warning', 'WARNING', 'Unable To Delete Notification Details...!', 'Red', 'close','','','','');
        exit();
    }

}
if($_REQUEST['spcl_value']=='edit')
{
    $del_id=$_REQUEST['del_id'];
    $SqlEdit="select * from HomeNotificationMaster where Id='$del_id' limit 1";
    $ResEdit=fexecute($SqlEdit);
    $DataEdit=farray_fetch($ResEdit);
    extract($DataEdit);
    $ValidArray=['Id','UserType','FromDate','ToDate','Title','OrderBy','NotificationStatus'];
    ?><script>$(".richText-editor").empty();$(".richText-editor").append('<?php echo $Body; ?>');</script><?
    foreach($ValidArray as $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").val('<? echo $$HtmlEle; ?>');</script><?
    }
    $BtnReqMode = 'update';
    ?>
    <script>$("#btn_save").val("Update");
    $("#btn_save").attr("onclick","return UpdateReqChange()");
    function UpdateReqChange()
    {
        $.ajax({
            url: "HomeNotificationMasterSave.php?spcl_value=<?= $BtnReqMode; ?>&del_id="+<?= $Id; ?>,
            type: "POST",
            data:  new FormData($('#HomeNotificationMaster')[0]),
            beforeSend: function() {
                $('.body_overlay').show();
            },
            contentType: false,
            processData:false,
            success: function(response) {
                $('#ShowList').html(response);
                $('.body_overlay').hide();
            }           
        });
    }
    // $('#btn_save').attr('onclick','return ajax_combo3("HomeNotificationMasterSave.php","#HomeNotificationMaster","#ShowList","",".body_overlay","update","<? echo $Id; ?>");');

    </script><?
    include("HomeNotificationMasterTbl.php");
    exit();
}
if($_REQUEST['spcl_value']=='update')
{
    $path="../uploads/NotificationDoc/";
    if(!file_exists($path))
    {
        mkdir($path,0777);
    }
    // Count total files
    $countfiles = count($_FILES['file']['name']);
    for($i=0;$i<$countfiles;$i++){
        $Attachments[] = $_FILES['file']['name'][$i];
        $filename = $_FILES['file']['name'][$i];
        move_uploaded_file($_FILES['file']['tmp_name'][$i],$path.$filename);
    }
    $AttachmentsFiles= implode("|",$Attachments);
    $del_id=$_REQUEST['del_id'];
    $ValidArray=['UserType','FromDate','ToDate','Body','Title','OrderBy','NotificationStatus'];
    foreach($ValidArray as $HtmlEle)
    {
        if($$HtmlEle=='')
        {
            new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$HtmlEle);
            exit();
        }
    }

    $SqlUpdate="update HomeNotificationMaster set Session='$Session', UserType='$UserType', FromDate='$FromDate', ToDate='$ToDate', Title='$Title', Body='$Body', OrderBy='$OrderBy', NotificationStatus='$NotificationStatus', Attachments='$AttachmentsFiles', EntryBy='$login_id' ,EntryTime='$TimeStamp'  where Id='$del_id' limit 1";
    $ResUpdate=fexecute($SqlUpdate);
        $ValidArray=['sel_session','UserType','FromDate','ToDate','Title','Body','OrderBy','NotificationStatus'];
    foreach($ValidArray as $HtmlEle)
    {
        ?><script>$(".richText-editor").empty();$("#<? echo $HtmlEle;?>").val("");</script><?
    }
    ?><script>$("#btn_save").val("Save");
    $("#btn_save").attr("onclick","return SaveReqChange()");
    // $('#btn_save').attr('onclick','return ajax_combo3("HomeNotificationMasterSave.php","#HomeNotificationMaster","#ShowList","",".body_overlay","Save");');
    </script><?
    if($ResUpdate)
    {
        include("HomeNotificationMasterTbl.php");
        new_alert('fa fa-success', 'Success', 'Notification Updated Successfully...!', 'Green', 'close','','','','');
        exit();
    }
    else
    {
        include("HomeNotificationMasterTbl.php");
        new_alert('fa fa-warning', 'WARNING', 'Unable To Update Notification Details...!', 'Red', 'close','','','','');
        exit();
    }
}

?>