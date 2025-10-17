<?
$ShowPagination='1';
require_once("../shared/shared_files.php");
extract($_POST);

if($_GET['spcl_value']=='UserType')
{
	$ValidArray=['sel_session','sel_faculty','sel_level','sel_course','sel_affi_type','sel_affi_stat','GrandTotal','GrandTotalReg','GrandTotalUnReg','GrandNACnt','GrandTCnt','SearchValue','rowcount'];
    foreach($ValidArray as $HtmlEle)
	{
		?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
	}
	?><script>$("#ShowTeacherStat").hide();</script><?
}

if($_GET['spcl_value']=='Session')
{
	$ValidArray=['sel_faculty','sel_level','sel_course','sel_affi_type','sel_affi_stat','GrandTotal','GrandTotalReg','GrandTotalUnReg','GrandNACnt','GrandTCnt','SearchValue','rowcount'];
    foreach($ValidArray as $HtmlEle)
	{
		?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
	}
	?><script>$("#ShowTeacherStat").hide();</script><?
}
if($_GET['spcl_value']=='Faculty')
{
	$ValidArray=['sel_level','sel_course','sel_affi_type','sel_affi_stat','GrandTotal','GrandTotalReg','GrandTotalUnReg','GrandNACnt','GrandTCnt','SearchValue','rowcount'];
    foreach($ValidArray as $HtmlEle)
	{
		?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
	}
	?><script>$("#ShowTeacherStat").hide();</script><?
}

if($_GET['spcl_value']=='ShowCourse')
{
	$ValidArray=['sel_course','sel_affi_type','sel_affi_stat','GrandTotal','GrandTotalReg','GrandTotalUnReg','GrandNACnt','GrandTCnt','SearchValue','rowcount'];
    foreach($ValidArray as $HtmlEle)
	{
		?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
	}
	?><script>$("#ShowTeacherStat").hide();</script><?
	select_course($condition,"1","0","","form-control input-sm",$disabled,'ajax_combo3("TeacherProfileDashSave.php","#TeacherProfileDash","#ResponseDiv","",".body_overlay","Course")',"","","","","1","","","1");
}

if($_GET['spcl_value']=='Course')
{
	$ValidArray=['sel_affi_type','sel_affi_stat','GrandTotal','GrandTotalReg','GrandTotalUnReg','GrandNACnt','GrandTCnt','SearchValue','rowcount'];
    foreach($ValidArray as $HtmlEle)
	{
		?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
	}
	?><script>$("#ShowTeacherStat").hide();</script><?
}

if($_GET['spcl_value']=='AffilatedTo')
{
	$ValidArray=['sel_affi_stat','GrandTotal','GrandTotalReg','GrandTotalUnReg','GrandNACnt','GrandTCnt','SearchValue','rowcount'];
    foreach($ValidArray as $HtmlEle)
	{
		?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
	}
	?><script>$("#ShowTeacherStat").hide();</script><?
}

if($_GET['spcl_value']=='AffilatedStatus')
{
	$ValidArray=['GrandTotal','GrandTotalReg','GrandTotalUnReg','GrandNACnt','GrandTCnt','SearchValue','rowcount'];
    foreach($ValidArray as $HtmlEle)
	{
		?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
	}
	?><script>$("#ShowTeacherStat").hide(); ajax_combo3("TeacherProfileDashSave.php","#TeacherProfileDash","#ShowTeacherStat","",".body_overlay","ShowTeacherList");</script><?
}



if($_GET['spcl_value']=='ShowTeacherList')
{
	?><script>$("#ShowTeacherStat").show();</script><?
	require_once("TeacherProfileDashTbl.php");
}
?>