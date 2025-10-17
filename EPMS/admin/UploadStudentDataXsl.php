<?
$JqueryInclude='1'; 
require_once("../shared/shared_files.php");
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('d-m-Y h:i:s A');

header("Content-type: application/octet-stream");  
header("Content-Disposition: attachment; filename=UploadStudentData.xls");  
header("Pragma: no-cache");  
header("Expires: 0");
?>
<!DOCTYPE html>
<html>
<head>
	<style type="text/css">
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
</style>
</head>
<body>
<table border="1" style="border-collapse: collapse;">
	<tr>
		<th>Roll Number</th>
		<th>Marks Obtained</th>

	</tr>
	<tr>
		<td>200135</td>
		<td>100</td>
	</tr><tr>
		<td>200136</td>
		<td>89</td>
	</tr><tr>
		<td>200137</td>
		<td>78</td>
	</tr><tr>
		<td>200138</td>
		<td>87</td>
	</tr><tr>
		<td>200139</td>
		<td>90</td>
	</tr>
</table>
<table>
	<tr>
		<td colspan="10"><b>Note: </b> This is a sample sheet only. Remove headers before uploading file.</td>
	</tr>
</table>
</body>
</html>