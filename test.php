<?php
define('IN_serendipity',true);
class serendipity_event {
    public array $settings = [];
    function get_config($key,$default) { return $this->settings[$key] ?? $default; }
}
function serendipity_db_bool($v) { return $v === 'true'; }
require 'serendipity_event_plandalf/serendipity_event_plandalf.php';
function check($ok) {
    if (!$ok) throw new Exception('Failed at line '.debug_backtrace()[0]['line']);
}
$p = new serendipity_event_plandalf();
$bag = new class {
    public array $values = [];
    function add($key,$value) { $this->values[$key]=$value; }
};
$p->introspect($bag);
foreach ($bag->values['configuration'] as $field) {
    check($p->introspect_config_item($field,$bag));
    check($bag->values['name'] !== '');
}
check($bag->values['select_values'] === ['live'=>'Live','test'=>'Test']);
foreach (['example.com','plandalf.dev','x.plandalf.dev/','-x.plandalf.dev'] as $host) {
    $p->settings['host']=$host;
    $data=['body'=>'[plandalf buy link="x"]'];
    check(!$p->event_hook('frontend_display',$bag,$data));
}
$p->settings=['mode'=>'test'];
foreach (['[plandalf buy link=""]','[plandalf timer timer="bad!"]','[plandalf inline link="bad!"]','<code>[plandalf buy link="x"]</code>'] as $text) {
    $data=['body'=>$text];
    $p->event_hook('frontend_display',$bag,$data);
    check(!str_contains($data['body'],'data-plandalf'));
}
ob_start();
$p->event_hook('frontend_footer',$bag,$data);
check(ob_get_clean()==='');
$data=['body'=>'[plandalf buy link="https://example.com/a/shop?q=1" label="&lt;x&gt;" class="&quot;" timer="sale" align="center"]'];
$p->event_hook('frontend_display',$bag,$data);
foreach (['&lt;x&gt;', '&quot;', 'present="shop"', 'mode="test"', 'apply-promo="sale"', 'text-align: center'] as $part) check(str_contains($data['body'],$part));
ob_start();
for($i=0;$i<2;$i++) $p->event_hook('frontend_footer',$bag,$data);
check(substr_count(ob_get_clean(),'admin.plandalf.dev/js/plandalf-sdk.js')===1);
echo "Passed\n";
