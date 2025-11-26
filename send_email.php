<?php
date_default_timezone_set('Africa/Dar_es_Salaam');
function s(\$k){
    if(!isset(\$_POST[\$k])) return '';
    \$v = trim(\$_POST[\$k]);
    \$v = htmlspecialchars(\$v, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    return \$v;
}
\$student_name = s('student_name');
\$reg_no = s('reg_no');
\$start_ts = s('start_timestamp');
\$submitted_at = date("Y-m-d H:i:s");
\$body = "Exam Pro Academy - Anatomy & Physiology (Online Submission)\n";
\$body .= "Submitted at: \$submitted_at\n";
\$body .= "Student Name: \$student_name\n";
\$body .= "Registration No.: \$reg_no\n";
\$body .= "Start Timestamp: \$start_ts\n\n";
for(\$i=1;\$i<=10;\$i++){
    \$body .= "Q\$i: " . s("a\$i") . "\n";
}
\$body .= "\n---- SECTION B ----\n";
for(\$i=1;\$i<=5;\$i++){ \$body .= "B\$i: " . s("b\$i") . "\n"; }
\$body .= "\n---- SECTION C ----\n";
for(\$i=1;\$i<=5;\$i++){ \$body .= "C\$i: " . s("c\$i") . "\n"; }
\$body .= "\n---- SECTION D ----\n";
for(\$i=1;\$i<=5;\$i++){ \$body .= "D\$i:\n" . s("d\$i") . "\n\n"; }
\$body .= "\n---- SECTION E ----\n";
for(\$i=1;\$i<=3;\$i++){ \$body .= "E\$i:\n" . s("e\$i") . "\n\n"; }
\$body .= "\n---- SECTION F ----\n";
for(\$i=1;\$i<=5;\$i++){ \$body .= "F\$i:\n" . s("f\$i") . "\n\n"; }
\$to = 'proacademyexam@gmail.com';
\$subject = "Online Exam Submission - \$student_name - \$reg_no - \$submitted_at";
\$headers = "From: no-reply@examproacademy.local\r\n";
\$headers .= "Reply-To: no-reply@examproacademy.local\r\n";
\$headers .= "Content-Type: text/plain; charset=UTF-8\r\n";
\$sent = mail(\$to, \$subject, \$body, \$headers);
\$saveDir = __DIR__ . '/submissions';
if(!is_dir(\$saveDir)){ @mkdir(\$saveDir, 0755, true); }
\$filename = \$saveDir . '/submission_' . time() . '_' . preg_replace('/[^A-Za-z0-9_\\-]/', '_', \$reg_no) . '.txt';
file_put_contents(\$filename, \$body);
if(\$sent){
    echo '<h2>Majibu yamewasilishwa</h2>';
    echo '<p>Asante, ' . htmlspecialchars(\$student_name) . '. Majibu yako yamewasilishwa.</p>';
} else {
    echo '<h2>Uh-oh — Tatizo kwenye kutuma barua pepe</h2>';
    echo '<p>Majibu yamehifadhiwa kama backup: ' . basename(\$filename) . '</p>';
}
?>
