<?php  
$template = '1';
require_once("../shared/excel_common.php");

/* Create new PHPExcel object*/
$objPHPExcel = new PHPExcel();

for($col = 'A'; $col !== 'HZ'; $col++) {
    $objPHPExcel->getActiveSheet()
        ->getColumnDimension($col)
        ->setAutoSize(true);
}

/* Create a first sheet */
$objPHPExcel->setActiveSheetIndex(0);

$titles = array("FirstName", "MiddleNAme", "LastName", "MotherName", "FullName", "Gender","DOB","BirthPlace","MartialStatus","BloodGroup","MotherTongue ","Religion","PR No.","Mobile No.","Email_id","Nationality Code","Domicile Code","Region","Correspondance Address","Correspondence Country Code","Correspondence State Code","Correspondence District Code","Correspondence Tehsil Code","Correspondence City","Correspondence Pincode","Same as Correspondence (1/0)","Permanent Address","Permanent Country Code","Permanent State Code","Permanent District Code","Permanent Tehsil Code","Permanent City","Permanent Pincode", "Constitutional Category Code","Sub Category Code", "Cast", "Caste Certificate", "Caste Validity Certificate", "Non-creamy Layer Cartificate", "Non-creamy Layer Validity Date(YYYY-MM-DD)", "Admission Quota", "Do You Belongs To Any Minority", "Minority Type", "Minority", "Specially Abled", "Select Specially Abled Type", "Are You Orphan?", "Orphan Type", "Ex-Serviceman", "Defence Person", "Project Affected", "Earthquake Affected", "Freedom Fighter", "Sports Person", "J & K Migrant","Study Mode","Exam Code","College Code","Voter Id","Aadhaar Number","PAN Number","Passport Number","Passport Valid From","Passport Valid Till","Donate Organ?","Hostel Accommodation?","Driving License Number","Family Income","Passport issue Country","Visa Number","VISA Valid From","VISA Valid Till","Account Number","IFSC Code","Account Type","Address","Bank Name","Branch Name","MICR Code","PAN Number","Account Holder Name","Name Of Nominee","DOB Of Nominee","Relation with applicant","Name Of Guardian","Occupation Of Guardian","Phone No. of Guardian","Relation with applicant");
$objPHPExcel->getActiveSheet()->fromArray($titles, NULL, 'A1');

$subtitles = array("0", "1", "2", "3", "4", "5(M/F)", "6 (DD-MM-YYYY)", "7", "8(M/U/D)", "9", "10", "11", "12", "13", "14", "15", "16", "17(U/R/T)", "18", "19", "20", "21", "22", "23", "24", "25", "26", "27", "28", "29", "30", "31", "32", "33", "34", "35", "36(Y/N)", "37(Y/N)", "38(Y/N)", "39", "40", "41(Y/N)", "42", "43", "44(Y/N)", "45", "46(Y/N)", "47", "48(Y/N)", "49(Y/N)", "50(Y/N)", "51(Y/N)", "52(Y/N)", "53(Y/N)", "54(Y/N)","55", "56", "57","58","59","60","61","62","63","64(Y/N)","65(Y/N)","66","67","68","69","70","71","72","73","74(S/C)","75","76","77","78","79","80","81","82","83","84","85","86","87");
$objPHPExcel->getActiveSheet()->fromArray($subtitles, NULL, 'A2');

$objPHPExcel->getActiveSheet()->setTitle('Enter Student Data');




/* Redirect output to a client’s web browser (Excel5)*/
header('Content-Type: application/vnd.ms-excel');
header('Content-Disposition: attachment;filename="StudentForm.xls"');
header('Cache-Control: max-age=0');
$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel5');
$objWriter->save('php://output');