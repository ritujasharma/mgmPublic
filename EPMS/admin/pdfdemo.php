<?php
ob_start();
include('../MPDF/mpdf.php');

// $mpdf = new mPDF('c', 'A4');
// $mpdf->SetHTMLFooter('First Article','O');
// $html = 'Lots of text';

// $html .= "<pagebreak></pagebreak>";
// $mpdf->WriteHTML($html);
// $html .= 'More lots of text';
// $mpdf->SetHTMLFooter('Second Article','O');

// $mpdf->WriteHTML($html);
// $mpdf->Output();

// exit;
$mpdf=new mPDF('win-1252','A4','','',1,1,32,50,1,1);
$mpdf->SetDisplayMode('fullwidth');

	$header='
	    <table border="0" width="100%" style="border-collapse: collapse;">
	        <tbody>
	            <tr>
	                <td align="center">Header'.$value.'</td>
	            </tr>
	        </tbody>
	    </table>
	';

	$mpdf->SetHTMLHeader($header);

$arrayName = array(1,2,3,4,5);
foreach ($arrayName as $Index => $value) 
{
	$mpdf->SetHTMLFooter($value.' Footer');
	// $html = 'Lots of text';
	// $html .= 'Lots of text1';
	// $html .= 'Lots of text2';
	// $html .= 'Lots of text3';
	// $html .= 'Lots of text4';
	// $html .= 'Lots of text5';
	// $html .= 'Lots of text6';
	// $html .= "<pagebreak></pagebreak>";
	?><h1>hhh</h1><?
	?><pagebreak></pagebreak><?php

	$html=ob_get_contents();
	ob_end_clean();

	$mpdf->WriteHTML($html); //flush
	ob_start();
}

// $html=ob_get_contents();
// ob_end_clean();
// $mpdf->WriteHTML($html);
$blankpage = $mpdf->page + 1;
$mpdf->DeletePages($blankpage);		
$mpdf->Output();
?>