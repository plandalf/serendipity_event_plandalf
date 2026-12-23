<?php
namespace PlandalfSerendipity;

require_once __DIR__ . '/Markup.php';

final class Tags
{
    public static function expand(string $text, string $mode, bool &$used): string
    {
        // Leave attributes, comments and example code alone.
        $pattern = '~<!--.*?-->(*SKIP)(*F)|<(pre|code|script|style|textarea)\b[^>]*>.*?</\1>(*SKIP)(*F)|<[^>]*>(*SKIP)(*F)|\[plandalf (buy|inline|timer)((?:\s+\w+="[^"\[\]<>]*")*)\]~is';
        return preg_replace_callback($pattern, function ($match) use ($mode, &$used) {
            preg_match_all('/(\w+)="([^"]*)"/', $match[3], $fields, PREG_SET_ORDER);
            $args = [];
            foreach ($fields as $field) {
                $args[$field[1]] = html_entity_decode($field[2], ENT_QUOTES | ENT_HTML5, 'UTF-8');
            }
            $kind = ['buy'=>'checkout', 'inline'=>'embed', 'timer'=>'timer'][strtolower($match[2])];
            $html = Markup::render($kind, $args, $mode);
            $used = $used || $html !== '';
            return $html;
        }, $text) ?? $text;
    }
}
