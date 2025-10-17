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
    select_exm_def("1",$required,$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("BugtRemTranSave.php","#BdgtRemFrm","#td_faculty","",".body_overlay","Faculty")');
}

elseif($_GET['spcl_value']=='Faculty')
{
    ?> <script type="text/javascript">$(".tbl").hide(); </script> <?
    $ValidArray=['sel_faculty','sel_course','sel_branch','EmId','sel_center','','NoOfNonExmDays'];
    foreach($ValidArray as $key => $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
    }
    select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("BugtRemTranSave.php","#BdgtRemFrm","#td_course","",".body_overlay","Course")');
}
elseif($_GET['spcl_value']=='Course')
{
    ?> <script type="text/javascript">$(".tbl").hide(); </script> <?
    $ValidArray=['sel_course','sel_branch','EmId','sel_center','','NoOfNonExmDays'];
    foreach($ValidArray as $key => $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
    }
    select_course("","1","0","","form-control input-sm",$disabled,'ajax_combo3("BugtRemTranSave.php","#BdgtRemFrm","#td_branch","",".body_overlay","Branch")');
}elseif ($_GET['spcl_value']=='Branch') 
{
    ?> <script type="text/javascript">$(".tbl").hide(); </script> <?
    $ValidArray=['sel_branch','EmId','sel_center','','NoOfNonExmDays'];
    foreach($ValidArray as $key => $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
    }
	select_branch("1","","0","form-control input-sm",$disabled,"",'ajax_combo3("BugtRemTranSave.php","#BdgtRemFrm","#td_sem","",".body_overlay","Semester")');
}
elseif ($_GET['spcl_value']=='Semester')
{
    ?> <script type="text/javascript">$(".tbl").hide(); </script> <?
    $ValidArray=['EmId','sel_center','','NoOfNonExmDays'];
    foreach($ValidArray as $key => $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
    }
	select_exam("1","","","form-control input-sm","","",'ajax_combo3("BugtRemTranSave.php","#BdgtRemFrm","#td_center","",".body_overlay","Center")');
    ?>
    <script type="text/javascript">
        //ajax_combo3("BugtRemTranSave.php","#BdgtRemFrm","#ShowData","",".body_overlay","ShowTbl");
    </script>
    <?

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
    
	select_center("1","0","","form-control input-sm",""," where CgId IN(select CgId from ". TABLE_ASSIGN_COLLEGE ." where ExmId='$ExmId' and SnNo='$sel_session' and EntryStat='1' and Centre_type='$CenterCond')",'ajax_combo3("BugtRemTranSave.php","#BdgtRemFrm","#ShowData","",".body_overlay","ShowTbl")');
}
elseif ($_GET['spcl_value']=='ShowTbl') 
{   
    ?> <script type="text/javascript">$(".tbl").show(); </script> <?
    require_once("BugtRemTbl.php");
    $ValidArray=['NoOfNonExmDays'];
    foreach($ValidArray as $key => $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
    }
    
}
elseif ($_GET['spcl_value']=='Save') 
{
	$HtmlElemntArr=['sel_session','ExmId','sel_faculty','sel_course','sel_branch','EmId','sel_center','NoOfNonExmDays'];
	foreach($HtmlElemntArr as $Element)
    {
        if($$Element=='')
        {
            new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$Element);
            exit();
        }
    }
    if ($RenumTyp=='1'){ $CenterCond='TH'; } 
    elseif ($RenumTyp=='2'){$CenterCond="PR";}
    elseif ($RenumTyp=='3'){$CenterCond="CAP";}
    $RoleDetails="select RoleId,TeId from CtAssignRole where SnNo='$sel_session' and ExmId='$ExmId' and Centre_type='$CenterCond' and CntId='$sel_center'";
    $RoleSql=fexecute($RoleDetails);
    $RoleCount=fnum_rows($RoleSql);
    while($RoleData=farray_fetch($RoleSql))
    {
    	extract($RoleData);
    	$ArrRoleId[]=$RoleId;
    	$ArrTeId[]=$TeId;
    }
    if (empty($ArrRoleId)) 
    {
        new_alert('fa fa-warning', 'WARNING', 'Role Not Assigned this Center...!', 'Red', 'close');
        ?><script type="text/javascript">
            ajax_combo3("BugtRemTranSave.php","#BdgtRemFrm","#ShowData","",".body_overlay","ShowTbl");
            $(".tbl").hide(); </script>
        </script>
        <?
        exit();
    }
    foreach ($ArrRoleId as $Rkey => $Rvalue) 
	{
		$GetBAId=get_val("select BAId from BudgAlloc where SnNo='$sel_session' and BATyp='$RenumTyp' and role_id='$Rvalue' and EntryStat='1' order by BAId desc limit 1","BAId");
		$SqlQuerychild="SELECT * FROM `BudgAllocChild` where BAId='$GetBAId'";
		$ResQueryChild=fexecute($SqlQuerychild);
		
		unset($EvalRes);unset($ArrNonExmDays);
		while ($ChildData=farray_fetch($ResQueryChild)) 
		{
			extract($ChildData);
			$Exp;
			if ($BAChExmPeriod=='3') 
			{
				$NonExmDays =$NoOfNonExmDays;
                $ArrNonExmDays[]=$NoOfNonExmDays;
			}
			$NoOfExmDays=$NoOfExamDays1;
			$BAChExmRate;
			$BAChExDays;
			$BAChNonExmRate;

			$EvalRes[]= eval('return '.$Exp.';');
		}

		$FinlaAmount=array_sum($EvalRes);echo "<br>";
		$Query="INSERT INTO `BudgetTrans` (`SnNo`, `ExmId`, `FcId`, `CoId`, `BrId`, `EmId`, `CgId`, `Role_id`, `NoOfExmdays`, `NoOFNonExmD`,`EntryUser`, `EntryTime`, `EntryStat`,`TotalAmt`,`TeId`,`CenterType`) VALUES ('$sel_session','$ExmId','$sel_faculty','$sel_course','$sel_branch','$EmId','$sel_center','$Rvalue','$NoOfExamDays1','$ArrNonExmDays[$Rkey]','$login_id','$TimeStamp','1','$FinlaAmount','$ArrTeId[$Rkey]','$RenumTyp')";
   		$Res=fexecute($Query);
	}
    if ($Res) 
    {
    	new_alert('fa fa-check', 'SUCCESS', 'Data Save Successfully...!', 'Green', 'close');
    	?>
    	<script type="text/javascript">
    		ajax_combo3("BugtRemTranSave.php","#BdgtRemFrm","#ShowData","",".body_overlay","ShowTbl");
            $(".tbl").hide(); </script>
    	</script>
    	<?
    	exit();
    }
    else
    {
    	new_alert('fa fa-warning', 'WARNING', 'Failed To Save Data...!', 'Red', 'close');
        exit();
    }    
}

?>