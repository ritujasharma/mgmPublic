<?
session_start();
$login_id=$_SESSION['login_id'];
require_once("../shared/shared_files.php");
extract($_POST);
$del_id=$_REQUEST['del_id'];

if($_REQUEST['spcl_value']=='Session')
{
	$ArrBlank=["sel_faculty","sel_college","MeetType","LicChId","AgendaDate","AgendaTime","AgendaTitle","AgendaTime","AgendaTitle","AgendaFile","AgendaDesc","AgendaVenue"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
}

if($_REQUEST['spcl_value']=='Faculty')
{
	$ArrBlank=["sel_college","MeetType","LicChId","AgendaDate","AgendaTime","AgendaTitle","AgendaTime","AgendaTitle","AgendaFile","AgendaDesc","AgendaVenue"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_college("1","","","form-control input-sm",$disabled," where CfFcId='$sel_faculty' and  CfCgAffTo='1' and CfCgAffStat='CA'");
}

if($_REQUEST['spcl_value']=='College')
{
	$ArrBlank=["MeetType","LicChId","AgendaDate","AgendaTime","AgendaTitle","AgendaTime","AgendaTitle","AgendaFile","AgendaDesc","AgendaVenue"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
}

if($_REQUEST['spcl_value']=='MeetType')
{
	$ArrBlank=["LicChId","AgendaDate","AgendaTime","AgendaTitle","AgendaTime","AgendaTitle","AgendaFile","AgendaDesc","AgendaVenue"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
   	SelectLic("  and SnNo='$sel_session' and FacId ='$sel_faculty' and CgId='$sel_college' and LicTyp='$MeetType'","1","","","form-control input-sm",$disabled,"LicChId",'ajax_combo3("CreateLicAgendaSave.php", "#LicAgenda","#SaveMsg", "", ".body_overlay","LicName")');
}

if($_REQUEST['spcl_value']=='LicName')
{
   $ArrBlank=["AgendaDate","AgendaTime","AgendaTitle","AgendaTime","AgendaTitle","AgendaFile","AgendaDesc","AgendaVenue"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    } 
    ?><script>
        $(".abc").hide();
        ajax_combo3("CreateLicAgendaSave.php","#LicAgenda","#LicAgendaTbl","",".body_overlay","ShowLicAgenda");
    </script><?
}

if($_REQUEST['spcl_value']=='SaveLicAgenda')
{
    $ValidArray=["sel_session","sel_faculty","sel_college", "MeetType", "LicChId", "AgendaDate", "AgendaTime", "AgendaTitle", "AgendaDesc", "AgendaVenue"];
    foreach($ValidArray as $Element)
    {
        if($$Element=='')
        {
            new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$Element);
            exit();
        }
    }
    echo $path="../uploads/LIC/".$sel_session.$sel_faculty.$sel_college.$MeetType.$LicChId;
   
    if(!file_exists($path))
    {
        mkdir($path,0777);
    }

    $InsLicAgenda="insert into LicAgenda (`SnNo`, `LicTyp`, `LicChId`, `AgendaTitle`, `AgendaDesc`, `AgendaVenue`, `AgendaDate`, `AgendaTime`, `AgendaFile`, `AgendaStat`, `EntryStat`, `EntryBy`, `EntryTime`) values ('$sel_session', '$MeetType', '$LicChId', '$AgendaTitle', '$AgendaDesc', '$AgendaVenue', '$AgendaDate', '$AgendaTime', '$AgendaFile', '1', 'E', '$login_id', '$CurrentTime')";
    $ResInsLicAgenda=fexecute($InsLicAgenda);

    if($ResInsLicAgenda)
    {
        $ArrBlank=["AgendaDate", "AgendaTime", "AgendaTitle", "AgendaFile", "AgendaDesc", "AgendaVenue"];
        foreach($ArrBlank as $Element)
        {
            ?><script>$("#<?echo $Element;?>").val("");</script><?
        }
        ?><script>ajax_combo3("CreateLicAgendaSave.php","#LicAgenda","#LicAgendaTbl","",".body_overlay","ShowLicAgenda");</script><?
        new_alert('fa fa-check', 'Success', 'Agenda Details Saved Successfully...!', 'Green', 'close','','','','');
        exit();
    }
    else
    {
        new_alert('fa fa-warning', 'Warning', 'Failed To Save Agenda Details...!', 'Red', 'close','','','','');
        exit();
    }
}

if($_REQUEST['spcl_value']=='ShowLicAgenda')
{
    ?><script>$(".abc").hide();</script><?
    //if($sel_session!="" and $MeetType!='' and $LicChId!='')
    {
        ?><script>$(".abc").show();</script><?
        require("CreateLicAgendaTbl.php");
    }
}

if($_REQUEST['spcl_value']=='EditLicAgenda')
{
    $AgendaId = $del_id;
    $SqlLicAgenda="select * from LicAgenda where AgendaId='$AgendaId' limit 1";
    $ResSqlLicAgenda=fexecute($SqlLicAgenda);
    $Row=farray_fetch($ResSqlLicAgenda);
    extract($Row);
    $AgendaDesc=trim(preg_replace('/\s\s+/', 'ENTER', $AgendaDesc));
    $AgendaVenue=trim(preg_replace('/\s\s+/', 'ENTER', $AgendaVenue));
    $ArrHtmEle=['AgendaTitle', 'AgendaDate', 'AgendaTime', 'AgendaDesc', 'AgendaVenue'];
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

if($_REQUEST['spcl_value']=='UpdateLicAgenda')
{
    $ValidArray=["AgendaDate", "AgendaTime", "AgendaTitle", "AgendaDesc", "AgendaVenue"];
    foreach($ValidArray as $Element)
    {
        if($$Element=='')
        {
            new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$Element);
            exit();
        }
    }

    $path="../uploads/LIC/".$sel_session.$MeetType.$LicChId;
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
            $FileName="AGENDA_".$milliseconds.".".$ext;
        }
        else
        {
            $FileName='';
        }

        $FileName_Final="../uploads/LIC/".$sel_session.$MeetType.$LicChId."/".$FileName;
        move_uploaded_file($_FILES['AgendaFile']['tmp_name'], $FileName_Final);

        $AgendaFile=$FileName;
    }
    else
    {
        $AgendaFile=get_val("SELECT AgendaFile FROM LicAgenda WHERE `AgendaId`='$HidAgendaId' LIMIT 1","AgendaFile");
        if($AgendaFile=="")
        {
            new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','','AgendaFile');
            exit();
        }
    }

    $UpdLicAgenda="update LicAgenda set AgendaTitle='$AgendaTitle', AgendaDesc='$AgendaDesc', AgendaVenue='$AgendaVenue', AgendaDate='$AgendaDate', AgendaTime='$AgendaTime', AgendaFile='$AgendaFile' where AgendaId='$HidAgendaId' limit 1";
    $ResUpdLicAgenda=fexecute($UpdLicAgenda);
    
    if($ResUpdLicAgenda)
    {
        $ArrBlank=["AgendaDate", "AgendaTime", "AgendaTitle", "AgendaFile", "AgendaDesc", "AgendaVenue", "HidAgendaId"];
        foreach($ArrBlank as $Element)
        {
            ?><script>$("#<?echo $Element;?>").val("");</script><?
        }
        ?>
            <script>
                $("#btn_save").val("Save");
                $("#btn_save").attr("onclick", 'return SaveAgenda();');
                ajax_combo3("CreateLicAgendaSave.php","#LicAgenda","#LicAgendaTbl","",".body_overlay","ShowLicAgenda");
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


if($_REQUEST['spcl_value']=='DeleteLicAgenda')
{
    $AgendaId=$del_id;
    $DelLicAgenda="update LicAgenda set AgendaStat='0' where AgendaId='$AgendaId' limit 1";
    $ResDelLicAgenda=fexecute($DelLicAgenda);
    if($ResDelLicAgenda)
    {
        $ArrBlank=["AgendaDate", "AgendaTime", "AgendaTitle", "AgendaFile", "AgendaDesc", "AgendaVenue", "HidAgendaId"];
        foreach($ArrBlank as $Element)
        {
            ?><script>$("#<?echo $Element;?>").val("");</script><?
        }
        ?>
            <script>
                $("#btn_save").val("Save");
                $("#btn_save").attr("onclick", 'return SaveAgenda();');
                ajax_combo3("CreateLicAgendaSave.php","#LicAgenda","#LicAgendaTbl","",".body_overlay","ShowLicAgenda");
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
    $SqlLicAgenda="select * from LicAgenda where AgendaId='$AgendaId' limit 1";
    $ResSqlLicAgenda=fexecute($SqlLicAgenda);
    $RowSqlLicAgenda=farray_fetch($ResSqlLicAgenda);
    extract($RowSqlLicAgenda);

    $LicName=get_val("select LicName from LicChild where LicChId='$LicChId' limit 1","LicName");

    $SqlLicMember="select TId, LicMemPosId from LicMember where LicChId='$LicChId' and LicMemStat='1'";
    $ResLicMember=fexecute($SqlLicMember);
    while($RowLicMember=farray_fetch($ResLicMember))
    {
        extract($RowLicMember);
        $SqlTeacherProfile="select EmailId, Mobile from TeacherProfile where TId='$TId' limit 1";
        $ResTeacherProfile=fexecute($SqlTeacherProfile);
        $RowTeacherProfile=farray_fetch($ResTeacherProfile);
        ///$EmailId=$RowTeacherProfile['EmailId'];
        ///$Mobile=$RowTeacherProfile['Mobile'];
        $EmailId="banerupali2919@gmail.com";
        ///$Mobile="9503859809";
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

            $Path="../uploads/".$SnNo.$LicTyp.$LicChId."/".$AgendaFile;

            EMAIL_MSG($EmailId,$SenderEmail,$SenderName,$Subject,$EmailMessage,$Path,$AgendaFile);
        }
        if($Mobile!='')
        {
            //Format Of Text Message...
            $TextMessage=rawurlencode("You have received a new meeting agenda. Please check your e-mail for further details. From: ". MSG_SENDER);

            TEXT_MSG($Mobile, $TextMessage);
        }
    }

    $ArrBlank=["AgendaDate", "AgendaTime", "AgendaTitle", "AgendaFile", "AgendaDesc", "AgendaVenue", "HidAgendaId"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    ?>
        <script>
            $("#btn_save").val("Save");
            $("#btn_save").attr("onclick", 'return SaveAgenda();');
            ajax_combo3("CreateLicAgendaSave.php","#LicAgenda","#LicAgendaTbl","",".body_overlay","ShowLicAgenda");
        </script>
    <?
    new_alert('fa fa-check', 'SUCCESS', 'Agenda Details Sent To All Members Successfully...!', 'green', 'close','','','');
    exit();
}
?>