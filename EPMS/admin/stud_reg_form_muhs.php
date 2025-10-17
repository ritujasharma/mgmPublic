<?php
$CommonLevelId=array("3","4","8","5");
$PGLevelId=array("3","4","8","5");///form releated validation
$start_dt = date('Y', strtotime('-100 years'));
extract($_POST);//echo $CutOffDate=;
$ArrSellevel=$_REQUEST['sel_level'];

$m_mode=trim($_REQUEST['mode']); ///don't change the position
$Role=$_SESSION['Role'];
$CoId=$m_sel_course;
if($sel_session=="" and $m_sel_course =="" and $sel_branch =='' and $EmId =='' and $Role!='R25' and $m_mode=='')
{
    alert_fail("stu_enrollement.php", "Something Went Wrong...!");
}

$FormNo=$sid=$_SESSION['FormNo'];
$m_uniq_id=$uniq_id=$_SESSION['uniq_id'];
if($_GET['UniqId'])
{
    $m_uniq_id=$uniq_id=$_GET['UniqId'];
    $FormNo=$sid=$_GET['FormNo'];
}
$CgCode=$_SESSION['CgCode']; 
$QueryColg="select CfCgType,CgId,CfFcId from " . TABLE_COLLEGE . " where CgCode='$CgCode'";
$resultColg=fexecute($QueryColg);
extract(farray_fetch($resultColg));
$CfFcId;
$CfCgId=$CgId;
$clg_type=$CfCgType;

$fact_login=$_SESSION['froleid'];
$scrut_login=$_session['scroleid'];
$hod_login=$_SESSION['hroleid'];


$sel_faculty = $_REQUEST['sel_faculty'];

if($sid){
    $condition="FormNo='$sid'";
}
elseif($m_mode=='view'){
    $condition="FormNo='$FormNo'";
}
$query="select * from " . TABLE_ICRREGN . " where $condition";
$result=fexecute($query);
$fetch = farray_fetch($result);
$FetchCount = mysqli_num_rows($result);
extract($fetch);
$stu_fname = $fetch['Name'];
$IsNRI = $fetch['IsNRI'];
$stu_mname = $fetch['Father'];
$stu_lname = $fetch['CfLastName'];
$stu_mothname = $fetch['Mother'];
$txt_fname_mar = $fetch['CfFnameMar'];
$txt_mname_mar = $fetch['CfMnameMar'];
$txt_lname_mar = $fetch['CfLnameMar'];
$txt_mothname_mar = $fetch['CfMotherMar'];
$stu_dob = $fetch['BirthDate'];
$sel_gender = $fetch['Sex'];
$email = $fetch['EMail'];
$mob_no = $fetch['Mobile'];
$sel_quota = $fetch['CfQuotaId'];
$sel_domi = $fetch['CfDomicile'];
$sel_stu_cate = $fetch['Caste'];
$cet_type = $fetch['CfCetType'];
$cet_mark= $fetch['CfCetMk'];
$mark_pcb = $fetch['CfPcbMk'];
$reg_elg_fee = $fetch['CfRegElgFee'];
$admi_date = $fetch['CfAdmiDate'];
$sel_admi_cat = $fetch['CfAdmiCate'];
$sel_state = $fetch['CfState'];
$adhaar = $fetch['Aadhar'];
$voter = $fetch['CfVoterId'];
$sel_ph = $fetch['PhyHand'];
$cet_per = $fetch['CfCetPer'];
$urdu_mk = $fetch['CfUrduMk'];
$engl_mk = $fetch['CfEngliMk'];
$phy_mark = $fetch['CfPhyMk'];
$chem_mark = $fetch['CfChemMk'];
$bio_mark = $fetch['CfBioMk'];

if($m_mode!='add')
{
    $sel_session= $fetch['BatchNo'];//6/2/19
    $sel_course=$m_sel_course = $fetch['CfCoId'];//01-02-2019
    $CoId = $fetch['CfCoId'];//6/2/19
    $CfFcId= $fetch['CfFcId'];
    $Branch=$fetch['Branch'];
	$sel_branch=get_val("select CfBrId from ". TABLE_BRANCH ." where branch_name='$Branch' and CfCoId='$CoId' limit 1","CfBrId");
}

$SqlCourse="select CfLevelId,CoAdmMode from ". TABLE_COURSES ." where CfCoId='$m_sel_course' limit 1";
$ResCourse=fexecute($SqlCourse);
$CourseData = farray_fetch($ResCourse);
extract($CourseData);
$LevelId=$CourseData['CfLevelId'];
$ArrCoAdmMode=array_filter(explode('|',$CoAdmMode));

if(empty($_SESSION['CgCode']))
{ 
    $CfCgId = $fetch['CgId'];
    $QueryColg="select CfCgType from " . TABLE_COLLEGE . " where CgId='$CfCgId'";
    $resultColg=fexecute($QueryColg);
    extract(farray_fetch($resultColg));
    $clg_type=$CfCgType;
}
$sel_nationality = $fetch['Nation'];
$sel_cntry = $fetch['Country'];
$CfSpRules = $fetch['CfSpclRes'];
$sel_org_donate = $fetch['CfOrgDonate'];
$txt_board = $fetch['CfBoardName'];
$sel_caste_cert= $fetch['CfCastCert'];
$sel_caste_val= $fetch['CfCastVal'];
$sel_creamy= $fetch['CfCrmLayr'];
$txt_oth_res=$fetch['CfOthRes'];
$oth_details=$fetch['CfOthDetails'];

if(empty($FullName))
{
    $FullName=$stu_lname." ".$stu_fname." ".$stu_mname." ".$stu_mothname;
}

if($voter=='Upload Form C')
{
    $sel_voting='0';
}
else{
	 $sel_voting='1';
}

$Readonly="";
if($m_mode=='edit' or $m_mode=='FacEdit')
{  
	define('STUDENT_ElGREGFORM_STATUS','ENABLED');
	$CutOffDate =FunCuttoffDate($sel_session,$m_sel_course,$LevelId,$CfCgType,$CgId);
}
else
{  
	define('STUDENT_ElGREGFORM_STATUS','DISABLED');
	$CutOffDate = date("Y-m-d", strtotime($CutOffDate));
}

$EditDisabled="";
if(STUDENT_ElGREGFORM_STATUS=="ENABLED")
{
   if(empty($fact_login) and  empty($scrut_login) and empty($hod_login))
   {
        $Readonly="readonly";
        $EditDisabled="disabled";
   }
}

$GetSnSrNo=GetSnSrNo($sel_session);
$hrefClg="stu_enrollement.php?sel_session=$sel_session&sel_faculty=$CfFcId&sel_course=$CoId&sel_college=$CfCgId&sel_branch=$sel_branch&EmId=$EmId&sel_level=$LevelId";

//if($CoAdmMode=='3')
if(in_array('3',$ArrCoAdmMode))
{
    $EntranceExmName=get_val("select EntName from ".TABLE_EntranceExm." where SnNo='$sel_session' and SnSrNo='$GetSnSrNo' and CfCoId='$m_sel_course' limit 1","EntName");
    if(empty($EntranceExmName))
    {
        $PrevSnNo=get_val("select SnNo from ".TABLE_EntranceExm." where SnSrNo < '$GetSnSrNo' and CfCoId='$m_sel_course' order by EntId desc limit 1","SnNo");
        $EntranceExmName=get_val("select EntName from ".TABLE_EntranceExm." where SnNo='$PrevSnNo' and CfCoId='$m_sel_course' limit 1","EntName");
        if(empty($EntranceExmName) and $m_mode=='add')
        {
            alert_fail($hrefClg, "Entrance Exam is not Assigned .Please Contact to Eligibility Department...!");
        }
        else{
            $EntranceCondi="where SnNo='$PrevSnNo' and CfCoId='$m_sel_course'";
        }
    }
    else
    {
        $EntranceCondi="where SnNo='$sel_session' and SnSrNo='$GetSnSrNo' and CfCoId='$m_sel_course'";
    }

    $sql_cet="select EntId,EntShName from ". TABLE_EntranceExm ." $EntranceCondi";
    $res_cet=fexecute($sql_cet);
    while($cetdata=farray_fetch($res_cet))
    {
        $ArrEntId[]=$cetdata['EntId'];
        $ArrEntShName[]=$cetdata['EntShName'];

    }
    $SqlCetTyp="select EntId,EntShName from ". TABLE_EntranceExm ." $EntranceCondi";
}
else{
    $SqlCetTyp="select EntId,EntShName from ". TABLE_EntranceExm ." where CfCoId < 0";
}
$ApproveStatusArr=array("N","");


?>
<!DOCTYPE html>
<html lang="en">
<head>
<script type="text/javascript" src="../js/jsapi.js"></script>
<script type="text/javascript" src="../js/JsFunctions.js"></script>
<script type="text/javascript" src="../js/moment.min.js"></script>
<script type="text/javascript">
    function paid(){
        document.stu_app.action='../phpToolKit/Sample Project - Standard/meTrnReq.php';
    }
</script>
<style type="text/css">
    .tdclass{
        padding-bottom: 1px!important;
        padding-top: 1px!important;
    }
</style>
<script>

function checkDelete(QualId)
{
      var flag=confirm('Are you sure?');
      if(flag==true)
      {
        ajax_combo3("stud_reg_formAjax.php","#stu_app","#store","",".body_overlay","DeleteQuali",QualId);
      }
      else{
        return false;
      }
}
</script>
<script>
$(function(){
    var mode=$('#mode').val();
    if(mode==''){
        if($("#upload_doc").length !=0)
        {
            document.getElementById("upload_doc").focus();
        }
        if($("#Pay").length !=0)
        {
            document.getElementById("Pay").focus();
        }
    }
    var dtToday = new Date();
    var month = dtToday.getMonth() - 1 ;
    var day = dtToday.getDate();
    var year = dtToday.getFullYear();
    if(month < 10)
        month = '0' + month.toString();
    if(day < 10)
        day = '0' + day.toString();
    
    var maxDate = year + '-' + month + '-' + day;
    //$('#admi_date').attr('min', maxDate);
});
</script> 
<style type="text/css">
input[type=text] {
    width: 100%;
    box-sizing: border-box;
    outline: none;
    background-color: white;
    border-radius: 0px;
    -webkit-box-sizing: border-box;
    -moz-box-sizing: border-box;
    box-sizing: border-box;
    padding: 0 20px; // Now only left & right padding
}
label {font-size: 13px;}
.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: absolute;left: 0;top: 0;width: 100%;height: 500%;display: none;}
.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
</style>
</head>
<body onload="return clr_rmk();">
<div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
<form name="stu_app" id="stu_app" method="POST" enctype="multipart/form-data" autocomplete="off">
<div class="container-fluid"> <!-- style="overflow-y:scroll;height:540px;" -->
<div class="panel panel-default" style="border-color: #9a9190;margin-top:-10px;">
    <div class="panel-heading" style="background-color: #9a9190; border-color: #9a9190;">Student Details</div>
     <div class="panel-body" style="font-size: 13px;">
        <div class="row">
            <div class="col-md-3 form-group">
                <label>Last Name<font color='red' id="LNameCompulsory"></font></label>
                <input type="text" name="stu_lname" id="stu_lname" class="form-control input-sm"  placeholder="Last Name" style="text-transform:uppercase" maxlength="20" value="<?echo $stu_lname;?>" <?echo $Readonly;?>>
            </div>
        
            <div class="col-md-3 form-group">
                <label>First Name<font color='red' id="FNameCompulsory"></font></label>
                <input type="text" name="stu_fname" id="stu_fname" class="form-control input-sm" placeholder="First Name" style="text-transform:uppercase" maxlength="20" value="<?echo $stu_fname;?>" <?echo $Readonly;?>>
            </div>
            
            <div class="col-md-3 form-group">
                <label>Middle Name<font color='red' id="MNameCompulsory"></font></label>
                <input type="text" name="stu_mname" id="stu_mname" class="form-control input-sm"  placeholder="Middle Name" style="text-transform:uppercase" maxlength="20" value="<?echo $stu_mname;?>" <?echo $Readonly;?>>
            </div>
            
            <div class="col-md-3 form-group">
                <label>Mother Name<font color='red' id="MotherNameCompulsory"></font></label>
                <input type="text" name="stu_mothname" id="stu_mothname" class="form-control input-sm"  placeholder="Mother Name" style="text-transform:uppercase" maxlength="20" value="<?echo $stu_mothname;?>" <?echo $Readonly;?>>

            </div>
             

            <div class="col-md-3 form-group">
                <input type="text" name="txt_lname_mar" id="txt_lname_mar" value="<? echo $txt_lname_mar;?>" class="form-control input-sm" placeholder="&#2310;&#2337;&#2344;&#2366;&#2357;&#2306;" maxlength="40" onkeypress="return valAlphabetic(event);">
                 
            </div>
            
            <div class="col-md-3 form-group">
                <input type="text" name="txt_fname_mar" id="txt_fname_mar" class="form-control input-sm" value="<? echo $txt_fname_mar;?>" placeholder="&#2357;&#2367;&#2342;&#2381;&#2351;&#2366;&#2352;&#2381;&#2341;&#2381;&#2351;&#2366;&#2306;&#2330;&#2375; &#2344;&#2366;&#2357;&#2306;" maxlength="40" onkeypress="return valAlphabetic(event);">

            </div>
            
            <div class="col-md-3 form-group">
                <input type="text" name="txt_mname_mar" id="txt_mname_mar" class="form-control input-sm" value="<? echo $txt_mname_mar;?>" placeholder="&#2357;&#2337;&#2367;&#2354;&#2366;&#2306;&#2330;&#2375; / &#2346;&#2340;&#2368;&#2330;&#2375; &#2344;&#2366;&#2357;&#2306;" maxlength="40" onkeypress="return valAlphabetic(event);">
            </div>

            <div class="col-md-3 form-group">
                <input type="text" name="txt_mothname_mar" class="form-control input-sm" id="txt_mothname_mar" value="<? echo $txt_mothname_mar;?>" placeholder="&#2310;&#2312;&#2330;&#2375; &#2344;&#2366;&#2357;&#2306;" maxlength="40" onkeypress="return valAlphabetic(event);">
            </div>
            <div class="col-md-12 form-group" style="padding-bottom: 0px;padding-top: 0px;"><span style="font-size: 12px;color: red;">Note: To Convert English Name into Marathi Type Name And Press Enter Key</span></div>
            <div class="col-md-12 form-group">
                <label>Full Name<font color='red' id="MotherNameCompulsory" style="font-size: 12px;"> * (Name As Per Last Qualifing  Examination Certificate or Marksheet)</font></label>
                <input type="text" name="FullName" id="FullName" class="form-control input-sm"  placeholder="Full Name" style="text-transform:uppercase" value="<?echo $FullName;?>" maxlength="255" <?//echo $Readonly;?>>
             </div>
            <div class="col-md-6 form-group">
            <label>Name of College</label>
            <?  $sql="SELECT CgName,CgId from ". TABLE_COLLEGE ." where CgId='$CfCgId'"; 
                sel_property("CgCode",$sql,"CgId","CgName",$CfCgId,'1','0','','form-control input-sm small','disabled');?>
            </div>
            <div class="col-md-3 form-group">
            <label>Course<font color='red'>*</font></label>
            <? $sql="SELECT c.CfCoId as CfCoId, n.CoName as CoName FROM " . TABLE_COCOLLEGES . " as c inner join " . TABLE_COURSES . " as n on c.CCoCode=n.CoCode where c.CCgCode='$CgCode' and c.SnNo='$sel_session' and n.CfCoId='$m_sel_course'  order by id desc limit 1"; 
            sel_property("CoId",$sql,"CfCoId","CoName",$CoId,'1','0','','form-control input-sm small','disabled');

            ?><input type="hidden" name="CoId" id="CoId" value="<? echo $m_sel_course;?>">
           
            </div>

            <div class="col-md-3 form-group">
                <label>Date of Admission<font style="color:red;">*</font></label>
                <input class="form-control input-sm" type="date" name="admi_date" id="admi_date" max=<?echo date("Y-m-d");?> value="<?echo $admi_date;?>" placeholder="Click To Select Admission Date" onfocusout="return IsDateValid('admi_date');" <?echo $Readonly;?>>
                
            </div>
            <div class="col-md-3 form-group"  id="DivCourseJoining">
                <label>Date of Joining to the Course</label>
                <input class="form-control input-sm" type="date" name="CourseJoining" id="CourseJoining" value="<?echo $CfJoinDate;?>" onfocusout="return IsDateValid('CourseJoining');">
            </div>
            <div class="col-md-6 form-group">
                <label>Address For Correspondence<font color='red' id="AddrCompulsory">*</font></label>
                <input type="text" name="Addr1" id="Addr1" class="form-control input-sm" placeholder="Enter Residential Address" value="<?echo $Addr1;?>">
            </div>
            <div class="col-md-3 form-group">
                <label>Email ID<font color='red'>*</font></label>
                <input type="email" name="txt_email" id="txt_email" class="form-control input-sm" placeholder="Enter Email ID" pattern="[A-Za-z0-9._%+-]+@[A-Za-z0-9.-]+\.[A-Za-z]{1,63}$" value="<?echo $email;?>" <?//echo $Readonly;?> >
            </div>
            <div class="col-md-3 form-group">
                <label>Mobile No.<font color='red'>*</font></label>
                <input type="text" name="txt_mob_no" class="form-control input-sm" id="txt_mob_no" maxlength="10" onkeypress="return isNumber(event)" placeholder="Enter Mobile No." value="<?echo $mob_no;?>" <?//echo $Readonly;?> >
            </div>
            <div class="col-md-3 form-group">
                <label>Gender<font color='red'>*</font></label>
                <? sel_property("sel_gender","select CdCode,CdDesc from " . TABLE_CODES . " WHERE CdType='SX' order by CdSeq",'CdCode','CdDesc',$sel_gender,'0','1','','form-control input-sm small'); ?>
            </div>
            <div class="col-md-3 form-group">
                <label>Date of Birth <font style="color:red;">*</font></label>
                <input class="form-control input-sm" type="date" name="txt_dob" id="txt_dob" value="<?echo $stu_dob;?>" placeholder="Click To Select BirthDate" onchange="return dates();" <?//echo $Readonly;?>>
            </div>

            <div class="col-md-3 form-group" id="DivBirthPlace">
                <label>Birth Place</label>
                <input class="form-control input-sm" type="text" name="BirthPlace" id="BirthPlace" value="<?echo $BirthPlace;?>" placeholder="Enter Birth Place" >
            </div>
            
            <div class="col-md-3 form-group">
                <label>Nationality<font color='red'>*</font></label>
                <SELECT class="form-control input-sm input-sm" name="sel_nationality" id="sel_nationality" value="<? echo $sel_nationality;?>" onchange="return country(this.value);">
                    <option value="">Select</option>
                    <option value="IN" <?if($sel_nationality=='IN'){?> selected <?}?>>Indian</option>
                    <option value="O"  <?if($sel_nationality=='O'){?> selected <?}?>>Other</option>
                </SELECT>
            </div>
            <div class="col-md-3 form-group">
                <label>Country<font color='red'>*</font></label>
                <?php  select_country($condition,$refresh,$required,$size,"form-control input-sm",$disabled,$label); ?>
            </div>
            <div class="col-md-3 form-group">
                <label>Domicile<font color='red'>*</font></label>
                <? sel_property("sel_domi","select CdCode,CdDesc from " . TABLE_CODES . " WHERE CdType='DO' order by CdSeq",'CdCode','CdDesc',$sel_domi,'0','0','','form-control input-sm')?>
            </div>
            <div class="col-md-3 form-group">
                <label>State<font color='red'>*</font></label>
                 <?php  $sql_state="select StateId,StateName from " . TABLE_STATE;
                sel_property("sel_state","select StateId,StateName from " . TABLE_STATE,'StateId','StateName',$sel_state,'0','0','','form-control input-sm','')?>
            </div>
            <div class="col-md-3 form-group">
                <label>Aadhaar Card Number</label>
                <input type="text" name="txt_adhar" id="txt_adhar" class="form-control input-sm" placeholder="Enter Aadhaar Card Number" value="<?echo $adhaar;?>" maxlength="15" onkeypress="return isNumber(event)" >
            </div>
            
            <div class="col-md-3 form-group">
                <? select_yesno('Do You Have Voting Card?<font color="red">*</font>','sel_voting','sel_voting','','ajax_combo3("stud_reg_formAjax.php","#stu_app","#ListDoc","",".body_overlay","ShowDocumentList")',$ymsg,$nmsg,$compl,'1')?>
            </div>
            <div class="col-md-3 form-group">
                <label>Voter ID<font color='red'>*</font></label>
                <input type="text" name="txt_voter" id="txt_voter" class="form-control input-sm" placeholder="Enter Voter ID" value="<?echo $voter;?>"  maxlength="20" >
            </div>
            
            <div class="col-md-3 form-group">
                <label>Physically Handicapped<font color='red'>*</font></label>
                <? sel_property("sel_ph","select CdCode,CdDesc from " . TABLE_CODES . " WHERE CdType='OTHER' order by CdSeq",'CdCode','CdDesc',$sel_ph,'1','','','form-control input-sm',$disabled,'ajax_combo3("stud_reg_formAjax.php","#stu_app","#ListDoc","",".body_overlay","ShowDocumentList")');?>
            </div>
            <div class="col-md-3 form-group">
                <? select_yesno('Would You Like To Donate Organ?<font color="red">*</font>','sel_org_donate','sel_org_donate','')?>
            </div>
            
            <div class="col-md-3 form-group">
                <label>Constitutional Category of Student<font color='red'>*</font></label>
                <?sel_property("sel_stu_cate","select CatId,CatName from ". TABLE_CATEMASTER ." WHERE CatType='1' and CatCode not in('GEN','STP','STH','MOBC') and IsActive='1' and IsStuCate='1'",'CatId','CatName',$sel_stu_cate,'1','0','','form-control input-sm',$EditDisabled1,' ask_validity();ajax_combo3("stud_reg_formAjax.php","#stu_app","#ListDoc","",".body_overlay","ShowDocumentList");');
                if($m_mode=='edit'){ ?> <input type="hidden" name="Hidsel_stu_cate" id="Hidsel_stu_cate" value="<? echo $sel_stu_cate;?>"><?} 	
                 ?>
            </div>

            <div class="col-md-3 form-group" id="Divsel_stu_subcate">
                <label>Sub-Caste of Student</label>
                <?php sel_property("sel_stu_subcate","select CatId, CatName from ". TABLE_CATEMASTER ." WHERE CatType='2' and PCatId='$sel_stu_cate' and IsActive='1'",'CatId','CatName',$SubCatId,'1','0','','form-control input-sm',$EditDisabled1,'return ask_validity()');
                if($m_mode=='edit'){ ?> <input type="hidden" name="Hidsel_stu_subcate" id="Hidsel_stu_subcate" value="<? echo $SubCatId;?>"><?}
                ?>
            </div>

            <div class="col-md-3 form-group">
                <label> Category of Admission <font color='red'>*</font></label>
                <?
                if($LevelId=='5')
                {
                    $SqlAdmitCate="select CatId,CatName from ". TABLE_CATEMASTER ." WHERE CatType='1' and CatCode not in('GEN','STP','STH','MOBC') and IsActive='1'  and IsAdmCate='1' and CatId='2' ";
                }
                else{
                     $SqlAdmitCate="select CatId,CatName from ". TABLE_CATEMASTER ." WHERE CatType='1' and CatCode not in('GEN','STP','STH','MOBC') and IsActive='1'  and IsAdmCate='1'";
                }
                sel_property("sel_admi_cat",$SqlAdmitCate,'CatId','CatName',$sel_admi_cat,'1','0','','form-control input-sm',$EditDisabled1,' ask_validity();ajax_combo3("stud_reg_formAjax.php","#stu_app","#ListDoc","",".body_overlay","ShowDocumentList");');
                if($m_mode=='edit'){ ?> <input type="hidden" name="Hidsel_admi_cat" id="Hidsel_admi_cat" value="<? echo $sel_admi_cat;?>"><?}

                ?>
            </div>
            <div class="col-md-3 form-group">
                <? select_yesno('Do You Have Caste Certificate?<font color="red">*</font>','sel_caste_cert','sel_caste_cert','','ajax_combo3("stud_reg_formAjax.php","#stu_app","#ListDoc","",".body_overlay","ShowDocumentList")',$ymsg,$nmsg,$compl,'1');?>
            </div>
            
            <div class="col-md-3 form-group">
                
                <label>Do You Have Caste Validity Certificate?<font color="red">*</font></label>
                <select name="sel_caste_val" id="sel_caste_val" class="form-control input-sm" onchange='ajax_combo3("stud_reg_formAjax.php","#stu_app","#ListDoc","",".body_overlay","ShowDocumentList")'> 
                    <option value="">Select</option>
                    <option value="1" <? if($sel_caste_val=='1'){?> selected <?}?>>Yes</option>
                    <option value="0" <? if($sel_caste_val=='0'){?> selected <?}?>>No</option>
                    <option value="2" <? if($sel_caste_val=='2'){?> selected <?}?> id="PreFrmt">Prescribed Format</option>
                    
                </select>
            </div>
            <div class="col-md-3 form-group">
                <? select_yesno('Do You Have NCL Certificate?<font color="red">*</font>','sel_creamy','sel_creamy','','ajax_combo3("stud_reg_formAjax.php","#stu_app","#ListDoc","",".body_overlay","ShowDocumentList")',$ymsg,$nmsg,$compl,'1')?>
            </div>

            <div class="col-md-3 form-group">
               <label>Non Creamy Layer Validity Date</label>
                <input class="form-control input-sm" type="date" name="sel_creamyDte" id="sel_creamyDte" value="<? echo $CfCrmLayrDate;?>"  onfocusout="ajax_combo3('stud_reg_formAjax.php','#stu_app','#res1','','.body_overlay','ChkNonCreamy');">
            </div>
            
            
            <div class="col-md-3 form-group" id="quota_div">
                <label>Type of Quota<font color='red'>*</font></label>
                <?php 
                $sql="SELECT q.QuotaId as QuotaId, q.QuotaName as QuotaName FROM " . TABLE_QUOTA . " as q inner join " . TABLE_ASSIGN_QUOTA . " as c on q.QuotaId=c.QuotaId where c.CTypeId='$clg_type' and c.CfCoId='$CoId'"; 
                $IsQuota=mysqli_num_rows(fexecute($sql));
               if($IsQuota=='0'){ alert_fail("stu_enrollement.php", "Please check quota assignment / check college type in `College List`");}
                sel_property("sel_quota",$sql,'QuotaId','QuotaName',$sel_quota,'1','0','','form-control input-sm','','ajax_combo3("ajax_admin.php","#stu_app","#reg_fees_div","",".body_overlay","sel_quota");');?>
            </div>
            <div class="col-md-3 form-group" id="ISNRI_div">
               <?$disComo="";
               if($IsNRI!='')
               {
                    $disComo="";
               }
               else
               {
                    $disComo="disabled";
               }
               select_yesno('Is-NRI<font color="red">*</font>','ISNRI','IsNRI',$disComo,$onClick);

               ?>
            </div>

            <div class="col-md-3 form-group" id="DivCouncilRgNo">
                <label>Central/State Council Permanent RgNo</label>
                <?if($LevelId!='2')
                {
                	$OnclickCounRgNo='ajax_combo3("stud_reg_formAjax.php","#stu_app","#DivQualiRgNo","",".body_overlay","QualiRgNo");';
                }?>
                <input type="text" name="CouncilRgNo" class="form-control input-sm disb" id="CouncilRgNo" placeholder="Enter Centra/State Council Permanent RgNo" value="<?echo $CntCouncilRgNo;?>" onblur='<? echo $OnclickCounRgNo;?>' >
            </div>
            <div class="col-md-3 form-group" id="DivCouncildate">
                <label>Central/State Council Permanent Valid Upto<font color='red' id="CouncildateCompulsory">*</font></label>
                <input type="date" name="Councildate" class="form-control input-sm" id="Councildate" value="<?echo $CntCouncilDate;?>" onfocusout="return IsDateValid('Councildate');" >
            </div>
             <div class="col-md-3 form-group" id="DivBoard">
                <label>Name of HSC / CBSC / ICSE Board<font color='red'>*</font></label>
                <input  type="text" name="txt_board" id="txt_board" value="<? echo $txt_board;?>" class="form-control input-sm">
            </div>
            <div class="col-md-3 form-group" id="DivSplRes">
                <label>Special Reservation</label><br>
                <span>
                    <input type="checkbox" name="SpclRes[]" id="ChkDef" value="DEF" <? if(strpos($CfSpRules,'DEF')!=false){?>checked<?}?>>DEF&nbsp;&nbsp;
                    <input type="checkbox" name="SpclRes[]" id="ChkPwd" value="PWD" <? if(strpos($CfSpRules,'PWD')!=false){?>checked<?}?>>PWD&nbsp;&nbsp;
                    <input type="checkbox" name="SpclRes[]" id="ChkHa" value="HA" <? if(strpos($CfSpRules,'HA')!=false){?>checked<?}?>>HA&nbsp;&nbsp;
                    <input type="checkbox" name="SpclRes[]" id="ChkMkb" value="MKB" <? if(strpos($CfSpRules,'MKB')!=false){?>checked<?}?>>MKB&nbsp;&nbsp;
                    <input type="checkbox" name="SpclRes[]" id="ChkOth" value="OTH" <? if(strpos($CfSpRules,'OTH')!=false){?>checked<?}?>>OTHERS
                </span>
            </div>
            <div class="col-md-3 form-group" id="DivOtherRed">
                <label>Other Reservation Details</label>
                <?
                if($m_mode=='view'){ 
                	?>
                    <input type="text" value="<? echo $txt_oth_res;?>" class="form-control input-sm" name="txt_oth_res" id="txt_oth_res" disabled>
                <?}else{?>
                    <input type="text" name="txt_oth_res" id="txt_oth_res" value="<? echo $txt_oth_res;?>" class="form-control input-sm" >
                <?}?>
            </div>
            
            <div class="col-md-3 form-group" id="DivCetTy">
                <label>CET Type<font color='red'>*</font></label>
                <? 
                sel_property("cet_type",$SqlCetTyp,'EntId','EntShName',$cet_type,'0','1','','form-control input-sm small');
                ?>
            </div>
            <div class="col-md-3 form-group" id="Divcet_mark">
                <label id="labelMks"><? //echo $EntranceExmName;?> Marks<font color='red'>*</font></label>
                <input type="text" name="cet_mark" id="cet_mark" value="<?echo $cet_mark;?>"    class="form-control input-sm" onkeypress="return isNumber(event)" placeholder="Enter <? echo $EntranceExmName;?> Marks" maxlength="3">
            </div>
            <div class="col-md-3 form-group" id="Divcet_per">
                <label id="labelPerc"><?// echo $EntranceExmName;?> Percentile</label>
                <input type="text" name="cet_per" id="cet_per" value="<?echo $cet_per;?>" class="form-control input-sm" onkeypress="return isNumber(event)" placeholder="Enter <? echo $EntranceExmName;?> Percentile" onkeyup="this.value=this.value.replace(/(\.\d\d\d\d)\d+|([\d.]*)[^\d.]/, '$1$2');">
                

            </div>
            <div class="col-md-3 form-group" id="Divengl_mk">
                <label>Marks in English</label>
                <input type="text" name="engl_mk" id="engl_mk" value="<?echo $engl_mk;?>" class="form-control input-sm" onkeypress="return isNumber(event)" onblur="sum1();" placeholder="Enter Marks In English" maxlength="3">
            </div>
            
            <div class="col-md-3 form-group" id="Divurdu_mk">
                <label>Marks in Urdu / Arebic / Parshian</label>
                <input type="text" name="urdu_mk" id="urdu_mk" value="<?echo $urdu_mk;?>" class="form-control input-sm" onkeypress="return isNumber(event)" onblur="sum1();" placeholder="Enter Marks In Urdu" maxlength="3">
            </div>
            <div class="col-md-3 form-group" id="Divphy_mark">
                <label>Marks in Physics</label>
                <input type="text" name="phy_mark" id="phy_mark" value="<?echo $phy_mark;?>" class="form-control input-sm"  onblur="sumpcmb();" onkeypress="return isNumber(event)" placeholder="Enter Marks In Physics" maxlength="3">
            </div>
            
            <div class="col-md-3 form-group" id="Divchem_mark">
                <label>Marks in Chem/Math/Comp. Sci.(BASLP)</label>
                <input type="text" name="chem_mark" id="chem_mark" value="<?echo $chem_mark;?>" class="form-control input-sm"  onblur="sumpcmb();" onkeypress="return isNumber(event)" placeholder="Enter Marks In Chemistry" maxlength="3">
            </div>
            <div class="col-md-3 form-group" id="Divbio_mark">
                <label>Marks in Biology / Maths(BP&O)</label>
                <input type="text" name="bio_mark" id="bio_mark" value="<? echo $bio_mark;?>" class="form-control input-sm" onblur="sumpcmb();" onkeypress="return isNumber(event)" placeholder="Enter Marks In Biology" maxlength="3">
            </div>
            <div class="col-md-3 form-group" id="Divpassing_month">
                <label><? echo $EntranceExmName;?> Month and Year of Passing<font color='red'>*</font></label>
                <input type="month" name="passing_month" class="form-control input-sm " id="passing_month"  value="<?echo $NeetYop;?>">
            </div>
            <div class="col-md-3 form-group" id="Divmark_pcb">
                <label>Total Marks(Phy/Chem/Math/Bio)<font color='red'>*</font></label>
                <input type="text" name="mark_pcb" class="form-control input-sm" id="mark_pcb" onkeypress="return isNumber(event)" placeholder="Enter Total Marks" value="<?echo $mark_pcb;?>" >
            </div>
            <div class="col-md-3 form-group" id="DivDegFromMuhs"><?
                $onClick="ajax_combo3('stud_reg_formAjax.php','#stu_app','#DivAquiredColg','','.body_overlay','Sel_AquiredColg');";?>
                <label> Last Degree Acquired From MUHS ?<font color="red">*</font></label>
                <select name="DegFromMuhs" id="DegFromMuhs" class="form-control input-sm" onchange="<? echo $onClick;?>"  <? //echo $disabled;?>> 
                    <option value="">Select</option>
                    <option value="1" <? if($IsMuhsStud=='1'){?> selected <?  }?> >Yes</option>
                    <option value="3" <? if($IsMuhsStud=='3'){?> selected <? } ?> >No</option>
                    <option value="2" <? if($IsMuhsStud=='2'){?> selected <? } ?> >Same College</option>  
                </select>
                <input type="hidden" name="HidDegFromMuhs" id="HidDegFromMuhs" value="<? echo $IsMuhsStud;?>">
            </div>

            <div class="col-md-3 form-group" id="DivAquiredColg">
               <label>If Acquired From MUHS ,College <font color="red">*</font></label> 
                <?  $AquiredColg=$MuhsClgId;
                sel_property("AquiredColg","select CgId,CgName from ".TABLE_COLLEGE." WHERE CfFcId='$CfFcId' and CfCgAffTo='1'",'CgId','CgName',$AquiredColg,'0','0','','form-control input-sm disb','',''); ?>
                <input type="hidden" name="AquiredColg" id="AquiredColg" value="<? echo $AquiredColg;?>"> 
            </div>
            
            
            <div class="col-md-3 form-group" id="DivInServiceQuoto">
                <? 
                $onClick='';
                if($LevelId=='8'){
                    $onClick="ajax_combo3('stud_reg_formAjax.php','#stu_app','#DivInServiceQuotoY','','.body_overlay','InServiceY');";
                } 
                select_yesno('In-Service Quota,If Any<font color="red">*</font>','InServiceQuoto','InSrvcQuota','',$onClick);?>
            </div>
            <div class="col-md-3 form-group" id="DivInServiceQuotoY"><?
                if($InServiceQuoto=='1'){ $disabled="disabled";$InSrvcQuotaTyp='';} else{$disabled="";}?>
                <label>In-Service Quota Type</label><font style="color: red;">*</font>
                <select name="InServiceTy" id="InServiceTy" <? echo $disabled;?> class="form-control input-sm">
                    <option value="">Select</option>
                    <option value="IT" <? if($InSrvcQuotaTyp=="IT"){?> selected <?}?>>In-Service Teacher</option>
                </select>
            </div>
            
            <div class="col-md-3 form-group" id="DivBondedStud">
                <? select_yesno('Bonded Student <font color="red">*</font>','BondedStud','BondStud','')?>
            </div>
            <div class="col-md-3 form-group" id="DivBondedDate">
                <? //$bondvalidDate=GetValidityDate($sel_session,$GetSnSrNo,$LevelId,'25',$CfFcId,$CoId);?>
                <label>Bonded Date</label>
                <input class="form-control input-sm" type="date" name="BondedDate" id="BondedDate" value="<?echo $BondDt;?>"  onfocusout="ajax_combo3('stud_reg_formAjax.php','#stu_app','#res1','','.body_overlay','ChkBondedDt');">
            </div><?
            if($LevelId!='5')
            {?>
                <div class="col-md-3 form-group" id="DivInternDate">
                    <? //$InternvalidDate=GetValidityDate($sel_session,$GetSnSrNo,$LevelId,'26',$CfFcId,$CoId);?>
                    <label>Internship Complete Date<font color="red" id="InternDateCompulsory">*</font></label>
                    <input type="date" name="InternDate" class="form-control input-sm disb" id="InternDate" value="<?echo $InternCompDt;?>" onfocusout='ajax_combo3("stud_reg_formAjax.php","#stu_app","#res1","",".body_overlay","ChkInternDt");'>
                </div><?
            }?>
            <div class="col-md-3 form-group" id="reg_fees_div" >
                <label>Registration & Eligibility Fee<!-- <font color='red'>* </font> --></label>
                <input type="text" name="reg_elg_fee" class="form-control input-sm" id="reg_elg_fee" onkeypress="return isNumber(event)" placeholder="Enter Registration & Eligibility Fee" value="<?echo $reg_elg_fee;?>">
                <input type="hidden" name="hiddenreg_elg_fee" value="<?echo $reg_elg_fee;?>">
            </div>
            <div class="col-md-3 form-group" id="Divreg_fees_div">
                <label>Other Details, If Any</label>
                <input type="text" name="oth_details" class="form-control input-sm" id="oth_details" placeholder="Enter Other Details If Any" value="<?echo $oth_details;?>">
            </div> 
            <? if($LevelId=='8' and $_SESSION['uniq_id'] and $stage4=='yes')
            {
                $FellowFees=get_val("select Fees from CtCourseFees where FcId='$CfFcId' and LevelId='$LevelId' and QuotaId='0' and ClgTypId='$CfCgType' and FeeType='2' and StudTypId='0' limit 1","Fees");?>
                <div class="col-md-3 form-group" id="Divreg_fees_div">
                    <label>Eligibility Fee</label>
                    <input type="text" name="Fellow_fees" class="form-control input-sm" id="Fellow_fees" value="<?echo $FellowFees;?>">
                    <input type="hidden" name="HidFellow_fees" class="form-control input-sm" id="HidFellow_fees" value="<?echo $FellowFees;?>">

                </div><? 
            }?>
        </div>
        <? 
        if(($m_mode=='edit' and in_array($CfApprovStat,$ApproveStatusArr)) or ($m_mode=='FacEdit') or !empty(hod_login))
        {
            include 'StudQualiDetailsTab.php';
        } ?>

        <span id="store"><?GetListOfCtStudQual($FormNo,$uniq_id,$m_mode,$LevelId,$stage1,$hod_login);?></span>
        <input type="hidden" name="sel_session" id="sel_session" value="<?echo $sel_session;?>" />
        <input type="hidden" name="CoAdmMode" id="CoAdmMode" value="<?echo $CoAdmMode;?>" />
        <input type="hidden" name="CutOffDate" id="CutOffDate" value="<?echo $CutOffDate;?>" />
        <input type="hidden" name="LevelId" id="LevelId" value="<?echo $LevelId;?>" />
        <input type="hidden" name="EmId" id="EmId" value="<?echo $EmId;?>" />
        <input type="hidden" name="Branch" id="Branch" value="<?echo $sel_branch;?>" />
        <input type="hidden" name="stu_role" id="stu_role" value="<?echo $sid;?>">
        <input type="hidden" name="StudRegFormStat" id="StudRegFormStat" value="<?echo STUDENT_ElGREGFORM_STATUS;?>">
        <input type="hidden" name="mode" id="mode" value="<?echo $m_mode;?>">
        <input type="hidden" name="sel_faculty" value="<?echo $sel_faculty;?>">
        <input type="hidden" name="sel_course" value="<?echo $m_sel_course;?>"><!-- dont change variable -->
        <input type="hidden" name="faculty" id="faculty" value="<?echo $CfFcId;?>">
        <input type="hidden" name="voter_id" id="voter_id" value="<?echo $voter;?>">
        <input type="hidden" name="clg_type" id="clg_type" value="<?echo $clg_type;?>">
        <input type="hidden" name="CfCgId" id="CfCgId" value="<?echo $CfCgId;?>">
        <input type="hidden" name="m_uniq_id" id="m_uniq_id" value="<?echo $m_uniq_id;?>">
        <input type="hidden" name="FormNo" id="FormNo" value="<?echo $FormNo;?>">
        <input type="hidden" name="stage4" id="stage4" value="<?echo $stage4;?>">
        <input type="hidden" name="CfApprovStat" id="CfApprovStat" value="<?echo $CfApprovStat;?>">
        <input type="hidden" name="is_hod" id="is_hod" value="<?echo $hod_login;?>"><?
                
        if(STUDENT_ElGREGFORM_STATUS=="DISABLED")
        {
            $DisplayNote="No";
            if($LevelId=='8')
            {     
                $IsPaid=get_val("select order_id from payment_response where order_id='$FormNo' and order_status='sucess' and merchant_param1='$sel_session' and merchant_param2='AdmFees' and merchant_param5='$EmId' and amount!='' limit 1","order_id");
                if(!empty($IsPaid) and $m_mode!='add')
                { 
                    $DisplayNote="Yes";
                }
                elseif(empty($IsPaid) and $m_mode!='add')
                {
                    $DisplayNote="No";
                    echo "<h5><span style='color:red'>Please Submit the Admission Fees To College </span></h5>";
                }else
                {
                    $DisplayNote="Yes"; 
                }
        }
        elseif(in_array($LevelId, $PGLevelId))
        {     
           $DisplayNote="Yes";  
        }
        elseif(!in_array($LevelId, $CommonLevelId))
        {  
            $DisplayNote="Yes"; 
        }
        require_once("StudRegDocs.php"); ?>
        <div id="ListDoc"> asasa</div>  <?
   
        if(($hod_login!="" and $CfApprovStat=='H') or ($CfApprovStat=='H' and $RgNo!=''))
        {?>
            <div style="height:100px;">
                <div id="eligibility">
                    <div class="col-md-3 form-group">
                        <label>Regular and Eligibility: <font style="color:red;">*</font></label><br>
                        <label class="radio-inline"><input onclick="return showRemark(this.value);" type="radio" value="Y" name="is_provi" id="optradio" <? if($CfIsProv=='Y'){ ?> checked <? } ?>>Provision Permanent</label>
                        <label class="radio-inline"><input onclick="return showRemark(this.value);" type="radio" value="N" name="is_provi" id="optradio"  <? if($CfIsProv=='N'){ ?> checked <? } ?>>Grand</label>
                    </div>
                    <div class="col-md-5 form-group" id="provi_rem_div" <?if($CfIsProv=='N'){?> style="display:none;" <?}?> >
                        <label>Provisional Remark:<font style="color:red;">*</font></label><br>
                        <input type="text" name="provi_rem" id="provi_rem" class="form-control input-sm" value=" <? echo $CfProvPrnRmk;?>"/>
                    </div>
                </div>
            </div> <?      
        }
    }
    if($m_mode=='add')
    {?>
        <div align="left" style="padding-left: 30px;"><input type="checkbox" name="chk" value="chk" id="chk" > I hereby confirmed that above said information is correct to the best of my knowledge.</div><?
    }
   
    if(STUDENT_ElGREGFORM_STATUS=="ENABLED") ////update form for college loign
    { 
        $DisplayNote="No";
        if($LevelId=='8')
        {     
            $IsPaid=get_val("select order_id from payment_response where order_id='$FormNo' and order_status='sucess' and merchant_param1='$sel_session' and merchant_param2='AdmFees' and merchant_param5='$EmId' and amount!='' limit 1","order_id");
            if(!empty($IsPaid) and $m_mode!='add')
            { 
                $DisplayNote="Yes";
            }
            elseif(empty($IsPaid) and $m_mode!='add')
            {
                $DisplayNote="No";
                echo "<h5><span style='color:red'>Please Submit the Admission Fees To College </span></h5>";
            }else
            {
                $DisplayNote="Yes";
            } 
        }
        elseif(in_array($LevelId, $PGLevelId))
        {     
           $DisplayNote="Yes";   
        }
        elseif(!in_array($LevelId, $CommonLevelId))
        {  
            $DisplayNote="Yes"; 
        }
        require_once("StudRegDocs.php"); 
        ?><div id="ListDoc"> </div><?
        $ApproveStatusArr=array("N","","VCR");
        if(($m_mode=='edit' and in_array($CfApprovStat,$ApproveStatusArr)) or ($m_mode=='edit' and !empty($hod_login)) or ($m_mode=='FacEdit') and $CfApprovStat!='H')
        {?>
            <div align="left" style="padding-left: 30px;">
                <input type="checkbox" name="chk" value="chk" id="chk" > I hereby confirmed that above said information is correct to the best of my knowledge.
            </div>
            <div class="col-md-5 col-md-offset-5">
                 <input type="button" name="UpdateForm" id="UpdateForm" value="Update Form" class="btn btn-primary btn-sm" onclick='return UpdateFormInfo();'>
                <a name="close_btn" class="btn btn-danger btn-sm" onclick="window.close();">Close</a>
            </div>
            <div id="res1"></div> <?
        }
    }
    
    if(STUDENT_ElGREGFORM_STATUS=="DISABLED")
    {?>
        <div class="col-md-5 col-md-offset-5" id="PRNResp"> <?
            if($_SESSION['uniq_id'] and $DisplayNote!='No')
            { 
               ?> <button type="button" class="btn btn-danger btn-sm" onclick="window.location.href='./stu_home.php'";>Back</button><? 
            } 

            elseif(!$_SESSION['uniq_id'] and ($CfApprovStat=='N' or $CfApprovStat=='VCR' or $CfApprovStat=='') and $_SESSION['CgCode'])
            {?>
                <div id="res1"></div>
                <input class="btn btn-primary btn-sm" type="button" name="btn_save" id="btn_save" value="Save" onClick=' ajax_combo3("stud_reg_formAjax.php","#stu_app","#res1","",".body_overlay","FormSave");'>

                <input class="btn btn-primary btn-sm" type="submit" name="approv_prof" id="approv_prof" value="Approve Profile" onclick="return approv_profile();"><?
                if($m_mode=='add' or $m_mode=='edit' or $m_mode=='FacEdit' )
                {?>
                    <input type="button" name="Cancel" id="Cancel" value="Cancel" class="btn btn-danger btn-sm" onclick='window.location.href="stu_enrollement.php"'><?
                }
            } 
            elseif(!$_SESSION['uniq_id'] and ($CfApprovStat=='C' or $CfApprovStat=='VFR') and $_SESSION['froleid'])
            {?>
                <input class="btn btn-primary btn-sm" type="submit" name="approv_prof" id="approv_prof" value="Approve Profile" onclick="return approv_profile();"><?
            }
            elseif(!$_SESSION['uniq_id'] and ($CfApprovStat=='C' or $CfApprovStat=='VSR') and $_SESSION['scroleid'])
            { ?>
                <input class="btn btn-primary btn-sm" type="submit" name="approv_prof" id="approv_prof" value="Approve Profile" onclick="return approv_profile();"> <?
            }
            elseif(!$_SESSION['uniq_id'] and ($CfApprovStat=='S' or $CfApprovStat=='VHR') and $_SESSION['hroleid'])
            {?>
                <input class="btn btn-primary btn-sm" type="submit" name="approv_prof" id="approv_prof" value="Approve Profile" onclick="return approv_profile();"><?
            } 
            elseif(!$_SESSION['uniq_id'] and ($CfApprovStat=='H') and $_SESSION['hroleid'] and $RgNo=='')
            {?>
                <input type="button" name="btn_approve" value="Genrate PRN" class="btn btn-primary btn-sm" onClick='ajax_combo3("stud_reg_formAjax.php","#stu_app","#PRNResp","",".body_overlay","Approve");'><?
            }
            if(!$_SESSION['uniq_id'])
            {
                $ArrSellevel=($_REQUEST['sel_level']);
                $Arrsel_college=($_REQUEST['sel_college']);
                $Arrsel_course=($_REQUEST['sel_course']);
                $sel_rmkby=($_REQUEST['sel_rmkby']);
                $href="stu_app_list.php?sel_session=$sel_session&sel_faculty=$CfFcId&sel_level=$ArrSellevel&sel_college=$Arrsel_college&sel_course=$Arrsel_course&sel_rmkby=$sel_rmkby"; 
                if($_GET['page']=='enroll')
                {
                    $href="stu_enrollement.php?XXS=$sel_session&sel_faculty=$CfFcId&XXC=$CoId&sel_college=$CfCgId&XXB=$sel_branch&XXE=$EmId&XXL=$LevelId";
                } ?>
                <a id="close_btn" name="close_btn" href="<? echo $href;?>" class="btn btn-danger btn-sm" >Close</a><? 
            } ?>
            <input type='hidden' name="BackUrl" id="BackUrl" value="<? echo $href;?>">
        </div> <?
    }
    elseif(STUDENT_ElGREGFORM_STATUS=="ENABLED" )
    {
        if($_SESSION['uniq_id'])
        {?>
            <div class="col-md-5 col-md-offset-5">
                <input type="submit" name="UpdateForm" id="UpdateForm" value="Update Form" class="btn btn-primary btn-sm" onclick="return application_upload();"> 
                <button type="button" class="btn btn-danger btn-sm" onclick="window.location.href='../student/stu_home.php'";>Back</button>
            </div><?
        }
    }
    if($_SESSION['uniq_id'])
    {   
        $Size=sizeof($ArrComplDoc);
        if($Size>0 and $stage4=='yes')
        {
            $UpdIcr="update icrregnforms set stage4='', CfApprovStat='' where FormNo='$FormNo' and uniq_id='$m_uniq_id' limit 1";
            $ResUpdIcr=fexecute($UpdIcr);
            header('Location: stud_reg_form.php');
        }
    }?>  
</div>
</div>
</div>
</div>
<div id="Response"></div>
</form>
</body><br>
<!-- <script src="../js/jquery1.9.1.js"></script> -->
<?php require_once ("../shared/footer.php"); ?>
</html>
<? if($m_mode=='add' or $m_mode=='edit' or $m_mode=='FacEdit'){?>
 <script type="text/javascript"> 
     ajax_combo("ajax_admin.php","#stu_app","#quota_div","CoId");//check_cutoff('<? echo $CoId;?>');
</script>
<? }?>
<link rel="stylesheet" href="../css/styles.css">
<script src="../js/choosen.js"></script>
<script type="text/javascript">
    $(".chosen").chosen();
</script>
<script> $(document).ready(function() 
{
    Check_FormType('<? echo $LevelId;?>','<? echo $clg_type;?>','<? echo $CfFcId;?>','<? echo $CoAdmMode;?>');
    var simple = '<?php echo $m_mode; ?>';
    if(simple=='edit'){ask_validity(); }
   
    $("#cet_type").change(function()
    {
        var cet_type=document.stu_app.cet_type.value;
        var js_array = [<?php echo '"'.implode('","', $ArrEntId).'"' ?>];
        var EntShName = [<?php echo '"'.implode('","', $ArrEntShName).'"' ?>];
      
        for (i = 0; i < js_array.length; i++) 
        { 
           if(cet_type==js_array[i])
           {
              $("#labelMks").html(EntShName[i]+" Marks<font color='red'>*</font>");             
              $("#labelPerc").html(EntShName[i]+" Percentile");             
           }           
        }                            
    }); 

    var DisableCtrlV = ["#cet_mark","#cet_per"];
    for (i = 0; i < DisableCtrlV.length; i++) 
    { 
        $(document).on("cut copy paste",DisableCtrlV[i],function(e) {
            e.preventDefault();
        });
    }


  $('#cet_per').on('input', function() {
    this.value = this.value
      .replace(/[^\d.]/g, '')             // numbers and decimals only
      .replace(/(^[\d]{2})[\d]/g, '$1')   // not more than 2 digits at the beginning
      .replace(/(\..*)\./g, '$1')         // decimal can't exist more than once
      .replace(/(\.[\d]{4})./g, '$1');    // not more than 4 digits after decimal
  });



});
function UpdateFormInfo(SaveContinue)
{
    $.ajax({
        url: "stud_reg_formAjaxHealthScience.php?spcl_value=UpdateForm&del_id="+SaveContinue,
            type: "POST",
            data:  new FormData($('#stu_app')[0]),
            beforeSend: function() {
                $('.body_overlay').show();
            },
            contentType: false,
            processData:false,
            success: function(response) {
                $('#res1').html(response);
                $('.body_overlay').hide();
            }           
        });
}
</script>