<?php

namespace App\Console\Commands;

use App\Enum\Generation\Quality;
use App\Enum\Generation\Size;
use App\Repositories\Generation\GenerationService;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('test:test')]
#[Description('Command description')]
class TestCommand extends Command
{
    /**
     * Execute the console command.
     */
    public function handle()
    {
        $estimate = GenerationService::estimateGenration("absaas", Size::SQUARE, Quality::HIGH, [])->returnOrFail()->data;

        dd($estimate);
    }
}
