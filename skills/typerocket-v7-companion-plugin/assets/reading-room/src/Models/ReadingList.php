<?php

namespace Example\ReadingRoom\Models;

use TypeRocket\Models\Model;

class ReadingList extends Model
{
    protected $resource = 'rr_reading_lists';

    protected $fillable = ['name'];
}
