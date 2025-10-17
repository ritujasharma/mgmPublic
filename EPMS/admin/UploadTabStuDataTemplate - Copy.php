<?php  
$JqueryInclude='1'; 
header('Content-Type: text/csv');
header("Content-Disposition: attachment; filename=FormTemplate.csv");  
header("Pragma: no-cache");  
header("Expires: 0");  

// this can also be used

// echo "Faculty,Course Level,Course Code,Course Name,Course Short Name,Pattern,No. of Years,Max Years,Max Sessions,Carry Forward Marks,Course Type,Course Category,Seat No. Generation,Valuation By,Admission Mode,No. Of CAP Rounds,Preferences,Min. Preferences,Max. Preferences,Threshold Preferences,Course Medium,Exam Department,Academic Department,Eligibility Department,Is Active\n";



function outputCSV($data) {
  $output = fopen("php://output", "wb");
  foreach ($data as $row)
    fputcsv($output, $row); // here you can change delimiter/enclosure
  	fclose($output);
}

outputCSV(array(
	  array("FirstName", "MiddleNAme", "LastName", "MotherName", "FullName", "Gender","DOB","BirthPlace","MartialStatus","BloodGroup","MotherTongue ","Religion","PR No.","Mobile No.","Email_id","Nationality Code","Domicile Code","Region","Correspondance Address","Correspondence Country Code","Correspondence State Code","Correspondence District Code","Correspondence Tehsil Code","Correspondence City","Correspondence Pincode","Same as Correspondence (1/0)","Permanent Address","Permanent Country Code","Permanent State Code","Permanent District Code","Permanent Tehsil Code","Permanent City","Permanent Pincode", "Constitutional Category Code","Sub Category Code", "Cast", "Caste Certificate", "Caste Validity Certificate", "Non-creamy Layer Cartificate", "Non-creamy Layer Validity Date(YYYY-MM-DD)", "Admission Quota", "Do You Belongs To Any Minority", "Minority Type", "Minority", "Specially Abled", "Select Specially Abled Type", "Are You Orphan?", "Orphan Type", "Ex-Serviceman", "Defence Person", "Project Affected", "Earthquake Affected", "Freedom Fighter", "Sports Person", "J & K Migrant","Study Mode","Exam Code","College Code","Voter Id","Aadhaar Number","PAN Number","Passport Number","Passport Valid From","Passport Valid Till","Donate Organ?","Hostel Accommodation?","Driving License Number","Family Income","Passport issue Country","Visa Number","VISA Valid From","VISA Valid Till","Account Number","IFSC Code","Account Type","Address","Bank Name","Branch Name","MICR Code","PAN Number","Account Holder Name","Name Of Nominee","DOB Of Nominee","Relation with applicant","Name Of Guardian","Occupation Of Guardian","Phone No. of Guardian","Relation with applicant"),
	  array("0", "1", "2", "3", "4", "5(M/F)", "6", "7", "8(M/U/D)", "9", "10", "11", "12", "13", "14", "15", "16", "17(U/R/T)", "18", "19", "20", "21", "22", "23", "24", "25", "26", "27", "28", "29", "30", "31", "32", "33", "34", "35", "36(Y/N)", "37(Y/N)", "38(Y/N)", "39", "40", "41(Y/N)", "42", "43", "44(Y/N)", "45", "46(Y/N)", "47", "48(Y/N)", "49(Y/N)", "50(Y/N)", "51(Y/N)", "52(Y/N)", "53(Y/N)", "54(Y/N)","55", "56", "57","58","59","60","61","62","63","64(Y/N)","65(Y/N)","66","67","68","69","70","71","72","73","74(S/C)","75","76","77","78","79","80","81","82","83","84","85","86","87")
));
