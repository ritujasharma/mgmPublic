<?
session_start();
$login_id=$_SESSION['login_id'];
$mode= $_REQUEST['mode'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('Y-m-d h:i:sa');
require_once("../shared/shared_files.php");
extract($_POST);
if($_REQUEST['spcl_value']=='MaxRoute')
{
?> <label>Route Name<span style="color:red">*</span></label><?
$GetMax=0;
$GetMax=get_val("select MAX(RouteSrNo) as count from RouteMaster limit 1","count");
$RouteSrNo=$GetMax+1;
?> <input type="text" name="RouteName" id="RouteName" value="Route <?echo $RouteSrNo;?>" class="form-control input-sm" >
<input type="hidden" name="RouteSrNo" id="RouteSrNo" value="<?echo $RouteSrNo;?>" class="form-control input-sm" >
<?
}
if($_REQUEST['spcl_value']=='SaveRoute')
{
    $ValidArray=['RouteName','RouteIncName','RouteVehNo'];
    foreach($ValidArray as $HtmlEle)
    {
        if($$HtmlEle=='')
        {
            new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$HtmlEle);
            $SaveDetails="False";
            ?><script>ajax_combo3("RouteMasterSave.php","#RouteForm","#Route_List","",".body_overlay","ShowRouteList");</script><?
            exit();
        }
    } 
    if($SaveDetails!="False")
    {
        $SqlRoute="INSERT INTO `RouteMaster` (`RouteSrNo`, `RouteName`, `RouteIncName`, `RouteVehNo`, `RouteRmk`, `RouteStat`, `EntryStat`, `EntryBy`, `EntryTime`) VALUES ('$RouteSrNo', '$RouteName', '$RouteIncName','$RouteVehNo' , '', '1','E', '$login_id', '$TimeStamp')";
        $ResRoute=fexecute($SqlRoute);
        if($ResRoute)
        {
            $ArrBlank=["RouteIncName", "RouteVehNo"];
            foreach($ArrBlank as $Element)
            {
                ?><script>$("#<?echo $Element;?>").val("");</script><?
            }
            ?><script>
                ajax_combo3("RouteMasterSave.php","#RouteForm","#RouteDiv","",".body_overlay","MaxRoute");
                ajax_combo3("RouteMasterSave.php","#RouteForm","#Route_List","",".body_overlay","ShowRouteList");
                ajax_combo3("RouteMasterSave.php","#RouteForm","#DivRoute","",".body_overlay","ShowRouteListChild");
            </script><?
            new_alert('fa fa-success', 'Success', 'Route Details Saved Successfully...!', 'Green', 'close','','','','');
            exit();
        }
        else
        {
            new_alert('fa fa-warning', 'WARNING', 'Unable To Save Route Details...!', 'Red', 'close','','','','');
			exit();
        }
    }
}
if($_REQUEST['spcl_value']=='ShowRouteList')
{
    require("RouteMasterTbl.php");
}
if($_REQUEST['spcl_value']=='ShowRouteListChild')
{
    SelectRoute("",'1','','','form-control input-sm',$disabled,'RouteIdd','ajax_combo3("RouteMasterSave.php","#RouteForm","#DivDivison","",".body_overlay","RouteName")',"1");
}

if($_REQUEST['spcl_value']=='RouteName')
{

    ?><script> $("#BtnPdf").prop("disabled",true);</script><?
    if($RouteIdd!='')
    {
    ?><script>$(".abc1").hide(); $("#BtnPdf").prop("disabled",false);</script><?
    }
    $ArrBlank=["sel_division","sel_district","sel_town","sel_faculty"];
	foreach($ArrBlank as $Element)
	{
		?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    ?>
        <script>
            ajax_combo3("RouteMasterSave.php","#RouteForm","#DivPrevCgId","",".body_overlay","GetPrevCgId");
        </script>
    <?
    
    ?>
    <label>Division<span style="color:red">*</span></label>
    <?
        select_division("1","1",$size,'form-control input-sm chosen',$disabled,$condition,'ajax_combo3("RouteMasterSave.php","#RouteForm","#DivDistrict","",".body_overlay","Division")',$name,"0");
}

if($_REQUEST['spcl_value']=='GetPrevCgId')
{
    $RouteCgId=get_val("select RouteCgId from RouteMaster where RouteId='$RouteIdd' limit 1","RouteCgId");
    if ($RouteCgId!='') 
    {
        $ArrPrevCgId=array_filter(explode("|",$RouteCgId));
        foreach($ArrPrevCgId as $SingleCgId)
        {
            ?><input name="ArrPrevCgId[]" type="hidden" value="<? echo $SingleCgId; ?>" /><?
        }
    }   
}
if($_REQUEST['spcl_value']=='SaveClg')
{
    $RouteCgId=get_val("select RouteCgId from RouteMaster where RouteId='$RouteIdd' limit 1","RouteCgId");
    $ArrPrevCgId=array_filter(explode("|",$RouteCgId));
    foreach($ArrPrevCgId as $SinCgId)
    {
        if (!in_array($SinCgId, $ArrAllCgId)) 
        { 
            $ArrNotFound[]=$SinCgId;
        } 
    }
    

    if(!empty($ArrNotFound) and !empty($ArrCgId))
    {
        $ArrNewCgId=array_merge($ArrCgId,$ArrNotFound);
        $StrCgId="|".implode("|",$ArrNewCgId)."|";
    }
    elseif(empty($ArrNotFound) and empty($ArrCgId))
    {
        $StrCgId="";
    }
    elseif(!empty($ArrNotFound) and empty($ArrCgId))
    {
        $StrCgId="|".implode("|",$ArrNotFound)."|";
    }
    elseif(empty($ArrNotFound) and !empty($ArrCgId))
    {
        $StrCgId="|".implode("|",$ArrCgId)."|";
    }
   
   if($RouteIdd!='' and $sel_division!='' and $sel_district!='' and  $sel_town!='' or $sel_faculty!='')
   {
        $UpdateRouteId="Update RouteMaster set RouteCgId='$StrCgId' where RouteId='$RouteIdd' limit 1";
        $ResUpdate=fexecute($UpdateRouteId);
        if($ResUpdate)
        {
            ?><script>ajax_combo3("RouteMasterSave.php","#RouteForm","#DivRoute","",".body_overlay","ShowRouteListChild");</script><?
            new_alert('fa fa-success', 'Success', 'Route Assigned To Colleges Successfully...!', 'Green', 'close','','','','');
            exit();
        }
        else 
        {
            new_alert('fa fa-warning', 'WARNING', 'Unable To Assign Route To Colleges...!', 'Red', 'close','','','','');
            exit();
        }
    }
}
if($_REQUEST['spcl_value']=='Division')
{
    $ArrBlank=["sel_district","sel_town","sel_faculty"];
	foreach($ArrBlank as $Element)
	{
		?><script>$("#<?echo $Element;?>").val("");</script><?
    }
?>  
    <label>District<span style="color:red">*</span></label>
<?
    select_district("1","1",$size,'form-control input-sm chosen',$disabled,$condition,'ajax_combo3("RouteMasterSave.php","#RouteForm","#DivTown","",".body_overlay","District")',$dependant,$name,$sel_division, $sel_state, "0");
?>
    <script>
        ajax_combo3("RouteMasterSave.php","#RouteForm","#CollegeList","",".body_overlay","ShowClgList");
    </script>
<?
}

if($_REQUEST['spcl_value']=='District')
{
    $ArrBlank=["sel_town","sel_faculty"];
	foreach($ArrBlank as $Element)
	{
		?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    ?><label>Taluka<span style="color:red">*</span></label><?
    //select_town("","","","form-control input-sm",$disabled," where CfTnDsId='$sel_district'","");
    select_town("1","1",$size,"form-control input-sm chosen",$disabled," where CfTnDsId='$sel_district'",'ajax_combo3("RouteMasterSave.php","#RouteForm","#DivFaculty","",".body_overlay","Town")',"","0");
    ?>
    <script>
        ajax_combo3("RouteMasterSave.php","#RouteForm","#CollegeList","",".body_overlay","ShowClgList");
    </script>
    <?
}
if($_REQUEST['spcl_value']=='Town')
{
    $ArrBlank=["sel_faculty"];
	foreach($ArrBlank as $Element)
	{
		?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_faculty("","1","","","form-control input-sm chosen",$disabled,'ajax_combo3("RouteMasterSave.php","#RouteForm","#CollegeList","",".body_overlay","Faculty")',"","","","0");

    ?><script>
        ajax_combo3("RouteMasterSave.php","#RouteForm","#CollegeList","",".body_overlay","ShowClgList");
    </script><?
}
if($_REQUEST['spcl_value']=='Faculty')
{
    ?><script>
    ajax_combo3("RouteMasterSave.php","#RouteForm","#CollegeList","",".body_overlay","ShowClgList");
</script><?
}

if($_REQUEST['spcl_value']=='edit_route')
{
    $del_id=$_REQUEST['del_id'];
    $SqlEdit="select * from RouteMaster where RouteId='$del_id' limit 1";
    $ResEdit=fexecute($SqlEdit);
    $GetRes=farray_fetch($ResEdit);
    extract($GetRes);
    $ArrHtmEle=['RouteName', 'RouteIncName', 'RouteVehNo'];
    foreach($ArrHtmEle as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("<? echo $$Element; ?>");</script><?
    }
?>
    <script>$("#btn_save").val("Update");
	$('#btn_save').attr('onclick','return ajax_combo3("RouteMasterSave.php","#RouteForm","#Route_List","",".body_overlay","update_Route","<? echo $RouteId; ?>");');
    ajax_combo3("RouteMasterSave.php","#RouteForm","#Route_List","",".body_overlay","ShowRouteList");
	</script>
<?
     exit();  
}
if($_REQUEST['spcl_value']=='update_Route')
{
    $del_id=$_REQUEST['del_id'];
    $ValidArray=['RouteName', 'RouteIncName', 'RouteVehNo'];
    foreach($ValidArray as $Element)
    {
        if($$Element=='')
        {
            new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$Element);
            ?><script>ajax_combo3("RouteMasterSave.php","#RouteForm","#Route_List","",".body_overlay","ShowRouteList");</script><?
		    exit();
        }
    }
    $SqlUpdate="update RouteMaster set RouteName='$RouteName' , RouteIncName='$RouteIncName' , RouteVehNo='$RouteVehNo' where RouteId='$del_id' limit 1";
    $ResUdate=fexecute($SqlUpdate);
    $ValidArray=['RouteName', 'RouteIncName', 'RouteVehNo'];
    foreach($ValidArray as $HtmlEle)
	{
		?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
    }
?>  <script>$("#btn_save").val("Save");
	$('#btn_save').attr('onclick','return ajax_combo3("RouteMasterSave.php","#RouteForm","#Route_List","",".body_overlay","SaveRoute");');
    ajax_combo3("RouteMasterSave.php","#RouteForm","#RouteDiv","",".body_overlay","MaxRoute");
    ajax_combo3("RouteMasterSave.php","#RouteForm","#Route_List","",".body_overlay","ShowRouteList");
    ajax_combo3("RouteMasterSave.php","#RouteForm","#DivRoute","",".body_overlay","ShowRouteListChild");
    </script>
<?	
    if($ResUdate)
    {
        new_alert('fa fa-success', 'Success', 'Route Updated Successfully...!', 'Green', 'close','','','','');
        exit();
    }
    else
    {
        new_alert('fa fa-warning', 'WARNING', 'Unable To Update Route Details...!', 'Red', 'close','','','','');
        exit();
    }
}
if($_REQUEST['spcl_value']=='delete_route')
{
    $del_id=$_REQUEST['del_id'];
    $DltRoute="update  RouteMaster set RouteStat='0' where RouteId='$del_id' limit 1";
    $ResDlt=fexecute($DltRoute);
    $ValidArray=['RouteIncName','RouteVehNo'];
	foreach($ValidArray as $HtmlEle)
	{
		?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
	}
?>  <script>
        ajax_combo3("RouteMasterSave.php","#RouteForm","#RouteDiv","",".body_overlay","MaxRoute");
        ajax_combo3("RouteMasterSave.php","#RouteForm","#Route_List","",".body_overlay","ShowRouteList");
        ajax_combo3("RouteMasterSave.php","#RouteForm","#DivRoute","",".body_overlay","ShowRouteListChild");
        $("#btn_save").val("Save");
        $('#btn_save').attr('onclick','return ajax_combo3("RouteMasterSave.php","#RouteForm","#Route_List","",".body_overlay","SaveRoute");');
    </script>
<?
    if($ResDlt)
    {
        new_alert('fa fa-success', 'Success', 'Route Details Deleted Successfully...!', 'Green', 'close','','','','');
		exit();
    }
    else
    {
        new_alert('fa fa-warning', 'WARNING', 'Unable To Delete Route Details...!', 'Red', 'close','','','','');
        exit();
    }
}
if($_REQUEST['spcl_value']=='ShowClgList')
{
   include("RouteClgListTbl.php");
}
?>
<script type="text/javascript">
    $(".chosen").chosen();
</script>
<?