<?
ob_start();
require_once("../shared/shared_files.php");
$login_id=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('d-m-Y h:i:s A');
$date=date("d-m-y h:i:s A");
extract($_POST);
$CgId=$_SESSION['CgId'];

$faculty_name=get_val("select FcDesc from Faculty where CfFacId='$AcadSelFaculty'","FcDesc");
$co_name=get_val("select CoName from Courses where CfCoId='$AcadCourse' limit 1", "CoName");
$DeptName=get_val("select DeptName from CtDeptMaster where DeptFac='$AcadSelFaculty' and DeptId='$sel_dept' limit 1","DeptName");
$EsName=get_val("select EsName from CtAcadSub where CfFacId='$AcadSelFaculty' and CfCoId='$AcadCourse' and DeptId='$sel_dept' and Id='$AcadSubId' limit 1","EsName");

include('../MPDF/mpdf.php');
$mpdf=new mPDF('win-1252','A4','','',10,10,10,10,5,6);
$mpdf->SetDisplayMode('fullpage');
$br_name=get_val("select branch_name from branch where CfBrId='$sel_branch' limit 1", "branch_name");
$footer = '<table width="100%" style="border:0px !important;margin-top:15%;"><tr><td width="33.33%" align="left" style="font-size:11px !important; border:0px !important;">Print Date:'.$date.'</td><td width="33.33%"  style="font-size:11px !important; border:0px !important;">Page {PAGENO} of {nb}</td><td width="33.33%" style="font-size:11px !important; border:0px !important;"></td></tr></table>';
$mpdf->SetHTMLHeader($header);
$mpdf->SetHTMLFooter($footer);
?>
<html>
    <head>
    </head>
    <body>
    <table border="1" width="100%" style="border-collapse: collapse;">
        <tbody>
            <tr>
                <td align="center"><img src="<? echo UNIVERSITY_LOGO; ?>" height="08%" width="08%" /></td>
                <td align="center" colspan="3"><h3><? echo UNIVERSITY_NAME_HALLTICKET;?><br>
                	<h6>INCOME AND EXPENDITURE STATEMENT THEORY EXAMINATION</h6>
                </td>      
            </tr>
        </tbody>
    </table><br>
	<table border="0" width="100%" style="border-collapse: collapse;padding-top: 20px !important;padding-bottom: 20px!important;">
		<tr>
			<td>Name of College/Centre : <? echo $faculty_name;?></td>
		</tr>
		<tr>
			<td>Theory Exam:- <? echo $faculty_name;?></td>
		</tr>
	</table><br>
    <table border="1" width="100%" style="border-collapse: collapse;padding-top: 20px !important;padding-bottom: 20px!important;">
     
			<tr>
				<td align="left">
					No. of Sessions:-<br>
					a) Morning sessions:- _______<br>
					a) Evening sessions:- _______
				</td>
				<td align="left">
					<br>
					No. of Exam Days   :-
				</td> 
            </tr>
			<tr>
				<td>No. of Students:-</td>
				<td>No. of Non-Exam days:-</td>
			</tr>
			<tr>
				<td>No. of Blocks:-</td>
				<td>Exam period:-
					<br>
					From: 
				</td>
			</tr>
    </table><br>
	
    <table border="0" width="100%" style="border-collapse: collapse;padding-top: 20px !important;padding-bottom: 20px!important;">
		<tr>
			<td>Amount of Advance-Rs.....................Date of Receipt........................through RTGS/Cheque No..................</td>
		</tr><br>
		<tr>
			<td>Amount of Advance-Rs.....................Date of Receipt........................through RTGS/Cheque No..................</td>
		</tr>
	</table><br>
	<table  border="1" width="100%" style="border-collapse: collapse;">
            <thead>
            <tr>
               <td width="5%"><b>Sr No.</b></td>
               <td width="75%" align="center"><b>Expenditure</b></td>
               <td width="20%" align="center"><b>Amount(Rs.)</b></td>
            </tr>
            </thead>
			<tbody>
				<tr>
					<td>1)</td>
					<td>Dean/Principal-(Overall In-charge)</td>
					<td>Rs.1,000/-</td>
				</tr>
			</tbody>
	</table>
    </body>
</html>
<?
$html = ob_get_contents();
ob_end_clean();
$mpdf->WriteHTML($html);
$mpdf->Output(); 
exit;
?>