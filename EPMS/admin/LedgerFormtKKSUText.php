<?
set_time_limit(0);
//LedgerFormtKKSUText.php
$fp =fopen("LedgerFormatKKSUTxt.txt","w");
$FcDesc=get_val("select FcDesc from Faculty where CfFacId='$sel_faculty'","FcDesc");
$course_code=get_val("select CoCode from Courses where CfCoId='$sel_course'","CoCode");
$BrName=get_val("select branch_name from branch where CfBrId='$sel_branch' limit 1","branch_name");
fwrite($fp, UNIVERSITY_NAME_HALLTICKET."  ");
fwrite($fp,"\r\n\n"); fwrite($fp,"\r\n\n");
fwrite($fp, "Result Ledger For");
fwrite($fp,"\r\n\n"); fwrite($fp,"\r\n\n");
fwrite($fp, "Faculty                     : ".$FcDesc);                     fwrite($fp,"\r\n\n");
fwrite($fp, "Course                      : ".$CoName);                     fwrite($fp,"\r\n\n");
fwrite($fp, "Course Code                 : ".$course_code);                fwrite($fp,"\r\n\n");
fwrite($fp, "Branch                      : ".$BrName);                     fwrite($fp,"\r\n\n");
fwrite($fp, "Course Part                 : ".$EmName);                     fwrite($fp,"\r\n\n");
fwrite($fp, "Event                       : ".$ExmName);                    fwrite($fp,"\r\n\n"); fwrite($fp,"\r\n\n");
fwrite($fp, "Paper Level Details:-");                                      fwrite($fp,"\r\n\n"); fwrite($fp,"\r\n\n");



fclose($fp); 


header('Content-Type: application/octet-stream');
header('Content-Disposition: attachment; filename='.basename('LedgerFormatKKSUTxt.txt'));
header('Expires: 0');
header('Cache-Control: must-revalidate');
header('Pragma: public');
header('Content-Length: ' . filesize('LedgerFormatKKSUTxt.txt'));
ob_end_clean();
readfile('LedgerFormatKKSUTxt.txt');
exit;
?>