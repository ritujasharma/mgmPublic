<?
session_start();
$login_id=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('Y-m-d h:i:sa');
$ShowPagination=1;
require_once("../shared/shared_files.php");
extract($_POST);
$del_id=$_REQUEST['del_id'];

?><script>$("#rowcount").val('');</script><?
if($_REQUEST['spcl_value']=='Session')
{
    $ArrBlank=["AdmModeId","sel_faculty","sel_course","sel_branch","InHouse","AdmModeStatus"];
    if($_SESSION['CgId']==''){ array_push($ArrBlank,'sel_college'); }
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    ?><script> ajax_combo3("StuMeritListSave.php","#MeritStu","#ListView","",".body_overlay","ShowTbl"); </script><?
}
elseif($_REQUEST['spcl_value']=='AdmModeTyp')
{
    $ArrBlank=["sel_faculty","sel_course","sel_branch","InHouse","AdmModeStatus"];
    if($_SESSION['CgId']==''){   array_push($ArrBlank,'sel_college'); }
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    ?><script> ajax_combo3("StuMeritListSave.php","#MeritStu","#ListView","",".body_overlay","ShowTbl"); </script><?
}
elseif($_REQUEST['spcl_value']=='Faculty')
{
    $ArrBlank=["sel_course","sel_branch","InHouse","AdmModeStatus"];
    if($_SESSION['CgId']=='')
    {   
        array_push($ArrBlank,'sel_college'); 
        
    }
    else{
        $sel_college=$_SESSION['CgId'];
          $condition=" and CfCoId in (select CfCoId from cocolleges where SnNo='$sel_session' and CfIntkLvl='2' and CfCgId='$sel_college')";
    }
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_course(" and CoAdmMode like '%|2|%' and CfFcId='$sel_faculty' $condition","1","0","","form-control input-sm",$disabled,'ajax_combo3("StuMeritListSave.php","#MeritStu","#TdBranch","",".body_overlay","Course")',"","","","1");
    ?><script> ajax_combo3("StuMeritListSave.php","#MeritStu","#ListView","",".body_overlay","ShowTbl"); </script><?
}
elseif($_REQUEST['spcl_value']=='Course')
{
    $ArrBlank=["sel_branch","InHouse","AdmModeStatus"];
    if($_SESSION['CgId']==''){   array_push($ArrBlank,'sel_college'); }
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    if($_SESSION['CgId']=='')
    {
        $onclick='ajax_combo3("StuMeritListSave.php","#MeritStu","#DivCollege","",".body_overlay","college")';
    }
    else {
        $onclick='ajax_combo3("StuMeritListSave.php","#MeritStu","#Res","",".body_overlay","Branch")';
    }
    select_branch("1","0","","form-control input-sm",$disabled,'',$onclick,"","1");
    $CoIdArr = ["4", "9", "7","6","2","3"];
    
    if(!in_array($sel_course,$CoIdArr))
    {
        ?><script>$("#InHouse option[value='1']").remove();  $('#InhouseDiv').html('In-House Students Are Not Available For Respective Combination ');</script><?
    }
    else{
        ?><script>$("#InHouse option[value='1']").remove(); $('#InHouse option:first').after($('<option />', { "value": '1', text: 'Yes' }));
         $('#InhouseDiv').html('');</script><?
    }
    ?><script> 
    ajax_combo3("StuMeritListSave.php","#MeritStu","#ListView","",".body_overlay","ShowTbl"); </script><?
}
elseif($_REQUEST['spcl_value']=='Branch')
{
    $ArrBlank=["InHouse","AdmModeStatus"];
    if($_SESSION['CgId']=='')
    {   
        array_push($ArrBlank,'sel_college'); 
    }
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    
    ?><script>ajax_combo3("StuMeritListSave.php","#MeritStu","#ListView","",".body_overlay","ShowTbl"); </script><?
    
}
elseif($_REQUEST['spcl_value']=='college')
{
    $ArrBlank=["InHouse","AdmModeStatus"];
    if($_SESSION['CgId']=='')
    {   
        array_push($ArrBlank,'sel_college'); 
    }
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    $Condition=" where CfFcId like '%|$sel_faculty|%' and CgId in (select CfCgId from cocolleges where SnNo='$sel_session' and CfIntkLvl='2' and CfCoId='$sel_course' and CfBrId='$sel_branch' )";
    select_college("1","","","form-control input-sm",$disabled,$Condition,"",'ajax_combo3("StuMeritListSave.php","#MeritStu","#Res","",".body_overlay","Inhouse")','1',$AllId,$AllLabel,$IncludeCgCode,"","");
    
    $Condition="";
    ?><script> ajax_combo3("StuMeritListSave.php","#MeritStu","#ListView","",".body_overlay","ShowTbl"); </script><?
}
elseif($_REQUEST['spcl_value']=='Inhouse')
{
    $ArrBlank=["InHouse","AdmModeStatus"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    ?><script> ajax_combo3("StuMeritListSave.php","#MeritStu","#ListView","",".body_overlay","ShowTbl"); </script><?
}
elseif($_REQUEST['spcl_value']=='ShowAdmStatus')
{
    $ArrBlank=["AdmModeStatus"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    ?><script> ajax_combo3("StuMeritListSave.php","#MeritStu","#ListView","",".body_overlay","ShowTbl"); </script><?
}
elseif($_REQUEST['spcl_value']=='ShowTbl')
{
    if($InHouse==''){ ?><script> $('#AdmModeStatus').val('');</script><?}
    if($_SESSION['CgId']=='' and !empty($sel_college))
    {
        ?>
        <!-- <script>
            $('#btn_save').prop('disabled',false);
        $('#btn_save').attr('onclick','return FuncSave();');
        </script> -->
        <?
    }
    elseif($_SESSION['CgId']!='' and !empty($sel_branch))
    {
        ?>
        <!-- <script> $('#btn_save').prop('disabled',false); $('#btn_save').attr('onclick','return FuncSave();');</script> -->
        <?
    }
    else
    {
        ?>
        <!-- <script> $('#btn_save').prop('disabled',true);$('#btn_save').attr('onclick','');</script> -->
        <?
    }
    if($del_id=='1')
    {
        $CompArr=['sel_session','AdmModeId','sel_faculty','sel_branch','AdmModeStatus'];
        if($_SESSION['CgId']=='')
        {
            array_push($CompArr,'sel_college');
        }
        foreach($CompArr as $Chk)
        {
            if(empty($$Chk))
            {
                new_alert('fa fa-warning', 'WARNING', 'Please Select All Fields...!', 'Red', 'close','','','',$Chk); exit(); 
            }
        }
        if($InHouse=='')
        {
            new_alert('fa fa-warning', 'WARNING', 'Please Select All Fields...!', 'Red', 'close','','','','InHouse'); exit(); 
        }

        include 'StuMeritListTbl.php';
    }?> 
    <!-- <script>  ajax_combo3("StuMeritListSave.php","#MeritStu","#ShowCount","",".body_overlay","ShowCount"); </script>  -->
    <?
   
}
elseif($_REQUEST['spcl_value']=='ShowView')
{
    ?><script> ajax_combo3("StuMeritListSave.php","#MeritStu","#ListView","",".body_overlay","ShowTbl","1"); </script><?
   
}
?>
