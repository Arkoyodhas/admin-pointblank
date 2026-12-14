<?php
define('BASE_PATH','/app/php_site/website');
$GLOBALS['app_config']=require __DIR__.'/cfg_clean.php';
date_default_timezone_set('Asia/Jakarta'); $_SESSION=[];
require BASE_PATH.'/core/Cache.php'; require BASE_PATH.'/core/Helpers.php'; require BASE_PATH.'/core/Security.php'; require BASE_PATH.'/core/Auth.php';
spl_autoload_register(function($c){foreach(['/controllers/admin/','/controllers/','/core/'] as $d){$f=BASE_PATH.$d.$c.'.php'; if(is_file($f)){require $f;return;}}});
$calls=[['LetterDelivery','ensureSchema'],['LiveChat','ensureSchema'],['SocialImport','ensure'],['Security','ensureRateLimitSchema'],['AccessControl','ensureSchema'],['QuickLogin','ensure'],['Imersif','ensure'],['LetterApproval','ensure'],['ScreenshotChat','ensureSchema'],['Entertainment','ensureEventSpeed'],['Entertainment','ensureSchema'],['GameStore','schema'],['Instagram','ensureSchema'],['PerformanceSchema','ensure'],['FaceAuth','ensureSchema'],['AdminSchema','ensureFaq'],['AdminSchema','ensureGalleryBanner'],['AdminSchema','ensureEmergency'],['AdminSchema','ensureStaticPages'],['CommandCenter','ensureSchema'],['Replica','ensureSchema'],['PopulationService','ensureSchema'],['LetterFormat','ensureServiceColumns']];
foreach($calls as [$c,$m]){ try{ $r=new ReflectionMethod($c,$m); $r->setAccessible(true); $r->invoke(null); echo "OK $c::$m\n"; }catch(Throwable $e){ echo "ERR $c::$m ".$e->getMessage()."\n"; } }
