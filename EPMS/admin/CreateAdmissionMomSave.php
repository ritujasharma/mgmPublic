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
	$ArrBlank=["MeetType", "BosFacChId", "AgendaId"];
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
    $ArrBlank=["BosFacChId", "AgendaId"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    $condition=" and SnNo='$sel_session' and BosComTyp='3' and BosFacTyp='$MeetType'";
    SelectBosFac($condition,'1','','','form-control input-sm',$disabled,'BosFacChId','ajax_combo3("CreateAdmissionMomSave.php","#AdmissionMom","#DivAgenda","",".body_overlay","AdmCommName")',"1","Admission Committee Name");
    $condition="";
}
elseif($_REQUEST['spcl_value']=='AdmCommName')
{
    ?><script>
		$(".abc").hide();
	</script><?
    $ArrBlank=["AgendaId"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }

    $condition=" and SnNo='$sel_session' and BosComTyp='3' and BosFacTyp='$MeetType' and BosFacChId='$BosFacChId'";
    SelectBosFacAgenda($condition,"1",$required,$size,"form-control input-sm",$disabled,"AgendaId",'ajax_combo3("CreateAdmissionMomSave.php","#AdmissionMom","#ShowList","",".body_overlay","ShowList")',"1","Agenda Name");
    $condition="";
}
elseif($_REQUEST['spcl_value']=='Save')
{
    $ValidArray=["sel_session", "MeetType", "BosFacChId", "AgendaId", "MomDate"];
    foreach($ValidArray as $Element)
    {
        if($$Element=='')
        {
            new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!'.$Element, 'Red', 'close','','','',$Element);
		    exit();
        }
    }

    $ChkMomId=get_val("select MomId from BosFacMomMaster where AgendaId='$AgendaId' and MomDate='$MomDate' and MomStat='1' and EntryStat='E' limit 1","MomId");
    if($ChkMomId!='')
    {
        new_alert('fa fa-warning', 'WARNING', 'MoM Details Already Exists...!', 'Red', 'close','','','');
        exit();
    }

    $path="../uploads/MoM_".$sel_session.$MeetType.$BosFacChId.$AgendaId;
    if(!file_exists($path))
    {
        mkdir($path,0777);
    }
    $path1="../uploads/MoM_".$sel_session.$MeetType.$BosFacChId.$AgendaId."/".$MomDate;
    if(!file_exists($path1))
    {
        mkdir($path1,0777);
    }

    $ArrMomFiles=$_FILES['MomFiles']['name'];
    if(!empty($ArrMomFiles))
    {
        $StrMomFile="|";
        foreach($ArrMomFiles as $Key => $SingleFile)
        {
            if($SingleFile!="")
            {
                $ext=pathinfo($SingleFile, PATHINFO_EXTENSION);
    
                if($ext!='')
                {
                    $milliseconds = round(microtime(true) * 1000);
                    $FileName=$milliseconds.$Key.".".$ext;
                }
                else
                {
                    $FileName='';
                }
    
                $FileName_Final="../uploads/MoM_".$sel_session.$MeetType.$BosFacChId.$AgendaId."/".$MomDate."/".$FileName;
                move_uploaded_file($_FILES['MomFiles']['tmp_name'][$Key], $FileName_Final);
    
                $MomFile=$FileName;
                $StrMomFile=$StrMomFile.$MomFile."|";
            }
        }

        $InsBosFacMomMaster="INSERT INTO `BosFacMomMaster`(`AgendaId`, `MomDate`, `MomFiles`, `MomRmk`, `MomStat`, `EntryStat`, `EntryBy`, `EntryTime`) VALUES ('$AgendaId', '$MomDate', '$StrMomFile', '$MomRmk', '1', 'E', '$login_id', '$CurrentTime')";
        $ResBosFacMomMaster=fexecute($InsBosFacMomMaster);
        if($ResBosFacMomMaster)
        {
            $ArrBlank=["sel_session", "MeetType", "BosFacChId", "AgendaId", "MomDate", "MomFiles"];
            foreach($ArrBlank as $Element)
            {
                ?><script>$("#<?echo $Element;?>").val("");</script><?
            }
            new_alert('fa fa-check', 'Success', 'MoM Details Saved Successfully...!', 'Green', 'close','','','','');
            exit();
        }
        else
        {
            new_alert('fa fa-warning', 'WARNING', 'Unable To Save MoM Details...!', 'Red', 'close','','','');
            exit();
        }
    }
    else
    {
        new_alert('fa fa-warning', 'WARNING', 'Please Upload MoM Files...!', 'Red', 'close','','','','MomFiles');
        exit();
    }
}
elseif($_REQUEST['spcl_value']=='ShowList')
{
    ?><script>$(".abc").hide();</script><?
    if($sel_session!='' and $MeetType!='' and $BosFacChId!='' and $AgendaId!='')
    {
        ?><script>$(".abc").show();</script><?
        require("CreateAdmissionMomTbl.php");
    }
}
elseif($_REQUEST['spcl_value']=='DeleteMom')
{
	$MomId=$del_id;
	$DelBosFacMomMaster="update BosFacMomMaster set MomStat='0' where MomId='$MomId' limit 1";
    $ResDelBosFacMomMaster=fexecute($DelBosFacMomMaster);
    
    if($ResDelBosFacMomMaster)
    {
        $SqlBosFacMomMaster="select AgendaId, MomDate, MomFiles from BosFacMomMaster where  MomId='$MomId' limit 1";
        $ResBosFacMomMaster=fexecute($SqlBosFacMomMaster);
        $RowBosFacMomMaster=farray_fetch($ResBosFacMomMaster);
        extract($RowBosFacMomMaster);
        $SqlBosFacAgenda="select SnNo, BosFacTyp, BosFacChId from BosFacAgenda where AgendaId='$AgendaId' limit 1";
        $ResBosFacAgenda=fexecute($SqlBosFacAgenda);
        $RowBosFacAgenda=farray_fetch($ResBosFacAgenda);
        extract($RowBosFacAgenda);
        $MeetType=$BosFacTyp;
        $FileName_Final="../uploads/MoM_".$sel_session.$MeetType.$BosFacChId.$AgendaId."/".$MomDate."/";
    
        $ArrFiles=array_filter(explode("|", $MomFiles));
        foreach($ArrFiles as $Key => $SingleFile)
        {
            $FileName=$FileName_Final.$SingleFile;
            unlink($FileName);
        }

        ?><script>ajax_combo3("CreateAdmissionMomSave.php","#AdmissionMom","#ShowList","",".body_overlay","ShowList");</script><?

        new_alert('fa fa-check', 'SUCCESS', 'Mom Details Deleted Successfully...!', 'Green', 'close','','','');
		exit();
    }
    else
    {
        new_alert('fa fa-warning', 'WARNING', 'Unable To Delete Mom Details...!', 'Red', 'close','','','');
		exit();
    }
}
elseif($_REQUEST['spcl_value']=='SendMail')
{
    $MomId=$del_id;
    $SqlBosFacMomMaster="select AgendaId, MomDate, MomFiles from BosFacMomMaster where  MomId='$MomId' limit 1";
    $ResBosFacMomMaster=fexecute($SqlBosFacMomMaster);
    $RowBosFacMomMaster=farray_fetch($ResBosFacMomMaster);
    extract($RowBosFacMomMaster);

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

    $ArrBlank=["AgendaDate", "AgendaTime", "AgendaTitle", "AgendaFile", "AgendaDesc", "AgendaVenue", "HidAgendaId"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    ?>
        <script>
            $("#btn_save").val("Save");
            $("#btn_save").attr("onclick", 'return SaveAgenda();');
            ajax_combo3("CreateBosFacAgendaSave.php","#BosFacAgenda","#BosFacAgendaTbl","",".body_overlay","ShowBosFacAgenda");
        </script>
    <?
    new_alert('fa fa-check', 'SUCCESS', 'Agenda Details Sent To All Members Successfully...!', 'green', 'close','','','');
    exit();
}
?>