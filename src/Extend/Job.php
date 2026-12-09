<?php

namespace LumiteStudios\Common\Extend;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class Job implements ShouldQueue
{
    use Queueable;
}
