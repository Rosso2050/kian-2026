<?php

namespace App\Entities;

use Illuminate\Database\Eloquent\Model;

class SiteContent extends Model
{
    protected $fillablel = [
        'slide_1',
        'slide_2',
        'slide_3',
        'slide_4',
        'slide_5',
        'small_img_1',
        'small_img_2',
        'small_img_3',
        'big_middle_img',
        'news_1',
        'news_2',
        'news_3',
        'about_img',
        'about_article',
        'cp_img',
        'cp_article',
        'footer_text',
        'terms',
    ];
}
