<style>
table thead tr {
    background-color:#d8d6d4;
}
table thead th {
    font-size:12px;
    padding:3px !important;
    padding-left:05px !important;
}
table tbody td {
    font-size:12px;
    padding:2px !important;
    padding-left:05px !important;
}
.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: fixed;left: 0;top: 0;width: 100%;height: 100%;display: none;}
.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
</style>
<?
require_once("../shared/shared_files.php");
extract($_POST);
?><script>$("#abc").hide();</script><?
if($_GET['spcl_value']=='Examination')
{
	$ValidArray=['ExmId','sel_faculty','EvalCrit','Variance'];
    foreach($ValidArray as $key => $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
    }
	select_exm_def("1",$required,$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("OAEAsgnEvalCritSave.php","#AssignEvalCrit","#td_faculty","",".body_overlay","Faculty")');
}

if($_GET['spcl_value']=='Faculty')
{
    $ValidArray=['sel_faculty','EvalCrit','Variance'];
    foreach($ValidArray as $key => $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
    }
	select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("OAEAsgnEvalCritSave.php","#AssignEvalCrit","#ShowCourses","",".body_overlay","Eval")');
}

if($_GET['spcl_value']=='Eval')
{
    $ValidArray=['EvalCrit','Variance'];
    foreach($ValidArray as $key => $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
    }
}

if($_GET['spcl_value']=='VarianceCrit')
{
    $ValidArray=['Variance'];
    foreach($ValidArray as $key => $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
    }
}

if($_GET['spcl_value']=='Course')
{
    ?><script>$("#abc").show();</script><?
	include("OAEAsgnEvalCritTbl.php");
}

if($_GET['spcl_value']=='SaveEvalCrit')
{
    $ValidArray=['sel_session','sel_faculty','EvalCrit'];
    foreach($ValidArray as $Element)
    {
        if($$Element=="")
        {
            new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$Element);
            exit();
        }
    }
    
    $DelQuery="delete from OeEvalCrit where SnNo='$sel_session' and CfFcId='$sel_faculty' and EvalCrit='$EvalCrit' and Variance='$Variance'";
    $ResDel=fexecute($DelQuery);
	$SnSrNo=GetSnSrNo($sel_session);
    $ExmSrNo=GetExmSrNo($ExmId);
    foreach($ChkCoId as $CourseId)
    {
		$SqlSave="insert into `OeEvalCrit`(`SnNo`, `SnSrNo`, `ExmId`, `ExmSrNo`, `CfFcId`, `CfCoId`, `EvalCrit`, `Variance`) VALUES ('$sel_session','$SnSrNo','$ExmId','$ExmSrNo','$sel_faculty','$CourseId','$EvalCrit','$Variance')";
        $ResSave=fexecute($SqlSave);
    }
	?><script>$("#abc").show();</script><?
	include("OAEAsgnEvalCritTbl.php");
    if($ResSave)
	{
		new_alert('fa fa-check', 'SUCCESS', 'Evaluation Criterias Assigned Successfully...!', 'Green', 'close', $location);
		exit();
    }
    elseif($ResDel and !$ResSave)
    {
        new_alert('fa fa-check', 'SUCCESS', 'Evaluation Criterias Removed Successfully...!', 'Green', 'close', $location);
		exit();
    }
	else
	{
		new_alert('fa fa-warning', 'WARNING', "Failed To Assign Evaluation Criterias...!", 'Red', 'close', $location);
		exit();
	}
}
?>