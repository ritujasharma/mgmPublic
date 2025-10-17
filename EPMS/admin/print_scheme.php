<?php
ob_start();
include('../MPDF/mpdf.php');
require_once("../shared/shared_files.php");
$schm_id=base64_decode($_GET['schm_id']);
$get_schm_name=get_val("select scheme_name from scheme_master where scheme_id='$schm_id'","scheme_name");
$get_total_marks=get_val("select total_marks from scheme_master where scheme_id='$schm_id'","total_marks");
$mpdf=new mPDF();
$mpdf->SetDisplayMode('fullpage');
?>
<html>
<head>
</head>
	<body>
			<h3 align="center">Onscrren Answersheet Evaluation</h3>
			<h4 align="center">-- Question Paper Scheme Design --</h4>
			<table border="1" style="border-collapse:collapse;">
				<thead>
					<tr style="height:25px;">
						<th align="left" width="15%"><? echo "Q.No.";?></th>
						<th align="left" style="padding-left:10px;" width="60%"><b><? echo "Scheme Name - ".$get_schm_name." ( ".$get_total_marks." Marks)"; ?></b></th>
						<th style="padding-left:2px" width="10%"><? echo "<b>Attempt</b>"; ?></th>
						<th align="left" width="15%" style="padding-left:10px"><b><? echo $get_marks." Marks";?></b></th>
					</tr>
				</thead>
				<tbody>
				<?
					$sql="select * from scheme_definition where parent_id='0' and scheme_id='$schm_id'";
					$res=fexecute($sql);
					while($rows=farray_fetch($res)){
						$id=$rows['id'];
						$que_display=$rows['que_display'];
						$que_desc=$rows['description'];
						$que_marks=$rows['marks'];
						$section_name=$rows['section_name'];
						$or_with=$rows['or_with'];
						$attempt_que=$rows['attempt_que'];
						$total_que=$rows['total_que'];
						$atmpt=$attempt_que."/".$total_que;
						if($total_que=='0'){$atmpt='-';}
						if($or_with!=0){
						?>
							<tr>
								<td style="padding-left:5px" width="15%"></td>
								<td style="padding-left:150px;" width="60%"><font color='red'><b><i>OR</b></i></font></td>
								<td style="padding-left:10px" width="10%"></td><td style="padding-left:10px" width="15%"></td>
							</tr>
						<?}?>
							<tr>
								<td style="padding-left:5px" width="15%"><? echo $que_display; ?></td>
								<td style="padding-left:10px;" width="60%"><? echo $que_desc; ?><? if(!empty($section_name)){echo "<font color='green'> Section - ".$section_name."</font>"; }?></td>
								<td style="padding-left:10px" width="10%"><? echo $atmpt; ?></td>
								<td style="padding-left:10px" width="15%"><? echo $que_marks; ?></td>
							</tr>
						<?
							$sql_sub="select * from scheme_definition where parent_id='$id' and scheme_id='$schm_id'";
							$res_sub=fexecute($sql_sub);
							while($rows_sub=farray_fetch($res_sub)){   
								$sid=$rows_sub['id'];
								$que_display=$rows_sub['que_display'];
								$que_desc=$rows_sub['description'];
								$que_marks=$rows_sub['marks'];
								$attempt_que=$rows_sub['attempt_que'];
								$total_que=$rows_sub['total_que'];
								$atmpt=$attempt_que."/".$total_que;
								if($total_que=='0'){$atmpt='-';}
						?>
								<tr>
									<td style="padding-left:36px" width="15%"><? echo $que_display; ?></td>
									<td style="padding-left:10px;" width="60%"><? echo $que_desc; ?></td>
									<td style="padding-left:10px" width="10%"><? echo $atmpt; ?></td>
									<td style="padding-left:10px" width="15%"><? echo $que_marks; ?></td>
								</tr>
						<?
								$sql_sub_child="select * from scheme_definition where parent_id='$sid' and scheme_id='$schm_id'";
								$res_sub_child=fexecute($sql_sub_child);
								while($rows_sub_child=farray_fetch($res_sub_child))
								{   
									$cid=$rows_sub_child['id'];
									$que_display=$rows_sub_child['que_display'];
									$que_desc=$rows_sub_child['description'];
									$que_marks=$rows_sub_child['marks'];
									$attempt_que=$rows_sub_child['attempt_que'];
									$total_que=$rows_sub_child['total_que'];
									$atmpt=$attempt_que."/".$total_que;
									if($total_que=='0'){$atmpt='-';}
						?>
								<tr>
									<td style="padding-left:60px" width="15%"><? echo $que_display; ?></td>
									<td style="padding-left:10px;" width="60%"><? echo $que_desc; ?></td>
									<td style="padding-left:10px" width="10%"><? echo $atmpt; ?></td>
									<td style="padding-left:10px" width="15%"><? echo $que_marks; ?></td>
								</tr>
						<?
								}
							}
						}
					?>
					</tbody>
				</table>
				<? 
				date_default_timezone_set('Asia/Kolkata');
				$printed_date=date('Y-m-d h:i:sa');
				?>
				<p style="font-size:9px">Print Date & Time: <? echo $printed_date;?></p> 
	</body>
</html>
<?php 
$html = ob_get_contents();
ob_end_clean();
$mpdf->WriteHTML($html);
$mpdf->Output();
?>