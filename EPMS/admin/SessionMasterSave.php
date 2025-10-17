<style>
.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: fixed;left: 0;top: 0;width: 100%;height: 100%;display: none;}
.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
</style>
<?
require_once("../shared/shared_files.php");
extract($_POST);
session_start();
$LoginId=$_SESSION['login_id'];
$TimeStamp=date('Y-m-d h:i:sa');
$spcl_value=$_GET['spcl_value'];
$id=$_GET['del_id'];

$count=get_val("select SnNo from Sessions order by SnNo desc limit 1","SnNo");
if($_GET['spcl_value']=='Start_year')
{
	if($count!=0)
	{
		$ValidArray=['sessione','session_name','previous_session','status','SnAdmStat'];
	}
	else
	{
		?><script>$("#previous_session").attr("disabled",true);</script><?
		$ValidArray=['sessione','session_name','status'];
	}
    foreach($ValidArray as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_year('End Year','sessione',$sessione,'','','','','','1','ajax_combo3("SessionMasterSave.php","#sessions","#Session_name","",".body_overlay","Session_name")','2001');
}

if($_GET['spcl_value']=='Session_name')
{
	if($count!=0)
	{
		$ValidArray=['session_name','previous_session','status','SnAdmStat'];
	}
	else
	{
		?><script>$("#previous_session").attr("disabled",true);</script><?
		$ValidArray=['session_name','status'];
	}
    foreach($ValidArray as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_session_name("1","","","form-control input-sm","","",'ajax_combo3("SessionMasterSave.php","#sessions","#Prev_Session","",".body_overlay","Prev_Session")');
}

if($_GET['spcl_value']=='Prev_Session')
{
	if($count!=0)
	{
		$ValidArray=['previous_session','status','SnAdmStat'];
	}
	else
	{
		?><script>$("#previous_session").attr("disabled",true);</script><?
		$ValidArray=['status'];
	}
    foreach($ValidArray as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    $Condition=" order by SnSrNo  ";
	$disabled="";
    SelPrevSess("1","","","form-control input-sm",$disabled,$Condition,'ajax_combo3("SessionMasterSave.php","#sessions","#session_status","",".body_overlay","session_status")','Previous Session');
	$disabled="";
}

if($_GET['spcl_value']=='session_status')
{
    $ValidArray=['status','SnAdmStat'];
    foreach($ValidArray as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_session_status("1","","","form-control input-sm",""," where type='status_session' and work_order='1'",'ajax_combo3("SessionMasterSave.php","#sessions","","",".body_overlay","")' );
}

if ($spcl_value=='session_status_edit') {
    select_session_status("","","","form-control input-sm",""," where type='status_session'",'' );
}

if($spcl_value=="BtnSave")
{
    $GetAdmStat=get_val("select SnAdmStat from Sessions where SnAdmStat='1' limit 1","SnAdmStat");
    if($GetAdmStat=='1' and $SnAdmStat=='1')
    {
        new_alert('fa fa-warning', 'WARNING', 'Please Close Admission Status Of Previous Academic Year...!', 'Red', 'close','','','',$Element);
        include("SessionMasterTbl.php");
        exit();
    }

	if($count!=0)
	{
		$ValidArray=['sessionf','sessione','session_name','previous_session','SnAdmStat','status'];
	}
	else
	{
		
		$ValidArray=['sessionf','sessione','session_name','SnAdmStat','status'];
	}

    foreach($ValidArray as $Element)
    {
        if($$Element=='')
        {
            new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$Element);
            exit();
        }
    }

    if ($sessione <= $sessionf) {
        new_alert('fa fa-warning', 'WARNING', 'End Year Must Be Greater Than Start Year', 'Red', 'close','','','');
        exit();
    }
    
    $chk_dup=get_val("select count(*) as cnt from " . TABLE_SESSION . " where SnYear='$session' and SnName='$session_name' limit 1","cnt");
    if($chk_dup=='0')
    {
        if($BackendSession==1){
            $SqlCheckDuplicate="select SnNo as MinSnNo from Sessions where SnNo<0 order by SnNo desc limit 1";
            $ResCheckDuplicate=fexecute($SqlCheckDuplicate);
            $GetCheckDuplicate=farray_fetch($ResCheckDuplicate);
            extract($GetCheckDuplicate);
            if($MinSnNo==''){
                $SnNo=-1000;
            }elseif($MinSnNo!=''){
                $SnNo=$MinSnNo+1;
            }

            $sql_insert="INSERT INTO ". TABLE_SESSION."(SnNo, SnYear, SnName, SnSrNo, SnDefault, SnStatus, SnAdmStat) VALUES ('$SnNo','$session','$session_name','$SnNo','','O','0')"; 
            $res_insert=fexecute($sql_insert);
        }
        else{
            $SnSrNo=GetSnSrNo($previous_session)+1;
            $sql_insert="INSERT INTO ". TABLE_SESSION."(SnYear, SnName, SnSrNo, SnDefault, SnStatus, SnAdmStat) VALUES ('$session','$session_name','$SnSrNo','','$status','$SnAdmStat')"; 
            $res_insert=fexecute($sql_insert);
        }

		$LastInsId = $conn->insert_id;
        if($res_insert)
        {
			$CrntSnNo=GetSnNo($SnSrNo);
            $SqlCoColleges="select * from cocolleges where SnNo='$previous_session'";
            $ResCoColleges=fexecute($SqlCoColleges);
            while($Data=farray_fetch($ResCoColleges))
            {
                extract($Data);
                $CrentSnSrNo=GetSnSrNo($CrntSnNo);
                $ChkDupli=get_val("select id From cocolleges where SnNo='$CrntSnNo' and CfCgId='$CfCgId' and CfCoId='$CfCoId' and CfBrId='$CfBrId' and CfLevelId='$CfLevelId' and EntryStat='1'","id");
                if(empty($ChkDupli))
                {
                    $InsCoColleges="insert into cocolleges (`SnNo`, `SnSrNo`,`CCgCode`, `CfCgId`, `CCoCode`, `CfCoId`, `Intake`,`CfIntkLvl`,`CfBrId`,`CfLevelId`,`RecIntake`,`PermIntake`,`YearOfEst`,`EntryStat`,`EntryBy`,`EntryTime`) values ('$CrntSnNo','$CrentSnSrNo','$CCgCode','$CfCgId','$CCoCode','$CfCoId','$Intake','$CfIntkLvl','$CfBrId','$CfLevelId','$RecIntake','$PermIntake','$YearOfEst','1','$login_id','$TimeStamp')";//die();
                    $ResIns=fexecute($InsCoColleges);
                }
               
            }
            
            new_alert('fa fa-check', 'SUCCESS', 'Session Details Added Successfully...!', 'Green', 'close','','','');
            foreach($ValidArray as $Element)
		    {
				?><script>$("#previous_session").attr("disabled",false);</script><?
		        ?><script>$("#<?echo $Element;?>").val("");</script><?
		    }
            ?><script>$("#BackendSession").prop("checked", false);</script><?
        }
        else
        {
            new_alert('fa fa-warning', 'WARNING', 'Unable To Add Session Details. Try again...!', 'Red', 'close','','','');
        }
    }
    else
    {
        new_alert('fa fa-warning', 'WARNING', 'Duplicate Session Found...!', 'Red', 'close','','','');
    }
    include("SessionMasterTbl.php");
}

if ($spcl_value=="EditSession") 
{
    $sql_edit="select * from " . TABLE_SESSION . " where SnNo='$id'";
    $res_edit=fexecute($sql_edit);
    $data=farray_fetch($res_edit);
    extract($data);
    $sessionf=substr($SnYear,0,4);
    $sessione=substr($SnYear,5,4);
    $SnSrNo=$SnSrNo-1;
    $SnSrNo=GetSnNo($SnSrNo);
    $SnStatus="C";
   ?>
    <script>
    $("#sessionf").val("<? echo $sessionf; ?>");
    $("#sessione").val("<? echo $sessione; ?>");
    $("#session_name").val("<? echo $SnName; ?>");
    $("#SnAdmStat").val("<? echo $SnAdmStat; ?>");
    $("#status").val("<? echo $SnStatus; ?>");
    $("#previous_session").val("<? echo $SnSrNo; ?>");
    $("#previous_session").attr("disabled", true);
    $("#sessionf").attr("disabled", true);
    $("#sessione").attr("disabled", true);
    $("#session_name").attr("disabled", true);
    $("#btn_save").val("Update");
    $('#btn_save').attr('onclick','return ajax_combo3("SessionMasterSave.php","#sessions","#ShowList","",".body_overlay","UpSession","<? echo $SnNo;?>");');
    </script><?
    include("SessionMasterTbl.php");
    exit();
    
}
if ($spcl_value=="UpSession") 
{
    $GetAdmStat=get_val("select SnAdmStat from Sessions where SnAdmStat='1' and SnNo!='$id' limit 1","SnAdmStat");
    if($GetAdmStat=='1' and $SnAdmStat=='1')
    {
        new_alert('fa fa-warning', 'WARNING', 'Please Close Admission Status Of Previous Academic Year...!', 'Red', 'close','','','',$Element);
        include("SessionMasterTbl.php");
        exit();
    }

    if($SnAdmStat=='1' and $status!='O')
    {
        new_alert('fa fa-warning', 'WARNING', 'If Admission Status Is Open Then Academic Year Status Should Be Open...!', 'Red', 'close','','','',$Element);
        include("SessionMasterTbl.php");
        exit();
    }

    if($status==''){ $status='C'; }
    $sql_update="update ". TABLE_SESSION." set SnStatus='$status', SnAdmStat='$SnAdmStat' where SnNo='$id' ";
    $res_update=fexecute($sql_update);
    if($res_update)
    {
		new_alert('fa fa-check', 'SUCCESS', 'Session Updated Successfully...!', 'Green', 'close','SessionMaster.php','','');
        include("SessionMasterTbl.php");
        exit();
    }
    
}
if ($spcl_value=="DeleteSession") 
{
    $sql_del="DELETE FROM `Sessions` WHERE SnNo='$id'";   
    $res_del=fexecute($sql_del);
    if($res_del)
    {
        $SqlCoColleges="Delete from cocolleges where SnNo='$id'";
        $ResCoColleges=fexecute($SqlCoColleges);
    	new_alert('fa fa-warning', 'WARNING', 'Record Deleted Successfully...!', 'Red', 'close','','','');
    	include 'SessionMasterTbl.php';
        exit();
    }
}
?>