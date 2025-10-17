<?
session_start();
$login_id=$_SESSION['login_id'];
require_once("../shared/shared_files.php");
extract($_POST);
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('Y-m-d h:i:sa');
$del_id=$_REQUEST['del_id'];
$ArrFaculty = explode("|",$CfFcId);
$ArrCourse = explode("|",$CfCoId);
$ArrBranch = explode("|",$CfBrId);

?><script>$(".abc").hide();</script><?
?><script type="text/javascript">$('#OtherUniv').hide();</script><?

if ($sel_college=='-1') 
{
    ?><script type="text/javascript">$('#OtherUniv').show();</script><?
}
//this is to check whether th college stat is university department/affiliated  for migration certificate//
$CfCgStat=get_val("select CfCgStat from Colleges where CgId='$CgId'","CfCgStat");
$ExCfCgStat=explode("|",$CfCgStat);
//if($TcLc_Type=='3')
if($TcLc_Type=='43')
{
    $DestCgSql ="select * from TcLcMaster where StuUniqId='$UniqId' and StuId='$StuId' and TcLcMode='41' and TcLcStat='1'";
    $ResDestCgSql = fexecute($DestCgSql);

    while($RowDestCgSql=farray_fetch($ResDestCgSql))
    {
        $DestCollegeId[] = $RowDestCgSql['StuDestCgId'];
        $TcReqId[] = $RowDestCgSql['TcLcId'];
        $TcGenStat[] = $RowDestCgSql['TcLcGenStat'];
    }
    foreach ($TcReqId as $key => $value) 
    {
        //$TempDestCgId = $DestCollegeId[$key];
        $TempTcGenStat = $TcGenStat[$key];
        //if ($TempDestCgId=='-1' and $TempTcGenStat=='1') 
        if ($TempTcGenStat=='1') 
        {
            $FinalTcReqId[]=$value;
        }
    }
}
else
{
    ?><script type="text/javascript">$('#TcCertDiv').hide();</script><?
}

if($_REQUEST['spcl_value']=='TcLc_Type')
{
    ?><script type="text/javascript"> ajax_combo3("ApplyTcLcSave.php", "#TcLcForm","#DynmDocDiv","", ".body_overlay", "ShowDynmTable");</script><?
	?><script type="text/javascript">$("#sel_college option[value='-1']").remove();</script><?
	$ArrBlank=["sel_faculty","sel_course","sel_branch","EmId","sel_college","TcLcReason","TcLcOtherUniv"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    $GetCdSpFlag = get_val("select CdSpFlag from codes where CdType='TcLc' and CdId='$TcLc_Type' limit 1","CdSpFlag");
    ?>
        <script type="text/javascript">$("#sel_college").prop("disabled",false);</script>
        <script type="text/javascript">$("#btn_save").prop("disabled",false);</script>
    <?
    
   
    
    if ($GetCdSpFlag =='|N|') 
    {
        //if ($TcLc_Type=='3') //Migration
        if ($TcLc_Type=='43') //Migration
        {
            ///$CheckTcReq = get_val("select TcLcMode from TcLcMaster where StuUniqId='$UniqId' and TcLcMode='1' and TcLcStat='1'limit 1","TcLcMode");
        
           
            $CheckTcReq = get_val("select TcLcMode from TcLcMaster where StuUniqId='$UniqId' and StuId='$StuId' and TcLcMode='41' and TcLcStat='1' limit 1","TcLcMode");
            if ($CheckTcReq=='') 
            {
                $MigMsg ="For Migration You have to first apply for Transfer Certificate...!";
                new_alert('fa fa-warning', 'WARNING', $MigMsg , 'Red', 'close','','','');
                ?>
                    <script type="text/javascript">$("#btn_save").prop("disabled",true);</script>
                <? 
            }
            else
            {
                /*$DestCgSql ="select * from TcLcMaster where StuUniqId='$UniqId' and TcLcMode='1' and TcLcStat='1'";
                $ResDestCgSql = fexecute($DestCgSql);
                
                while($RowDestCgSql=farray_fetch($ResDestCgSql))
                {
                    $DestCollegeId[] = $RowDestCgSql['StuDestCgId'];
                    $TcReqId[] = $RowDestCgSql['TcLcId'];
                    $TcGenStat[] = $RowDestCgSql['TcLcGenStat'];
                }*/

                // if (!(in_array('-1',$DestCollegeId))) 
                // {
                //     $MigMsg ="Migration Certificate Not Required...!";
                //     new_alert('fa fa-warning', 'WARNING', $MigMsg , 'Red', 'close','','','');
                //     ?>
                <!-- //         <script type="text/javascript">$("#btn_save").prop("disabled",true);</script> -->
               <?  
                // }
                // else
                {
                   /* foreach ($TcReqId as $key => $value) 
                    {
                        $TempDestCgId = $DestCollegeId[$key];
                        $TempTcGenStat = $TcGenStat[$key];
                        if ($TempDestCgId=='-1' and $TempTcGenStat=='1') 
                        {
                            $FinalTcReqId[]=$value;
                        }
                    }*/
                
                    if (empty($FinalTcReqId)) 
                    {
                        $MigMsg ="Transfer Certificate Is Not Generated...!";
                        new_alert('fa fa-warning', 'WARNING', $MigMsg , 'Red', 'close','','','');
                        ?>
                            <script type="text/javascript">$("#btn_save").prop("disabled",true);</script>
                        <?  
                    }
                    else
                    {
                        //print_r($FinalTcReqId);
                        
                    }
                }
                /*$GetStuDestCgId = get_val("select StuDestCgId from TcLcMaster where StuUniqId='$UniqId' and TcLcMode='1' and TcLcStat='1' limit 1","StuDestCgId");
                if ($GetStuDestCgId!='-1') 
                {
                    $MigMsg ="Migration Certificate Not Required...!";
                    new_alert('fa fa-warning', 'WARNING', $MigMsg , 'Red', 'close','','','');
                    ?>
                        <script type="text/javascript">$("#btn_save").prop("disabled",true);</script>
                    <? 
                }*/
           }  
        }
        ?>
            <script type="text/javascript">$("#sel_college").prop("disabled",true);</script>
        <? 
    }
    ?><script type="text/javascript">$("#GetCdSpFlag").val("<?echo $GetCdSpFlag;?>");</script> <?
    ?><script type="text/javascript">
        $("#TcLcId").val("");
        $("#btn_save").val("Apply");
        // $("#btn_save").attr('onclick','ajax_combo3("ApplyTcLcSave.php","#TcLcForm","#SaveMsg","",".body_overlay","ApplyTcLc")');
        ajax_combo3("ApplyTcLcSave.php", "#TcLcForm","#TcLcList","", ".body_overlay", "ShowTcLcList");
    </script><?
}
// elseif($_REQUEST['spcl_value']=='ShowTable')
// {
//     include('DynamicDocUploadTbl.php');
// } 
elseif($_REQUEST['spcl_value']=='Faculty')
{
	?><script type="text/javascript">$("#sel_college option[value='-1']").remove();</script><?
	$ArrBlank=["sel_course","sel_branch","EmId","TcLcReason","TcLcOtherUniv"];
    if($GetCdSpFlag=='|Y|')
    {
        array_push($ArrBlank,"sel_college");
    }
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    $condition=" and CfCoId IN ( '" . implode($ArrCourse, "', '") . "' )";
    select_course($condition,"1","","","form-control input-sm","",'ajax_combo3("ApplyTcLcSave.php", "#TcLcForm","#DivBranch","", ".body_overlay", "Course")',"","","","1");
    $condition = "";
    ?>
    <script type="text/javascript">
        $("#TcLcId").val("");
        $("#btn_save").val("Apply");
        // $("#btn_save").attr('onclick','ajax_combo3("ApplyTcLcSave.php","#TcLcForm","#SaveMsg","",".body_overlay","ApplyTcLc")');
        ajax_combo3("ApplyTcLcSave.php", "#TcLcForm","#TcLcList","", ".body_overlay", "ShowTcLcList");
    </script>
    <?
} 
elseif($_REQUEST['spcl_value']=='Course')
{
	?><script type="text/javascript">$("#sel_college option[value='-1']").remove();</script><?
	$ArrBlank=["sel_branch","EmId","TcLcReason","TcLcOtherUniv"];
    if($GetCdSpFlag=='|Y|')
    {
        array_push($ArrBlank,"sel_college");
    }
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    $condition = " and CfBrId IN ( '" . implode($ArrBranch, "', '") . "' )";
    select_branch("1","1","","form-control input-sm","",$condition,'ajax_combo3("ApplyTcLcSave.php", "#TcLcForm","#DivExam","", ".body_overlay", "Branch")',"","1");
    $condition = "";
    ?>
    <script type="text/javascript">
        $("#TcLcId").val("");
        $("#btn_save").val("Apply");
        // $("#btn_save").attr('onclick','ajax_combo3("ApplyTcLcSave.php","#TcLcForm","#SaveMsg","",".body_overlay","ApplyTcLc")');
        ajax_combo3("ApplyTcLcSave.php", "#TcLcForm","#TcLcList","", ".body_overlay", "ShowTcLcList");
    </script>
    <?
}
elseif($_REQUEST['spcl_value']=='Branch')
{
	?><script type="text/javascript">$("#sel_college option[value='-1']").remove();</script><?
	$ArrBlank=["EmId","TcLcReason","TcLcOtherUniv"];
    if($GetCdSpFlag=='|Y|')
    {
        array_push($ArrBlank,"sel_college");
    }
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    $condition = " and  EmId IN (SELECT distinct(EfEmId) FROM ".TABLE_EXAMFORMS." WHERE EfRgId = '$RgNo' ) ";
    select_exam("1","","","form-control input-sm","",$condition,'ajax_combo3("ApplyTcLcSave.php", "#TcLcForm","#DivDestiColg","", ".body_overlay", "Exam")',"","","","1");
    $condition = "";
    ?>
    <script type="text/javascript">
        $("#TcLcId").val("");
        $("#btn_save").val("Apply");
        // $("#btn_save").attr('onclick','ajax_combo3("ApplyTcLcSave.php","#TcLcForm","#SaveMsg","",".body_overlay","ApplyTcLc")');
        ajax_combo3("ApplyTcLcSave.php", "#TcLcForm","#TcLcList","", ".body_overlay", "ShowTcLcList");
    </script>
    <?
}
elseif($_REQUEST['spcl_value']=='Exam')
{
	if (IS_OTHER_THAN_HOME_UNIV=='True') 
    {
        //if ($TcLc_Type=='1' and $EmId!='') 
        if ($TcLc_Type=='41' and $EmId!='') 
        {
			?>
                <script type="text/javascript">
                $('#sel_college').append($('<option>', {
                    value: -1,
                    text: 'Other Than Home University'
                }));
                </script>
            <?
		}
    }
    ?>
    <script type="text/javascript">$("#sel_college").prop("disabled",true);</script>
    <? 
    $ArrBlank=["TcLcReason","TcLcOtherUniv"];
    if($GetCdSpFlag=='|Y|')
    {
        array_push($ArrBlank,"sel_college");
        ?>
        <script type="text/javascript">$("#sel_college").prop("disabled",false);</script>
        <?
        foreach($ArrBlank as $Element)
        {
            ?><script>$("#<?echo $Element;?>").val("");</script><?
        }
    }
    
    $condition = " where CgId!='$CgId'";
    select_college("1","1","","form-control input-sm","",$condition,"Destination College",'ajax_combo3("ApplyTcLcSave.php", "#TcLcForm","#TcLcList","", ".body_overlay", "College")',"","","","1");
    $condition = "";
    ?>
        <script type="text/javascript">
            ajax_combo3("ApplyTcLcSave.php", "#TcLcForm","#TcLcList","", ".body_overlay", "ShowTcLcList");
        </script>
    <?
    ?>
    <script type="text/javascript">
        $("#TcLcId").val("");
        $("#btn_save").val("Apply");
        // $("#btn_save").attr('onclick','ajax_combo3("ApplyTcLcSave.php","#TcLcForm","#SaveMsg","",".body_overlay","ApplyTcLc")');
        ajax_combo3("ApplyTcLcSave.php", "#TcLcForm","#TcLcList","", ".body_overlay", "ShowTcLcList");
    </script>
    <?
}
elseif($_REQUEST['spcl_value']=='College')
{
    $ArrBlank=["TcLcReason","TcLcOtherUniv"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    ?>
        <script type="text/javascript">
            ajax_combo3("ApplyTcLcSave.php", "#TcLcForm","#TcLcList","", ".body_overlay", "ShowTcLcList");
        </script>
    <? 
}
elseif($_REQUEST['spcl_value']=='ShowTcLcList')
{
    //if($TcLc_Type=="3")
    if($TcLc_Type=="43")
    {      
        if(!empty($FinalTcReqId))
        {
           // this is to check whether th college stat is university department/affiliated//
            // $CfCgStat=get_val("select CfCgStat from Colleges where CgId='$CgId'","CfCgStat");
            // $ExCfCgStat=explode("|",$CfCgStat);
            // if (in_array("1", $ExCfCgStat)) 
            // {
                ?>
                <!-- <script type="text/javascript">
                    $('#TcCertDiv').show();
                    $('#TcCertFileComp').val('0');
                    $('#TcCertLable').html('<span style="color:green;font-size:11px;">(Transfer Certificate Is Availed)</span>');
                </script> -->
                <? 
            // }
        }
    }
    if($TcLc_Type!="" and $sel_faculty!='' and $sel_course!='' and $sel_branch!='' and $EmId!='')
    {
    	if ($sel_college=='-1') 
		{
		    ?><script type="text/javascript">$('#OtherUniv').show();</script><? 
		}
        ?><script>$(".abc").show();</script><?
        require('ApplyTcLcTbl.php');  
    }  
} 
elseif($_REQUEST['spcl_value']=='ApplyTcLc')
{
   
    $ValidArray=["TcLc_Type","sel_faculty","sel_course","sel_branch","EmId","TcLcReason"];
    if($GetCdSpFlag=='|Y|')
    {
        array_push($ValidArray,"sel_college");
        //if (IS_OTHER_THAN_HOME_UNIV=="True" and $TcLc_Type=="1" and $sel_college=="-1") 
        if (IS_OTHER_THAN_HOME_UNIV=="True" and $TcLc_Type=="41" and $sel_college=="-1") 
        {
            array_push($ValidArray,"TcLcOtherUniv");
        }
    }

    foreach($ValidArray as $Element)
    {
        if($$Element=='')
        {
            new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$Element);
            exit();
        }
    }
    
    if($GetCdSpFlag=='|Y|')
    {
        $DestColgCondi = "and StuDestCgId='$sel_college'";
    }

	$StuSnNo = get_val("select SnNo from Sessions where SnStatus='O' limit 1","SnNo");
    //$TcLcId = get_val("select TcLcId from ".TABLE_TCLCMASTER." where TcLcMode='$TcLc_Type' and StuSnNo='$StuSnNo' and StuFacId='$sel_faculty' and StuCoId ='$sel_course' and StuBrId='$sel_branch' and StuEmId='$EmId' and StuSrcCgId='$CgId' and TcLcStat='1' and StuUniqId='$UniqId' and StuId='$StuId' $DestColgCondi limit 1","TcLcId");
    $TcLcId = get_val("select TcLcId from ".TABLE_TCLCMASTER." where TcLcMode='$TcLc_Type' and StuSnNo='$StuSnNo' and StuFacId='$sel_faculty' and StuCoId ='$sel_course' and StuBrId='$sel_branch' and StuEmId='$EmId' and StuSrcCgId='$CgId' and TcLcStat='1' and StuUniqId='$UniqId' and StuId='$StuId' limit 1","TcLcId");


    
    if($TcLcId!='')
    {
        new_alert('fa fa-warning', 'WARNING', 'You Have Already Applied...!', 'Red', 'close','','','');
        ?>
        <script type="text/javascript">
            ajax_combo3("ApplyTcLcSave.php", "#TcLcForm","#TcLcList","", ".body_overlay", "ShowTcLcList");
        </script>
        <?
        exit();
    }
    else//Tc Req not exist
    {
        if($UniqId!='')
        {
            //if ($TcLc_Type=='3')//for migration
            if ($TcLc_Type=='43')//for migration
            {
                //$SourceColgVeriStat = '1';    //commented on 28-1-2021
                $TcFilePath="../uploads/TcLcUploads/".$UniqId;

                if(!file_exists($TcFilePath))
                {
                    mkdir($TcFilePath,0777);
                }

                $DocTcCertFile=$_FILES['TcCertFile']['name'];
                if($DocTcCertFile!="")
                {
                    $ext=pathinfo($DocTcCertFile, PATHINFO_EXTENSION);
                    if($ext!='')
                    {
                        $FileName="Tc_".$UniqId."_".$StuId.".".$ext;
                        $FileName_Path=$TcFilePath."/".$FileName;
                        move_uploaded_file($_FILES['TcCertFile']['tmp_name'], $FileName_Path);
                    }
                    else
                    {
                        $FileName='';
                    }
                  echo $TcCertFile=$FileName;
                }
                //elseif($TcCertFileComp=='1' )
                elseif($TcCertFileComp=='0')
                {
                    new_alert('fa fa-warning', 'WARNING', 'Please Upload Transfer Certificate..!', 'Red', 'close','','','','TcCertFile');
                    exit();
                    
                }
            }
            else
            {
                $SourceColgVeriStat = '0';
            }

            //if($TcLc_Type=='1' and $sel_college =='-1')//for tc skip destination approval in case of other univ
            if($TcLc_Type=='41' and $sel_college =='-1')//for tc skip destination approval in case of other univ
            {
                $DestiColgVeriStat = '1';
            }
            else
            {
                $DestiColgVeriStat = '0';
            }
            ///All document upload chck
            //$error=array();
            //$extension=array("pdf");
           //print_r($_FILES["MultiDocFile"]["name"]);
            foreach($_FILES["MultiDocFile"]["tmp_name"] as $key=>$tmp_name)
            {
                $DocNewId=$DocId[$key];
                $DocNewName=$DocName[$key];
                if ($tmp_name=='') 
                {
                    new_alert('fa fa-warning', 'WARNING', 'Please, Select the files to upload!!!', 'Red', 'close','','','',$_FILES["MultiDocFile"]["name"]);
                    exit();
                }

                $Docmulti=$tmp_name;
                unset($allowed_image_extension);
                $allowed_image_extension = array("pdf");
                $ArrAllowedFile = array("application/pdf");
                $AlertAllowedImages=implode(',', $allowed_image_extension);

                $MimeTypeDoc = ChkFileExt($Docmulti,$ArrAllowedFile);
                if ($MimeTypeDoc != '1' ) 
                {
                    new_alert('fa fa-warning', 'WARNING', 'Invalid File, Only '.$AlertAllowedImages.' File Formats Are Allowed...!', 'Red', 'close','','','','');
                    exit();
                }
                
            }

            foreach($_FILES["MultiDocFile"]["name"] as $key=>$name)
            {
                
                $DocNewId=$DocId[$key];
                $DocNewName=$DocName[$key];
                // if ($name=='') 
                // {
                //     new_alert('fa fa-warning', 'WARNING', 'Please, Select the files to upload!!!', 'Red', 'close','','','',$_FILES["MultiDocFile"]["name"]);
                //     exit();
                // }
                $ext=pathinfo($name,PATHINFO_EXTENSION);
                $size= $_FILES['MultiDocFile']['size'][$key];
                $chsizepm=$size/1024;
                $chsizeoth=$size/1024/1024;
                // if(!in_array($ext,$extension)) 
                // {
                //     new_alert('fa fa-warning', 'WARNING', 'Please, Select the "pdf" files to upload!!!', 'Red', 'close','','','','MultiDocFile');
                //     exit();
                // }
                if($DocNewId=="81")
                {
                    if ($chsizeoth > 1)
                    {
                        new_alert('fa fa-warning', 'WARNING', 'File Size Exceeds 1 MB of '.$DocNewName.'  ', 'Red', 'close','','','','MultiDocFile');
                        exit();
                    }
                }
                elseif($DocNewId!="81")
                {
                    if ($chsizepm > 200)
                    {
                        new_alert('fa fa-warning', 'WARNING', 'File Size Exceeds 200 KB  of '.$DocNewName.' ', 'Red', 'close','','','','MultiDocFile');
                        exit();
                    }
                }
            }
            foreach($MultiDocName as $key=>$name)
            {
                if ($name=='') 
                {
                    new_alert('fa fa-warning', 'WARNING', 'Please, Enter the Document Name!!!', 'Red', 'close','','','','MultiDocName');
                    exit();
                }
            }

            if(SESSION_CALENDAR=="True")
            {
                $sql="select ExmId,SnNo,EmId from CtAdmsnForm  where EmId='$EmId' ";
                $res=fexecute($sql);
                $count=0;
                while($data=farray_fetch($res))
                {
                    extract($data);
                    
                }
                $SnDtType=DataEntryStat($ExmId, $EmId, $TcLc_Type, $CurrentDate, $ExtraParam, "1", "Exam Form Filling Date Is Closed...!");
                
                if($SnDtType=="")
                {
                    new_alert('fa fa-warning', 'WARNING', 'Session Is Closed...!', 'Red', 'close', '');
                    exit();
                }
                else
                {

                    //if Required then need to check//
                    //check  for admission form payment//
                    // $PayCtAdmsnForm=get_val("SELECT count(*) AS CNT  from PaymentResponse  JOIN StuAdmPaymentDetails  ON StuId=StuAdmPayStuId and PaymentId=StuAdmPayResId and EmId=StuAdmPayEmId  where Module='AF' and StuAdmPayModule='AF' and PaymentStat='1' and StuId='$StuId' and StuAdmPayStuId='$StuId' and StuAdmPaidStat='1' and StuAdmPayStat='1' and StuAdmPaySnNo='$SnNo' and SnNo='$SnNo' and StuAdmPayCoId='$CfCoId'  and StuAdmPayEmId='$EmId' and EmId='$EmId' ","CNT");
                    
                    //check  for examform payment//
                    // $StuCate=get_val("Select EfCate from  ExamForms where EfEmId='$EmId' and EfRgId='$RgNo'","EfCate");
                    // $PayExamForms=get_val("SELECT count(*) AS CNTS  from PaymentResponse   where Module='EF' and StuCate='$StuCate' and PaymentStat='1' and StuId='$StuId' and SnNo='$SnNo' and  EmId='$EmId' ","CNTS");

                    $SqlEmId="select EfEmId from ExamForms where EfRgId='$RgNo'";
                    $ResSqlEmId=fexecute($SqlEmId);
                    while($GetResSqlEmId=farray_fetch($ResSqlEmId))
                    {
                        extract($GetResSqlEmId);
                        $ArrEfEmId[]=$EfEmId;
                    }
                    //$PayExamForms=get_val("SELECT count(*) AS CNTS  from PaymentResponse   where Module='EF'  and PaymentStat='1' and  StuId='$StuId' and SnNo='$SnNo' and   EmId IN ( '" . implode($ArrEfEmId, "', '") . "' )","CNTS");
                    $PayExamForms=get_val("SELECT count(*) AS CNTS  from PaymentResponse   where Module='EF'  and PaymentStat='1' and  StuId='$StuId' and   EmId IN ( '" . implode($ArrEfEmId, "', '") . "' )","CNTS");
                    $ArrSizeEmId=sizeof($ArrEfEmId);
                    // if($PayCtAdmsnForm==0 || $PayExamForms==0)
                    if($PayExamForms!=$ArrSizeEmId)
                    {
                        new_alert('fa fa-warning', 'WARNING', 'Please Clear All Dues Before Applying...!', 'Red', 'close', '');
                        exit();
                    }
                }
            }
   


                //if ($TcLc_Type=="1") 
                if ($TcLc_Type=="41") 
                {
                    $CounterFor = "TcSrNo";
                    $CounterPrefix = "TC00000";
                }
               // elseif ($TcLc_Type=="2") 
                elseif ($TcLc_Type=="42") 
                {
                    $CounterFor = "LcSrNo";
                    $CounterPrefix = "LC00000";
                }
                //elseif ($TcLc_Type=="3") 
                elseif ($TcLc_Type=="43") 
                {
                    $CounterFor = "McSrNo";
                    $CounterPrefix = "MC00000";
                }
                $ChkDupTcNo=get_val("SELECT CId from counter where CSnNo='$SnNo' and CounterFor='$CounterFor' limit 1","CId");
                if($ChkDupTcNo=='')
                {
                    $InsTcCounter="INSERT into counter (`CSnNo`, `ExmId`, `CfCoId`, `CgCode`, `CgId`, `CoCode`, `EmId`, `CounterFor`, `Counter`, `CounterLock`) values ('$SnNo', '-11', '-11', '-11', '-11', '-11', '-11', '$CounterFor', '1', '0')";
                    $ResTcCounter=fexecute($InsTcCounter);
                }
                $OldCounter = get_val("SELECT Counter FROM `counter` WHERE `CounterFor`='$CounterFor'","Counter");
                $NewCounter = $OldCounter+1;
                $TcLcReqNo = $CounterPrefix.$NewCounter;

                $InsTcLc="INSERT INTO ".TABLE_TCLCMASTER." (`TcLcMode`,`StuId`,`StuUniqId`, `StuRgNo`,`StuSnNo`, `StuFacId`, `StuCoId`, `StuBrId`, `StuEmId`, `StuSrcCgId`, `StuDestCgId`, `TcLcFile`,`TcLcReason`,`TcLcRemark`,`StuPayStat`,`SrcCgVeriStat`,`DestCgVeriStat`,`TcLcOtherUniv`,`TcLcStat`, `EntryStat`, `EntryBy`, `EntryTime`)values('$TcLc_Type','$StuId','$UniqId','$RgNo','$StuSnNo','$sel_faculty','$sel_course','$sel_branch','$EmId','$CgId','$sel_college','$TcLcFile','$TcLcReason','','1','$SourceColgVeriStat','$DestiColgVeriStat','$TcLcOtherUniv','1','E', '$login_id', '$CurrentTime')";
                $ResInsTcLc=fexecute($InsTcLc);
                $LastId = $conn->insert_id;
                if($ResInsTcLc)
                {
                    
                    $UpdCounter = "UPDATE counter set `Counter` ='$NewCounter' where `CounterFor`='TcSrNo'";
                    $ResUpdCounter=fexecute($UpdCounter);

                    foreach($_FILES["MultiDocFile"]["tmp_name"] as $key=>$tmp_name)
                    {
                        $DocNewId=$DocId[$key];
                        $SingleDocName=$MultiDocName[$key];
                        $SingleDocFile=$_FILES['MultiDocFile']['name'][$key];

                        $uploadDir = "../uploads/TcLcUploads/";
                        if(!file_exists($uploadDir))
                        {
                            mkdir($uploadDir,0777);
                        }
                        $file_name=$_FILES['MultiDocFile']['name'][$key];
                        $file_tmp=$_FILES['MultiDocFile']['tmp_name'][$key];
                        
                       
                        $DocN=get_val("select DocName from CtListDoc where DocId='$DocNewId' limit 1","DocName");
                        
                        $filename=basename($DocN,$ext);
                        //$newFileName="TcLc_".trim($SingleDocName,' ').strtotime($CurrentTime).".".$ext;
                        //echo $d=strtotime($CurrentTime);die();
                        $unid=guid();
                        $newFileName="TcLc_".trim($RgNo,' ').$unid.".".$ext;
                    


                        if(move_uploaded_file($_FILES['MultiDocFile']['tmp_name'][$key],$uploadDir.$newFileName))
                        {
                            $InsTcLcDoc="INSERT INTO `TcLcDocs`(`TcLcId`, `StuId`, `StuUniqId`, `StuRgNo`,`TcLcDocFileId`,`TcLcDocFile`, `TcLcDocName`, `TcLcDocStat`, `EntryStat`, `EntryBy`, `EntryTime`) VALUES ('$LastId','$StuId','$UniqId','$RgNo','$DocNewId','$newFileName','$DocN','1','E','$login_id','$CurrentTime')";
                            $ResTcLcDoc=fexecute($InsTcLcDoc);
                            
                            if ($ResTcLcDoc) 
                            {
                                $UpdTcLcMaster="Update TcLcMaster set TcLcFile='1' where TcLcId='$LastId' limit 1";
                                $ResUpd=fexecute($UpdTcLcMaster); 
                            }
                        }
                        else
                        {
                            $DelTcLcMaster="Delete from TcLcMaster where TcLcId='$LastId' limit 1";
                            $ResDel=fexecute($DelTcLcMaster); 

                            $DelTcLcDocs="Delete from TcLcDocs where TcLcId='$LastId'";
                            $ResDelDocs=fexecute($DelTcLcDocs); 

                            new_alert('fa fa-warning', 'WARNING', 'Uploading '.$_FILES['MultiDocFile']['name'][$key].' Failed', 'Red', 'close','','','','MultiDocFile');
                            exit();
                        }     
                    }//end foreach
                    
                    $ArrBlank=["TcLcReason","TcLcOtherUniv","TcCertFile"];
                    if($GetCdSpFlag=='|Y|')
                    {
                        array_push($ArrBlank,"sel_college");
                    }
                    foreach($ArrBlank as $Element)
                    {
                        ?><script>$("#<?echo $Element;?>").val("");</script><?
                    }
                    ?>
                    <script type="text/javascript">
                        ajax_combo3("ApplyTcLcSave.php", "#TcLcForm","#DynmDocDiv","", ".body_overlay", "ShowDynmTable");
                        ajax_combo3("ApplyTcLcSave.php", "#TcLcForm","#TcLcList","", ".body_overlay", "ShowTcLcList");
                    </script>
                    <?
                    new_alert('fa fa-check', 'SUCCESS',' Request Applied Successfully...!', 'green', 'close','','','');
                    exit();
                }
                // else
                // {
                //     new_alert('fa fa-warning', 'WARNING', 'Unable To Request...!', 'Red', 'close','','','');
                //     exit();
                // }
            
        }//end uniqidif()    
    }//end Tc Req not exist
}
elseif($_REQUEST['spcl_value']=='ShowDynmTable')
{
    include('DynamicDocUploadTbl.php');
}
elseif($_REQUEST['spcl_value']=='EditTcLc')
{ 
    $SqlTcLc="select * from ".TABLE_TCLCMASTER." where TcLcId='$del_id' limit 1";
    $ResSqlTcLc=fexecute($SqlTcLc);
    $Row=farray_fetch($ResSqlTcLc);
    extract($Row);
    $ArrHtmEle=['TcLc_Type', 'sel_faculty', 'sel_course','sel_branch','EmId',"TcLcReason","TcLcOtherUniv"];
    $ArrDbEle=['TcLcMode', 'StuFacId', 'StuCoId','StuBrId','StuEmId','StuTcLcReason'];
    if($GetCdSpFlag=='|Y|')
    {
        array_push($ArrHtmEle,"sel_college");
        array_push($ArrDbEle,"StuDestCgId");
    }
    foreach ($ArrHtmEle as $key => $Element) 
    {
        $DbElement = $ArrDbEle[$key];
        ?><script>$("#<?echo $Element;?>").val("<? echo $$DbElement; ?>");</script><?
    }
    ?>
    <script type="text/javascript">
        $("#TcLcId").val("<? echo $del_id; ?>");
        $("#btn_save").val("Update");
        $("#btn_save").attr('onclick','ajax_combo3("ApplyTcLcSave.php","#TcLcForm","#SaveMsg","",".body_overlay","UpdateTcLc")');
        ajax_combo3("ApplyTcLcSave.php", "#TcLcForm","#TcLcList","", ".body_overlay", "ShowTcLcList");
    </script>
    <?
}
elseif($_REQUEST['spcl_value']=='UpdateTcLc')
{
    $ChkDup = get_val("select TcLcId from ".TABLE_TCLCMASTER." where StuDestCgId='$sel_college' and TcLcId!='$TcLcId' and StuUniqId='$UniqId' and StuId='$StuId' and TcLcStat='1' limit 1","TcLcId");

    if($ChkDup!='')
    {
        new_alert('fa fa-warning', 'WARNING', 'Already Exist...!', 'Red', 'close','','','');
        exit();
    }

    $UpdTcLc = "UPDATE ".TABLE_TCLCMASTER." set StuDestCgId ='$sel_college' where TcLcId='$TcLcId' limit 1";
    $ResUpdTcLc = fexecute($UpdTcLc);
    
    if($ResUpdTcLc)
    {
        $ArrBlank=["TcLc_Type","sel_faculty","sel_course","sel_branch","EmId","TcLcReason","TcLcOtherUniv"];
        if($GetCdSpFlag=='|Y|')
        {
            array_push($ArrBlank,"sel_college");
        }

        foreach($ArrBlank as $Element)
        {
            ?><script>$("#<?echo $Element;?>").val("");</script><?
        }
        ?>
        <script type="text/javascript">
            $("#TcLcId").val("");
            $("#btn_save").val("Apply");
            $("#btn_save").attr('onclick','ajax_combo3("ApplyTcLcSave.php","#TcLcForm","#SaveMsg","",".body_overlay","ApplyTcLc")');
            ajax_combo3("ApplyTcLcSave.php", "#TcLcForm","#TcLcList","", ".body_overlay", "ShowTcLcList");
        </script>
        <?
        new_alert('fa fa-check', 'SUCCESS',' Details Updated Successfully...!', 'green', 'close','','','');
        exit(); 
    }    
}
elseif($_REQUEST['spcl_value']=='DeleteTcLc')
{
    $DelTcLc="update ".TABLE_TCLCMASTER." set TcLcStat='0' where TcLcId='$del_id' limit 1";
    $ResDelTcLc=fexecute($DelTcLc);
    if($ResDelTcLc)
    {
        $SqlDoc="select *  from TcLcDocs where TcLcId='$del_id'";
        $ResSqlDoc=fexecute($SqlDoc);
        while($DataSqlDoc=farray_fetch($ResSqlDoc))
        {
            extract($DataSqlDoc);
            $ArrTcLcDocId[]=$TcLcDocId;
            $url="../uploads/TcLcUploads/".$TcLcDocFile;
            unlink($url);
        }
        $DelTcLcDoc="update TcLcDocs set TcLcDocStat='0' where TcLcDocId IN ( '" . implode($ArrTcLcDocId, "', '") . "' ) ";
        $ResDelTcLcDoc=fexecute($DelTcLcDoc);
        if($ResDelTcLcDoc)
        {
            $ArrBlank=["TcLc_Type","sel_faculty","sel_course","sel_branch","EmId","TcLcReason","TcLcOtherUniv"];
            if($GetCdSpFlag=='|Y|')
            {
                array_push($ArrBlank,"sel_college");
            }
            foreach($ArrBlank as $Element)
            {
                ?><script>$("#<?echo $Element;?>").val("");</script><?
            }
            ?>
            <script type="text/javascript">
                $("#TcLcId").val("");
                $("#btn_save").val("Save");
                $("#btn_save").attr('onclick','return UploadTcLc();');
                ajax_combo3("ApplyTcLcSave.php", "#TcLcForm","#SaveMsg","", ".body_overlay", "ShowTcLcList");
            </script>
            <?
            new_alert('fa fa-check', 'SUCCESS', 'Request Deleted Successfully...!', 'green', 'close','','','');
            exit();
        }
    }
    else
    {
        new_alert('fa fa-warning', 'WARNING', 'Unable To Delete Request...!', 'Red', 'close','','','');
        exit();
    }
}
?>