<?
require_once("../shared/shared_files.php");
require_once("app_post.php");

extract($_POST);
$login_id=$_SESSION['login_id'];
$date=date('Y-m-d h:i:s');
extract($_POST);

if($_REQUEST['spcl_value']=='ActionTyp')
{
    $ArrayDisable=["sel_session","sel_faculty"];
    foreach($ArrayDisable as $Element)
    {?>
    	<script>$("#<?echo $Element;?>").val("");</script><?
    }

    if($ActionTyp=='1')
    {
?>
        <script> 
	    	var DivShow=["#DivFaculty","#DivCourseLvl"];
	    	for (i = 0; i < DivShow.length; i++) {	$(DivShow[i]).show();}
            ajax_combo3("IcrMrksValdSave.php","#IcrFrm","#DivFaculty","",".body_overlay","Faculty");
	    </script>
<?
        //select_faculty("","","","","form-control input-sm",$disabled,'');
    }
    elseif($ActionTyp=='2')
    {
?>
        <script> 
            var DivShow=["#DivFaculty","#DivCourseLvl"];
	    	for (i = 0; i < DivShow.length; i++) {	$(DivShow[i]).show();}
            ajax_combo3("IcrMrksValdSave.php","#IcrFrm","#DivFaculty","",".body_overlay","Faculty");
            ajax_combo3("IcrMrksValdSave.php","#IcrFrm","#DivCourseLvl","",".body_overlay","CourseLvl");
	    </script>   
       
<?
    }
    elseif($ActionTyp=='3')
    {
?>
         <script> 
	    	var DivShow=["#DivFaculty","#DivCourseLvl","#DivCourse"];
	    	for (i = 0; i < DivShow.length; i++) {	$(DivShow[i]).show();}
            ajax_combo3("IcrMrksValdSave.php","#IcrFrm","#DivFaculty","",".body_overlay","Faculty");
            ajax_combo3("IcrMrksValdSave.php","#IcrFrm","#DivCourseLvl","",".body_overlay","CourseLvl");
            ajax_combo3("IcrMrksValdSave.php","#IcrFrm","#DivCourse","",".body_overlay","Course");
	    </script>
<?
    }
}
if($_REQUEST['spcl_value']=='Faculty')
{
   //select_faculty("","","","","form-control input-sm",$disabled,'');
   select_faculty("","1","1","","form-control input-sm","",'ajax_combo3("IcrMrksValdSave.php","#IcrFrm","#display","",".body_overlay","Show")','','','','','','');
}
if($_REQUEST['spcl_value']=='CourseLvl')
{
    select_level($condition,"","1",$size,'multiselect-ui form-control input-sm','0',"Course Level",$name,$value,$onclick,$compl,'','1');
   /* $onclick='ajax_combo3("IcrMrksValdSave.php","#IcrFrm","#DivCourse","",".body_overlay","Course");';
    select_level($condition,"1","1",$size,'form-control input-sm','0',"Course Level",'','',$onclick);
    select_level($condition,"1","1",$size,'multiselect-ui form-control input-sm','0',"Course Level",$name,$value,'ajax_combo3("DataCheckListAjax.php","#app_list","#sel_college","",".body_overlay","College")','','','1');  */
    
} 
if($_REQUEST['spcl_value']=='Course')
{
   //echo  $condition ="and CfFcId='$sel_faculty' and CfLevelId in ( '" . implode($sel_level, "', '") . "' ))";
    select_course($condition,"","1",$size,"multiselect-ui form-control input-sm",$disabled,$onclick,'','','','','','','','','','','','','','1');
   
}

if($_REQUEST['spcl_value']=='show')
{
//echo $sel_faculty;
}
?>
<script type="text/javascript">
	$(function() {
	    $('.multiselect-ui').multiselect({
	        includeSelectAllOption: true
	    });
	});
</script>