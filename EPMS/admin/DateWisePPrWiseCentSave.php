<?
session_start();
$login_id=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('Y-m-d h:i:sa');
require_once("../shared/shared_files.php");
$CgId=$_SESSION['CgId'];
$CfFcId=$_SESSION['CfFcId'];
extract($_POST);

if($_GET['spcl_value']=='Exam')
{
    ?>
        <script type="text/javascript">$(".abc").hide(); </script>
    <?
	$ValidArray=['ExmId','sel_faculty','sel_course','FromDate','ToDate'];
    foreach($ValidArray as $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
    } 
	select_exm_def("1",0,"","form-control input-sm",$disabled," where ExmStat='1' and SnNo='$sel_session'",
        'ajax_combo3("DateWisePPrWiseCentSave.php","#DateWiseCentRpt","#Faculty","",".body_overlay","Faculty")');
}

elseif($_GET['spcl_value']=='Faculty')
{
    ?>
        <script type="text/javascript">$(".abc").hide(); </script>
    <?
    $ValidArray=['sel_faculty','sel_course','EmId','FromDate','ToDate'];
    foreach($ValidArray as $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
    } 
    select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("DateWisePPrWiseCentSave.php","#DateWiseCentRpt","#TdCourse","",".body_overlay","Course")');
}
elseif($_GET['spcl_value']=='Course')
{
    ?>
        <script type="text/javascript">$(".abc").hide(); </script>
    <?
	$ValidArray=['sel_course','EmId','FromDate','ToDate'];
    foreach($ValidArray as $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
    } 
    select_course("","1","0","","form-control input-sm",$disabled,'ajax_combo3("DateWisePPrWiseCentSave.php","#DateWiseCentRpt","#FromDate","",".body_overlay","FromDate")');
    //,'ajax_combo3("DateWisePPrWiseCentSave.php","#DateWiseCentRpt","#ShowList","",".body_overlay","ShowList")'
}
elseif ($_GET['spcl_value']=='FromDate') 
{
    ?>
        <script type="text/javascript">$(".abc").hide(); </script>
    <?
    $ValidArray=['FromDate','ToDate'];
    foreach($ValidArray as $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
    } 
    ?>
    <label>From Date</label>
    <input type="date" name="FromDate" id="FromDate" class="form-control input-sm">  
<?}
elseif ($_GET['spcl_value']=='View') 
{
    ?>
        <script type="text/javascript">$(".abc").hide(); </script>
    <?
    $ValidArray=['sel_session','ExmId','sel_faculty','sel_course','FromDate','ToDate'];
    foreach($ValidArray as $Element)
    {
        if($$Element=='')
        {
            new_alert('fa fa-check', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$Element);
            exit();
        }
    }

    ?>
    <script type="text/javascript">ajax_combo3("DateWisePPrWiseCentSave.php","#DateWiseCentRpt","#ShowList","",".body_overlay","ShowList");</script>
    <?
}
elseif($_GET['spcl_value']=='ShowList')
{
	if ($ToDate!='') 
	{
        ?>
        <script type="text/javascript">$(".abc").show(); </script>
        <?
		include 'DateWisePPrWiseCentTbl.php';
	}	
}

?>