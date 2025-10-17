<?
require_once("../shared/shared_files.php");
$login_id=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('Y-m-d h:i:sa');
extract($_POST);

if($_GET['spcl_value']=='session')
{
    ?> <script type="text/javascript">$(".tbl").hide(); </script> <?
    $ValidArray=['ExmId','sel_faculty','sel_course','sel_branch','EmId','sel_center','sel_role','NoOfNonExmDays'];
    foreach($ValidArray as $key => $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
    }
    select_exm_def("1",$required,$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("BugtRemTranListSave.php","#BdgtRemList","#td_center","",".body_overlay","Center")');
}
elseif ($_GET['spcl_value']=='Center')
{
    ?> <script type="text/javascript">$(".tbl").hide(); </script> <?
    $ValidArray=['sel_center','','NoOfNonExmDays'];
    foreach($ValidArray as $key => $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
    }
    if ($RenumTyp=='1'){ $CenterCond='TH'; } 
    elseif ($RenumTyp=='2'){$CenterCond="PR";}
    elseif ($RenumTyp=='3'){$CenterCond="CAP";}
    
	select_center("1","0","","form-control input-sm",""," where CgId IN(select CgId from ". TABLE_ASSIGN_COLLEGE ." where ExmId='$ExmId' and SnNo='$sel_session' and EntryStat='1' and Centre_type='$CenterCond')",'ajax_combo3("BugtRemTranListSave.php","#BdgtRemList","#ShowData","",".body_overlay","ShowTbl")');
}
elseif ($_GET['spcl_value']=='ShowTbl') 
{
    ?> <script type="text/javascript">$(".tbl").show(); </script> <?
	require_once("BugtRemTranListTbl.php");
}

?>