<?php
use PlandalfSerendipity\Markup;
use PlandalfSerendipity\Tags;

if (!defined('IN_serendipity')) {
    exit;
}
require_once __DIR__ . '/Tags.php';

class serendipity_event_plandalf extends serendipity_event
{
    public $title = 'Plandalf';
    private static bool $used = false;
    private static bool $loaded = false;

    function introspect(&$propbag)
    {
        $propbag->add('name', $this->title);
        $propbag->add('description', 'Add Buy buttons, inline Checkouts and Deadline timers to entries and static pages.');
        $propbag->add('author', 'Plandalf');
        $propbag->add('version', '1.0.0');
        $propbag->add('requirements', ['serendipity'=>'2.6.1', 'php'=>'8.4.0', 'smarty'=>'4.0']);
        $propbag->add('groups', ['MARKUP']);
        $propbag->add('stackable', false);
        $propbag->add('event_hooks', ['frontend_display'=>true, 'frontend_footer'=>true]);
        $propbag->add('configuration', ['host', 'mode', 'every']);
    }

    function introspect_config_item($name, &$bag)
    {
        $fields = [
            'host'=>['string', 'Plandalf host', 'Deadline timers need your shop’s own host, such as shop.plandalf.dev.', 'admin.plandalf.dev'],
            'mode'=>['select', 'Mode', "For Test, add your site's address in Plandalf under Settings > Advanced > Test domains and connect a Stripe test account; without both the checkout is live even when you choose Test.", 'live'],
            'every'=>['boolean', 'Load on every page', 'Load the script even on pages without a Plandalf element.', 'false'],
        ];
        if (!isset($fields[$name])) {
            return false;
        }
        foreach (array_combine(['type','name','description','default'], $fields[$name]) as $key=>$value) {
            $bag->add($key, $value);
        }
        if ($name === 'mode') {
            $bag->add('select_values', Markup::MODES);
        }
        return true;
    }

    function install()
    {
        serendipity_cleanCache();
    }

    function uninstall(&$propbag)
    {
        serendipity_cleanCache();
    }

    function validate($config_item, &$cbag, &$value)
    {
        if ($config_item === 'host' && (!is_string($value) || !Markup::host($value))) {
            return 'Enter a host such as shop.plandalf.dev.';
        }
        if ($config_item === 'mode' && !isset(Markup::MODES[$value])) {
            return 'Choose Live or Test.';
        }
        serendipity_cleanCache();
        return true;
    }

    function event_hook($event, &$bag, &$eventData, $addData = null)
    {
        global $serendipity;
        $host = $this->get_config('host', 'admin.plandalf.dev');
        if (!Markup::host($host)) {
            return false;
        }
        if ($event === 'frontend_display' && is_array($eventData) && empty($eventData['comment'])) {
            foreach (['body','extended'] as $key) {
                if (empty($eventData[$key]) || ($key === 'extended' && empty($serendipity['GET']['id']))) {
                    continue;
                }
                $eventData[$key] = Tags::expand($eventData[$key], $this->get_config('mode', 'live'), self::$used);
            }
            return true;
        }
        // On an internal cache hit the entry hook does not run.
        if ($event === 'frontend_footer' && isset($serendipity['smarty'])) {
            $content = $serendipity['smarty']->getTemplateVars('CONTENT');
            self::$used = is_string($content) ? str_contains($content, ' data-plandalf-') : self::$used;
        }
        if ($event === 'frontend_footer' && !self::$loaded &&
            (self::$used || serendipity_db_bool($this->get_config('every', 'false')))) {
            self::$loaded = true;
            echo '<script async src="https://' . htmlspecialchars($host, ENT_QUOTES, 'UTF-8') . '/js/plandalf-sdk.js"></script>';
            return true;
        }
        return false;
    }
}
