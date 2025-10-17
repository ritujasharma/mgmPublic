<?php
$ShowHeader='0';
$ShowFooter='0';
require_once("../shared/shared_files.php");
require_once("../shared/pagination.class.php");
extract($_POST);

$perPage = new PerPage("15");
echo $user_type;
echo $sel_faculty;
if($sel_faculty!='')
{
	$Condition=" where CfFacId='$sel_faculty'";
}
$sql = "SELECT TeacherId, FullName, Mobile, EmailId, CfFacId from TeacherProfile $Condition";
$paginationlink = "PaginationMasterSave.php?page=";	
$pagination_setting = $_GET["pagination_setting"];
				
$page = 1;
if(!empty($_GET["page"])) {
$page = $_GET["page"];
}

$start = ($page-1)*$perPage->perpage;
if($start < 0) $start = 0;

$query =  $sql . " limit " . $start . "," . $perPage->perpage; 
$result = mysqli_query($conn, $query);
while($row=mysqli_fetch_assoc($result)) {
	$faq[] = $row;
}

if(empty($_GET["rowcount"])) {
	$result  = mysqli_query($conn,$sql);
	$_GET["rowcount"]=$rowcount = mysqli_num_rows($result);
}

if($pagination_setting == "prev-next") {
	$perpageresult = $perPage->getPrevNext($_GET["rowcount"], $paginationlink,$pagination_setting);	
} else {
	$perpageresult = $perPage->getAllPageLinks($_GET["rowcount"], $paginationlink,$pagination_setting);	
}

$output = '';
$output .= '<table border="1" style="border-collapse: collapse;width:100%">';
$output .= '<thead><tr><th>Teacher Id</th><th>Teacher Name</th><th>Mobile No</th><th>Email Id</th><th>Faculty</th></tr></thead><tbody>';

foreach($faq as $k=>$v) {
	$output .= '<tr><td><input type="hidden" id="rowcount" name="rowcount" value="' . $_GET["rowcount"] . '" />' . $faq[$k]["TeacherId"] . '</td><td>'. $faq[$k]["FullName"] .'</td><td>'. $faq[$k]["Mobile"] .'</td><td>'. $faq[$k]["EmailId"] .'</td><td>'. $faq[$k]["CfFacId"] .'</td></tr>';
 
}

$output .= '</tbody></table>';

if(!empty($perpageresult)) {
$output .= '<div id="pagination">' . $perpageresult . '</div>';
}
print $output;
?>
