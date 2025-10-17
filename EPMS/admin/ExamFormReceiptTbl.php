<?
if($PaymentMode=="")
{
     $PaymentMode="Not Avaliable";
}
elseif($PaymentMode!="")
{
     $PaymentMode;
}
$ArrPayStat = ['1' => 'Success', '0' => 'Fail'];

    $PrintEsId=array_filter($PrintEsId);
    $sqlTABLE_EXAMSUB="select EsId, EsName,EsCode from ". TABLE_EXAMSUB . " where EntryStat='1' and EsId IN ('" . implode($PrintEsId, "', '") . "') ";//
    $RessqlTABLE_EXAMSUB=fexecute($sqlTABLE_EXAMSUB);
    $SubjectMasterInfo=array();
    while($dataRessqlTABLE_EXAMSUB=farray_fetch($RessqlTABLE_EXAMSUB))
    {
        extract($dataRessqlTABLE_EXAMSUB);
        $SubjectMasterInfo[$EsId]=$EsCode.' - '.$EsName;
    }
    if($Mode=='')
    {
        $html='
        <table border="1" width="100%" >
                <thead>	
                    <tr>
                        <td align="center"><img src="'.UNIVERSITY_LOGO.'" height="08%" width="08%" /></td>
                        <td align="center" colspan="4"><h3>'. UNIVERSITY_NAME_HALLTICKET.'</h3></td>
                    </tr>
                </thead>';
    }
    else
    {
        $html='
        Dear User, your exam form submitted succesfully.
        <table border="1" width="100%" >';
    }
    $html=$html.'  <tbody>	
            <tr>
                <td align="left"><b>Academic Year</b></td>  <td align="left">'.$SnName.'</td>
            </tr>
            <tr>
                <td Align="left"><b>Name Of Examination</b></td><td align="left">'.$ExmName.'</td>
            </tr>
            <tr>
                <td align="left"><b>Course</b></td><td align="left">'.$course.'</td>
            </tr>
            <tr>
                <td align="left"><b>Branch</b></td> <td align="left">'.$BrName.'</td>
            </tr>   
            <tr>
                <td align="left"><b>Exam</b></td> <td align="left">'.$EmName.'</td>
            </tr>  
        
            <tr>
                <td align="left"><b>College Name:</b></td>
                <td align="left">'.$colg_name.'</td>
            </tr>
            <tr>
                <td width="50%"  ><b>PR No :</b></td>
                <td width="50%">'.$RgNo.'</td>
            </tr>
            <tr>
                <td width="50%"><b>Name of Candidate :</b></td>
                <td width="50%">'.$CandidateName.'</td>
            </tr>
            <tr>
                <td height="30" align="left" colspan="2"><b>Appeared Subject</b></td>
           </tr>';
           foreach($SubjectMasterInfo as $info)
           {
               $html=$html.'  
               <tr>
                   <td  colspan="2" height="30" align="left"><b>'.$info.'</b></td>
               </tr>
               ';
           }
            
    $html=$html.'          
        </tbody>
   </table>';
   if($PaymentType!='3')
   {
        $html=$html.'
        <table  width="100%" border="1">
            
            <tr>
                <td  colspan="3"   height="30" align="left"><b>Online Payment Details:</b></td>
            </tr>
            
            <tr>
                <td width="50%" colspan="2"><b>&nbsp;&nbsp;&nbsp;&nbsp;Payment Order ID :</b></td>
                <td width="50%">&nbsp;&nbsp;&nbsp;&nbsp;'.$PaymentOrdId.'</td>
            </tr>
            <tr>
                <td width="50%" colspan="2"><b>&nbsp;&nbsp;&nbsp;&nbsp;Payment Mode :</b></td>
                <td width="50%">&nbsp;&nbsp;&nbsp;&nbsp;'.$PaymentMode.'</td>
            </tr>
            <tr>
                <td width="50%" colspan="2"><b>&nbsp;&nbsp;&nbsp;&nbsp;Transcation ID :</b></td>
                <td width="50%">&nbsp;&nbsp;&nbsp;&nbsp;'.$PaymentTxnId.'</td>
            </tr>
            <tr>
                <td width="50%" colspan="2"><b>&nbsp;&nbsp;&nbsp;&nbsp;Transaction No. :</b></td>
                <td width="50%">&nbsp;&nbsp;&nbsp;&nbsp;'.$PaymentTxnNo.'</td>
            </tr>
            <tr>
                <td width="50%" colspan="2"><b>&nbsp;&nbsp;&nbsp;&nbsp;Transaction Status :</b></td>
                <td width="50%">&nbsp;&nbsp;&nbsp;&nbsp;'.$ArrPayStat[$PaymentStat].'</td>
            </tr>
            <tr>
                <td width="50%" colspan="2"><b>&nbsp;&nbsp;&nbsp;&nbsp;Transaction Date :</b></td>
                <td width="50%">&nbsp;&nbsp;&nbsp;&nbsp;'.$PaymentTime.'</td>
            </tr>
            <tr>
                <td width="50%" colspan="2"><b>&nbsp;&nbsp;&nbsp;&nbsp;Transaction Amount :</b></td>
                <td width="50%">&nbsp;&nbsp;&nbsp;&nbsp;'. $PaymentAmnt.'</td>
            </tr>
        </table>
        ';
   }
   if($Mode=='')
    {
    echo $html;
    } 
?>