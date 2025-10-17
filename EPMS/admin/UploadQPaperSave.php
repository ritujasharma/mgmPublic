<?
ob_start();
$CgId=$_SESSION['CgId'];
$CfFcId=$_SESSION['CfFcId'];
$login_id=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('Y-m-d h:i:sa');
$CurrentDate=date('Y-m-d');
require_once("../shared/shared_files.php");
extract($_POST);
$del_id=$_REQUEST['del_id'];
$DirName="../uploads/QPaper";
mkdir($DirName);
$keyForEncy = QPAPER_ENC_KEY;
function ActionOnFields($HtmlArray,$action,$val)  //1:blank 2=hide 3=show 4 disable
{
    if($action=='1')
    {
        foreach($HtmlArray as $Element)
        {?>
            <script>$("#<?echo $Element;?>").val("");</script><?
        }   
    }
    if($action=='2')
    {
        foreach($HtmlArray as $Element)
        {?>
            <script>$("<?echo $Element;?>").hide();</script><?
        }   
    }
    if($action=='3')
    {
        foreach($HtmlArray as $Element)
        {?>
            <script>$("#<?echo $Element;?>").show();</script><?
        }   
    }
    if($action=='4')
    {
        foreach($HtmlArray as $Element)
        {?>
            <script>$("<?echo $Element;?>").prop("disabled",<? echo $val;?>);</script><?
        }   
    }    
}


if($_REQUEST['spcl_value']=='Session')
{
    $ArrBlank=["ExmId","sel_faculty","sel_course","sel_college","sel_branch","EmId"];
    ActionOnFields($ArrBlank,"1");//1:blank 2=hide 3=show

    select_exm_def("1",$required,$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("UploadQPaperSave.php","#pdf_upload","#ShowList","",".body_overlay","ExamName")',"","1");
}

elseif($_REQUEST['spcl_value']=='ExamName')
{
    $ArrBlank=["sel_faculty","sel_course","sel_college","sel_branch","EmId"];
    ActionOnFields($ArrBlank,"1");//1:blank 2=hide 3=show
}

elseif($_REQUEST['spcl_value']=='Faculty')
{
    $ArrBlank=["sel_course","sel_college","sel_branch","EmId"];
    ActionOnFields($ArrBlank,"1");//1:blank 2=hide 3=show
}

elseif($_REQUEST['spcl_value']=='Course')
{
    $ArrBlank=["sel_branch","EmId"];
    ActionOnFields($ArrBlank,"1");//1:blank 2=hide 3=show

    select_course(" and CfLevelId ='$sel_level' and CfFcId ='$sel_faculty' and CfCoId In (select distinct CfCoId from ". TABLE_COCOLLEGES ." where  SnNo='$sel_session' )","1","0","","form-control input-sm",$disabled,'ajax_combo3("UploadQPaperSave.php","#pdf_upload","#TdBranch","",".body_overlay","Course2")',$label,$name,$value,"1");
}
elseif($_REQUEST['spcl_value']=='Course2')
{  
    $ArrBlank=["sel_branch","EmId"];
    ActionOnFields($ArrBlank,"1");//1:blank 2=hide 3=show
    select_branch("1","0","","form-control input-sm",$disabled,'','ajax_combo3("UploadQPaperSave.php","#pdf_upload","#TdExam","",".body_overlay","Branch")',"","1");
}

elseif($_REQUEST['spcl_value']=='Branch')
{
    $ArrBlank=["EmId"];
    ActionOnFields($ArrBlank,"1");//1:blank 2=hide 3=show
    select_exam("1","0","","form-control input-sm",$disabled,'','ajax_combo3("UploadQPaperSave.php","#pdf_upload","#ShowList","",".body_overlay","ShowList")',$label,$value,$IsLabel,"1");
}

elseif($_REQUEST['spcl_value']=='ShowList')
{
    include 'UploadQPaperTbl.php';
}

elseif($_REQUEST['spcl_value']=='EPaperSave')
{
    $html_elements = array('sel_session','ExmId','sel_faculty','sel_level','sel_course','sel_branch','EmId');
    foreach ($html_elements as $key => $Element) 
    {
        if(empty($$Element))
        {
            new_alert('fa fa-close','WARNING','Please select all fields', 'Red', 'close','','','',$Element);exit();
        }
    }
    
    if(empty(array_filter($live_date)) and empty(array_filter($start_time)) and empty(array_filter($end_time)) and empty(array_filter($password)) and empty(array_filter($conf_pass)) )
    {
        new_alert('fa fa-close','WARNING','Please upload Atleast one subject Details', 'Red', 'close','','','',$Element11);exit();
    }
    $ArrForEncodedPath=array();
    foreach ($ArrHidEsId as $key => $EsId) 
    {
        $key_salt=$Password=$password[$EsId];
        $ConfPassword=$conf_pass[$EsId];
        $LiveDt=$live_date[$EsId];
        $StartTime=$start_time[$EsId];
        $EndTime=$end_time[$EsId];
       
        $EpPdf=$_FILES["browse_".$EsId]['name'];
        if(!empty($LiveDt) or !empty($StartTime) or !empty($EndTime) or !empty($EpPdf) or !empty($Password) or !empty($ConfPassword))
        {
            $EsName=$ArrHidEsName[$key];
            if(empty($EndTime)){ $EndTime=$Hidend_time[$EsId]; }
            if(empty($StartTime)){ $StartTime=$Hidstart_time[$EsId]; }
            unset($ValiArr);
            $ValiArr=array($LiveDt,$StartTime,$EndTime,$Password,$ConfPassword);
            $ValiArrMsg=array("Enter Live date of $EsName ","Entert Live Time","Entert Live Time Till","Entert Password","Entert Confirm Password");
            foreach($ValiArr as $keyval => $HtmlEle)
            {
                if(empty($HtmlEle))
                {
                    new_alert('fa fa-warning','WARNING','Please '.$ValiArrMsg[$keyval].' for '.$EsName.' subject', 'Red', 'close','','','',$Element1);exit();
                }
            }
            $StartDateTime = date('Y-m-d H:i A', strtotime("$LiveDt $StartTime"));
            $EndDateTime = date('Y-m-d H:i A', strtotime("$LiveDt $EndTime"));
            $CurrentDateTime = date('Y-m-d H:i A');
           
            if($CurrentDateTime > $StartDateTime )
            {
                new_alert('fa fa-warning','WARNING','Live Time From must be greater than current date for '.$EsName.' subject', 'Red', 'close','','','',$Element1);exit();
            }
            elseif($CurrentDateTime > $EndDateTime )
            {
                new_alert('fa fa-warning','WARNING','Live Time Till must be greater than current date for '.$EsName.' subject', 'Red', 'close','','','',$Element1);exit();
            }
            elseif($StartDateTime > $EndDateTime)
            {
                new_alert('fa fa-warning','WARNING','Live Time From Must Be Less Than Live Time Till for '.$EsName.' subject', 'Red', 'close','','','',$Element1);exit();
            }
            elseif(strtotime($LiveDt) < strtotime($CurrentDate) )
            {
                new_alert('fa fa-warning','WARNING','Live Date must be grater or equal to current date for '.$EsName.' subject', 'Red', 'close','','','',$Element1);exit();
            }
            elseif(empty(EpPdf) and empty($IsEPaperMaster[$EsId]))
            {
                new_alert('fa fa-warning','WARNING','Please Upload Q-Paper for '.$EsName.' subject', 'Red', 'close','','','',$Element1);exit();
            }
            elseif($Password!=$ConfPassword)
            {
                new_alert('fa fa-warning','WARNING','Password And Confirm Password Mismatch  for '.$EsName.' subject', 'Red', 'close','','','',$Element11);exit();
            }
            if(!empty($LiveDt) and !empty($StartTime) and !empty($EndTime) and !empty($EpPdf)and !empty($Password)and !empty($ConfPassword))
            {
                $TempEpPdf=$_FILES["browse_".$EsId]['tmp_name'];
                $RandVal=mt_rand(10, 10000);	
                $ImgPath = $DirName."/".$EpPdf; 
                $ext = pathinfo($ImgPath, PATHINFO_EXTENSION);
                if($ext!='PDF' and $ext!='pdf')
                {
                    new_alert('fa fa-warning','WARNING','Please Upload Q-Paper for '.$EsName.' subject in PDF format only', 'Red', 'close','','','',$Element1);exit();
                }
                if($ext!='')
                {
                    $RenameImgName=$sel_session.$ExmId.$EmId.$EsId.$RandVal."_P".".".$ext;
                }
                
                $RenameImagePath=$DirName."/".$RenameImgName;   
                rename($ImgPath,$RenameImagePath);
                $CheckForIsUpload=move_uploaded_file($TempEpPdf, $RenameImagePath);
                if(!$CheckForIsUpload){
                    new_alert('fa fa-warning','WARNING','Paper failed to moved.please try again', 'Red', 'close','','','',$Element11);exit();
                }
                chmod($RenameImagePath,0777); 
                $enc_dest=$DirName."/".$sel_session."-".$ExmId."-".$EmId."-".$EsId."-".$RandVal."-enc".".pdf";
                $EncryptedData=McryptTripledes($RenameImagePath,$enc_dest,$key_salt);
                $ArrForEncodedPath[$EsId]=$enc_dest;
            }
        }
    }
    foreach ($ArrHidEsId as $key => $EsId) 
   {
        $Password=$password[$EsId];
		$encrypted=openssl_encrypt($Password,"AES-128-ECB",$keyForEncy);
       
        $ConfPassword=$conf_pass[$EsId];
        $LiveDt=$live_date[$EsId];
        $StartTime=$start_time[$EsId];
        $EndTime=$end_time[$EsId];
        $EsName=$ArrHidEsName[$key];
        $HidEpPdf=$HiddenBrowse[$EsId];
        $EpPdf=$_FILES["browse_".$EsId]['name'];
        if(empty($EndTime)){ $EndTime=$Hidend_time[$EsId]; }
        if(empty($StartTime)){ $StartTime=$Hidstart_time[$EsId]; }
        
        if(!empty($LiveDt) and !empty($StartTime) and !empty($EndTime) and !empty($EpPdf)and !empty($Password)and !empty($ConfPassword) and empty($IsEPaperMaster[$EsId]))
        { 
            $SqlEPaperMaster="INSERT INTO `EPaperMaster`(`SnNo`, `ExmId`, `EmId`, `EsId`, `ChildEsId`, `QpDownDt`, `QpDownFrmTime`, `QpDownToTime`, `QpPassword`, `QpPdfFile`, `QpStat`, `EntryStat`, `EntryBy`, `EntryTime`) VALUES ('$sel_session','$ExmId','$EmId','$ParentEsId[$EsId]','$EsId','$LiveDt','$StartTime','$EndTime','$encrypted','$ArrForEncodedPath[$EsId]','1','1','$login_id','$TimeStamp')"; //die();  
            $ResEPaperMaster=fexecute($SqlEPaperMaster);   
        }
        elseif(!empty($LiveDt) and !empty($StartTime) and !empty($EndTime) and !empty($Password)and !empty($ConfPassword) and !empty($IsEPaperMaster[$EsId]))
        { 
            $UpdateEPaperMaster="update EPaperMaster set QpStat='0'  where QpId='$IsEPaperMaster[$EsId]' limit 1";
            $ResUpdateEPaperMaster=fexecute($UpdateEPaperMaster); 
            $SqlEPaperMaster="INSERT INTO `EPaperMaster`(`SnNo`, `ExmId`, `EmId`, `EsId`, `ChildEsId`, `QpDownDt`, `QpDownFrmTime`, `QpDownToTime`, `QpPassword`, `QpPdfFile`, `QpStat`, `EntryStat`, `EntryBy`, `EntryTime`) VALUES ('$sel_session','$ExmId','$EmId','$ParentEsId[$EsId]','$EsId','$LiveDt','$StartTime','$EndTime','$encrypted','$HidEpPdf','1','1','$login_id','$TimeStamp')";
            $ResEPaperMaster=fexecute($SqlEPaperMaster);   
        }
    }
    ?><script>ajax_combo3("UploadQPaperSave.php","#pdf_upload","#ShowList","",".body_overlay","ShowList");</script><?
    if($ResEPaperMaster)
    {
        new_alert('fa fa-sucess','SUCESS','Question Paper Details Added Successfully', 'Green', 'close','','','',$Element);exit();
    }
    else{
        new_alert('fa fa-close','WARNING','Unable to add Question Paper Details', 'Red', 'close','','','',$Element);exit();
    }
}

elseif($_REQUEST['spcl_value']=='EnableToEdit')
{
    $LiveDt=$Hidlive_date[$del_id];
    $StartDt=$Hidstart_time[$del_id];
    $EndDt=$Hidend_time[$del_id];
    $StartDateTime = date('Y-m-d H:i A', strtotime("$LiveDt $StartDt"));
    $EndDateTime = date('Y-m-d H:i A', strtotime("$LiveDt $EndDt"));
    $CurrentDateTime = date('Y-m-d H:i A');

    if($CurrentDateTime < $StartDateTime)
    {?>
        <script>
            $('#start_time_<? echo $del_id;?>').prop('disabled',false);
            $('#start_time_<? echo $del_id;?>').css('background-color','');
            $('#start_time_<? echo $del_id;?>').css('pointer-events;','');
        </script> <?
    }
    if($CurrentDateTime < $EndDateTime)
    {?>
        <script>
            $('#end_time_<? echo $del_id;?>').prop('disabled',false);
            $('#end_time_<? echo $del_id;?>').css('background-color','');
            $('#end_time_<? echo $del_id;?>').css('pointer-events;','');
        </script> <?
    }
    $ArrJQ= array('live_date_'.$del_id.'','password_'.$del_id.'','conf_pass_'.$del_id.'');
    if($CurrentDateTime < $EndDateTime or $CurrentDateTime < $StartDateTime)
    {
        foreach($ArrJQ as $JQ)
        {
            ?><script>
            $('#<? echo $JQ;?>').prop('disabled',false);
            $('#<? echo $JQ;?>').prop('readOnly',true);
            $('#<? echo $JQ;?>').css('background-color','#eeee');
            $('#<? echo $JQ;?>').css('pointer-event','none');
            </script><?
        }
    }
    else
    {
        foreach($ArrJQ as $JQ)
        {
            ?><script>
            $('#<? echo $JQ;?>').prop('disabled',true);
            $('#<? echo $JQ;?>').prop('readOnly',false);
            $('#<? echo $JQ;?>').css('background-color','');
            $('#<? echo $JQ;?>').css('pointer-event','');
            </script><?
        }
    }
}
elseif($_REQUEST['spcl_value']=='ConfirmToDelete')
{
    ?>
    <script>
       var del=confirm("Are you sure you want to delete?");
        if (del==true)
        {
            ajax_combo3("UploadQPaperSave.php","#pdf_upload","#res","",".body_overlay","DeleteQPaper","<? echo $del_id; ?>");
        }
        else
        {
            exit();
        }
    </script> <?
}
elseif($_REQUEST['spcl_value']=='DeleteQPaper')
{
    $UpdateEPaperMaster="update EPaperMaster set QpStat='0'  where QpId='$del_id' limit 1";
    $ResUpdateEPaperMaster=fexecute($UpdateEPaperMaster); 
    ?><script>ajax_combo3("UploadQPaperSave.php","#pdf_upload","#ShowList","",".body_overlay","ShowList");</script><?
    if($ResUpdateEPaperMaster)
    {
        new_alert('fa fa-sucess','SUCESS','Question paper details deleted successfully', 'Green', 'close','','','',$Element);exit();
    }
    else{
        new_alert('fa fa-close','WARNING','Unable to delete question paper details', 'Red', 'close','','','',$Element);exit();
    }
}
?>

<script type="text/javascript">
    $(".chosen").chosen();
    $(document).ajaxComplete(function()
{
	$(".body_overlay").css("display", "none");
});
</script>