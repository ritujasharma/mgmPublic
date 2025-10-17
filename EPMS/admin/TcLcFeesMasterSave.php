<script>$(".myTable").hide();</script>

<?
$ShowHeader='0';
$ShowFooter='0';
require_once("../shared/shared_files.php");
extract($_POST);
$LoginId=$_SESSION['login_id'];
$SnSrNo = GetSnSrNo($sel_session);

if($_REQUEST['spcl_value']=='TcLcType')
{
	$HtmlArray=['sel_session','TcLcFee_Level'];
    foreach($HtmlArray as $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
    }
    $TcLcName = get_val("SELECT CdDesc FROM `codes` where CdId='$TcLc_Type' and CdType='TcLc' limit 1","CdDesc");
    ?><script type="text/javascript">$("#TcLcName").val("<?echo $TcLcName;?>");</script> <?
}
elseif($_REQUEST['spcl_value']=='Session')
{
	$HtmlArray=['TcLcFee_Level'];
    foreach($HtmlArray as $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
    }
}
elseif($_REQUEST['spcl_value']=='TcLcFeeLvl')
{
    foreach($HtmlArray as $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
    }
    ?><script type="text/javascript">$('#td_faculty').hide();</script>
    <script type="text/javascript">$('#DivCoLvl').hide();</script>
    <script type="text/javascript">$('#DivCourse').hide();</script>
    <?
    if ($TcLcFee_Level==1) 
	{
		?>
		<script type="text/javascript">
			ajax_combo3("TcLcFeesMasterSave.php","#TcLcFeesFrom","#ShowTcLcFeeTbl","",".body_overlay","ShowTcLcFeeTbl")
		</script>
        <?
	}
    elseif ($TcLcFee_Level==2)
    {
        ?>
        <script type="text/javascript">
			ajax_combo3("TcLcFeesMasterSave.php","#TcLcFeesFrom","#ShowTcLcFeeTbl","",".body_overlay","ShowTcLcFeeTbl")
		</script>
        <script type="text/javascript">$('#td_faculty').show();</script>
        <script type="text/javascript">$('#DivCoLvl').hide();</script>
        <script type="text/javascript">$('#DivCourse').hide();</script>
       <?
    }
    elseif ($TcLcFee_Level==3)
    {
        ?>
         <script type="text/javascript">
			ajax_combo3("TcLcFeesMasterSave.php","#TcLcFeesFrom","#ShowTcLcFeeTbl","",".body_overlay","ShowTcLcFeeTbl")
		</script>
        <script type="text/javascript">$('#td_faculty').show();</script>
        <script type="text/javascript">$('#DivCoLvl').show();</script>
        <?
    }
    elseif($TcLcFee_Level==4)
    {
        ?>
         <script type="text/javascript">
			ajax_combo3("TcLcFeesMasterSave.php","#TcLcFeesFrom","#ShowTcLcFeeTbl","",".body_overlay","ShowTcLcFeeTbl")
		</script>
        <script type="text/javascript">$('#td_faculty').show();</script>
        <script type="text/javascript">$('#DivCoLvl').show();</script>
        <script type="text/javascript">$('#DivCourse').show();</script>
        <?
    }
	
}
elseif($_REQUEST['spcl_value']=='ShowTcLcFeeTbl')
{
	?><script>$(".abc").show();</script><?
	require('TcLcFeesMasterTbl.php');
}
elseif($_REQUEST['spcl_value']=='SaveTcLcFees')
{
	$HtmlArray=['TcLc_Type','sel_session','TcLcFee_Level'];
    foreach($HtmlArray as $HtmlEle)
    {
        if($$HtmlEle=='')
        {
            new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$HtmlEle);
            exit();
        }
    }
  
    foreach ($ArrTcLcCatId as $key => $CatId) 
    {
    	$TcLcFeeId = "TcLcFee_".$CatId;
    	$OldTcLcFeeId = "OldTcLcFee_".$CatId;
    	$TcLcFees=$_REQUEST[$TcLcFeeId];
    	$OldTcLcFee=$_REQUEST[$OldTcLcFeeId];


    	if ($OldTcLcFee!=$TcLcFees) 
    	{
    		$ChkDupTcLcFeeId = get_val("select TcLcFeeId from TcLcFeesMaster where TcLcType='$TcLc_Type' and SnNo='$sel_session' and TcLcFeeLvl='$TcLcFee_Level' and CatId='$CatId' and TcLcFeeStat='1' and EntryStat='E' limit 1","TcLcFeeId");
		    if($ChkDupTcLcFeeId!='')
		    {
		    	$UpdSql = "UPDATE TcLcFeesMaster set TcLcFeeStat='0' where TcLcFeeId='$ChkDupTcLcFeeId' limit 1";
	    		$ResUpdSql=fexecute($UpdSql);
		    }
		  // echo  $InsSql = "INSERT into  TcLcFeesMaster (`SnNo`,`SnSrNo`, `TcLcType`, `TcLcFeeLvl`, `FcId`, `CfCoId`, `CoLevelId`, `CatId`, `TcLcFees`, `TcLcFeeStat`, `EntryStat`, `EntryBy`, `EntryTime`) values ('$sel_session','$SnSrNo','$TcLc_Type','$TcLcFee_Level','$sel_faculty','$sel_course','$sel_level','$CatId','$TcLcFees','1','E','$LoginId','$CurrentTime')";
		    $InsSql = "INSERT into  TcLcFeesMaster (`SnNo`,`SnSrNo`, `TcLcType`, `TcLcFeeLvl`, `FcId`, `CfCoId`, `CoLevelId`, `CatId`, `TcLcFees`, `TcLcFeeStat`, `EntryStat`, `EntryBy`, `EntryTime`) values ('$sel_session','$SnSrNo','$TcLc_Type','$TcLcFee_Level','$sel_faculty','$sel_course','$CourseLevel','$CatId','$TcLcFees','1','E','$LoginId','$CurrentTime')";
			$ResInsSql=fexecute($InsSql);
    	}
    }
    if ($ResInsSql) 
    {
        ?>
        <script>
            ajax_combo3("TcLcFeesMasterSave.php","#TcLcFeesFrom","#ShowTcLcFeeTbl","",".body_overlay","ShowTcLcFeeTbl");
        </script>
        <?
        new_alert('fa fa-check', 'SUCCESS',$TcLcName.' Fees Details Saved Successfully...!', 'green', 'close','','','');
        exit();
    }
    else
    {
    	?>
        <script>
            ajax_combo3("TcLcFeesMasterSave.php","#TcLcFeesFrom","#ShowTcLcFeeTbl","",".body_overlay","ShowTcLcFeeTbl");
        </script>
        <?
        new_alert('fa fa-warning', 'WARNING', 'Unable To Save '.$TcLcName.' Fees Details...!', 'Red', 'close','','','');
        exit();
    }  
}
?>