<?php
require_once __DIR__ . '/mpdf/vendor/autoload.php'; // path to mPDF autoload
require 'includes/db.php';

// The rest of your code ...
$mpdf = new \Mpdf\Mpdf([
    'format' => 'A4',
    'margin_left' => 15,
    'margin_right' => 15,
    'margin_top' => 15,
    'margin_bottom' => 15
]);

<?php
require_once __DIR__.'/vendor/autoload.php';
require 'includes/db.php';

if(!isset($_GET['id'])){
    die("No applicant specified.");
}

$id = intval($_GET['id']);
$result = $conn->query("SELECT * FROM admissions WHERE id=$id");
if(!$result || $result->num_rows==0){
    die("Applicant not found.");
}

$row = $result->fetch_assoc();

// Initialize mPDF
$mpdf = new \Mpdf\Mpdf([
    'format' => 'A4',
    'margin_left' => 15,
    'margin_right' => 15,
    'margin_top' => 15,
    'margin_bottom' => 15
]);

// School Logo (change src to your logo path)
$logo = "assets/logo.png";

// Build HTML
$html = '
<style>
body { font-family: Arial, sans-serif; font-size:12pt; }
.header { text-align:center; margin-bottom:20px; }
.header img { width:100px; }
h2 { text-align:center; text-decoration:underline; }
table { width:100%; border-collapse: collapse; margin-bottom:10px; }
th, td { border:1px solid #000; padding:5px; }
th { background:#2563eb; color:white; }
.section-title { background:#ddd; padding:5px; font-weight:bold; }
img.photo { width:80px; height:100px; object-fit:cover; border:1px solid #000; }
.signature { height:50px; border-bottom:1px solid #000; width:200px; }
</style>

<div class="header">
    <img src="'.$logo.'" alt="School Logo">
    <h1>MWENGE HIGH SCHOOL</h1>
    <p>Student Admission Form</p>
</div>

<h2>Student Information</h2>
<table>
<tr><th>Full Name</th><td>'.$row['fullname'].'</td>
<th>Class</th><td>'.$row['student_class'].'</td></tr>
<tr><th>Gender</th><td>'.$row['gender'].'</td>
<th>Birthdate</th><td>'.$row['birthdate'].'</td></tr>
<tr><th>Birthplace</th><td>'.$row['birthplace'].'</td>
<th>Phone</th><td>'.$row['phone'].'</td></tr>
<tr><th>Email</th><td>'.$row['email'].'</td>
<th>Health Status</th><td>'.$row['health_status'].'</td></tr>
<tr><th>Disability</th><td>'.$row['disability'].'</td>
<th>Student Photo</th><td><img class="photo" src="uploads/'.$row['student_photo'].'" alt="Student"></td></tr>
</table>

<h2>Parent / Guardian Information</h2>
<table>
<tr><th>Father/Mother Name</th><td>'.$row['parent_name'].'</td>
<th>Parent Phone</th><td>'.$row['parent_phone'].'</td></tr>
<tr><th>Parent Address</th><td colspan="3">'.$row['parent_address'].'</td></tr>
<tr><th>Parent Photo</th><td colspan="3"><img class="photo" src="uploads/'.$row['parent_photo'].'" alt="Parent"></td></tr>
<tr><th>Parent Signature</th><td colspan="3"><img class="photo" src="uploads/'.$row['parent_signature'].'" alt="Signature"></td></tr>
</table>

<h2>Close Relatives / Emergency Contacts</h2>
<table>
<tr>
<th>Relative Name</th><th>Relation</th><th>Phone</th>
</tr>';

if(isset($row['relative_names']) && !empty($row['relative_names'])){
    $names = explode('|',$row['relative_names']);
    $relations = explode('|',$row['relative_relations']);
    $phones = explode('|',$row['relative_phones']);
    for($i=0;$i<count($names);$i++){
        $n = $names[$i] ?? '';
        $r = $relations[$i] ?? '';
        $p = $phones[$i] ?? '';
        $html.='<tr><td>'.$n.'</td><td>'.$r.'</td><td>'.$p.'</td></tr>';
    }
} else {
    $html.='<tr><td colspan="3">No relatives provided</td></tr>';
}

$html.='</table>

<h2>School Terms & Regulations</h2>
<p>• Kusuka nywele kwa mtindo usiokubalika (Unacceptable hairstyle).<br>
• Kufuga ndevu (Growing beard).<br>
• Ulevi au unywaji pombe na matumizi ya madawa ya kulevya (Alcohol or drug use).<br>
• Uvutaji wa sigara (Smoking).<br>
• Uasherati, uhusiano wa jinsi moja, kuoa au kuolewa (Immoral acts, same-sex relations, marriage).<br>
• Kupata ujauzito au kutoa mimba (Pregnancy or abortion).<br>
• Kushiriki matendo ya uhalifu, siasa na matendo yoyote yaleyanayovunja sheria za nchi (Criminal acts or politics breaking law).<br>
• Wizi (Theft).<br>
• Kutohudhuria masomo kwa siku 90 au zaidi bila taarifa / utoro (Truancy 90+ days).<br>
• Kupigana mwanafunzi au mtu yeyote (Fighting).<br>
</p>

<h2>Signatures</h2>
<table>
<tr><th>Student Signature</th><th>Parent Signature</th></tr>
<tr><td><img class="photo" src="uploads/'.$row['student_signature'].'" alt="Student Signature"></td>
<td><img class="photo" src="uploads/'.$row['parent_signature'].'" alt="Parent Signature"></td></tr>
</table>
';

$mpdf->WriteHTML($html);
$mpdf->Output('applicant_'.$id.'.pdf','I'); // show in browser
