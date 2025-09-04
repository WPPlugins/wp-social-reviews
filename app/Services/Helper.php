<?php

namespace WPSocialReviews\App\Services;


if (!defined('ABSPATH')) {
    exit;
}

class Helper
{
    public static function allowedHtmlTags()
    {
        $allowed_tags = array(
            //formatting
            'strong' => array(),
            'strike' => array(),
            'dl'     => array(),
            'dt'     => array(),
            'em'     => array(),
            'b'      => array(),
            'i'      => array(),
            //links
            'a'      => array(
                'href' => array()
            ),

            'cite'       => array(
                'title' => array(),
            ),
            'code'       => array(),
            'del'        => array(
                'datetime' => array(),
                'title'    => array(),
            ),
            'blockquote' => array(
                'cite' => true,
            ),
            'p'          => array(
                'class' => array(),
                'style' => array(),
            ),
            'span'       => array(
                'class' => array(),
                'title' => array(),
                'style' => array(),
            ),
            'style'      => array()
        );

        return $allowed_tags;
    }

    public static function shortNumberFormat($number)
    {
        $units = ['', 'K', 'M', 'B', 'T'];
        for ($i = 0; $number >= 1000; $i++) {
            $number /= 1000;
        }

        return round($number, 1) . $units[$i];
    }

    /**
     * Format the time(ago) and date of each tweet
     *
     * @param $datetime
     * @param $allow_time_since
     *
     * @return date
     * @throws /Exception
     * @since 1.1.0
     */
    public static function timeAgo($datetime, $allow_time_since)
    {
        $day       = 60 * 60 * 24;
        $today     = time();
        $timestamp = strtotime($datetime);
        $since     = $today - $timestamp;

        $now     = new \DateTime;
        $ago     = new \DateTime($datetime);
        $diff    = $now->diff($ago);
        $diff->w = floor($diff->d / 7);
        $diff->d -= $diff->w * 7;
        if (($since / $day) < 1 || $allow_time_since) {
            $since_chunks = array(
                'y' => 'year',
                'm' => 'month',
                'w' => 'week',
                'd' => 'day',
                'h' => 'hour',
                'i' => 'minute',
                's' => 'second',
            );
            foreach ($since_chunks as $key => &$value) {
                if ($diff->$key) {
                    $value = $diff->$key . ' ' . $value . ($diff->$key > 1 ? 's' : '');
                } else {
                    unset($since_chunks[$key]);
                }
            }

            $since_chunks = array_slice($since_chunks, 0, 1);

            return $since_chunks ? implode(', ', $since_chunks) . ' ago' : 'just now';

        } else {
            return date('j M', strtotime($datetime));
        }
    }

    public static function getVideoDuration($duration)
    {
        $di   = new \DateInterval($duration);
        $hour = '';
        if ($di->h > 0) {
            $hour .= $di->h . ':';
        }

        return $hour . $di->i . ':' . sprintf('%02s', $di->s);
    }

    public static function numberWithCommas($number)
    {
        return number_format($number, 0, '.', ',');
    }
}