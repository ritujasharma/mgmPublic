
<?php
$CommonLevelId=array("3","4","8");
$PGLevelId=array("3","4","8");
//in_array($LevelId, $CommonLevelId);
$start_dt = date('Y', strtotime('-100 years'));
extract($_POST);//echo $CutOffDate=;
$CutOffDate = date("Y-m-d", strtotime($CutOffDate));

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
    $m_uniq_id=$_GET['UniqId'];
    $FormNo=$_GET['FormNo'];
}
$CgCode=$_SESSION['CgCode']; //for College login and to know student form fill in which college
$QueryColg="select CfCgType,CgId,CfFcId from " . TABLE_COLLEGE . " where CgCode='$CgCode'";
$resultColg=fexecute($QueryColg);
extract(farray_fetch($resultColg));
$CfFcId;
$CfCgId=$CgId;
$clg_type=$CfCgType;

$fact_login=$_SESSION['froleid'];
$scrut_login=$_SESSION['scroleid'];
$hod_login=$_SESSION['hroleid'];


$sel_faculty = $_REQUEST['sel_faculty'];

if($sid){
    $condition="FormNo='$sid' LIMIT 1";
}
elseif($m_mode=='view'){
    $condition="FormNo='$FormNo' LIMIT 1";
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
$Addr1 = $fetch['Addr1'];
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
    $m_sel_course = $fetch['CfCoId'];//01-02-2019
    $CoId = $fetch['CfCoId'];//6/2/19
    $CfFcId= $fetch['CfFcId'];
    $sel_voting='1';
}
//$LevelId =get_val("select CfLevelId from Courses where CfCoId='$CoId' limit 1","CfLevelId");
//$LevelId =get_val("select CfLevelId from ". TABLE_COURSES ." where CfCoId='$m_sel_course' limit 1","CfLevelId");
$SqlCourse="select CfLevelId,CoAdmMode from ". TABLE_COURSES ." where CfCoId='$m_sel_course' limit 1";
$ResCourse=fexecute($SqlCourse);
$CourseData = farray_fetch($ResCourse);
$LevelId=$CourseData['CfLevelId'];
$CoAdmMode=$CourseData['CoAdmMode'];

if(empty($_SESSION['CgCode']))
{ 
    
    $CfCgId = $fetch['CgId'];
    $QueryColg="select CfCgType from " . TABLE_COLLEGE . " where CgId='$CfCgId'";
    $resultColg=fexecute($QueryColg);
    extract(farray_fetch($resultColg));
   // $CfFcId;
    //$CfCgId=$CgId;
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
$CfApprovStat=$fetch['CfApprovStat'];
$stage4=$fetch['stage4'];
$CfProvPrnRmk=$fetch['CfProvPrnRmk'];
$CfIsProv=$fetch['CfIsProv'];
$ProfImg=$fetch['ProfImg'];
$SignImg=$fetch['SignImg'];

if(empty($FullName))
{
    $FullName=$stu_lname." ".$stu_fname." ".$stu_mname." ".$stu_mothname;
}


if($voter=='Not Issued')
{
    $sel_voting='0';
}

$Readonly="";

if(STUDENT_REGFORM_STATUS=="ENABLED")
{
    $Readonly="readonly";
}
$GetSnSrNo=GetSnSrNo($sel_session);
$hrefClg="stu_enrollement.php?sel_session=$sel_session&sel_faculty=$CfFcId&sel_course=$CoId&sel_college=$CfCgId&sel_branch=$sel_branch&EmId=$EmId&sel_level=$LevelId";

if($CoAdmMode=='3')
{
    $EntranceExmName=get_val("select EntName from ".TABLE_EntranceExm." where SnNo='$sel_session' and SnSrNo='$GetSnSrNo' and FacId='$CfFcId' and CfCoId='$m_sel_course' limit 1","EntName");
    if(empty($EntranceExmName))
    {
        $PrevSnNo=get_val("select SnNo from ".TABLE_EntranceExm." where SnSrNo < '$GetSnSrNo' and FacId='$CfFcId' and CfCoId='$m_sel_course' order by EntId desc limit 1","SnNo");
        $EntranceExmName=get_val("select EntName from ".TABLE_EntranceExm." where SnNo='$PrevSnNo' and FacId='$CfFcId' and CfCoId='$m_sel_course' limit 1","EntName");
        if(empty($EntranceExmName) and $m_mode=='add')
        {
            alert_fail($hrefClg, "Please Assign Entrance Exam ...!");
        }
        else{
            $EntranceCondi="where SnNo='$PrevSnNo' and FacId='$CfFcId' and CfCoId='$m_sel_course'";
        }
    }
    else{
        $EntranceCondi="where SnNo='$sel_session' and SnSrNo='$GetSnSrNo' and FacId='$CfFcId' and CfCoId='$m_sel_course'";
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
else
{
    $SqlCetTyp="select EntId,EntShName from ". TABLE_EntranceExm ." where CfCoId < 0";
}





?>
<script> $(document).ready(function() 
{
    Check_FormType('<? echo $LevelId;?>','<? echo $clg_type;?>','<? echo $CfFcId;?>');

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
</script><?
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
<script type="text/javascript">
   
   function valAlphabetic(evt) {
       var charCode;
       var e = evt; 
       charCode = (e.which) ? e.which : event.keyCode;
       if (charCode >= 97 && charCode <= 122 || charCode >= 65 && charCode <= 90 || charCode == 8 || charCode == 32) {
           return true;
       }
       else {
           return false;
       }
   }
</script>
<script type="text/javascript">
   $(document).ready(function () {
       debugger;
       try {
           enableTyping(new Array('txt_lname_mar','txt_fname_mar','txt_mname_mar','txt_mothname_mar'), null, 'NAME', 'mr_in',false);
       }
       catch (err) { alert("CDN Error".err); }
   });
</script>
<style type="text/css">
   .Gist_Typing_Popup_CdacImgDiv{display: none;}
</style>

<script>
$(function(){
    var mode=$('#mode').val();
    if(mode==''){
        //document.getElementById("Pay").focus();
        //alert($("#upload_doc").length);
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
    var month = dtToday.getMonth() - 4 ;
    var day = dtToday.getDate();
    var year = dtToday.getFullYear();
    if(month < 10)
        month = '0' + month.toString();
    if(day < 10)
        day = '0' + day.toString();
    
    var maxDate = year + '-' + month + '-' + day;
    //alert(maxDate);
    $('#admi_date').attr('min', maxDate);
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
/*.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: absolute;left: 0;top: 0;width: 100%;height: 100%;display: none;}*/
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
        <div class="col-md-12"></div>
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
                <label>Gender<font color='red'>*</font></label>
                <? sel_property("sel_gender","select CdCode,CdDesc from " . TABLE_CODES . " WHERE CdType='SX' order by CdSeq",'CdCode','CdDesc',$sel_gender,'0','1','','form-control input-sm small'); ?>
            </div>
            <div class="col-md-3 form-group">
                <label>Date of Admission<font style="color:red;">*</font></label>
                
                <input class="form-control input-sm" type="date" name="admi_date" id="admi_date" max=<?echo date("Y-m-d");?> value="<?echo $admi_date;?>" placeholder="Click To Select Admission Date" onfocusout="return IsDateValid('admi_date');">
                
            </div>
            <div class="col-md-3 form-group"  id="DivCourseJoining">
                <label>Date of Joining to the Course</label>
                <input class="form-control input-sm" type="date" name="CourseJoining" id="CourseJoining" value="<?echo $CfJoinDate;?>" onfocusout="return IsDateValid('CourseJoining');">
            </div>
            
            <div class="col-md-3 form-group">
                <label>Email ID<font color='red'>*</font></label>
                <input type="email" name="txt_email" id="txt_email" class="form-control input-sm" placeholder="Enter Email ID" pattern="[A-Za-z0-9._%+-]+@[A-Za-z0-9.-]+\.[A-Za-z]{1,63}$" value="<?echo $email;?>" <?echo $Readonly;?> required >
            </div>
            <div class="col-md-3 form-group">
                <label>Mobile No.<font color='red'>*</font></label>
                <input type="text" name="txt_mob_no" class="form-control input-sm" id="txt_mob_no" maxlength="10" onkeypress="return isNumber(event)" placeholder="Enter Mobile No." value="<?echo $mob_no;?>" <?echo $Readonly;?> required >
            </div>
            
            <div class="col-md-3 form-group">
                <label>Date of Birth <font style="color:red;">*</font></label>
                <input class="form-control input-sm" type="date" name="txt_dob" id="txt_dob" value="<?echo $stu_dob;?>" placeholder="Click To Select BirthDate" onchange="return dates();" <?echo $Readonly;?>>
            </div>

            
            <div class="col-md-3 form-group">
                <label>Constitutional Category of Student<font color='red'>*</font></label>
                <?php sel_property("sel_stu_cate","select CatId,CatName from ". TABLE_CATEMASTER ." WHERE CatType='1' and CatCode not in('GEN','STP','STH','MOBC') and IsActive='1' and IsStuCate='1'",'CatId','CatName',$sel_stu_cate,'1','0','','form-control input-sm','','return ask_validity()');?>
            </div>

            <div class="col-md-3 form-group" id="Divsel_stu_subcate">
                <label>Sub-Caste of Student</label>
                <?php sel_property("sel_stu_subcate","select CatId, CatName from ". TABLE_CATEMASTER ." WHERE CatType='2' and PCatId='$sel_stu_cate' and IsActive='1'",'CatId','CatName',$SubCatId,'1','0','','form-control input-sm','','return ask_validity()');
                ?>
            </div>

            <div class="col-md-3 form-group">
                <label> Category of Admission <font color='red'>*</font></label>
                <?sel_property("sel_admi_cat","select CatId,CatName from ". TABLE_CATEMASTER ." WHERE CatType='1' and CatCode not in('GEN','STP','STH','MOBC') and IsActive='1'  and IsAdmCate='1'",'CatId','CatName',$sel_admi_cat,'1','0','','form-control input-sm','','return ask_validity()');

                ?>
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
       

        <span id="store"><? //GetListOfCtStudQual($FormNo,$uniq_id,$m_mode,$LevelId); ?></span>
                    
       

   

   <? 
   
    if($m_mode=='add')
    {?>
        <div align="left" style="padding-left: 30px;"><input type="checkbox" name="chk" value="chk" id="chk" > I hereby confirmed that above said information is correct to the best of my knowledge.</div>
        

        <?
    }
    if(!empty($_SESSION['CgCode'])){?>
    <div align="left" style="padding-left: 30px;color: red;">Note : Due to delayed admission process it is hereby notified to the all the concerns who are involved in registration process of Post Graduate  Medical  &  Dental  student enrollment that you are instructed to fill up  following field i.e. 1) Name of the student 2) Name of the college 3) Course ( Subject) 4) Gender 5) Date of admission  6) Date of Joining 7) Email ID 8) Mobile No.9) Date of Birth 10) Constitution Category 11) Admission Category , in the software before cut of date . Filling of further fields will be made available very soon.</div>
    <? }?>
    
    <input type="hidden" name="sel_session" id="sel_session" value="<?echo $sel_session;?>" />
    <input type="hidden" name="CutOffDate" id="CutOffDate" value="<?echo $CutOffDate;?>" />
    <input type="hidden" name="LevelId" id="LevelId" value="<?echo $LevelId;?>" />
    <input type="hidden" name="EmId" id="EmId" value="<?echo $EmId;?>" />
    <input type="hidden" name="Branch" id="Branch" value="<?echo $sel_branch;?>" />
    <input type="hidden" name="stu_role" id="stu_role" value="<?echo $sid;?>">
    <input type="hidden" name="StudRegFormStat" id="StudRegFormStat" value="<?echo STUDENT_REGFORM_STATUS;?>">
    <?if(STUDENT_REGFORM_STATUS=="ENABLED"){$m_mode="update";}?>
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
    <input type="hidden" name="is_hod" id="is_hod" value="<?echo $hod_login;?>">
    <? if($_SESSION['uniq_id'] and STUDENT_REGFORM_STATUS=="DISABLED" and $DisplayNote!='No'){ ?>
    <div align="left" style="padding-left: 30px;<? echo $dischk;?>" style=""><input type="checkbox" name="chk" value="chk" id="chk"  <? if($stage4=='yes'){ ?> checked style="pointer-events: none;" <? }?>> I hereby confirmed that above said information is correct to the best of my knowledge.</div>
    <div align="left"><br><u><span><font color='red'>Note: Dear Candidate, Submission of Form(By Pressing <b>'Submit Form'</b> Button) Is Necessary After Uploading All Documents.***</font></span></u></div>
    <br>

    <? }

    ?>
    
    <?
    if(STUDENT_REGFORM_STATUS=="DISABLED")
    {
    ?>
    <div class="col-md-5 col-md-offset-5"> 
        
        <? 
        if(!$_SESSION['uniq_id'] and ($CfApprovStat=='N' or $CfApprovStat=='VCR' or $CfApprovStat=='') and $_SESSION['CgCode'])
        {?>
            <div id="res1"></div>
            <input class="btn btn-primary btn-sm" type="button" name="btn_save" id="btn_save" value="Save" onClick=' ajax_combo3("stud_reg_formAjax.php","#stu_app","#res1","",".body_overlay","FormSaveAvg");'>

           
            <?if($m_mode=='add')
            {?>
                <input type="button" name="Cancel" id="Cancel" value="Cancel" class="btn btn-danger btn-sm" onclick='window.location.href="stu_enrollement.php"'><?
            }
        } 
        
        if(!$_SESSION['uniq_id'] and $m_mode!='add')
        {
           
            $href="stu_app_list.php?XXS=$sel_session&XXF=$CfFcId&XXC=$CoId&XXCLG=$CfCgId&XXB=$sel_branch&XXE=$EmId&XXL=$LevelId";
            if($_GET['page']=='enroll')
            {

                $href="stu_enrollement.php?XXS=$sel_session&XXF=$CfFcId&XXC=$CoId&XXCLG=$CfCgId&XXB=$sel_branch&XXE=$EmId&XXL=$LevelId";
            }?>
            <a id="close_btn" name="close_btn" href="<? echo $href;?>" class="btn btn-danger btn-sm">Close</a>
        <? 
        } ?>
    </div>
    <?}?>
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
<? if($m_mode=='add'){?>
 <script type="text/javascript"> 
     ajax_combo("ajax_admin.php","#stu_app","#quota_div","CoId");
</script>
<? }?>
<link rel="stylesheet" href="../css/styles.css">
<script src="../js/choosen.js"></script>
<script type="text/javascript">
    $(".chosen").chosen();
</script>
