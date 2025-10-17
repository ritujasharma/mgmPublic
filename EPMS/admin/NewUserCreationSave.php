<?
require_once("../shared/shared_files.php");
extract($_POST);
$loginId=$_SESSION['login_id'];

if($_REQUEST['spcl_value']=='UserSelection')
{
    $DisableFieldArray=['ArrDeptId','ArrFcId','ArrCoLvl','ArrCoId','sel_college','ArrBrId'];
    foreach($DisableFieldArray as $SingleField)
    {
        ?><script type="text/javascript">$("#<? echo $SingleField; ?>").prop("disabled",false);</script><?
    }

    if($user_type=='R78' or $user_type=='R79' or $user_type=='OAE1')
    {
        $DisableFieldArray=['ArrDeptId','ArrFcId','ArrCoLvl','ArrCoId','sel_college','ArrBrId'];
        foreach($DisableFieldArray as $SingleField)
        {
            ?><script>$("#<? echo $SingleField; ?>").prop("disabled",true);</script><?
        }
    }
    elseif($user_type=='R1' and FOOTER_MODE=='CMI' and PARAM_CONFIG_MODE!='BATU')
	{
		$DisableFieldArray=['ArrFcId','ArrCoLvl','ArrCoId','ArrBrId'];
		foreach($DisableFieldArray as $SingleField)
		{
			?><script type="text/javascript">$("#<? echo $SingleField; ?>").prop("disabled",true);</script><?
		}
	}
    elseif($user_type!='R1' and $user_type!='R77' and $user_type!='R81' and $user_type!='R82')
    {
        ?><script type="text/javascript">$("#sel_college").prop("disabled",true);</script><?
    }
}
elseif($_REQUEST['spcl_value']=='DeptSelection')
{
    ?>
    <label for="FacultyId">Faculty<span style="color:red">*</span></label>
    <select name="ArrFcId[]" id="ArrFcId" class="form-control input-sm" multiple="multiple" onclick='ajax_combo3("NewUserCreationSave.php","#NewUser","#DivCoLvl","",".body_overlay","FacultySelection")'>
        <?  
            $SqlFaculty="select CfFacId, FcDesc from Faculty where EntryStat='1'";
            $ResFaculty=fexecute($SqlFaculty);
            while($GetFaculty=farray_fetch($ResFaculty))
            {
                $MultiFcId = $GetFaculty['CfFacId'];
                $MultiFcDesc = $GetFaculty['FcDesc']; 
                $ArruserFcId = explode('|', $CfFacId);?>
                <option <? if(in_array($MultiFcId,$ArruserFcId)){?> selected <?}?> value="<?=$MultiFcId;?>"><?=$MultiFcDesc;?></option>
            <? 
            } 
        ?>
    <select>
    <?
    $DisableFieldArray=['ArrDeptId','ArrFcId','ArrCoLvl','ArrCoId','sel_college','ArrBrId'];
    foreach($DisableFieldArray as $SingleField)
    {
        ?><script type="text/javascript">$("#<? echo $SingleField; ?>").prop("disabled",false);</script><?
    }

    if($user_type=='R78' or $user_type=='R79' or $user_type=='OAE1')
    {
        $DisableFieldArray=['ArrDeptId','ArrFcId','ArrCoLvl','ArrCoId','sel_college','ArrBrId'];
        foreach($DisableFieldArray as $SingleField)
        {
            ?><script type="text/javascript">$("#<? echo $SingleField; ?>").prop("disabled",true);</script><?
        }
    }
    elseif($user_type=='R1' and FOOTER_MODE=='CMI' and PARAM_CONFIG_MODE!='BATU')
    {
        $DisableFieldArray=['ArrFcId','ArrCoLvl','ArrCoId','ArrBrId'];
        foreach($DisableFieldArray as $SingleField)
        {
            ?><script type="text/javascript">$("#<? echo $SingleField; ?>").prop("disabled",true);</script><?
        }
    }
    elseif($user_type!='R1' and $user_type!='R77' and $user_type!='R81' and $user_type!='R82')
    {
        ?><script type="text/javascript">$("#sel_college").prop("disabled",true);</script><?
    }
}
elseif($_REQUEST['spcl_value']=='FacultySelection')
{
    ?>
    <label for="CourseLevel">Course Level<span style="color:red">*</span></label>
    <select name="ArrCoLvl[]" id="ArrCoLvl" class="form-control input-sm" multiple="multiple" onclick='ajax_combo3("NewUserCreationSave.php","#NewUser","#DivCourse","",".body_overlay","CoLvlSelection")' size='6'>
        <?  
            $SqlCoLvl="select LevelId, LevelName from CtCourseLevel where EntryStat='E'";
            $ResCoLvl=fexecute($SqlCoLvl);
            while($GetCoLvl=farray_fetch($ResCoLvl))
            {
                $MultiLvlId = $GetCoLvl['LevelId'];
                $MultiLvlName = $GetCoLvl['LevelName'];
                $ArruserCoLvl = explode('|', $LevelId);
                ?>
                <option <? if(in_array($MultiLvlId,$ArruserCoLvl)){?> selected <?}?> value="<?=$MultiLvlId;?>"><?=$MultiLvlName;?></option>
            <? 
            } 
        ?>
    <select>
    <?
}
elseif($_REQUEST['spcl_value']=='CoLvlSelection')
{
    ?>
    <label for="Course">Course<span style="color:red">*</span></label>
    <select name="ArrCoId[]" id="ArrCoId" class="form-control input-sm" multiple="multiple" onclick='ajax_combo3("NewUserCreationSave.php","#NewUser","#DivBranch","",".body_overlay","BranchSelection")' size='6'>
        <?  
            $SqlCourse="select CfCoId, CoName from Courses where CfFcId IN ( '" . implode($ArrFcId, "', '") . "' ) and CfLevelId IN ( '" . implode($ArrCoLvl, "', '") . "' ) and EntryStat='1'";
            $ResCourse=fexecute($SqlCourse);
            while($GetCourse=farray_fetch($ResCourse))
            {
                $MultiCfCoId = $GetCourse['CfCoId'];
                $MultiCoName = $GetCourse['CoName']; 
                $ArrUsrCo = explode('|', $CfCoId);?>
                <option <? if(in_array($MultiCfCoId,$ArrUsrCo)){?> selected <?}?> value="<?=$MultiCfCoId;?>"><?=$MultiCoName;?></option>
            <? 
            } 
        ?>
    <select>
    <?
}
elseif($_REQUEST['spcl_value']=='BranchSelection')
{
    ?>
    <label for="Course">Branch - Pattern</label>
    <select name="ArrBrId[]" id="ArrBrId" class="form-control input-sm" multiple="multiple" onclick='ajax_combo3("NewUserCreationSave.php","#NewUser","#colleges","",".body_overlay","CourseSelection")' size='6'>
        <?
        $SqlCourse="select CfBrId, concat(branch_name,' _ ',pattern_name) as BranchName from branch where CfCoId IN ( '" . implode($ArrCoId, "', '") . "' ) and EntryStat='1'";
        $ResCourse=fexecute($SqlCourse);
        while($GetCourse=farray_fetch($ResCourse))
        {
            $MultiCfBrId = $GetCourse['CfBrId'];
            $MultiBranchName = $GetCourse['BranchName']; 
            $ArrUsrBranch = explode('|', $CfBrId);
            ?>
            <option <? if(in_array($MultiCfBrId,$ArrUsrBranch)){?> selected <?}?> value="<?=$MultiCfBrId;?>"><?=$MultiBranchName;?></option>
            
        <? 
        } 
        ?>
    <select>
    <?php
}
elseif($_REQUEST['spcl_value']=='CourseSelection')
{
    if($user_type=='R1' and PARAM_CONFIG_MODE=='SEBA')
    {
        $Condition=" where CgId IN (select college_id from code_college_sessions_relationship where code_id='1' and is_active='1')";
    }
    elseif($user_type=='R81' and PARAM_CONFIG_MODE=='SEBA')
    {
        $Condition=" where CgId IN (select college_id from code_college_sessions_relationship where code_id='2' and is_active='1')";
    }
    elseif($user_type=='R82' and PARAM_CONFIG_MODE=='SEBA')
    {
        $Condition=" where CgId IN (select college_id from code_college_sessions_relationship where code_id='3' and is_active='1')";
    }
    select_college("","","","form-control input-sm chosen","",$Condition,"","","1","","","1");
    ?><script type="text/javascript"> $(".chosen").chosen(); </script><?php
}
elseif($_REQUEST['spcl_value']=='CollegeSelection')
{
    
}
elseif($_REQUEST['spcl_value']=='CreateNewUser')
{
    $CompulsoryArray=['user_type','ArrDeptId','fname','mname','lname','sel_gender','mob','emailid','new_uname','Password','CPassword'];
    if($user_type=='R78' or $user_type=='OAE1')
    {
        $CompulsoryArray=['user_type','fname','mname','lname','sel_gender','mob','emailid','new_uname','Password','CPassword'];
    }
    elseif($user_type=='R1')
    {
        $CompulsoryArray=['user_type','sel_college','fname','mname','lname','sel_gender','mob','emailid','new_uname','Password','CPassword'];
    }

    foreach($CompulsoryArray as $CompIndex => $SingleComulsoryVal)
    {
        if($$SingleComulsoryVal=='')
        {
            new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$SingleComulsoryVal);
			exit();
        }
    }

    if(sizeof($ArrDeptId)>0)
    {
        $PipeDeptId="|".implode("|",$ArrDeptId)."|";
    }

    if(sizeof($ArrFcId)>0)
    {
        $PipeFcId="|".implode("|",$ArrFcId)."|";
    }

    if(sizeof($ArrCoLvl)>0)
    {
        $PipeCoLvl="|".implode("|",$ArrCoLvl)."|";
    }
    
    if(sizeof($ArrCoId)>0)
    {
        $PipeCoId="|".implode("|",$ArrCoId)."|";
    }

    if(sizeof($ArrBrId)>0)
    {
        $PipeBrId="|".implode("|",$ArrBrId)."|";
    }
    if($IsActive!='0'){ $IsActive='1'; }

   
    if(PARAM_CONFIG_MODE=="MGM")
    {
        $EncPass=PasswordEncryption($Password,PWDKEY);
    }
    else
    {
        $EncPass=base64_encode($Password);
    }
    $ChkDup=get_val("select Id from CtUserInfo where UsrName='$new_uname' limit 1","Id");
    $CgCode=get_val("select CgCode from Colleges where CgId='$sel_college' limit 1","CgCode");
    
    if($Password!=$CPassword)
    {
        ?><script>$('#CPassword').val(''); $('#Password').val('');</script><?
        new_alert('fa fa-warning', 'WARNING', 'Password And Confirm Password Should Be Same...!', 'Red', 'close');
        exit();
    }
    elseif(mob_no_validation($mob)=='False')
    {
        new_alert('fa fa-warning', 'WARNING', 'Please Enter Valid Mobile Number...!', 'Red', 'close','','','','MobNo');
        exit();
    }
    elseif (email_validation($emailid)=='False')
    {
        new_alert('fa fa-warning', 'WARNING', 'Please Enter Valid Email Address...!', 'Red', 'close','','','','emailid');
        exit();
    }
    elseif($ChkDupEmail!='')
    {
        ?><script>$('#emailid').val('');</script><?
        new_alert('fa fa-warning', 'SUCCESS', 'Email Id Already In Use...!', 'Red', 'close');
        exit();
    }
    elseif($ChkDupMob!='')
    {
        ?><script>$('#mob').val('');</script><?
        new_alert('fa fa-warning', 'SUCCESS', 'Mobile No Already In Use...!', 'Red', 'close');
        exit();
    }
    elseif($ChkDup!='')
    {
        new_alert('fa fa-warning', 'WARNING', 'Username Already In Use...!', 'Red', 'close','','','','');
		exit();
    }
    else
    {
         $SqlCreateUser="insert into CtUserInfo (`Fname`, `Mname`, `Lname`, `Gender`, `MobNo`, `EmailId`, `UsrName`, `EncPass`, `FcId`, `LevelId`,`CfCoId`, `CgId`, `IsActive`, `UsrDeptId`, `UsrRole`, `CreatedBy`, `LoginOtp`, `CfBrId`) values ('$fname', '$mname', '$lname', '$sel_gender', '$mob', '$emailid', '$new_uname', '$EncPass', '$PipeFcId', '$PipeCoLvl','$PipeCoId', '$sel_college', '$IsActive', '$PipeDeptId', '$user_type', '$loginId', '', '$PipeBrId')";
        $ResCreateUser=fexecute($SqlCreateUser);

        $SqlLogin="insert into CtLogin (`login_id`, `uname`, `upass`, `last_modify`, `CgCode`, `role_id`) VALUES ('','$new_uname','$EncPass','$CurrentTime','$CgCode','$user_type')";
        $ResCreateLogin=fexecute($SqlLogin);

        $HtmlEleArray=['ArrDeptId','user_type','ArrFcId','ArrCoLvl','ArrCoId','sel_college','fname','mname','lname','sel_gender','mob','emailid','new_uname','Password','CPassword','IsActive','ArrBrId'];
        foreach($HtmlEleArray as $Index => $HtmlEle)
        {
            ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
        }
        if( $ResCreateUser!='' and $ResCreateLogin!='')
        {
            new_alert('fa fa-check', 'SUCCESS', 'User Information Saved Successfully...!', 'Green', 'close','');
            exit();
        }   
        else
        {
            new_alert('fa fa-warning', 'WARNING', 'Unable to Save User Information...!', 'Red', 'close');
            exit();
        }
    }
}
elseif($_REQUEST['spcl_value']=='update_user')
{
    $del_id=$_REQUEST['del_id'];

    if(sizeof($ArrDeptId)>0)
    {
        $PipeDeptId="|".implode("|",$ArrDeptId)."|";
    }

    if(sizeof($ArrFcId)>0)
    {
        $PipeFcId="|".implode("|",$ArrFcId)."|";
    }

    if(sizeof($ArrCoLvl)>0)
    {
        $PipeCoLvl="|".implode("|",$ArrCoLvl)."|";
    }
    
    if(sizeof($ArrCoId)>0)
    {
        $PipeCoId="|".implode("|",$ArrCoId)."|";
    }
    
    if(sizeof($ArrBrId)>0)
    {
        $PipeBrId="|".implode("|",$ArrBrId)."|";
    }
    if($IsActive!='0'){ $IsActive='1'; }
   
    if(PARAM_CONFIG_MODE=="MGM")
    {
        $EncPass=PasswordEncryption($Password,PWDKEY);
        $DecPass=PasswordDecryption($EncPass,PWDKEY);
    }
    else
    {
        $EncPass=base64_encode($Password);
        $DecPass=base64_decode($EncPass);
    }

    $CompulsoryArray=['user_type','ArrDeptId','fname','mname','lname','sel_gender','mob','emailid','new_uname','Password','CPassword'];
    if($user_type=='R78' or $user_type=='OAE1')
    {
        $CompulsoryArray=['user_type','fname','mname','lname','sel_gender','mob','emailid','new_uname','Password','CPassword'];
    }
    elseif($user_type=='R1' and FOOTER_MODE=='CMI' and PARAM_CONFIG_MODE!='BATU')
    {
        $CompulsoryArray=['user_type','fname','mname','lname','sel_gender','mob','emailid','new_uname','Password','CPassword'];
    }

    foreach($CompulsoryArray as $CompIndex => $SingleComulsoryVal)
    {
        if($$SingleComulsoryVal=='')
        {
            new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$SingleComulsoryVal);
			exit();
        }
    }
    if(mob_no_validation($mob)=='False')
    {
        new_alert('fa fa-warning', 'WARNING', 'Please Enter Valid Mobile Number...!', 'Red', 'close','','','','MobNo');
        exit();
    }

    if (email_validation($emailid)=='False')
    {
        new_alert('fa fa-warning', 'WARNING', 'Please Enter Valid Email Address...!', 'Red', 'close','','','','emailid');
        exit();
    }

    if($Password!=$CPassword)
    {
        ?><script>$('#CPassword').val(''); $('#Password').val('');</script><?
        new_alert('fa fa-warning', 'WARNING', 'Password And Confirm Password Should Be Same...!', 'Red', 'close');
        exit();
    }

    $UpdateUser="update CtUserInfo set `UsrDeptId`='$PipeDeptId',`FcId`='$PipeFcId',`LevelId`='$PipeCoLvl',`CfCoId`='$PipeCoId',`CfBrId`='$PipeBrId',`UsrRole`='$user_type',  `Fname`='$fname', `Mname`='$mname', `Lname`='$lname', `Gender`='$sel_gender', `MobNo`='$mob',`EncPass`='$EncPass', `EmailId`='$emailid', IsActive='$IsActive',`CgId`='$sel_college' where Id='$del_id' limit 1";
    $ResUpdate=fexecute($UpdateUser);
    if($ResUpdate)
    {
        
        $UsrName=get_val("select UsrName from CtUserInfo where Id='$del_id' limit 1","UsrName");
        $UpdCtLogin="update CtLogin set upass='$EncPass' where uname='$UsrName' limit 1";
        $ResUpdCtLogin=fexecute($UpdCtLogin); 
        
        new_alert('fa fa-check', 'SUCCESS', 'User Information Updated Successfully...!', 'Green', 'close','NewUserCreation.php');
        exit();
    }
    else
    {
        new_alert('fa fa-warning', 'WARNING', 'OOPS, Something Went Wrong...!', 'Red', 'close','NewUserCreation.php');
        exit();
    }


}
?>