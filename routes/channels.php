<?php

use App\Broadcasting\AdminChannel;
use App\Broadcasting\UserChannel;
use Illuminate\Support\Facades\Broadcast;

Broadcast::channel("admin", AdminChannel::class);
Broadcast::channel("users.{id}", UserChannel::class);
