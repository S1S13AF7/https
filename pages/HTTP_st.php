<?php
# HTTP status codes generator (legacy & monochrome friendly)

$HTTP_status_code = isset($_GET['code']) ? (int)@$_GET['code'] : 200;

$status_code[0]   = 'Unknown';
$status_code[100] = 'Continue';
$status_code[101] = 'Switching Protocols';
$status_code[102] = 'Processing';
$status_code[103] = 'Early Hints';
$status_code[200] = 'OK';
$status_code[201] = 'Created';
$status_code[202] = 'Accepted';
$status_code[203] = 'Non-Authoritative Information';
$status_code[204] = 'No Content';
$status_code[205] = 'Reset Content';
$status_code[206] = 'Partial Content';
$status_code[207] = 'Multi-Status';
$status_code[208] = 'Already Reported';
$status_code[226] = 'IM Used';
$status_code[300] = 'Multiple Choices';
$status_code[301] = 'Moved Permanently';
$status_code[302] = 'Found';
$status_code[303] = 'See Other';
$status_code[304] = 'Not Modified';
$status_code[305] = 'Use Proxy';
$status_code[306] = 'Switch Proxy';
$status_code[307] = 'Temporary Redirect';
$status_code[308] = 'Permanent Redirect';
$status_code[400] = 'Bad Request';
$status_code[401] = 'Unauthorized';
$status_code[402] = 'Payment Required';
$status_code[403] = 'Forbidden';
$status_code[404] = 'Not Found';
$status_code[405] = 'Method Not Allowed';
$status_code[406] = 'Not Acceptable';
$status_code[407] = 'Proxy Authentication Required';
$status_code[408] = 'Request Timeout';
$status_code[409] = 'Conflict';
$status_code[410] = 'Gone';
$status_code[411] = 'Length Required';
$status_code[412] = 'Precondition Failed';
$status_code[413] = 'Payload Too Large';
$status_code[414] = 'URI Too Long';
$status_code[415] = 'Unsupported Media Type';
$status_code[416] = 'Range Not Satisfiable';
$status_code[417] = 'Expectation Failed';
$status_code[418] = "I'm a teapot";
$status_code[421] = 'Misdirected Request';
$status_code[422] = 'Unprocessable Content';
$status_code[423] = 'Locked';
$status_code[424] = 'Failed Dependency';
$status_code[425] = 'Too Early';
$status_code[426] = 'Upgrade Required';
$status_code[428] = 'Precondition Required';
$status_code[429] = 'Too Many Requests';
$status_code[431] = 'Request Header Fields Too Large';
$status_code[451] = 'Unavailable For Legal Reasons';
$status_code[500] = 'Internal Server Error';
$status_code[501] = 'Not Implemented';
$status_code[502] = 'Bad Gateway';
$status_code[503] = 'Service Unavailable';
$status_code[504] = 'Gateway Timeout';
$status_code[505] = 'HTTP Version Not Supported';
$status_code[506] = 'Variant Also Negotiates';
$status_code[507] = 'Insufficient Storage';
$status_code[508] = 'Loop Detected';
$status_code[510] = 'Not Extended';
$status_code[511] = 'Network Authentication Required';
/*	https://en.wikipedia.org/wiki/List_of_HTTP_status_codes	*/
/*	https://developer.mozilla.org/ru/docs/Web/HTTP/Status	*/

$is_known = isset($status_code[$HTTP_status_code]);
$status_text = $is_known ? $status_code[$HTTP_status_code] : 'Unknown';

$status_ver[0]   = '1.0';
$status_ver[100] = '1.1';
$status_ver[101] = '1.1';
$status_ver[102] = '1.1';
$status_ver[103] = '2.0';
$status_ver[200] = '1.0';
$status_ver[201] = '1.0';
$status_ver[202] = '1.0';
$status_ver[203] = '1.1';
$status_ver[204] = '1.0';
$status_ver[205] = '1.1';
$status_ver[206] = '1.1';
$status_ver[207] = '1.1';
$status_ver[208] = '1.1';
$status_ver[226] = '1.1';
$status_ver[300] = '1.0';
$status_ver[301] = '1.0';
$status_ver[302] = '1.0';
$status_ver[303] = '1.1';
$status_ver[304] = '1.0';
$status_ver[305] = '1.1';
$status_ver[306] = '1.1';
$status_ver[307] = '1.1';
$status_ver[308] = '1.1';
$status_ver[400] = '1.0';
$status_ver[401] = '1.0';
$status_ver[402] = '1.0';
$status_ver[403] = '1.0';
$status_ver[404] = '1.0';
$status_ver[405] = '1.1';
$status_ver[406] = '1.1';
$status_ver[407] = '1.1';
$status_ver[408] = '1.1';
$status_ver[409] = '1.1';
$status_ver[410] = '1.1';
$status_ver[411] = '1.1';
$status_ver[412] = '1.1';
$status_ver[413] = '1.1';
$status_ver[414] = '1.1';
$status_ver[415] = '1.1';
$status_ver[416] = '1.1';
$status_ver[417] = '1.1';
$status_ver[418] = '1.1';
$status_ver[421] = '2.0';
$status_ver[422] = '1.1';
$status_ver[423] = '1.1';
$status_ver[424] = '1.1';
$status_ver[425] = '2.0';
$status_ver[426] = '1.1';
$status_ver[428] = '1.1';
$status_ver[429] = '1.1';
$status_ver[431] = '1.1';
$status_ver[451] = '1.1';
$status_ver[500] = '1.0';
$status_ver[501] = '1.0';
$status_ver[502] = '1.0';
$status_ver[503] = '1.0';
$status_ver[504] = '1.0';
$status_ver[505] = '1.1';
$status_ver[506] = '1.1';
$status_ver[507] = '1.1';
$status_ver[508] = '1.1';
$status_ver[510] = '1.1';
$status_ver[511] = '1.1';

$min_ver=isset($status_ver[$HTTP_status_code])?$status_ver[$HTTP_status_code]:2;

$raw_proto = isset($_SERVER['SERVER_PROTOCOL'])
	? trim((string)$_SERVER['SERVER_PROTOCOL']) : '';
$valid_protos = [
	'HTTP/1.0' => '1.0',
	'HTTP/1.1' => '1.1',
	'HTTP/2'   => '2.0',
	'HTTP/2.0' => '2.0',
	'HTTP/3'   => '3.0',
];

if (isset($valid_protos[$raw_proto])
	&& version_compare($valid_protos[$raw_proto], $min_ver, '>=')) {
	$proto = $raw_proto;
} else {
	$proto = ($min_ver === '2.0') ? 'HTTP/2' : 'HTTP/' . $min_ver;
}

header("$proto $HTTP_status_code $status_text");
header('Cache-Control: no-store, no-cache, must-revalidate', true);
header("Content-type: application/xhtml+xml; charset=utf-8", true);
//header('Content-Type: text/html; charset=utf-8', true);
header('X-UA-Compatible: IE=edge', true);

if ($HTTP_status_code >= 200 && $HTTP_status_code < 300) {
	$box_style = 'background:#00AC00;border:2px solid #016301;color:#FFFFFF;';
} elseif ($HTTP_status_code >= 400 && $HTTP_status_code < 600) {
	$box_style = 'background:#FF5757;border:2px solid #B60505;color:#FFFFFF;';
} else {
	$box_style = 'background:#3CA1FF;border:2px solid #0F78DA;color:#FFFFFF;';
}

echo '<?xml version="1.0" encoding="utf-8"?>';
?><!DOCTYPE html>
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
<title><?php echo "$HTTP_status_code $status_text"; ?></title>
</head>
<body style="background:#FFFFFF;color:#111111;font-family:Tahoma,Arial,sans-serif;margin:2% auto;max-width:320px;text-align:center;">
	<div style="<?php echo $box_style; ?>margin:8px;padding:10px 6px;">
		<h1 style="font-size:18px;margin:0;padding:0;"><?php 
		echo "$HTTP_status_code $status_text"; ?></h1>
	</div>
	<div>
		<a href="../" title="level up" style="color:#38599E;text-decoration:none;">..</a>
	</div>
</body>
</html><?php
exit();
# EOF#
