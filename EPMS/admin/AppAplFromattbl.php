<?
require_once("../shared/shared_files.php");
//$ShowPagination='1';
require_once("../shared/pagination.class.php");
extract($_POST);
?>
<style>
table thead tr {
    background-color:#d8d6d4;
}
table thead th {
    font-size:12px;
    padding:3px !important;
    padding-left:05px !important;
}
table tbody td {
    font-size:12px;
    padding:2px !important;
    padding-left:05px !important;
}
.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: fixed;left: 0;top: 0;width: 100%;height: 100%;display: none;}
.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
</style>

<?
if ($sel_faculty!="" and $sel_course!="" and $sel_level!="" and $sel_subject!="") 
{
    unset($ArrTeacherId);
    unset($ArrTfullName);
    unset($ArrMobileNo);
    unset($ArrEmailId);
    $perPage = new PerPage("10");
    $paginationlink = "AppAplFromattbl.php?page=";
    $formid='#AppAprlist';
    $responseid='#teacherlist';
    $loaderclass='.body_overlay';
    $page = 1;
    if(!empty($_REQUEST["page"])) {
        $page = $_REQUEST["page"];
    }
    $Session_CgId=$_SESSION['CgId'];
    if ($_SESSION['CgId']!="") 
    {
       $condi="CgId='$Session_CgId' and";
    }else{$condi="";}

    $sql_t="select TeacherId from TeacherAcad where AcadCourse='$sel_course' and AcadDeptLvl='$sel_level' and CurrAcadTeachSub='$sel_subject'";
    $Sql_res=fexecute($sql_t);
    while ($data=farray_fetch($Sql_res)) {
        $TeacherId[]=$data['TeacherId'];
    }
	
	$SearchCond="";
	if($myInput!="")
	{
		$SearchCond="and (Mobile='$myInput' or FullName like '%$myInput%')";
	}

    $start = ($page-1)*$perPage->perpage;
	$Sql="select TId,TeacherId,FullName, MiddleName,LastName,EmailId,Mobile from TeacherProfile where CfFacId='$sel_faculty' and IsRelieved='0' $SearchCond and $condi TeacherId in ( '" . implode($TeacherId, "', '") . "' ) ";
    $Query =  $Sql . " limit " . $start . "," . $perPage->perpage;
    $Result=fexecute($Query);
    while($Row=farray_fetch($Result))
    {
        $ArrTeacherId[]=$Row['TId'];
        $ArrTfullName[]=$Row['FullName']."  ".$Row['MiddleName']." ".$Row['LastName'];
        $ArrMobileNo[]=$Row['Mobile'];
        $ArrEmailId[]=$Row['EmailId'];

    }
    if(empty($rowcount)) {
        $Result  = mysqli_query($conn,$Sql);
        $rowcount=mysqli_num_rows($Result);
    }
    ?><script>
    	$("#rowcount").val('<? echo $rowcount; ?>');
	</script>
<?
    $perpageresult = $perPage->getAllPageLinks($rowcount,$paginationlink,$formid,$responseid,$loaderclass);
    $ShowTable="True";
}else{
    $ShowTable="False";
}
if($ShowTable=="True")
{
?>
<div class="col-md-12">
    <div class="col-md-12 col-md-offset-0 table-responsive" style="border:0px;">

        <table id="myTable" class="table table-hover">
            <thead>
                <tr>
                    <th style="text-align:center">Sr No.</th>
                    <th>Teacher Name</th>
                    <th style="text-align:center">Mobile Number</th>
                    <th>Email Id</th>
                    <th style="text-align:center">Action</th>
                </tr>
            </thead>
            <tbody id="myTableBody">
            <?
                $Count=$start;
                foreach($ArrTeacherId as $CKey => $TId)
                {
                
            ?>
                    <tr>
                        <td style="text-align:center"><?echo ++$Count;?></td>
                        <td ><?php echo $ArrTfullName[$CKey];?></td>
                        <td style="text-align:center"><?php echo $ArrMobileNo[$CKey];?></td>
                        <td ><?php echo $ArrEmailId[$CKey];?></td>
                        <td style="text-align:center"><a href="ApplAprForm.php?y=<? echo base64_encode($TId);?>&form_type=<? echo $form_type;?>" target="_blank" style="color: red;font-size:20px;" ><i class="fa fa-file-pdf-o" aria-hidden="true"></i></a></td>
                    </tr>
            <?  }?>
            </tbody>
        </table>
    </div>
</div>
<div class="col-md-12">
<?
    if(!empty($perpageresult))
    {
        ?> <div id="pagination"><? echo $perpageresult; ?></div> <?
    }
}
?>
</div>