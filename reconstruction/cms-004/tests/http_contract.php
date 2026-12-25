<?php
declare(strict_types=1);

require_once __DIR__.'/../../../reconstruction/rb03-19/src/HttpRequest.php';
require_once __DIR__.'/../../../reconstruction/rb03-19/src/HttpResponse.php';
require_once __DIR__.'/../../cms-003/src/CmsPageService.php';
require_once __DIR__.'/../src/CmsPublicPageController.php';

use Simkama\Cms004\CmsPublicPageController;
use Simkama\Cms\CmsPageNotFound;
use Simkama\Http\HttpRequest;

$checks=[];
$published=[
 'id'=>7,'slug'=>'tentang-simkama','title'=>'Tentang <script>alert(1)</script>',
 'summary'=>'Ringkasan <img src=x onerror=alert(1)>','body'=>"Baris satu\n<script>alert('xss')</script>\nBaris tiga",
 'page_type'=>'GENERAL','status'=>'PUBLISHED','published_at'=>'2026-12-25 10:30:00'
];
$controller=new CmsPublicPageController(static function(string $slug)use($published):array{
 if($slug!=='tentang-simkama')throw new CmsPageNotFound();
 return $published;
});
$r=$controller->handle(new HttpRequest('GET','/pages/tentang-simkama'));
$checks['canonical published route returns HTML']=$r->status===200&&str_contains($r->headers['Content-Type'],'text/html');
$checks['title is escaped']=$r->status===200&&str_contains($r->body,'&lt;script&gt;alert(1)&lt;/script&gt;')&&!str_contains($r->body,'<script>');
$checks['summary is escaped']=$r->status===200&&str_contains($r->body,'&lt;img src=x onerror=alert(1)&gt;')&&!str_contains($r->body,'<img');
$checks['body is inert escaped text']=$r->status===200&&str_contains($r->body,'&lt;script&gt;alert(&apos;xss&apos;)&lt;/script&gt;')&&!str_contains($r->body,"<script>alert");
$checks['multiline plain text keeps line breaks']=$r->status===200&&str_contains($r->body,"Baris satu<br>\\n")&&str_contains($r->body,"<br>\\n&lt;script&gt;");
$checks['publication metadata is present']=$r->status===200&&str_contains($r->body,'25-12-2026')&&str_contains($r->body,'datetime="2026-12-25 10:30:00"');
$checks['restrictive browser security headers present']=$r->headers['X-Content-Type-Options']==='nosniff'&&str_contains($r->headers['Content-Security-Policy'],"default-src 'none'")&&$r->headers['X-Frame-Options']==='DENY';
$missing=new CmsPublicPageController(static function(string $slug):array{throw new CmsPageNotFound();});
$n=$missing->handle(new HttpRequest('GET','/pages/not-found'));
$checks['missing page returns generic 404']=$n->status===404&&!str_contains($n->body,'SQL')&&!str_contains($n->body,'cms_page');
$checks['invalid and noncanonical routes are not resolved']=$controller->handle(new HttpRequest('GET','/pages/Upper_Case'))->status===404&&$controller->handle(new HttpRequest('GET','/pages/valid',[],[],''))->status===404;
$fault=new CmsPublicPageController(static function(string $slug):array{throw new RuntimeException('secret database host/path');});
$e=$fault->handle(new HttpRequest('GET','/pages/service-fault'));
$checks['service failure returns generic 503']=$e->status===503&&!str_contains($e->body,'secret database')&&!str_contains($e->body,'RuntimeException');
$checks['only GET is accepted']=$controller->handle(new HttpRequest('POST','/pages/tentang-simkama'))->status===404;
$checks['responsive desktop tablet mobile breakpoints exist']=$r->status===200&&str_contains($r->body,'@media(max-width:760px)')&&str_contains($r->body,'@media(max-width:500px)');
$checks['no executable client script or external resource']=$r->status===200&&!str_contains($r->body,'<script')&&!str_contains($r->body,'<iframe')&&!str_contains($r->body,'src="http');
foreach($checks as $name=>$pass)echo ($pass?'PASS':'FAIL').' | '.$name.PHP_EOL;
$passed=count(array_filter($checks));$failed=count($checks)-$passed;
echo "CMS-004 HTTP/rendering contract: {$passed}/".count($checks)." PASS".PHP_EOL;
if($failed>0)exit(1);
