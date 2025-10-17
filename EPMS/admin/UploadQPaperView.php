<?

require_once("../shared/shared_files.php");
extract($_POST);
error_reporting(1);
use setasign\Fpdi;
require_once('../tcpdf/tcpdf.php');
require_once('../FPDI/src/autoload.php');
$OXX=base64_decode($_REQUEST['OXX']);
$login_id=$_SESSION['login_id'];
$keyForEncy = QPAPER_ENC_KEY;
$DirName="../uploads/QPaper";

$ViewPaperpassword=$_REQUEST['ViewPaperpassword'];
$btn_submit=$_REQUEST['btn_submit'];
$QpId=$_REQUEST['QpId'];
if(empty($OXX)){  $OXX=$QpId;}

if($btn_submit=="Submit" and $ViewPaperpassword!="")
{
    $SqlEPaperMaster="SELECT QpPassword as PdfPassword,QpPdfFile as PdfFile,ChildEsId as UniqKey,SnNo,ExmId,EmId FROM `EPaperMaster` WHERE QpId='$QpId' and QpStat='1' limit 1";
    $ResEPaperMaster=fexecute($SqlEPaperMaster);
    $EPaperMasterData=farray_fetch($ResEPaperMaster);
    extract($EPaperMasterData); 
    $encrypted_string=openssl_encrypt($ViewPaperpassword,"AES-128-ECB",$keyForEncy);
    if($PdfPassword!=$encrypted_string)
    {
        echo 'Please enter correct password';
    }
    elseif(!empty($PdfFile) and $PdfPassword==$encrypted_string)
    {
        $RandVal=mt_rand(10, 10000);
        $DecryptFile=$DirName."/".$SnNo."-".$ExmId."-".$EmId."-".$UniqKey."-".$RandVal."-dec".".pdf";
		$DecryptedData=MdecryptTripledes($PdfFile,$ViewPaperpassword,$DecryptFile);
        change_log($login_id,$QpId,$UniqKey,"DOWNLOAD_PAPER");
        ob_start();
        class Pdf extends Fpdi\Tcpdf\Fpdi
        {
            protected $tplId;
            var $angle=0;
           
            function Header() //Put the watermark
            {
                $this->SetFont('','B',20);
                $this->SetTextColor( 165, 203, 73 );
                //$this->RotatedText(10,190,'Admin Copy ',45);
                $this->RotatedText(30,190,$this->CustomHeaderText,45);
            }
            function Rotate($angle,$x=-1,$y=-1)
            {
                if($x==-1)
                    $x=$this->x;
                if($y==-1)
                    $y=$this->y;
                if($this->angle!=0)
                    $this->_out('Q');
                $this->angle=$angle;
                if($angle!=0)
                {
                    $angle*=M_PI/180;
                    $c=cos($angle);
                    $s=sin($angle);
                    $cx=$x*$this->k;
                    $cy=($this->h-$y)*$this->k;
                    $this->_out(sprintf('q %.5F %.5F %.5F %.5F %.2F %.2F cm 1 0 0 1 %.2F %.2F cm',$c,$s,-$s,$c,$cx,$cy,-$cx,-$cy));
                }
            }
        
            function RotatedText($x, $y, $txt, $angle)
            {
                //Text rotated around its origin
                $this->Rotate($angle,$x,$y);
                $this->Text($x,$y,$txt);
                $this->Rotate(0);
            }
        
            function _endpage()
            {
                if($this->angle!=0)
                {
                    $this->angle=0;
                    $this->_out('Q');
                }
                parent::_endpage();
            }
            function Footer() { }
        }
        
        $pdf = new Pdf();
        if(!empty($_SESSION['CgCode']))
        {
            $pdf->CustomHeaderText =$_SESSION['CgName'];
        }
        else{
            $pdf->CustomHeaderText = "Admin or University Copy   Admin or University Copy";
        }
       
        $pageCount = $pdf->setSourceFile($DecryptedData);
        for ($pageNo = 1; $pageNo <= $pageCount; $pageNo++) 
        {
          $tpl = $pdf->importPage($pageNo);
          $pdf->AddPage();
          $size = $pdf->getTemplateSize($tpl);
          $pdf->useTemplate($tpl, null, null, $size['width'], $size['height'], TRUE);
        }
        $pdf->Output('generated.pdf');
        unlink($DecryptedData);
     }
}?>
<!DOCTYPE html>
<html>
<body>

<div class="container-fluid" style="margin-top: 21px;">
    <form id="show"  action="UploadQPaperView.php" method="POST"> 
    <div class="col-md-12">
        <div class="col-md-4 form-group">
            <label>Enter Password</label>
            <input type="password" name="ViewPaperpassword" class="form-control input-sm">
            <input type="hidden" name="QpId" class="form-control input-sm" value="<? echo $OXX; ?>">
        </div>
        <div class="col-md-2 form-group text-center" style="padding-top: 25px;">
		    <button type="submit" name="btn_submit" value="Submit" class="btn btn-primary btn-sm" >Submit</button>
	    </div>
	</div>
    </form>
</div>

</body>
</html>