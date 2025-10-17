<?php
require_once("../shared/shared_files.php");
extract($_POST);

if(isset($_SESSION['CgId'])){ $CgId=$_SESSION['CgId']; }
if(isset($_SESSION['CfFcId'])){ $CfFcId=$_SESSION['CfFcId']; }
if(isset($_SESSION['login_id'])){ $login_id=$_SESSION['login_id']; }

$college_name=get_val("select concat(CgCode,' - ',CgName) as CgName from  ". TABLE_COLLEGE . " where CgId='$sel_college' ","CgName");

if($_REQUEST['spcl_value']=='State')
{
    $ArrBlank=["sel_division","sel_district","sel_town"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_division("1","","","form-control input-sm",$disabled," where StateId='$sel_state'",'ajax_combo3("CollegeMasterListSave.php","#CollegeMasterList","#TdDistrict","",".body_overlay","Division")');
}

if($_REQUEST['spcl_value']=='Division')
{
    $ArrBlank=["sel_district","sel_town"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_district("1","","","form-control input-sm",$disabled,"",'ajax_combo3("CollegeMasterListSave.php","#CollegeMasterList","#TdTown","",".body_overlay","District")');
}

if($_REQUEST['spcl_value']=='District')
{
    $ArrBlank=["sel_town"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_town("1","","","form-control input-sm",$disabled," where CfTnDsId='$sel_district'",'ajax_combo3("CollegeMasterListSave.php","#CollegeMasterList","#CollegeList","",".body_overlay","ShowCollegeList")');
}

if($_REQUEST['spcl_value']=='SFaculty')
{
    $ArrBlank=["sel_faculty","sel_session","sel_course"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_faculty(" and SFacId='$sel_sup_fact'","1","","","form-control input-sm",$disabled,'ajax_combo3("CollegeMasterListSave.php","#CollegeMasterList","#TdSession","",".body_overlay","Faculty")');
    exit();
}

if($_REQUEST['spcl_value']=='Faculty')
{
    $ArrBlank=["sel_session","sel_course"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_session("1","","","","form-control input-sm",$disabled,'return ajax_combo3("CollegeMasterListSave.php","#CollegeMasterList","#TdCourse","",".body_overlay","Session");');
?>
    <script>
        ajax_combo3("CollegeMasterListSave.php","#CollegeMasterList","#CollegeList","",".body_overlay","ShowCollegeList");
    </script>
<?
}

if($_REQUEST['spcl_value']=='Session')
{
    $ArrBlank=["sel_course"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_course("","1","0","","form-control input-sm",$disabled,'ajax_combo3("CollegeMasterListSave.php","#CollegeMasterList","#CollegeList","",".body_overlay","ShowCollegeList")');
}

if($_REQUEST['spcl_value']=='ShowCollegeList')
{
    require("CollegeMasterListTbl.php");
}
/*if($_REQUEST['spcl_value']=='ShowCollegeListType')
{
    require("CollegeMasterListTbl.php");
}*/

if($_REQUEST['spcl_value']=='DeleteCollege')
{
    $del_id=$_REQUEST['del_id'];

    $CheckDependency[]=ReferentialIntegrity("branch","CfBrId","CfCoId","$del_id","1"," and EntryStat='1'");
    if(!in_array('True',$CheckDependency))
    {
        $DelColleges="update Colleges set CfCgActiveStat='0',EntryStat='0' where CgId='$del_id' limit 1";
        $ResDelColleges=fexecute($DelColleges);
	}

    if($ResDelColleges)
    {
    ?>
        <script>
            ajax_combo3("CollegeMasterListSave.php","#CollegeMasterList","#CollegeList","",".body_overlay","ShowCollegeList");
        </script>    
    <?
        new_alert('fa fa-check', 'SUCCESS', 'College Details Deleted Successfully...!', 'Green', 'close');
        exit();
    }
    elseif(in_array('True',$CheckDependency))
    {
        new_alert('fa fa-warning', 'WARNING', 'Referential Integrity : Unable To Delete College Master Record...!', 'Red', 'close');
        die();
    }
    else
    {
        new_alert('fa fa-warning', 'WARNING', 'Failed To Delete College Details...!', 'Red', 'close');
		exit();
    }
}

if($_REQUEST['spcl_value']=='CollegeMapping')
{
    if ($sel_college!="" and $CB_Delete!="Y") {
        $sql_update="update TeacherExp set ExpColg='$sel_college' where ExpColg='$Id'";
        $res=fexecute($sql_update);
		
		$DelColleges="update Colleges set CfCgActiveStat='0' where CgId='$Id' limit 1";
		$ResDelColleges=fexecute($DelColleges);
		?><script>
			ajax_combo3("CollegeMasterListSave.php","#CollegeMasterList","#CollegeList","",".body_overlay","ShowCollegeList");
            setTimeout(function(){
                $('#myModal').modal('hide');
            }, 2000); 
            $('#sel_college').prop('disabled',false);
            $('#sel_college').val('');
            $('#CB_Delete').prop('disabled',false); 
            $("#CB_Delete").is(":checked").prop('disabled',false);

		</script><?
		if ($res) {
            new_alert('fa fa-check', 'SUCCESS', 'College Mapping Done Successfully...!', 'Green', 'close');
            exit();
        }else{
            new_alert('fa fa-warning', 'WARNING', 'Failed To Mapping College Details...!', 'Red', 'close');
            exit();
        } 
    }
    elseif ($CB_Delete=='Y' and $sel_college=="") 
    {
        $sql_del="DELETE FROM `TeacherExp` WHERE ExpColg='$Id'";
        $Rsql_del=fexecute($sql_del);
        $DelColleges="update Colleges set CfCgActiveStat='0' where CgId='$Id' limit 1";
        $ResDelColleges=fexecute($DelColleges);
		?><script>
			ajax_combo3("CollegeMasterListSave.php","#CollegeMasterList","#CollegeList","",".body_overlay","ShowCollegeList");
            setTimeout(function(){
                $('#myModal').modal('hide');
            }, 2000);
            $('#sel_college').prop('disabled',false);
            $('#sel_college').val('');
            $('#CB_Delete').prop('disabled',false); 
            $("#CB_Delete").is(":checked").prop('disabled',false);
            
		</script><?
        if ($Rsql_del) {
            new_alert('fa fa-warning', 'WARNING', 'College Deleted...!', 'Red', 'close');
            exit();
        }else{
            new_alert('fa fa-warning', 'WARNING', 'Something Went Wrong...!', 'Red', 'close');
            exit();
        }
    }   
}
?>