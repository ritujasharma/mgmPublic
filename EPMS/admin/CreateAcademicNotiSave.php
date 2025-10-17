<?
session_start();
$login_id=$_SESSION['login_id'];
require_once("../shared/shared_files.php");
extract($_POST);
$del_id=$_REQUEST['del_id'];

if($_REQUEST['spcl_value']=='Session')
{
	?><script>
		$(".abc").hide();
	</script><?
	$ArrBlank=["MeetType", "BosFacChId", "AgendaDate", "AgendaTime", "AgendaTitle", "AgendaFile", "AgendaDesc","AgendaVenue"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
}

elseif($_REQUEST['spcl_value']=='MeetType')
{
    ?><script>
		$(".abc").hide();
	</script><?
    $ArrBlank=["BosFacChId", "AgendaDate", "AgendaTime", "AgendaTitle", "AgendaFile", "AgendaDesc","AgendaVenue"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    $condi = " and SnNo='$sel_session' and BosComTyp='3' and BosFacTyp='$MeetType'";
    SelectBosFac($condi,'1','','','form-control input-sm',$disabled,'BosFacChId','ajax_combo3("CreateAcademicNotiSave.php","#AcadNoti","#SaveMsg","",".body_overlay","AdmCommName")',"1","Admission Committee Name");
}
elseif($_REQUEST['spcl_value']=='AdmCommName')
{
    ?><script>
		$(".abc").hide();
        ajax_combo3("CreateAcademicNotiSave.php","#AcadNoti","#AcadNotiAgendaTbl","",".body_overlay","ShowAcadNotiAgenda");
	</script><?
    $ArrBlank=["AgendaDate", "AgendaTime", "AgendaTitle", "AgendaFile", "AgendaDesc","AgendaVenue"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
}
elseif($_REQUEST['spcl_value']=='ShowAcadNotiAgenda')
{
	?><script>$(".abc").hide();</script><?
    if($sel_session!="" and $MeetType!='' and $BosFacChId!='')
	{
        ?><script>$(".abc").show();</script><?
		require("CreateAcadNotiAgendaTbl.php");
    }
}
elseif($_REQUEST['spcl_value']=='SaveAcadNotiAgenda')
{
    $ValidArray=["sel_session", "MeetType", "BosFacChId", "AgendaDate", "AgendaTime", "AgendaTitle", "AgendaDesc","AgendaVenue"];
    foreach($ValidArray as $Element)
    {
        if($$Element=='')
        {
            new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$Element);
		    exit();
        }
    }

    $path="../uploads/".$sel_session.$MeetType.$BosFacChId;
    if(!file_exists($path))
    {
        mkdir($path,0777);
    }

    $DocAgendaFile=$_FILES['AgendaFile']['name'];
    if($DocAgendaFile!="")
    {
        $ext=pathinfo($DocAgendaFile, PATHINFO_EXTENSION);

        if($ext!='')
        {
            $milliseconds = round(microtime(true) * 1000);
            $FileName="ACAD_NOTI_AGENDA_".$milliseconds.".".$ext;
        }
        else
        {
            $FileName='';
        }

        $FileName_Final="../uploads/".$sel_session.$MeetType.$BosFacChId."/".$FileName;
        move_uploaded_file($_FILES['AgendaFile']['tmp_name'], $FileName_Final);

        $AgendaFile=$FileName;
    }
    else
    {
        // $AgendaFile=get_val("SELECT AgendaFile FROM BosFacAgenda WHERE `StuProfId`='$StuProfId' LIMIT 1","StuProfFile");
        // if($StuProfFile=="")
        // {
        //     new_alert('fa fa-warning', 'WARNING', 'Please Upload Profile Picture...!', 'Red', 'close','','','','StuProfFile');
        //     exit();
        // }

        new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','','AgendaFile');
        exit();
    }
    
    $InsBosFacAgenda="insert into BosFacAgenda (`SnNo`,`BosComTyp`, `BosFacTyp`, `BosFacChId`, `AgendaTitle`, `AgendaDesc`, `AgendaVenue`,`AgendaDate`, `AgendaTime`, `AgendaFile`, `AgendaStat`, `EntryStat`, `EntryBy`, `EntryTime`) values ('$sel_session','3','$MeetType', '$BosFacChId', '$AgendaTitle', '$AgendaDesc', '$AgendaVenue', '$AgendaDate', '$AgendaTime', '$AgendaFile', '1', 'E', '$login_id', '$CurrentTime')";
    $ResInsBosFacAgenda=fexecute($InsBosFacAgenda);

    if($ResInsBosFacAgenda)
    {
        $ArrBlank=["AgendaDate", "AgendaTime", "AgendaTitle", "AgendaFile", "AgendaDesc","AgendaVenue"];
        foreach($ArrBlank as $Element)
        {
            ?><script>$("#<?echo $Element;?>").val("");</script><?
        }
        ?><script>ajax_combo3("CreateAcademicNotiSave.php","#AcadNoti","#AcadNotiAgendaTbl","",".body_overlay","ShowAcadNotiAgenda");</script><?
        new_alert('fa fa-check', 'Success', 'Agenda Details Saved Successfully...!', 'Green', 'close','','','','');
        exit();
    }
    else
    {
        new_alert('fa fa-warning', 'Warning', 'Failed To Save Agenda Details...!', 'Red', 'close','','','','');
        exit();
    }
}
elseif($_REQUEST['spcl_value']=='EditAgenda')
{
    $AgendaId=$del_id;
    $SqlBosFacAgenda="select * from BosFacAgenda where AgendaId='$AgendaId' limit 1";
    $ResSqlBosFacAgenda=fexecute($SqlBosFacAgenda);
	$Row=farray_fetch($ResSqlBosFacAgenda);
    extract($Row);
    $AgendaDesc=trim(preg_replace('/\s\s+/', 'ENTER', $AgendaDesc));
    $AgendaVenue=trim(preg_replace('/\s\s+/', 'ENTER', $AgendaVenue));
    $ArrHtmEle=['AgendaTitle', 'AgendaDate', 'AgendaTime', 'AgendaDesc'];
	foreach($ArrHtmEle as $Element)
    {
        ?><script>
            var DisplayText='<?php echo $$Element; ?>';
            var ResultTest = DisplayText.replace(/ENTER/g, "\n");
            $("#<?echo $Element;?>").val(ResultTest);
        </script><?
    }
    ?><script>
        $("#HidAgendaId").val("<? echo $AgendaId; ?>");
		$("#btn_save").val("Update");
		$("#btn_save").attr("onclick", 'return UpdateAgenda()');
	</script><?
}
if($_REQUEST['spcl_value']=='UpdateAcadNoti')
{
    $ValidArray=["AgendaDate", "AgendaTime", "AgendaTitle", "AgendaDesc","AgendaVenue"];
    foreach($ValidArray as $Element)
    {
        if($$Element=='')
        {
            new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$Element);
		    exit();
        }
    }

    $path="../uploads/".$sel_session.$MeetType.$BosFacChId;
    if(!file_exists($path))
    {
        mkdir($path,0777);
    }

    $DocAgendaFile=$_FILES['AgendaFile']['name'];
    if($DocAgendaFile!="")
    {
        $ext=pathinfo($DocAgendaFile, PATHINFO_EXTENSION);

        if($ext!='')
        {
            $milliseconds = round(microtime(true) * 1000);
            $FileName="ACAD_NOTI_AGENDA_".$milliseconds.".".$ext;
        }
        else
        {
            $FileName='';
        }

        $FileName_Final="../uploads/".$sel_session.$MeetType.$BosFacChId."/".$FileName;
        move_uploaded_file($_FILES['AgendaFile']['tmp_name'], $FileName_Final);

        $AgendaFile=$FileName;
    }
    else
    {
        $AgendaFile=get_val("SELECT AgendaFile FROM BosFacAgenda WHERE `AgendaId`='$HidAgendaId' LIMIT 1","AgendaFile");
        if($AgendaFile=="")
        {
            new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','','AgendaFile');
            exit();
        }
    }

    $UpdBosFacAgenda="update BosFacAgenda set AgendaTitle='$AgendaTitle', AgendaDesc='$AgendaDesc', AgendaVenue='$AgendaVenue', AgendaDate='$AgendaDate', AgendaTime='$AgendaTime', AgendaFile='$AgendaFile' where AgendaId='$HidAgendaId' limit 1";
    $ResUpdBosFacAgenda=fexecute($UpdBosFacAgenda);
    
    if($ResUpdBosFacAgenda)
	{
        $ArrBlank=["AgendaDate", "AgendaTime", "AgendaTitle", "AgendaFile", "AgendaDesc", "HidAgendaId"];
		foreach($ArrBlank as $Element)
		{
			?><script>$("#<?echo $Element;?>").val("");</script><?
        }
        ?>
            <script>
                $("#btn_save").val("Save");
                $("#btn_save").attr("onclick", 'return SaveAgenda();');
                ajax_combo3("CreateAcademicNotiSave.php","#AcadNoti","#AcadNotiAgendaTbl","",".body_overlay","ShowAcadNotiAgenda");
            </script>
        <?
        new_alert('fa fa-check', 'SUCCESS', 'Agenda Details Updated Successfully...!', 'green', 'close','','','');
		exit();
    }
    else
	{
		new_alert('fa fa-warning', 'WARNING', 'Unable To Update Agenda Details...!', 'Red', 'close','','','');
		exit();
	}
}

if($_REQUEST['spcl_value']=='DeleteAgenda')
{
	$AgendaId=$del_id;
	$DelBosFacAgenda="update BosFacAgenda set AgendaStat='0' where AgendaId='$AgendaId' limit 1";
	$ResDelBosFacAgenda=fexecute($DelBosFacAgenda);
	if($ResDelBosFacAgenda)
	{
        $ArrBlank=["AgendaDate", "AgendaTime", "AgendaTitle", "AgendaFile", "AgendaDesc","AgendaVenue","HidAgendaId"];
		foreach($ArrBlank as $Element)
		{
			?><script>$("#<?echo $Element;?>").val("");</script><?
        }
		?>
            <script>
                $("#btn_save").val("Save");
                $("#btn_save").attr("onclick", 'return SaveAgenda();');
                ajax_combo3("CreateAcademicNotiSave.php","#AcadNoti","#AcadNotiAgendaTbl","",".body_overlay","ShowAcadNotiAgenda");
            </script>
        <?
        new_alert('fa fa-check', 'SUCCESS', 'Agenda Details Deleted Successfully...!', 'green', 'close','','','');
		exit();
	}
	else
	{
		new_alert('fa fa-warning', 'WARNING', 'Unable To Delete Agenda Details...!', 'Red', 'close','','','');
		exit();
	}
}

if($_REQUEST['spcl_value']=='SendMail')
{
    $AgendaId=$del_id;
    $SqlBosFacAgenda="select * from BosFacAgenda where AgendaId='$AgendaId' limit 1";
    $ResSqlBosFacAgenda=fexecute($SqlBosFacAgenda);
	$RowSqlBosFacAgenda=farray_fetch($ResSqlBosFacAgenda);
    extract($RowSqlBosFacAgenda);

    $BosFacName=get_val("select BosFacName from BosFacChild where BosFacChId='$BosFacChId' limit 1","BosFacName");

    $SqlBosFacMember="select TId, BosFacPosId from BosFacMember where BosFacChId='$BosFacChId' and BosFacMemStat='1'";
    $ResBosFacMember=fexecute($SqlBosFacMember);
    while($RowBosFacMember=farray_fetch($ResBosFacMember))
    {
        extract($RowBosFacMember);
        $SqlTeacherProfile="select EmailId, Mobile from TeacherProfile where TId='$TId' limit 1";
        $ResTeacherProfile=fexecute($SqlTeacherProfile);
        $RowTeacherProfile=farray_fetch($ResTeacherProfile);
        $EmailId=$RowTeacherProfile['EmailId'];
        $Mobile=$RowTeacherProfile['Mobile'];
        // $EmailId="parteakshay2017@gmail.com";
        // $Mobile="9503859809";
        if($EmailId!='')
        {
            //Format Of Email Message...
            $Subject=$AgendaTitle;
            $EmailMessage=
            "Respected Sir / Madam,<br><br>".

            $AgendaDesc."<br><br>".

            "Venue: ".$AgendaVenue."<br>".
            "Date and Time: ".date("d-m-Y", strtotime($AgendaDate))." | ".date('g:i A', strtotime($AgendaTime))."<br><br><br>".

            "From,<br>".
            EMAIL_SENDER.".";

            $Path="../uploads/".$SnNo.$BosFacTyp.$BosFacChId."/".$AgendaFile;

            EMAIL_MSG($EmailId,$SenderEmail,$SenderName,$Subject,$EmailMessage,$Path,$AgendaFile);
        }
        if($Mobile!='')
        {
            //Format Of Text Message...
            $TextMessage=rawurlencode("You have received a new meeting agenda. Please check your e-mail for further details. From: ". MSG_SENDER);

            TEXT_MSG($Mobile, $TextMessage);
        }
    }

    $ArrBlank=["AgendaDate", "AgendaTime", "AgendaTitle", "AgendaFile", "AgendaDesc","AgendaVenue", "HidAgendaId"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    ?>
        <script>
            $("#btn_save").val("Save");
            $("#btn_save").attr("onclick", 'return SaveAgenda();');
            ajax_combo3("CreateAcademicNotiSave.php","#AcadNoti","#AcadNotiAgendaTbl","",".body_overlay","ShowAcadNotiAgenda");
        </script>
    <?
    new_alert('fa fa-check', 'SUCCESS', 'Agenda Details Sent To All Members Successfully...!', 'green', 'close','','','');
    exit();
}
?>