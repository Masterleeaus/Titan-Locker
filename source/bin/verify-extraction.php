<?php
declare(strict_types=1);
$errors=[];$base=__DIR__.'/../System/Domains/Locker';if(!is_dir($base))$errors[]='missing domain tree';$it=is_dir($base)?new RecursiveIteratorIterator(new RecursiveDirectoryIterator($base)):[];foreach($it as $f){if(!$f->isFile()||$f->getExtension()!=='php')continue;$s=file_get_contents($f->getPathname());if(strpos($s,'App\\Extensions\\Crm\\System\\Domains\\Locker')!==false)$errors[]='old owner namespace remains: '.$f->getPathname();}
foreach(['extension.json','extension.manifest.json','AGENT_UPGRADE_PROMPT.md','CODEE_ARTIFACT.txt','CAPABILITIES.json'] as $required) if(!is_file(__DIR__.'/../'.$required)) $errors[]='missing '.$required;
if($errors){fwrite(STDERR,"FAIL\n - ".implode("\n - ",$errors)."\n");exit(1);} echo "PASS Titan Locker extraction contract\n";
