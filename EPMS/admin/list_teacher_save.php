<?
require_once("../shared/shared_files.php");
extract($_POST);

$del_id=$_REQUEST['del_id'];
$login_id=$_SESSION['login_id'];
$spcl_value=$_REQUEST['spcl_value'];
$ArrDelId=array_filter(explode('|',$del_id));
$TimeStamp=date('Y-m-d h:i:sa');
if($spcl_value=='ShowTblView')
{
   // $sel_faculty_exp_old=get_val("SELECT CfFacId FROM `TeacherProfile` WHERE `TId`='$ArrDelId[0]' limit 1","CfFacId");
    $QueryTeacherProfile="SELECT CfFacId as sel_faculty_exp_old,IsRelieved,CgId as oldCgId FROM `TeacherProfile` WHERE `TId`='$ArrDelId[0]' limit 1";
    $ResQueryTeacherProfile=fexecute($QueryTeacherProfile);
    $DataResQueryTeacherProfile=farray_fetch($ResQueryTeacherProfile);
    extract($DataResQueryTeacherProfile);
    $IsRelieved. $ArrDelId[2];
    if($IsRelieved!='1' and $ArrDelId[2]!='OST')
    {
        echo '<span style="color:red"> Please first re live the teacher and then try to change the faculty</span>';
    }
    else
    {
        ?>
        <table width="100%" border="0">
            <tr>
                <td> <?php 
                    select_faculty("","1","","","form-control input-sm",'disabled','',"Old Faculty","sel_faculty_exp_old","sel_faculty_exp_old");
                    ?>
                </td> 
                
                <td style=" padding-right: 0px; padding-left: 40px;"> <?php 
                    select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("list_teacher_save.php","#exam_list","#collegecombo","","","ShowCollege");',"","sel_faculty","sel_faculty",'1');
                    ?>
                </td> 
                
            </tr>
            <tr>
                <td style=" padding-right: 0px; padding-left: 40px;" > <?php 
                    if ($Type=='OST') 
                    {
                        $NonAff_CgId=1;
                    }
                    if(COLLEGE_MASTER_MODE=='HELATH_SCIENCE')
                    {
                        $condition1=" where CfFcId='$sel_faculty_exp_old'";
                    }
                    else
                    {
                        $condition1=" where CfFcId like '%|$sel_faculty_exp_old|%'";
                    }
                    select_college('','','','form-control input-sm','disabled',$condition1,'Old College','','1','','','','oldCgId','','$NonAff_CgId');
                    $condition1="";
                    ?>
                </td>
                <td style=" padding-right: 0px; padding-left: 40px;" id="collegecombo"> <?php 
                    if(COLLEGE_MASTER_MODE=='HELATH_SCIENCE')
                    {
                        $condition1=" where CfFcId='$sel_faculty_exp_old'";
                    }
                    else
                    {
                        $condition1=" where CfFcId like '%|$sel_faculty_exp_old|%'";
                    }
                    select_college('','','','form-control input-sm',$disabled,$condition1,'College','','1','','','','','','1');
                    $condition1="";
                    ?>
                </td>
            </tr>
            <tr>
              
                <td align="center" colspan="2" style="padding-right: 0px; padding-left: 60px;  padding-top: 30px !important;">
                    <input type="button" name="" id="" value=" Submit " class="btn btn-primary" onclick='ajax_combo3("list_teacher_save.php","#exam_list","#res","",".body_overlay","SaveActivity");'>
                </td>
                
            </tr>
        </table>
        <input type="hidden" name="Enc" id="Enc" value="<?php echo $ArrDelId[1];?>">
        <input type="hidden" name="TTD" id="TTD" value="<?php echo $ArrDelId[0];?>">
        <input type="hidden" name="Type" id="Type" value="<?php echo $ArrDelId[2];?>">
        <input type="hidden" name="sel_faculty_exp_old" id="sel_faculty_exp_old" value="<?php echo $sel_faculty_exp_old;?>">
        <br><br>
        <div id="res"></div>
        <?
    }
   
}
elseif($spcl_value=='ShowCollege')
{
    if ($Type=='OST') 
    {
        $NonAff_CgId=1;
    }
    if(COLLEGE_MASTER_MODE=='HELATH_SCIENCE')
    {
        $condition1=" where CfFcId='$sel_faculty'";
    }
    else
    {
        $condition1=" where CfFcId like '%|$sel_faculty|%'";
    }
    select_college('','','','form-control input-sm',$disabled,$condition1,'College','','1','','','','','',$NonAff_CgId);
    $condition1="";
}
elseif($spcl_value=='SaveActivity')
{
    $Id=$TTD;
    $SqlTeacherProfile="SELECT ExtraDetails,CgId FROM `TeacherProfile` WHERE `TId`='$Id' limit 1";
    $ResSqlTeacherProfile=fexecute($SqlTeacherProfile);
    $Data=farray_fetch($ResSqlTeacherProfile);
    extract($Data);
    $ArrExtraDetails=json_decode($ExtraDetails,true);
   
    if(empty($sel_faculty) or empty($sel_college))
    {
        new_alert('fa fa-warning', 'WARNING', 'Please Select Faculty / College...!', 'Red', 'close','','','',$HtmlEle);exit();
    }
    else
    {
        $JsonArr=array(
            "Activity"=>"FacultyChange",
            "TID"=>$Id,
            "OldFcId"=>$sel_faculty_exp_old,
            "NewFcId"=>$sel_faculty,
            "OldCollege"=>$CgId,
            "NewCollege"=>$sel_college,
            "UpdatedAt"=>$TimeStamp,
            "UpdatedBy"=>$login_id
        );
        $MainJsonArr[]=$JsonArr;
        if(!empty($ArrExtraDetails))
        {
            foreach($ArrExtraDetails as $EDetails)
            {
                $MainJsonArr[]=$EDetails;
            }
        }
        $JsonEncodeArr=json_encode($MainJsonArr);
        $CgCode=get_val("SELECT CgCode FROM `Colleges` WHERE `CgId` = '$sel_college' limit 1","CgCode");
        $UpdateTeacherProfile="update TeacherProfile set CfFacId='$sel_faculty',ExtraDetails='$JsonEncodeArr',CgId='$sel_college',CgCode='$CgCode' where TId='$Id' limit 1 ";
        $ResUpdateTeacherProfile=fexecute($UpdateTeacherProfile);
        if($ResUpdateTeacherProfile)
        {
            if($Type=='OST')
            {
                $Link="list_teacher_ost.php";
            }
            else{
                $Link="ReleaseTeacherList.php";
            }
            new_alert('fa fa-check', 'Success', 'Activity Done Successfully...!', 'Green', 'close',$Link,'','','');
        }
        else{
            new_alert('fa fa-warning', 'WARNING', 'Failed To do the activity.Please try again...!', 'Red', 'close','','','',$HtmlEle);
            exit();
        }
    }
}
?>