
<?
ob_start();
$login_id=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('Y-m-d h:i:sa');
require_once("../shared/shared_files.php");
extract($_POST);
$del_id=$_REQUEST['del_id'];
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
    $ArrBlank=["ExmId","sel_faculty","sel_course","sel_college","sel_branch","EmId",'QpId'];
    ActionOnFields($ArrBlank,"1");//1:blank 2=hide 3=show

    select_exm_def("1",$required,$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("AssignQPaperSchemaSave.php","#AsignSchema","#ShowList","",".body_overlay","ExamName")',"","1");
}

elseif($_REQUEST['spcl_value']=='ExamName')
{
    $ArrBlank=["sel_faculty","sel_course","sel_college","sel_branch","EmId"];
    ActionOnFields($ArrBlank,"1");//1:blank 2=hide 3=show
}

elseif($_REQUEST['spcl_value']=='Faculty')
{
    $ArrBlank=["sel_course","sel_college","sel_branch","EmId","QpId"];
    ActionOnFields($ArrBlank,"1");//1:blank 2=hide 3=show
}

elseif($_REQUEST['spcl_value']=='Course')
{
    $ArrBlank=["sel_branch","EmId","QpId"];
    ActionOnFields($ArrBlank,"1");//1:blank 2=hide 3=show

    select_course(" and CfLevelId ='$sel_level' and CfFcId ='$sel_faculty' and CfCoId In (select distinct CfCoId from ". TABLE_COCOLLEGES ." where  SnNo='$sel_session' )","1","0","","form-control input-sm",$disabled,'ajax_combo3("AssignQPaperSchemaSave.php","#AsignSchema","#TdBranch","",".body_overlay","Course2")',$label,$name,$value,"1");
}
elseif($_REQUEST['spcl_value']=='Course2')
{  
    $ArrBlank=["sel_branch","EmId","QpId"];
    ActionOnFields($ArrBlank,"1");//1:blank 2=hide 3=show
    select_branch("1","0","","form-control input-sm",$disabled,'','ajax_combo3("AssignQPaperSchemaSave.php","#AsignSchema","#TdExam","",".body_overlay","Branch")',"","1");
}

elseif($_REQUEST['spcl_value']=='Branch')
{
    $ArrBlank=["EmId","QpId"];
    ActionOnFields($ArrBlank,"1");//1:blank 2=hide 3=show
    select_exam("1","0","","form-control input-sm",$disabled,'','ajax_combo3("AssignQPaperSchemaSave.php","#AsignSchema","#QSchema","",".body_overlay","ShowSchema")',$label,$value,$IsLabel,"1");
}
elseif($_REQUEST['spcl_value']=='ShowSchema')
{?>
   <script type="text/javascript" src="../js/multiselect.js"></script>
    <script type="text/javascript">
        $(function() 
        {
            $('.multiselect-ui').multiselect({
                includeSelectAllOption: true
            });
        });
    </script>
   <?
    $ArrBlank=["ArrForQpId"];
    ActionOnFields($ArrBlank,"1");//1:blank 2=hide 3=show
    $condition=" and SnNo='$sel_session' and ExmId='$ExmId' and EmId='$EmId'";
    select_qpaperschem("1",$required,$size,"multiselect-ui form-control input-sm ",$disabled,$condition,$label,'ajax_combo3("AssignQPaperSchemaSave.php","#AsignSchema","#ShowList","",".body_overlay","ShowList")',"1",$AllId,$AllLabel,"ArrForQpId",$IsLabel,$EmId,"1");
}

elseif($_REQUEST['spcl_value']=='ShowList')
{
    include 'AssignQPaperSchemaTbl.php';
}
elseif($_REQUEST['spcl_value']=='AssignQPaper')
{
    $html_elements = array('sel_session','ExmId','sel_faculty','sel_level','sel_course','sel_branch','EmId','ArrForQpId');
    foreach ($html_elements as $key => $Element) 
    {
        if(empty($$Element))
        {
            new_alert('fa fa-close','WARNING','Please select all fields', 'Red', 'close','','','',$Element);exit();
        }
    }
    if(sizeof($ChkCent)=='0' )//and $mode=='add'
    {
        ?><script>ajax_combo3("AssignQPaperSchemaSave.php","#AsignSchema","#ShowList","",".body_overlay","ShowList");</script><?
        new_alert('fa fa-close','WARNING','Please select Atleast one college / center', 'Red', 'close','','','',$ChkCent);exit();
    }
    $SqlEPaperMaster="SELECT QpId,ChildEsId,QpDownDt,QpDownFrmTime,QpDownToTime,QpPassword FROM `EPaperMaster` where QpStat='1' and QpId in ('" . implode($ArrForQpId, "', '") . "')";
    $ResAssignEPaper=fexecute($SqlEPaperMaster);
    $ArrForQpPassword=$ArrForQpDownToTime=$ArrForQpDownFrmTime=$ArrForQpDownDt=$ArrForChildEsId=array();
    while($DataEPaperMaster=farray_fetch($ResAssignEPaper))
    {
        extract($DataEPaperMaster);
        $ArrForChildEsId[$QpId]=$ChildEsId;
        $ArrForQpDownDt[$QpId]=$QpDownDt;
        $ArrForQpDownFrmTime[$QpId]=$QpDownFrmTime;
        $ArrForQpDownToTime[$QpId]=$QpDownToTime;
        $ArrForQpPassword[$QpId]=$QpPassword;
    }
   
    foreach($ArrCgId as $CgId)
    {
        if(in_array($CgId,$ChkCent))
        {
            $Arr_POST_PARA=array_filter(explode("|",$POST_PARA[$CgId]) );
            $Body='';
            $Body="Dear Principle,<br>".$Arr_POST_PARA[3].",<br>".$Arr_POST_PARA[4]."<br><br> Please check below mentioned Q-Paper details.<br>";
            foreach($ArrForQpId as $QID)
            {
                $decrypted = openssl_decrypt($ArrForQpPassword[$QID],"AES-128-ECB",  $keyForEncy);
                $Body=$Body."<br> <b>Subject Name : ".$SchemaName[$QID]."</b><br>Question paper download date : ".$ArrForQpDownDt[$QID]."<br> Question paper download time : ". $ArrForQpDownFrmTime[$QID] ." - " . $ArrForQpDownToTime[$QID]."<br> Question paper password : ".$decrypted." <br><br>";
                $SqlAssignEPaper="INSERT INTO `AssignEPaper`(`QpId`, `CgId`, `EntryStat`, `EntryBy`, `EntryTime`) VALUES ('$QID','$CgId','1','$login_id','$TimeStamp')";
                $ResAssignEPaper=fexecute($SqlAssignEPaper);
            }
            $Email=$Arr_POST_PARA[1];
          
           // EMAIL_MSG("anuja.b@smbgroup.co.in",$SenderEmail,$SenderName,"EPaper Details ".$Arr_POST_PARA[4],$Body,$Path,$FleName);
            EMAIL_MSG("dinesh.s@smbgroup.co.in",$SenderEmail,$SenderName,"EPaper Details ".$Arr_POST_PARA[4],$Body,$Path,$FleName);
           // EMAIL_MSG("coe@mgmuhs.com",$SenderEmail,$SenderName,"EPaper Details ".$Arr_POST_PARA[4],$Body,$Path,$FleName);
            EMAIL_MSG($Email,$SenderEmail,$SenderName,"EPaper Details ".$Arr_POST_PARA[4],$Body,$Path,$FleName);
        }
    }
    ?><script>ajax_combo3("AssignQPaperSchemaSave.php","#AsignSchema","#ShowList","",".body_overlay","ShowList");</script><?
    if($ResAssignEPaper)
    {
        new_alert('fa fa-sucess','SUCESS','Question Paper Assignment done Successfully', 'Green', 'close','','','',$Element);exit();
    }
    else{
        new_alert('fa fa-close','WARNING','Unable to assign Question Paper Details', 'Red', 'close','','','',$Element);exit();
    }
}

elseif($_REQUEST['spcl_value']=='ResendTheMail')
{
    $html_elements = array('sel_session','ExmId','sel_faculty','sel_level','sel_course','sel_branch','EmId','ArrForQpId');
    foreach ($html_elements as $key => $Element) 
    {
        if(empty($$Element))
        {
            new_alert('fa fa-close','WARNING','Please select all fields', 'Red', 'close','','','',$Element);exit();
        }
    }
    if(sizeof($ResndMail)=='0')
    {
        ?><script>ajax_combo3("AssignQPaperSchemaSave.php","#AsignSchema","#ShowList","",".body_overlay","ShowList");</script><?
        new_alert('fa fa-close','WARNING','Please select Atleast one checkbox to resend the mail', 'Red', 'close','','','',$ChkCent);exit();
    }

    $SqlEPaperMaster="SELECT QpId,ChildEsId,QpDownDt,QpDownFrmTime,QpDownToTime,QpPassword FROM `EPaperMaster` where QpStat='1' and QpId in ('" . implode($ArrForQpId, "', '") . "')";
    $ResAssignEPaper=fexecute($SqlEPaperMaster);
    $ArrForQpPassword=$ArrForQpDownToTime=$ArrForQpDownFrmTime=$ArrForQpDownDt=$ArrForChildEsId=array();
    while($DataEPaperMaster=farray_fetch($ResAssignEPaper))
    {
        extract($DataEPaperMaster);
        $ArrForChildEsId[$QpId]=$ChildEsId;
        $ArrForQpDownDt[$QpId]=$QpDownDt;
        $ArrForQpDownFrmTime[$QpId]=$QpDownFrmTime;
        $ArrForQpDownToTime[$QpId]=$QpDownToTime;
        $ArrForQpPassword[$QpId]=$QpPassword;
    }

    foreach($ResndMail as $SendMailDet)
    {
        $SendMailDet=explode("_",$SendMailDet);
        $QID=$SendMailDet[0];
        $CgId=$SendMailDet[1];
        $Arr_POST_PARA=array_filter(explode("|",$POST_PARA[$CgId]) );
        $Body='';
        $Body="Dear Principal,<br>".$Arr_POST_PARA[3].",<br>".$Arr_POST_PARA[4]."<br><br> Please check below mentioned Q-Paper details.<br>";
        $decrypted = openssl_decrypt($ArrForQpPassword[$QID],"AES-128-ECB", $keyForEncy);
        $Body=$Body."<br> <b>Subject Name : ".$SchemaName[$QID]."</b><br>Question paper download date : ".$ArrForQpDownDt[$QID]."<br> Question paper download time : ". $ArrForQpDownFrmTime[$QID] ." - " . $ArrForQpDownToTime[$QID]."<br> Question paper password : ".$decrypted." <br><br>";
        $Email=$Arr_POST_PARA[1];
      
      // EMAIL_MSG("anuja.b@smbgroup.co.in",$SenderEmail,$SenderName,"EPaper Details ".$Arr_POST_PARA[4],$Body,$Path,$FleName);
      //EMAIL_MSG("swapnil.d@smbgroup.co.in",$SenderEmail,$SenderName,"EPaper Details ".$Arr_POST_PARA[4],$Body,$Path,$FleName);
     // EMAIL_MSG("coe@mgmuhs.com",$SenderEmail,$SenderName,"EPaper Details ".$Arr_POST_PARA[4],$Body,$Path,$FleName);
      EMAIL_MSG($Email,$SenderEmail,$SenderName,"EPaper Details ".$Arr_POST_PARA[4],$Body,$Path,$FleName);
       
    }
    ?><script>ajax_combo3("AssignQPaperSchemaSave.php","#AsignSchema","#ShowList","",".body_overlay","ShowList");</script><?
    new_alert('fa fa-sucess','SUCESS','Mail Resend Successfully ', 'Green', 'close','','','',$Element);exit();
}
elseif($_REQUEST['spcl_value']=='ConfirmToDelete')
{
    ?>
    <script>
       var del=confirm("Are you sure you want to delete?");
        if (del==true)
        {
            ajax_combo3("AssignQPaperSchemaSave.php","#AsignSchema","#res","",".body_overlay","DeleteAssignsQP","<? echo $del_id; ?>");
        }
        else {     exit(); }
    </script> <?
}
elseif($_REQUEST['spcl_value']=='DeleteAssignsQP')
{
    $updateAssignEPaper="update AssignEPaper set EntryStat='0' where APId='$del_id'";
    $ResAssignEPaper=fexecute($updateAssignEPaper);
    ?><script>ajax_combo3("AssignQPaperSchemaSave.php","#AsignSchema","#ShowList","",".body_overlay","ShowList");</script><?
    if($ResAssignEPaper)
    {
        new_alert('fa fa-sucess','SUCESS','Question Paper Assignment Removed Successfully', 'Green', 'close','','','',$Element);exit();
    }
    else{
        new_alert('fa fa-close','WARNING','Unable to remove the assignment of Question Paper Details', 'Red', 'close','','','',$Element);exit();
    }
}

?>
 


   