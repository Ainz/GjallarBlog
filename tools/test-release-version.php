<?php
if (PHP_SAPI !== 'cli') exit;
require __DIR__.'/version.php';
$valid=['0.22beta','0.23beta','0.23','0.99beta','0.91beta','0.100beta','1.0.0','1.0.0beta','1.0.1','1.0.1beta','1.10.0'];
$invalid=['0.1','0.1.0','0.06-beta.22','0.23-beta','0.23beta2','0.23BETA','00.23','0.003','v0.23','1.0','1.00','1.0.01','1.0.1-rc.1','0.23 beta',0.23,null];
foreach($valid as $value) if(!gjallarblog_valid_release_version($value)) throw new RuntimeException('Valid version rejected');
foreach($invalid as $value) if(gjallarblog_valid_release_version($value)) throw new RuntimeException('Invalid version accepted');
echo 'PASS: '.(count($valid)+count($invalid))." version syntax cases\n";
