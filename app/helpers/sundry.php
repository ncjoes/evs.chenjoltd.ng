<?php

/**
 * @return string
 */
function redirectOnAuthSuccess()
{
    return redirect()->intended()->getTargetUrl();
}

/**
 * @param $data
 *
 * @return \Illuminate\Http\JsonResponse
 */
function to_json($data)
{
    if (is_json($data))
        return $data;

    return response()->json($data);
}

/**
 * @param string $view
 * @param array $data
 * @param boolean $cache
 *
 * @return mixed
 */
function iResponse($view, $data = [], $cache = false)
{
    if (request()->wantsJson()) {
        $response = response()->json($data);
    } else {
        $response = response()->view($view, $data);
    }
    if ($cache) {
        return $response->header('cache-control', 'public');
    } else {
        return $response;
    }
}

/**
 * More intelligent interface to system calls
 *
 * @link http://php.net/manual/en/function.system.php
 *
 * @param        $cmd
 * @param string $input
 *
 * @return array
 */
function iExec($cmd, $input = '')
{
    $process = proc_open($cmd, [0 => ['pipe', 'r'], 1 => ['pipe', 'w'], 2 => ['pipe', 'w']], $pipes);
    fwrite($pipes[0], $input);
    fclose($pipes[0]);
    $stdout = stream_get_contents($pipes[1]);
    fclose($pipes[1]);
    $stderr = stream_get_contents($pipes[2]);
    fclose($pipes[2]);
    $rtn = proc_close($process);

    return [
        'stdout' => $stdout,
        'stderr' => $stderr,
        'return' => $rtn,
    ];
}

/**
 * @return bool
 */
function usingSocialite()
{
    return request()->session()->has('SocialitePack');
}

/**
 * Title case of a string.
 * original Title Case script © John Gruber <daringfireball.net>
 * Javascript port © David Gouch <individed.com>
 * This PHP port by Kroc Camen <camendesign.com>
 *
 * @param string $title
 *
 * @return string
 */
function toTitleCase($title)
{
    //remove HTML, storing it for later
    //       HTML elements to ignore    | tags  | entities
    $regx = '/<(code|var)[^>]*>.*?<\/\1>|<[^>]+>|&\S+;/';
    preg_match_all($regx, $title, $html, PREG_OFFSET_CAPTURE);
    $title = preg_replace($regx, '', strtolower($title));

    //find each word (including punctuation attached)
    preg_match_all('/[\w\p{L}&`\'‘’"“\.@:\/\{\(\[<>_]+-? */u', $title, $m1, PREG_OFFSET_CAPTURE);
    foreach ($m1[0] as &$m2) {
        //shorthand these- "match" and "index"
        list ($m, $i) = $m2;

        //correct offsets for multi-byte characters (`PREG_OFFSET_CAPTURE` returns *byte*-offset)
        //we fix this by recounting the text before the offset using multi-byte aware `strlen`
        $i = mb_strlen(substr($title, 0, $i), 'UTF-8');

        //find words that should always be lowercase…
        //(never on the first word, and never if preceded by a colon)
        $m = $i > 0 && mb_substr($title, max(0, $i - 2), 1, 'UTF-8') !== ':' &&
        !preg_match('/[\x{2014}\x{2013}] ?/u', mb_substr($title, max(0, $i - 2), 2, 'UTF-8')) &&
        preg_match('/^(a(nd?|s|t)?|b(ut|y)|en|for|i[fn]|o[fnr]|t(he|o)|vs?\.?|via)[ \-]/i', $m) ? //…and convert them to lowercase
            mb_strtolower($m, 'UTF-8')

            //else:	brackets and other wrappers
            : (preg_match('/[\'"_{(\[‘“]/u', mb_substr($title, max(0, $i - 1), 3, 'UTF-8')) ? //convert first letter within wrapper to uppercase
                mb_substr($m, 0, 1, 'UTF-8').
                mb_strtoupper(mb_substr($m, 1, 1, 'UTF-8'), 'UTF-8').
                mb_substr($m, 2, mb_strlen($m, 'UTF-8') - 2, 'UTF-8')

                //else:	do not uppercase these cases
                : (preg_match('/[\])}]/', mb_substr($title, max(0, $i - 1), 3, 'UTF-8')) ||
                preg_match('/[A-Z]+|&|\w+[._]\w+/u', mb_substr($m, 1, mb_strlen($m, 'UTF-8') - 1, 'UTF-8')) ? $m
                    //if all else fails, then no more fringe-cases; uppercase the word
                    : mb_strtoupper(mb_substr($m, 0, 1, 'UTF-8'), 'UTF-8').
                    mb_substr($m, 1, mb_strlen($m, 'UTF-8'), 'UTF-8')
                ));

        //resplice the title with the change (`substr_replace` is not multi-byte aware)
        $title = mb_substr($title, 0, $i, 'UTF-8').$m.
            mb_substr($title, $i + mb_strlen($m, 'UTF-8'), mb_strlen($title, 'UTF-8'), 'UTF-8');
    }

    //restore the HTML
    foreach ($html[0] as &$tag) {
        $title = substr_replace($title, $tag[0], $tag[1], 0);
    }

    return $title;
}

function getAnchor($model, $title = null, $highlight = true)
{
    if (empty($title)) {
        try {
            $title = $model->name;
        }
        catch (Exception $e) {
        }
    }

    $anchor = '<a href="'.$model->url.'"';
    if ($highlight) {
        $anchor .= ' class="font-bold"';
    }
    $anchor .= '>'.$title.'</a>';

    return $anchor;
}

function my_curl($url, $headers = [], $connection_timeout = 5, $run_time = 30)
{
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/4.0 (compatible; MSIE 6.0; Windows NT 5.1; .NET CLR 1.1.4322)');
    /**
     * true to return the transfer as a string of the return value of curl_exec() instead of outputting it out directly.
     */
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
    curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, $connection_timeout);
    curl_setopt($ch, CURLOPT_TIMEOUT, $run_time);
    if (sizeof($headers)) {
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    }
    $data = curl_exec($ch);

    $info = curl_getinfo($ch);
    $curl_error = curl_errno($ch) ? curl_error($ch) : '';
    curl_close($ch);

    $http_status_code = $info['http_code'];

    return ($http_status_code >= 200 && $http_status_code < 300)
        ? ['status' => true, 'curl_info' => $info, 'data' => $data] : ['status' => false, 'curl_info' => $info, 'curl_error' => $curl_error];
}
