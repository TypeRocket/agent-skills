<?php

namespace Example\ReadingRoom\Models;

use TypeRocket\Models\WPPost;

class Book extends WPPost
{
    public const POST_TYPE = 'rr_book';
}
