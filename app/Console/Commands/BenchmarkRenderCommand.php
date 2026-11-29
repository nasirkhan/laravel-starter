<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class BenchmarkRenderCommand extends Command
{
    protected $signature = 'benchmark:render
                            {--iterations=2000 : Number of render passes}
                            {--warmup=1 : Number of warmup passes (not timed)}';

    protected $description = 'Benchmark Cube anonymous-component render speed (Blaze Phase 0 baseline)';

    public function handle(): int
    {
        $n      = max(1, (int) $this->option('iterations'));
        $warmup = max(0, (int) $this->option('warmup'));
        $view   = 'benchmark.component-heavy';
        $blaze  = env('BLAZE_ENABLED', true) !== false;

        $this->newLine();
        $this->line(sprintf(
            'Blaze: <comment>%s</comment>  |  Iterations: <comment>%d</comment>  |  View: <comment>%s</comment>',
            $blaze ? 'ON' : 'OFF',
            $n,
            $view,
        ));

        for ($w = 0; $w < $warmup; $w++) {
            view($view)->render();
        }

        if ($warmup > 0) {
            $this->line('<info>Warmed up</info> (view compiled, component lookup primed).');
        }

        $start = hrtime(true);
        for ($i = 0; $i < $n; $i++) {
            view($view)->render();
        }
        $ns = hrtime(true) - $start;

        $totalMs  = $ns / 1_000_000;
        $perMs    = $totalMs / $n;
        $perMicro = ($ns / $n) / 1_000;

        $this->line(sprintf(
            'Total:      <info>%.2f ms</info>',
            $totalMs,
        ));
        $this->line(sprintf(
            'Per-render: <info>%.3f ms</info>  (<info>%.1f µs</info>)',
            $perMs,
            $perMicro,
        ));
        $this->newLine();

        return self::SUCCESS;
    }
}
