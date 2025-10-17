
<?
	session_start();
	require_once("../shared/shared_files.php");
    require_once("../shared/config.php");
    require_once("../shared/funclib/func_fetch.php");
    require_once("../shared/table_config.php");
    require_once("form_post.php");
    include("numtoword.php");
	require_once('../MPDF/mpdf.php');
	$mpdf=new mPDF('win-1252','A4','','',10,10,5,10,10,10);
	$mpdf->SetDisplayMode('fullpage');
	ob_start();

	$teacher_id=$_REQUEST['teacher'];
	$tr_id=$_REQUEST['tr_id'];
	
	$collage_name="----------------------------------------------------------------------------------------------------";
	$addr="-------------------------------------------------------------------------------------------------------------";
	$work_nature="------------------------------------------------------------------------------------------------------";

?>
<!DOCTYPE html>
<html>
<head>
	<title></title>
</head>
<body>
<table width="100%" border="" align="center">
	<?
		if ($teacher_id) {
			$query="select * from ".TABLE_THESIS_RemuTran." where tr_teacher_name=$teacher_id";
		}elseif($tr_id){
			$query="select * from ".TABLE_THESIS_RemuTran." where tr_id=$tr_id";
		}
		//die();
		$result=fexecute($query);
		while($data=farray_fetch($result))
		{
			$session=$data['tr_session'];
			$date=$data['tr_date'];
			$teacher=$data['tr_teacher_name'];
			$course=$data['tr_course_id'];
			$branch=$data['tr_branch_code'];
			$sel_ppr=$data['tr_paper'];
			$sel_section=$data['tr_section'];
			$ans_cnt=$data['tr_ans_count'];
			$aplicable_rate=$data['tr_applicable_rate'];
			$total=$data['tr_total'];
			
			//name get_browser
			$teacher_fname=get_val("select FullName from ".TABLE_TPROFILE." where TeacherId='$teacher'","FullName");
			$teacher_Mname=get_val("select MiddleName from ".TABLE_TPROFILE." where TeacherId='$teacher'","MiddleName");
			$teacher_lname=get_val("select LastName from ".TABLE_TPROFILE." where TeacherId='$teacher'","LastName");
			$branch_name=get_val("select branch_name from branch where CfBrId='$branch'","branch_name");
			$mob_no=get_val("select Mobile from  ".TABLE_TPROFILE."  where TeacherId='$teacher'","Mobile");
			$Email=get_val("select EmailId from ".TABLE_TPROFILE."  where TeacherId='$teacher'","EmailId");
			$year=get_val("select SnYear from sessions where SnNo='$session'","SnYear");
			$session_name=get_val("select SnName from " . TABLE_SESSION . " where SnNo='$session'","SnName");
			$Course_name=get_val("select CoName from Courses where CfCoId='$course'","CoName");
			$External_autoid=get_val("select EsId from ExamSub where EsType='E' and EsParent='$subject' and EsEmId='$EmId' and EsThPr='EX' limit 1","EsId");
							
			$HeadAutoId=get_val("select EsId from ExamSub where EsType='H' and EsParent='$External_autoid' and EsEmId='$EmId' and EsThPr='TH' limit 1","EsId");

			$PaperId=get_val("select EsId from ExamSub where EsType='P' and EsParent='$HeadAutoId' and EsThPr='$sel_ppr' limit 1","EsId");
			$PaperName=get_val("select EsName from ExamSub where EsType='P' and EsParent='$HeadAutoId' and EsThPr='$sel_ppr' limit 1","EsName");
	
			$SectionId=get_val("select EsId from ExamSub where EsType='Sx' and EsParent='$PaperId' and EsThPr='$sel_section' limit 1","EsId");
			$SectionName=get_val("select EsName from ExamSub where EsType='Sx' and EsParent='$PaperId' and EsThPr='$sel_section' limit 1","EsName");
		?>
		<tr>
			<td>
				<table width="100%" border="0" align="left" style="margin-top:10px;">
					<tr style="padding:0px;">
						<th width="20%"><img src="../images/kle_logo.png" width="200" height="90"></th>
							<th width="80%" style="text-align:center;">
							<span align="left"><font  style="font-size:24px;" ><b>Thesis/Dissertation Management System</b></font></span><br>
							<!--<font  style="font-size:18px"><b>(Deemed-to-be-University)</b></font>--><br>
							<!-- <font size="10">[Declared as Deemed-to-be-University u/s 3 of the UGC Act, 1956 vide Goverment of India Notifications No F.9 -19/2000- U.3 (A)]</font><br>
							<font size="10">Office of the Controller of Examinations,</font><br>
							<font size="10">J.N.Medical Collage Campus,Nehru Nagar, Belgavi-590010,Karnatka,India.</font><br>
							<font size="10">Tele/Fax:0831-2493781 web :<u>http:/wwe.kledeemeduniversity.edu.in</u> E-mail:<u>coe@kledeemeduniversity.edu.in</u></font><br> -->
						</th>
					</tr>
				</table>
			</td>
		</tr>
	</table>
	<div style="padding:10px !important;">
				<hr style="background-color: black">
				<table width="100%" border="0" style="padding-top: 10px;padding-left:5px; line-height:20px;">
					<tr style="padding:10px;">
						<td colspan="5" align="center" style="font-size:18px"><b>REMUNERATION BILL FOR THESIS/DISSERTATION EVALUATION</b></td>
					</tr>
					<tr style="padding:10px;">
						<th width="20%" align="left" >1. Name:</th>
						<td width="80%" font size="12px"><?echo $teacher_fname." ".$teacher_Mname." ".$teacher_lname;?></td>
					</tr>
					<tr style="padding:10px;">
						<th width="40%" align="left">2.   Name of the Collage :</th>
						<td width="60%" font size="12px"><?echo $collage_name;?></td>
					</tr>
					<!-- <tr style="padding:10px;">
						<th width="20%" align="left">&nbsp;&nbsp;&nbsp;&nbsp;Address:        </th>
						<td width="80%" font size="12px"><?echo $addr;?></td>
					</tr> -->
					<!-- <tr style="padding:5px;">
						<th width="10%" align="left">&nbsp;&nbsp;&nbsp;&nbsp;Phone No:           </th>
						<td width="60%" font size="12px"><b>Code :</b>&nbsp;&nbsp;&nbsp;&nbsp;<?echo $code1;?>&nbsp;&nbsp;&nbsp;&nbsp;
						<span style="padding:150px;"><b>Collage :</b>&nbsp;&nbsp;&nbsp;&nbsp;<?echo $collage_ph;?></span>
						&nbsp;&nbsp;&nbsp;&nbsp;<b>Hospital :</b>&nbsp;&nbsp;&nbsp;&nbsp;<?echo $hospital_ph;?>
						</td>									
					</tr> -->
					<tr style="padding:5px;">
						<th width="10%" align="left"></th>
						<td width="60%" font size="12px"><!-- <b>Code :</b>&nbsp;&nbsp;&nbsp;&nbsp;<?echo $code1;?>
						&nbsp;&nbsp;&nbsp;&nbsp;<span style="padding:150px;"><b>Residance :</b>&nbsp;&nbsp;<?echo $residance_ph;?></span> -->
						<!-- &nbsp;&nbsp;&nbsp;&nbsp; --><b>Mobile No :</b>&nbsp;&nbsp;&nbsp;&nbsp;<?echo $mob_no;?> &nbsp;&nbsp;&nbsp;&nbsp;
						<span style="padding:150px;"><b>Email :</b>&nbsp;&nbsp;<?echo $Email;?></span> 
					</td>									
					</tr>
					<tr style="padding:10px;">
						<th width="20%" align="left">4. Nature of work done:</th>
						<td width="80%"><?echo $work_nature;//. " " .$sub_name. " ". $year;?></td>
					</tr>
					
				</table>
			</div>
			<div style="padding:1px !important;">
				<table width="100%"   border="1" cellspacing="0">
					<tr>
						<!--<th  align="center" width="20%">Name of Examination</th>-->
						<th  align="center" width="10%">Year</th>
						<th  align="center" width="20%">Course</th>
						<th  align="center" width="30%">Branch</th>
						<th align="center" 	width="10%">No.of Thesis/Dissertation</th>
						<th  align="center" width="10%">Rate Per Thesis </th>
						<th  align="center" width="10%">Total amount</th>
								
					</tr>
					<tr>
						<!--<td align="center" width="20%" style="font-size: 12px;" ><?echo $EmName;?></td>-->
						<td align="center" width="10%" style="font-size: 12px;" ><?echo $session_name."-".$year;?></td>
						<td align="center" width="20%" style="font-size: 12px;" ><?echo $Course_name;?></td>
						<td align="center" width="30%" style="font-size: 12px;" >
							<?echo $branch_name;echo "<br>";
							echo $PaperName;echo "<br>";
							echo $SectionName;echo "<br>";
						?>
							
						</td>
						<td align="center" width="10%" style="font-size: 12px;" ><?echo $ans_cnt;?></td>
						<td align="center" width="10%" style="font-size: 12px;" ><?echo $aplicable_rate;?></td>
						<td align="center" width="10%" style="font-size: 12px;" ><?echo $total;?></td>
							
					</tr>
					
				</table>
			</div><br>
			<span style="align:left">Total amount in words Rupees &nbsp;<b><?echo ucwords(strtolower(numberToWords($total)));?>. </b></span>
			<table>
				<tr>
					<td colspan="4" align="center" height="40px" ><!-- <img src="../images/Signature.png" height="40px"> --></td>
				</tr>
				<tr>
					<td colspan="4" align="center">
						<!-- <b>Examination,KAHER</b><br> -->
						<center>I, certify that amount claimed in those bill has not been drawn/paid in any of the pervious bills.</center><br>
						<b>Verified by custodian</b><br><br>
						<b>RECEIPT</b>
					</td>
				</tr>
				<tr>
					<td colspan="4">Received with thanks from the Controller of Examinations, KAHER Belgavi a sum of Rs <b><?echo $total;?></b>&nbsp;</td>
				</tr>
				<tr>
					<td colspan="4">Rupees &nbsp;(<b><?echo ucwords(strtolower(numberToWords($total)));?> only.</b>) towords valuation of Thesis/Dissertation as detailed above. </td>
				</tr>
				<tr>
				</tr>
				<!-- <tr>
					<td colspan="4">towords valuation of papers of <?echo $valution_paper;?>Examinations as detailed above. </td>
				</tr> -->
				<tr></tr>
					<br><hr><br>
				<tr>
					<td height="100px;" colspan="4" align="">
						<!-- Date:__________________________ &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
						Place:&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Belagavi &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; -->
						Signature of Examiner : 
					</td>
								
				</tr>					
				<br>
				<tr>
					<td align="right" colspan="4">Countersigned for Rs. <b><?echo $total;?></b>
						Rupees ammount in Words&nbsp;<b><?echo ucwords(strtolower(numberToWords($total)));?></b>only.
					</td>
				</tr>	<br><br>
						
			</table>
				<!-- <span align="left"> Date: </span>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
				<span > Place:&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Belagavi </span>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; -->
				<div align="right">
				<span><img src="../images/SignnatureCOE.jpeg" height="40px" align="center" style="margin-right: 6%;"></span><br>
				<span><b>Controller of Examinations</b></span>
				</div>
				<pagebreak>

		<? }?>
</body>
</html>
<?
$html = ob_get_contents();
ob_end_clean();
$mpdf->WriteHTML($html);
$mpdf->Output();
?>