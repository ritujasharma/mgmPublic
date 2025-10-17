<?
session_start();
$CgId=$_SESSION['CgId'];
$CfFcId=$_SESSION['CfFcId'];
$login_id=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('Y-m-d h:i:sa');
require_once("../shared/shared_files.php");
require_once("../shared/CustomFunctions.php");
extract($_POST);


if($_REQUEST['spcl_value']=='Session')
{
    $ArrBlank=["ExmId","sel_faculty","sel_course","sel_branch","EmId","fees_type","CondCriteria","m_sub_cou","sel_subject","SelPaper","TdStutype","TdOperator"];
    foreach($ArrBlank as $Element)
    {?>
        <script>$("#<?echo $Element;?>").val("");$("#FeeHeads").hide();$("#TdOperator").hide();$("#TdSubject").hide();$("#TdStutype").hide();$("#TdPaper").hide();</script><?
    }
    select_exm_def("1",$required,$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("ExamFeesSave.php","#fees_master","#TdFaculty","",".body_overlay","ExamName")');
    //exit();
}

if($_REQUEST['spcl_value']=='ExamName')
{
    $ArrBlank=["sel_faculty","sel_course","sel_branch","EmId","fees_type","CondCriteria","m_sub_cou","sel_subject","SelPaper "];

    foreach($ArrBlank as $Element)
    {?>
        <script>$("#<?echo $Element;?>").val("");$("#FeeHeads").hide();$("#TdOperator").hide();$("#TdSubject").hide();$("#TdStutype").hide();$("#TdPaper").hide();</script><?
    }
    select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("ExamFeesSave.php","#fees_master","#TdCourse","",".body_overlay","Faculty")');
}

if($_REQUEST['spcl_value']=='Faculty')
{
    $ArrBlank=["sel_course","sel_branch","EmId","fees_type","CondCriteria","m_sub_cou","sel_subject","SelPaper "];
    foreach($ArrBlank as $Element)
    {?>
        <script>$("#<?echo $Element;?>").val("");$("#FeeHeads").hide();$("#TdOperator").hide();$("#TdSubject").hide();$("#TdStutype").hide();$("#TdPaper").hide();</script><?
    }
   select_course("","1","0","","form-control input-sm",$disabled,'ajax_combo3("ExamFeesSave.php","#fees_master","#TdBranch","",".body_overlay","TdCourse")');
}

if($_REQUEST['spcl_value']=='TdCourse')
{?>
    <script>$(".abc").hide();</script><?
    $ArrBlank=["sel_branch","EmId","fees_type","CondCriteria","m_sub_cou","sel_subject","SelPaper "];
    foreach($ArrBlank as $Element)
    {?>
        <script>$("#<?echo $Element;?>").val("");$("#FeeHeads").hide();$("#TdOperator").hide();$("#TdSubject").hide();$("#TdStutype").hide();$("#TdPaper").hide();</script><?
    }
    select_branch("1","0","","form-control input-sm",$disabled,'','ajax_combo3("ExamFeesSave.php","#fees_master","#TdExam","",".body_overlay","Branch")');
}

if($_REQUEST['spcl_value']=='Branch')
{
    $ArrBlank=["EmId","fees_type","CondCriteria","m_sub_cou","sel_subject","SelPaper "];
    foreach($ArrBlank as $Element)
    {?>
    	<script>$("#<?echo $Element;?>").val("");$("#FeeHeads").hide();$("#TdOperator").hide();$("#TdSubject").hide();$("#TdStutype").hide();$("#TdPaper").hide();</script><?
    }
  select_exam("1","","","form-control input-sm",$disabled,'','ajax_combo3("ExamFeesSave.php","#fees_master","#TdFeetype","",".body_overlay","Exam")');
}

if($_REQUEST['spcl_value']=='Exam')
{
    $ArrBlank=["fees_type","CondCriteria","m_sub_cou","sel_subject","SelPaper "];
    foreach($ArrBlank as $Element)
    {?>
        <script>$("#<?echo $Element;?>").val("");$("#FeeHeads").hide();$("#TdOperator").hide();$("#TdSubject").hide();$("#TdStutype").hide();$("#TdPaper").hide();</script><?
    }
    FeesType("1",$required,$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("ExamFeesSave.php","#fees_master","#TdStutype","",".body_overlay","Feetype")');
}

if($_REQUEST['spcl_value']=='Feetype')
{ //echo "dgdg".$fees_type;
	$ArrBlank=["m_sub_cou","CondCriteria","stu_type","sel_subject","SelPaper "];
    foreach($ArrBlank as $Element)
    {?>
    	<script>$("#<?echo $Element;?>").val("");$("#FeeHeads").hide();$("#TdOperator").hide();$("#TdSubject").hide();$("#TdStutype").hide();$("#TdPaper").hide();</script><?
    }
    if($fees_type!='CL' and $fees_type!='PL')
    {?>
        <script>
            ajax_combo3("ExamFeesSave.php","#fees_master","#FeeHeads","",".body_overlay","Operator");
            //$("#TdStutype").hide();
            $("#TdOperator").hide();$("#TdSubject").hide(); $("#TdPaper").hide();$("#TdStutype").hide();
        </script><?
    }

    elseif($fees_type=="PL")
    {
        select_subject("1","","","form-control input-sm",$disabled,"",'ajax_combo3("ExamFeesSave.php","#fees_master","#TdPaper","",".body_overlay","part_sub")');?>
         <script> $("#TdOperator").hide();$("#TdSubject").hide();$("#TdStutype").show();//$("#FeeHeads").hide();</script> <? 
    }
    elseif($fees_type=="CL")
    {
        StudentType("1",$required,$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("ExamFeesSave.php","#fees_master","#TdSubject","",".body_overlay","Stutype")');?>
        <script> $("#TdStutype").show();$("#TdOperator").show();$("#TdSubject").show();$("#FeeHeads").hide();$("#TdPaper").hide();</script><?
    }else{?>
        <script>$("#TdPaper").hide();$("#FeeHeads").hide();$("#TdStutype").hide();</script><?
    } 

}

if($_REQUEST['spcl_value']=='part_sub')
{
    $SelPart=get_val("select EsId from ExamSub where EsParent='$sel_subject' and EsType='E' and EsThPr='Ex' limit 1","EsId");
   
    $SelHead=get_val("select EsId from ExamSub where EsParent='$SelPart' and EsType='H'  and EsThPr='TH' limit 1","EsId");

    $CfEndOfSub=get_val("select CfEndOfSub from ExamSub where EsId='$SelHead' limit 1","CfEndOfSub");
    if($CfEndOfSub=='Y' || $SelHead=="")
    {
        ?><script>
            $(".abc").hide();
            $("#TdPaper").hide();
            $("#FeeHeads").hide();
            <?if($CfEndOfSub=='Y' and $SelHead!=""){?>
                $("#EndOfSeq").val("<?echo $SelHead;?>");
                ajax_combo3("ExamFeesSave.php","#fees_master","#StudentMarksList","",".body_overlay","ShowStudList");
            <?}?>
        </script><?
    }
    else
    {
        ?><script>$(".abc").hide(); $("#TdPaper").show();</script><?
        SelectPaper("1","","","form-control input-sm",$disabled,$condition,'ajax_combo3("ExamFeesSave.php","#fees_master","#FeeHeads","",".body_overlay","Operator")');
    }

}


if($_REQUEST['spcl_value']=='Stutype')
{   $ArrBlank=["m_sub_cou","CondCriteria"];
    foreach($ArrBlank as $Element)
    {?>
        <script>$("#<?echo $Element;?>").val("");$("#FeeHeads").hide();</script><?
    }?>
		<label>Subject Count</label><?
	  	$sub_count=get_val("select EmTotSub from Exams where EmId='$EmId' and CfBrId='$sel_branch'","EmTotSub");?>
	  	<select name="m_sub_cou" id="m_sub_cou" class="form-control input-sm" onchange='ajax_combo3("ExamFeesSave.php","#fees_master","#TdOperator","",".body_overlay","Subject")'>
	    <option value="">Select</option><?
	    for($i=1;$i<=$sub_count;$i++)
	    {?>
	        <option value="<?echo $i;?>" <?if($m_sub_cou==$i){echo "selected";}?>><?echo $i;?> Subject</option><?
	    }?>
	    </select><?    
}

if($_REQUEST['spcl_value']=='Subject')
{
	$ArrBlank=["CondCriteria"];
    foreach($ArrBlank as $Element)
    {?>
    	<script>$("#<?echo $Element;?>").val("");$("#FeeHeads").hide();</script><?
    }
	select_operator("1",$required,$size,$m_bootstrap_css,$disabled,"",'ajax_combo3("ExamFeesSave.php","#fees_master","#FeeHeads","",".body_overlay","Operator")'); ?>
    <script> $("#TdPart").hide();</script>
<?
}
if($_REQUEST['spcl_value']=='Operator')
{?>
   <script type="text/javascript">$("#FeeHeads").show();</script> <?
    include 'Exm_FeeHeads.php';
}

if($_REQUEST['spcl_value']=='SaveAttendance')
{
    $ValidArray=['sel_session','ExmId','sel_faculty','sel_course','sel_branch','EmId','fees_type'];
    if($fees_type=='CL') {  array_push($ValidArray,"stu_type","m_sub_cou","CondCriteria"); }
    if($fees_type=='PL') {  array_push($ValidArray,"sel_subject","SelPaper"); }

    foreach($ValidArray as $Element)
    {
        if($$Element=='')
        {
            new_alert('fa fa-check', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$Element);exit();
        }
    }

    $SnSrNo=GetSnSrNo($m_sel_session);
    $ExmSrNo=GetExmSrNo($ExmId);
    $EsId=$m_sub_cou;
    ///FOR SEMESTER LEVEL
    if($fees_type!='PL' and  $fees_type!='SL' and  $fees_type!='RL')
    {
        
        $Chk_FeeMaster=get_val("select count(*) as num from CtFeeMaster where FcId='$sel_faculty' and CfCoId='$m_sel_course' and SnNo='$m_sel_session' and SnSrNo='$SnSrNo' and ExmId='$ExmId' and  ExmSrNo='$ExmSrNo' and StrId='$sel_branch' and EmId='$EmId' and EsId='$EsId' and FeeLvl='$fees_type' and CondCriteria='$CondCriteria' limit 1","num");

        if($Chk_FeeMaster=='0')
        {
            $ins_CtFeeMaster="insert into CtFeeMaster (`FcId`, `CfCoId`, `SnNo`, `SnSrNo`, `ExmId`, `ExmSrNo`, `StrId`, `EmId`, `EsId`, `FeeLvl`,`CondCriteria`) values ('$sel_faculty','$m_sel_course','$m_sel_session','$SnSrNo','$ExmId','$ExmSrNo','$sel_branch','$EmId','$EsId','$fees_type','$CondCriteria')";
            $res_CtFeeMaster=fexecute($ins_CtFeeMaster);
        }
        
    }

    foreach ($HeadId as $key => $Id) 
    {
        $IndianFees=$InFees[$key];
        $ForeignerFees=$FoFees[$key];
        //if($fees_type=='PL'){  // $EsId=$sel_subject;  }
        if($fees_type=='SL' or $fees_type=='PL' or $fees_type=="RL"){  $EsId=$SubjectId[$key];  $CondCriteria=$SelPaper;}
        
        if($fees_type=='CL') {   
            
            $stu_type=$stu_type; 
        }
        else{   
            
            $stu_type=$stu_type1[$key]; 
        }
        if($fees_type!='EL' and $fees_type!='CL')
        {
            $Chk_FeeMaster=get_val("select count(*) as num from CtFeeMaster where FcId='$sel_faculty' and CfCoId='$m_sel_course' and SnNo='$m_sel_session' and SnSrNo='$SnSrNo' and ExmId='$ExmId' and  ExmSrNo='$ExmSrNo' and StrId='$sel_branch' and EmId='$EmId' and EsId='$EsId' and FeeLvl='$fees_type' and CondCriteria='$CondCriteria' limit 1","num");
        }
        if($Chk_FeeMaster > '0')////edit mode
        {
            
            $FeeMasterId=get_val("select Id from CtFeeMaster where CfCoId='$m_sel_course' and StrId='$sel_branch' and EmId='$EmId' and EsId='$EsId' and FeeLvl='$fees_type' and FcId='$sel_faculty' and SnNo='$m_sel_session' and SnSrNo='$SnSrNo' and ExmId='$ExmId' and ExmSrNo='$ExmSrNo' and CondCriteria='$CondCriteria' limit 1","Id");

            $ins_CtFeeMasterChild_I="Update CtFeeMasterChild set Fees='$IndianFees' ,StuType='$stu_type' where FeeMasterId='$FeeMasterId' and HeadId='$Id' and FeeLvl='$fees_type' and FeeType='I'"; 

            $ins_CtFeeMasterChild_F="Update CtFeeMasterChild set Fees='$ForeignerFees',  StuType='$stu_type' where FeeMasterId='$FeeMasterId' and HeadId='$Id' and FeeLvl='$fees_type' and FeeType='F'";    
        }
        else
        {
            
            if($fees_type=='SL' or $fees_type=='PL' or $fees_type=="RL")
            { 
                //$EsId=$SubjectId[$key];    
                $ins_CtFeeMaster="insert into CtFeeMaster (`FcId`, `CfCoId`, `SnNo`, `SnSrNo`, `ExmId`, `ExmSrNo`, `StrId`, `EmId`, `EsId`, `FeeLvl`,`CondCriteria`) values ('$sel_faculty','$m_sel_course','$m_sel_session','$SnSrNo','$ExmId','$ExmSrNo','$sel_branch','$EmId','$EsId','$fees_type','$CondCriteria')";
                $res_CtFeeMaster=fexecute($ins_CtFeeMaster); 
            }

            $FeeMasterId=get_val("select Id from CtFeeMaster where CfCoId='$m_sel_course' and StrId='$sel_branch' and EmId='$EmId' and EsId='$EsId' and FeeLvl='$fees_type' and FcId='$sel_faculty' and SnNo='$m_sel_session' and SnSrNo='$SnSrNo' and ExmId='$ExmId' and ExmSrNo='$ExmSrNo' and CondCriteria='$CondCriteria' limit 1","Id");

            $ins_CtFeeMasterChild_I="insert into CtFeeMasterChild (`FeeMasterId`, `HeadId`, `Fees`,`FeeLvl`,`StuType`,`FeeType`) values ('$FeeMasterId','$Id','$IndianFees','$fees_type','$stu_type','I')";  

            $ins_CtFeeMasterChild_F="insert into CtFeeMasterChild (`FeeMasterId`, `HeadId`, `Fees`,`FeeLvl`,`StuType`,`FeeType`) values ('$FeeMasterId','$Id','$ForeignerFees','$fees_type','$stu_type','F')";

        }
        $res_CtFeeMasterChild_I=fexecute($ins_CtFeeMasterChild_I);
        $res_CtFeeMasterChild_F=fexecute($ins_CtFeeMasterChild_F);


    }
    if($res_CtFeeMaster or $res_CtFeeMasterChild_F or $res_CtFeeMasterChild_I)
    {
         new_alert('fa fa-check', 'SUCCESS', 'Fees Details Saved Successfully...!', 'Green', 'close');?>
         <script>
          ajax_combo3("ExamFeesSave.php","#fees_master","#FeeHeads","",".body_overlay","Operator");
         </script><?  exit();
    }
    else{
        new_alert('fa fa-warning', 'WARNING', 'Failed To Save Fees Details...!', 'Red', 'close');exit();
    } 
}

?>