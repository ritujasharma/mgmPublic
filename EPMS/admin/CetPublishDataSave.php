<?
require_once("../shared/shared_files.php");
extract($_POST);
$login_id=$_SESSION['login_id'];
$SpclId=$_REQUEST['del_id'];
$SpclValue=$_REQUEST['spcl_value'];
?><script>$(".abc").hide();</script><?
if($SpclValue=="Session")
{
    $ArrBlank=['State','District','StuPubStatS'];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_state("1","","","form-control input-sm chosen",$disabled,$condition,'ajax_combo3("CetPublishDataSave.php","#CetPublishData","#DivDistrict","",".body_overlay","State");',"State","0");
}
elseif($SpclValue=="State")
{
    $ArrBlank=['District','StuPubStatS'];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_district("1",$required,$size,"form-control input-sm chosen",$disabled,"1",'ajax_combo3("CetPublishDataSave.php","#CetPublishData","#SaveMsg","",".body_overlay","District");',"1","District","",$State,"0");
}
elseif($SpclValue=="District")
{
    $ArrBlank=['StuPubStatS'];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
}
elseif($SpclValue=="ShowList")
{
    ?><script>$(".abc").show();</script><?
    require_once("CetPublishDataTbl.php");
}
elseif($SpclValue=="PublishData")
{
    $ValidArray=['sel_session','State','District','StuPubStatS'];
	foreach($ValidArray as $key => $HtmlEle)
	{
		if($$HtmlEle=='')
		{
			new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$HtmlEle);
			exit();
		}
    }

    $Subject="CET Based Admission...";
    if($StuPubStatS=='1'){  $Message="Dear Candidate, Hallticket for CET Examination is available in the student login. ".MSG_SENDER;}
    elseif($StuPubStatS=='2'){  $Message="Dear Candidate, Marks Statement is available in the student login for CET Based Admission. ".MSG_SENDER;}
    elseif($StuPubStatS=='3'){  $Message="Dear Candidate, Merit List is available in the student login for CET Based Admission. ".MSG_SENDER;}
    elseif($StuPubStatS=='4'){  $Message="Dear Candidate, Allotment Letter is available in the student login for CET Based Admission. ".MSG_SENDER;}

    foreach($ArrOfStuId as $StudIdIndex => $SingleStudId)
    {
        $FlagValue=$ArrOfStuPubStat[$StudIdIndex];
        if(in_array($SingleStudId,$ArrStuId))
        {
            $ArrayOfFlags=array_filter(explode("|",$FlagValue));
            $ArrayOfFlags[]=$StuPubStatS;
            $FinalFlags="|".implode("|",array_unique($ArrayOfFlags))."|";
            $SqlUpdate="update TabStuPersonal set StuPubStat='$FinalFlags' where StuId='$SingleStudId' limit 1";

            $SqlAddressDetails="select StuMobNo, StuEmailId from TabStuAddress where StuUniqId=(select StuUniqId from TabStuPersonal where StuId='$SingleStudId') limit 1";
            $ResAddressDetails=fexecute($SqlAddressDetails);
            $GetAddressDetails=farray_fetch($ResAddressDetails);
            extract($GetAddressDetails);
            
            TEXT_MSG($StuMobNo, rawurlencode($Message));
            //EMAIL_MSG($StuEmailId,$SenderEmail,$SenderName,$Subject,$Message,$Path,$FileName);
        }
        elseif(!in_array($SingleStudId,$ArrStuId))
        {
            $ArrayOfFlags=array_filter(explode("|",$FlagValue));
            $PositionOfElement=array_search($StuPubStatS,$ArrayOfFlags);
            unset($ArrayOfFlags[$PositionOfElement]);
            $FinalFlags="|".implode("|",array_unique($ArrayOfFlags))."|";
            $SqlUpdate="update TabStuPersonal set StuPubStat='$FinalFlags' where StuId='$SingleStudId' limit 1";
        }
        $ResUpdate=fexecute($SqlUpdate);
    }
    ?><script>ajax_combo3("CetPublishDataSave.php","#CetPublishData","#StudentList","",".body_overlay","ShowList");</script><?
    if($ResUpdate)
    {
        new_alert('fa fa-check', 'Success', 'Approval For Publishment Is Done Successfully...!', 'Green', 'close','','','','');
        exit();
    }
    else
    {
        new_alert('fa fa-warning', 'Warning', 'Failed To Approve Publishment...!', 'Red', 'close','','','','');
        exit();
    }
}
?>
<script type="text/javascript">
    $(".chosen").chosen();
</script>
