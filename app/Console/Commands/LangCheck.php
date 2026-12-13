<?php

namespace App\Console\Commands;

use App\Support\TranslationCheck;
use Illuminate\Console\Command;

class LangCheck extends Command
{
    protected $signature = 'lang:check';

    protected $description = 'Fail if a translation key is missing in Macedonian or English';

    public function handle(TranslationCheck $check): int
    {
        $problems = $check->problems();
        foreach ($problems as $problem) {
            $this->error($problem);
        }

        if ($problems === []) {
            $this->info('Both languages have the same keys and every used key exists.');

            return self::SUCCESS;
        }

        return self::FAILURE;
    }
}
