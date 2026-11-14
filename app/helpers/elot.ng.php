<?php

use App\Models\ELot\Game\Option;
use App\Models\ELot\Game\Scheme;
use Illuminate\Support\Collection;

/**
 * @param array $optionIds
 * @param null $glue
 *
 * @return array|string
 */
function getOptionLabels(array $optionIds, $glue = null)
{
    $arr = Option::getLabels($optionIds);

    return !is_string($glue) ? $arr : implode($glue, $arr);
}

function getArrangeOptions(Scheme $scheme, Collection $options, $columnGlue = ', ', $rowGlue = '<br/>', $pre = '', $post = '')
{
    $arr = [];
    foreach ($options as $option) {
        $arr[ $option->row ][] = $option->id;
    }
    $str = [];
    $scheme_rows = $scheme->rows;
    foreach ($arr as $i => $r) {
        $str[] = ($scheme_rows > 1 ? 'L'.$i.': ' : '').getOptionLabels($r, $columnGlue);
    }

    return $pre.implode($rowGlue, $str).$post;
}

function getSelectionRulesAsString(Scheme $scheme)
{
    $rules = [];
    foreach ($scheme->getSelectionRules() as $rule) {
        $rules[] = implode(',', $rule);
    }

    return implode("\n\r", $rules);
}