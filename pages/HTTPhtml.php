<?php
# Генератор статичних HTML-сторінок помилок для проксі та веб-сервера
# Запуск: через браузер або CLI (http_html)

$now = microtime(true);
$ts = (int)$now - ((int)$now % 60);

$codes = array(
	# помилки парсингу/лімітів до запуску PHP та .htaccess
	400 => 'Bad Request',
	408 => 'Request Timeout',
	413 => 'Payload Too Large',
	414 => 'URI Too Long',
	431 => 'Request Header Fields Too Large',
	# рівень Nginx / SSL-термінації перед бекендом
	494 => 'Request Header Too Large',
	495 => 'SSL Certificate Error',
	496 => 'SSL Certificate Required',
	497 => 'HTTP Request Sent to HTTPS Port',
	# падіння PHP/Apache або шлюзу (Nginx / балансувальник)
	500 => 'Internal Server Error',
	502 => 'Bad Gateway',
	503 => 'Service Unavailable',
	504 => 'Gateway Timeout',
	# помилки зовнішнього проксі (Cloudflare), коли origin лежить
	520 => 'Web Server Returned an Unknown Error',
	521 => 'Web Server Is Down',
	522 => 'Connection Timed Out',
	523 => 'Origin Is Unreachable',
	524 => 'A Timeout Occurred',
	525 => 'SSL Handshake Failed',
	526 => 'Invalid SSL Certificate',
);

$out_dir = __DIR__;
$created = 0;

$box_style = 'background:#FF5757;border:2px solid #B60505;color:#FFFFFF;';
$body_style = 'background:#FFFFFF;color:#111111;font-family:Tahoma,Arial,sans-serif;margin:2% auto;max-width:320px;text-align:center;';

$files = array(__FILE__);

// Генерація файлів для кожного HTTP-коду
foreach ($codes as $code => $text) {
	$html = '<?xml version="1.0" encoding="utf-8"?><!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml" lang="en"><head>
 <meta http-equiv="X-UA-Compatible" content="IE=edge;chrome=1" />
 <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
 <meta name="viewport" content="initial-scale=1,width=device-width" />
 <meta name="supported-color-schemes" content="dark light" />
 <meta name="color-scheme" content="dark light" />
 <style type="text/css">
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0;outline:none}
html{line-height:1.15;-webkit-text-size-adjust:100%}
@supports (color-scheme: dark light){
	:root{--bg:#fafafa;--fg:#050505;--lnk:#0000ee}
	@media (prefers-color-scheme: dark){
		:root{--bg:#050505;--fg:#fafafa;--lnk:#808080}
	}
	body[style]{background:var(--bg) !important;color:var(--fg) !important}
	a[style]{color:var(--lnk) !important}
}</style>
<title>' . (int)$code . ' ' . $text . '</title>
</head>
<body style="' . $body_style . '">
	<div style="' . $box_style . 'margin:8px;padding:10px 6px;">
		<h1 style="font-size:18px;margin:0;padding:0;">' . (int)$code . ' ' . $text . '</h1>
	</div>
	<div>
		<a href="../" title="level up" style="color:#38599E;text-decoration:none;">..</a>
	</div>
</body>
</html>';
	
	$file = $out_dir . DIRECTORY_SEPARATOR . 'HTTP' . $code . '.html';
	if (file_put_contents($file, $html) !== false) {
		@touch($file, $ts);
		$files[] = $file;
		$created++;
	}
}

$zip_ok = false;
$zip_file = $out_dir . DIRECTORY_SEPARATOR . 'HTTP_st.zip';
if (!empty($files) && class_exists('ZipArchive')) {
	$zip = new ZipArchive();
	if ($zip->open($zip_file, ZipArchive::CREATE | ZipArchive::OVERWRITE) === true) {
		foreach ($files as $f) {
			$zip->addFile($f, basename($f));
		}
		$zip->close();
		@touch($zip_file, $ts);
		$zip_ok = true;
	}
}

@header('Content-Type: text/plain; charset=utf-8', true);
echo "Generated: $created files in $out_dir\n";
if ($zip_ok) {
echo "Packed: HTTP_st.zip (" . date('Y-m-d H:i:s', $ts) . ")\n";
}
$g=number_format(round(microtime(true)-$now,3),3,'.','');
exit("\n#{$g}\n");
#EOF
