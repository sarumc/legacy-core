<?php

declare(strict_types=1);

namespace Minestrate\Models;

enum ServerState: string
{
    case Pending = 'pending';
    case Starting = 'starting';
    case Running = 'running';
    case Draining = 'draining';
    case Stopped = 'stopped';
}
