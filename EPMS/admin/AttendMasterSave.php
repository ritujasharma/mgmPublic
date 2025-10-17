<?
require_once("../shared/shared_files.php");
extract($_POST);
session_start();
$login_id=$_SESSION['login_id'];

if($_GET['spcl_value']=='cts_atnd_level')
{
    $ValidArray=['sel_session','ExmId','sel_faculty','sel_course','sel_branch','EmId'];
    foreach($ValidArray as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    ?><script>$(".abc").hide();</script><?
    select_session("1","","","","form-control input-sm",$disabled,'ajax_combo3("AttendMasterSave.php","#AttendMaster","#td_esession","",".body_overlay","cts_session")');
}

if($_GET['spcl_value']=='cts_session')
{
    $ValidArray=['ExmId','sel_faculty','sel_course','sel_branch','EmId'];
    foreach($ValidArray as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    ?><script>$(".abc").hide();</script><?
    select_exm_def("1",$required,$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("AttendMasterSave.php","#AttendMaster","#td_faculty","",".body_overlay","cts_esession")');
}

if($_GET['spcl_value']=='cts_esession')
{
    $ValidArray=['sel_faculty','sel_course','sel_branch','EmId'];
    foreach($ValidArray as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    ?><script>$(".abc").hide();</script><?
    select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("AttendMasterSave.php","#AttendMaster","#td_course","",".body_overlay","cts_faculty")');
}

if($_GET['spcl_value']=='cts_faculty')
{
    $ValidArray=['sel_course','sel_branch','EmId'];
    foreach($ValidArray as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    ?><script>$(".abc").hide();</script><?
    select_course("","1","0","","form-control input-sm",$disabled,'ajax_combo3("AttendMasterSave.php","#AttendMaster","#td_branch","",".body_overlay","cts_course")');
}

if($_GET['spcl_value']=='cts_course')
{
    $ValidArray=['sel_branch','EmId'];
    foreach($ValidArray as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    ?><script>$(".abc").hide();</script><?
    select_branch("1","0","","form-control input-sm",$disabled,'','ajax_combo3("AttendMasterSave.php","#AttendMaster","#td_exam","",".body_overlay","cts_branch")');
}

if($_GET['spcl_value']=='cts_branch')
{
    $ValidArray=['EmId'];
    foreach($ValidArray as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    ?><script>$(".abc").hide();</script><?
    select_exam("1","0","","form-control input-sm",$disabled,'','ajax_combo3("AttendMasterSave.php","#AttendMaster","#ShowTbl","",".body_overlay","ShowTbl")');
}

if($_GET['spcl_value']=='ShowTbl')
{
    ?><script>$(".abc").show();</script><?
    include("AttendMasterTbl.php");
}

if($_GET['spcl_value']=='SaveAttendance')
{
    
    $HidEsId=$_POST['HidEsId'];
    foreach($HidEsId as $EsId)
    {
        $SubAttend=$_POST['SUB_'.$EsId];
        $ThAttend=$_POST['TH_'.$EsId];
        $PrAttend=$_POST['PR_'.$EsId];
        $IntAsses=$_POST['IA_'.$EsId];
        $IntPrAsses=$_POST['IA_PR_'.$EsId];
        $IntThAsses=$_POST['IA_TH_'.$EsId];
        if($ThAttend > 100 or $PrAttend > 100 or $IntAsses > 100 or $IntPrAsses>100 or $IntThAsses>100)
        {
            new_alert('fa fa-check', 'WARNING', 'Attenndance / Internal Assessment Criteria Should Be Less Than 100%...!', 'Red', 'close');
            include("AttendMasterTbl.php");
		    exit();
        }
    }
    
    $SqlDel="update CtAttendMaster set AssesCrit=concat('X',AssesCrit,'X'), EmId=concat('-11',EmId) where SnNo='$sel_session' and ExmId='$ExmId' and EmId='$EmId'";
    $ResDel=fexecute($SqlDel);
    $ValidArray=['sel_session','ExmId','sel_faculty','sel_course','sel_branch','EmId'];
    foreach($ValidArray as $Element)
    {
        if($$Element=='')
        {
            new_alert('fa fa-check', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$Element);
		    exit();
        }
    }

    foreach($HidEsId as $EsId)
    {
        $SubAttend=$_POST['SUB_'.$EsId];
        $ThAttend=$_POST['TH_'.$EsId];
        $PrAttend=$_POST['PR_'.$EsId];
        $IntAsses=$_POST['IA_'.$EsId];
        $IntPrAsses=$_POST['IA_PR_'.$EsId];
        $IntThAsses=$_POST['IA_TH_'.$EsId];

        $SnSrNo=GetSnSrNo($sel_session);
	    $ExmSrNo=GetExmSrNo($ExmId);

        if($AtndLevel=='2')
        {
            $SqlAttend0="insert into CtAttendMaster (`SnNo`, `SnSrNo`, `ExmId`, `ExmSrNo`, `EmId`, `EsId`, `AssesCrit`, `AssesVal`, `DefBy`, `DefTime`, `CritLevel`) values ('$sel_session', '$SnSrNo', '$ExmId', '$ExmSrNo', '$EmId', '$EsId', 'SUB', '$SubAttend', '$login_id', '$CurrentTime', '$AtndLevel')";
            $ResAttend0=fexecute($SqlAttend0);
            $SqlAttend3="insert into CtAttendMaster (`SnNo`, `SnSrNo`, `ExmId`, `ExmSrNo`, `EmId`, `EsId`, `AssesCrit`, `AssesVal`, `DefBy`, `DefTime`, `CritLevel`) values ('$sel_session', '$SnSrNo', '$ExmId', '$ExmSrNo', '$EmId', '$EsId', 'IA', '$IntAsses', '$login_id', '$CurrentTime', '$AtndLevel')";
            $ResAttend3=fexecute($SqlAttend3);
        }
        elseif($AtndLevel=='3')
        {
            $SqlAttend1="insert into CtAttendMaster (`SnNo`, `SnSrNo`, `ExmId`, `ExmSrNo`, `EmId`, `EsId`, `AssesCrit`, `AssesVal`, `DefBy`, `DefTime`, `CritLevel`) values ('$sel_session', '$SnSrNo', '$ExmId', '$ExmSrNo', '$EmId', '$EsId', 'TH', '$ThAttend', '$login_id', '$CurrentTime', '$AtndLevel')";
            $ResAttend1=fexecute($SqlAttend1);
            $SqlAttend2="insert into CtAttendMaster (`SnNo`, `SnSrNo`, `ExmId`, `ExmSrNo`, `EmId`, `EsId`, `AssesCrit`, `AssesVal`, `DefBy`, `DefTime`, `CritLevel`) values ('$sel_session', '$SnSrNo', '$ExmId', '$ExmSrNo', '$EmId', '$EsId', 'PR', '$PrAttend', '$login_id', '$CurrentTime', '$AtndLevel')";    
            $ResAttend2=fexecute($SqlAttend2);
            $SqlAttend3="insert into CtAttendMaster (`SnNo`, `SnSrNo`, `ExmId`, `ExmSrNo`, `EmId`, `EsId`, `AssesCrit`, `AssesVal`, `DefBy`, `DefTime`, `CritLevel`) values ('$sel_session', '$SnSrNo', '$ExmId', '$ExmSrNo', '$EmId', '$EsId', 'IA', '$IntAsses', '$login_id', '$CurrentTime', '$AtndLevel')";
            $ResAttend3=fexecute($SqlAttend3);
        }
        elseif($AtndLevel=='5')
        {
            $SqlAttend0="insert into CtAttendMaster (`SnNo`, `SnSrNo`, `ExmId`, `ExmSrNo`, `EmId`, `EsId`, `AssesCrit`, `AssesVal`, `DefBy`, `DefTime`, `CritLevel`) values ('$sel_session', '$SnSrNo', '$ExmId', '$ExmSrNo', '$EmId', '$EsId', 'SUB', '$SubAttend', '$login_id', '$CurrentTime', '$AtndLevel')";
            $ResAttend0=fexecute($SqlAttend0);
            $SqlAttend4="insert into CtAttendMaster (`SnNo`, `SnSrNo`, `ExmId`, `ExmSrNo`, `EmId`, `EsId`, `AssesCrit`, `AssesVal`, `DefBy`, `DefTime`, `CritLevel`) values ('$sel_session', '$SnSrNo', '$ExmId', '$ExmSrNo', '$EmId', '$EsId', 'IA-TH', '$IntThAsses', '$login_id', '$CurrentTime', '$AtndLevel')";
            $ResAttend4=fexecute($SqlAttend4);
            $SqlAttend5="insert into CtAttendMaster (`SnNo`, `SnSrNo`, `ExmId`, `ExmSrNo`, `EmId`, `EsId`, `AssesCrit`, `AssesVal`, `DefBy`, `DefTime`, `CritLevel`) values ('$sel_session', '$SnSrNo', '$ExmId', '$ExmSrNo', '$EmId', '$EsId', 'IA-PR', '$IntPrAsses', '$login_id', '$CurrentTime', '$AtndLevel')";
            $ResAttend5=fexecute($SqlAttend5);
        }
        elseif($AtndLevel=='4')
        {
            $SqlAttend1="insert into CtAttendMaster (`SnNo`, `SnSrNo`, `ExmId`, `ExmSrNo`, `EmId`, `EsId`, `AssesCrit`, `AssesVal`, `DefBy`, `DefTime`, `CritLevel`) values ('$sel_session', '$SnSrNo', '$ExmId', '$ExmSrNo', '$EmId', '$EsId', 'TH', '$ThAttend', '$login_id', '$CurrentTime', '$AtndLevel')";
            $ResAttend1=fexecute($SqlAttend1);
            $SqlAttend2="insert into CtAttendMaster (`SnNo`, `SnSrNo`, `ExmId`, `ExmSrNo`, `EmId`, `EsId`, `AssesCrit`, `AssesVal`, `DefBy`, `DefTime`, `CritLevel`) values ('$sel_session', '$SnSrNo', '$ExmId', '$ExmSrNo', '$EmId', '$EsId', 'PR', '$PrAttend', '$login_id', '$CurrentTime', '$AtndLevel')";    
            $ResAttend2=fexecute($SqlAttend2);
            $SqlAttend4="insert into CtAttendMaster (`SnNo`, `SnSrNo`, `ExmId`, `ExmSrNo`, `EmId`, `EsId`, `AssesCrit`, `AssesVal`, `DefBy`, `DefTime`, `CritLevel`) values ('$sel_session', '$SnSrNo', '$ExmId', '$ExmSrNo', '$EmId', '$EsId', 'IA-TH', '$IntThAsses', '$login_id', '$CurrentTime', '$AtndLevel')";
            $ResAttend4=fexecute($SqlAttend4);
            $SqlAttend5="insert into CtAttendMaster (`SnNo`, `SnSrNo`, `ExmId`, `ExmSrNo`, `EmId`, `EsId`, `AssesCrit`, `AssesVal`, `DefBy`, `DefTime`, `CritLevel`) values ('$sel_session', '$SnSrNo', '$ExmId', '$ExmSrNo', '$EmId', '$EsId', 'IA-PR', '$IntPrAsses', '$login_id', '$CurrentTime', '$AtndLevel')";
            $ResAttend5=fexecute($SqlAttend5);
        }
        elseif($AtndLevel=='6')
        {
            $SqlAttend0="insert into CtAttendMaster (`SnNo`, `SnSrNo`, `ExmId`, `ExmSrNo`, `EmId`, `EsId`, `AssesCrit`, `AssesVal`, `DefBy`, `DefTime`, `CritLevel`) values ('$sel_session', '$SnSrNo', '$ExmId', '$ExmSrNo', '$EmId', '$EsId', 'SUB', '$SubAttend', '$login_id', '$CurrentTime', '$AtndLevel')";
            $ResAttend0=fexecute($SqlAttend0);
            $SqlAttend4="insert into CtAttendMaster (`SnNo`, `SnSrNo`, `ExmId`, `ExmSrNo`, `EmId`, `EsId`, `AssesCrit`, `AssesVal`, `DefBy`, `DefTime`, `CritLevel`) values ('$sel_session', '$SnSrNo', '$ExmId', '$ExmSrNo', '$EmId', '$EsId', 'IA-TH', '$IntThAsses', '$login_id', '$CurrentTime', '$AtndLevel')";
            $ResAttend4=fexecute($SqlAttend4);
            $SqlAttend5="insert into CtAttendMaster (`SnNo`, `SnSrNo`, `ExmId`, `ExmSrNo`, `EmId`, `EsId`, `AssesCrit`, `AssesVal`, `DefBy`, `DefTime`, `CritLevel`) values ('$sel_session', '$SnSrNo', '$ExmId', '$ExmSrNo', '$EmId', '$EsId', 'IA-PR', '$IntPrAsses', '$login_id', '$CurrentTime', '$AtndLevel')";
            $ResAttend5=fexecute($SqlAttend5);
            $SqlAttend3="insert into CtAttendMaster (`SnNo`, `SnSrNo`, `ExmId`, `ExmSrNo`, `EmId`, `EsId`, `AssesCrit`, `AssesVal`, `DefBy`, `DefTime`, `CritLevel`) values ('$sel_session', '$SnSrNo', '$ExmId', '$ExmSrNo', '$EmId', '$EsId', 'IA', '$IntAsses', '$login_id', '$CurrentTime', '$AtndLevel')";
            $ResAttend3=fexecute($SqlAttend3);
        }
        elseif($AtndLevel=='7')
        {
            $SqlAttend1="insert into CtAttendMaster (`SnNo`, `SnSrNo`, `ExmId`, `ExmSrNo`, `EmId`, `EsId`, `AssesCrit`, `AssesVal`, `DefBy`, `DefTime`, `CritLevel`) values ('$sel_session', '$SnSrNo', '$ExmId', '$ExmSrNo', '$EmId', '$EsId', 'TH', '$ThAttend', '$login_id', '$CurrentTime', '$AtndLevel')";
            $ResAttend1=fexecute($SqlAttend1);
            $SqlAttend2="insert into CtAttendMaster (`SnNo`, `SnSrNo`, `ExmId`, `ExmSrNo`, `EmId`, `EsId`, `AssesCrit`, `AssesVal`, `DefBy`, `DefTime`, `CritLevel`) values ('$sel_session', '$SnSrNo', '$ExmId', '$ExmSrNo', '$EmId', '$EsId', 'PR', '$PrAttend', '$login_id', '$CurrentTime', '$AtndLevel')";    
            $ResAttend2=fexecute($SqlAttend2);
            $SqlAttend4="insert into CtAttendMaster (`SnNo`, `SnSrNo`, `ExmId`, `ExmSrNo`, `EmId`, `EsId`, `AssesCrit`, `AssesVal`, `DefBy`, `DefTime`, `CritLevel`) values ('$sel_session', '$SnSrNo', '$ExmId', '$ExmSrNo', '$EmId', '$EsId', 'IA-TH', '$IntThAsses', '$login_id', '$CurrentTime', '$AtndLevel')";
            $ResAttend4=fexecute($SqlAttend4);
            $SqlAttend5="insert into CtAttendMaster (`SnNo`, `SnSrNo`, `ExmId`, `ExmSrNo`, `EmId`, `EsId`, `AssesCrit`, `AssesVal`, `DefBy`, `DefTime`, `CritLevel`) values ('$sel_session', '$SnSrNo', '$ExmId', '$ExmSrNo', '$EmId', '$EsId', 'IA-PR', '$IntPrAsses', '$login_id', '$CurrentTime', '$AtndLevel')";
            $ResAttend5=fexecute($SqlAttend5);
            $SqlAttend3="insert into CtAttendMaster (`SnNo`, `SnSrNo`, `ExmId`, `ExmSrNo`, `EmId`, `EsId`, `AssesCrit`, `AssesVal`, `DefBy`, `DefTime`, `CritLevel`) values ('$sel_session', '$SnSrNo', '$ExmId', '$ExmSrNo', '$EmId', '$EsId', 'IA', '$IntAsses', '$login_id', '$CurrentTime', '$AtndLevel')";
            $ResAttend3=fexecute($SqlAttend3);
        } 
    }
    
    include("AttendMasterTbl.php");
    if($ResAttend0 or $ResAttend1 or $ResAttend2 or $ResAttend3)
    {
        new_alert('fa fa-check', 'SUCCESS', 'Attendance / Internal Assesment Criteria Saved Successfully...!', 'Green', 'close');
		exit();
    }
    else {
        new_alert('fa fa-warning', 'WARNING', 'Failed To Save Attendance / Internal Assesment Criteria...!', 'Red', 'close');
		exit();
    }

    ?>
    <script type="text/javascript">
        $('#punish').val('');
    </script>
    <?
}
?>