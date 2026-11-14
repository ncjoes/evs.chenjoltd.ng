<?php
declare(strict_types=1);

namespace App\Console\Commands;

use Carbon\Carbon;
use Illuminate\Console\Command;
use Spatie\Sitemap\SitemapGenerator;
use Spatie\Sitemap\Tags\Url;

/**
 *
 */
class GenerateSiteMap extends Command
{
    /**
     * The console command name.
     *
     * @var string
     */
    protected $signature = 'sitemap:generate {start}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generate the sitemap.';

    /**
     * Execute the console command.
     *
     * @return mixed
     */
    public function handle()
    {
        $start = $this->argument('start');
        $now = Carbon::now(TIMEZONE);
        switch ($start) {
            case 'public.home':
            {
                $appHost = rtrim(route($start), '/\\');
                $this->generate($appHost);
                $this->line($now . ' => Sitemap refreshed for ' . $appHost);
                break;
            }
        }

        return;
    }

    /**
     * @param $appHost
     * @return void
     */
    private function generate($appHost)
    {
        $links = [];
        $sitemap = SitemapGenerator::create($appHost)
            ->hasCrawled(function (Url $url) use ($links, $appHost) {
                $link = rtrim($url->url, '/\\');
                if (!in_array($link, $links)) {
                    $priority = 0.5;
                    $changeFreq = Url::CHANGE_FREQUENCY_MONTHLY;
                    if ($link == $appHost) {
                        $priority = '1.0';
                        $changeFreq = Url::CHANGE_FREQUENCY_ALWAYS;
                    }
                    $links[] = $link;

                    return $url->setPriority($priority)->setChangeFrequency($changeFreq);
                }

                return null;
            })->getSitemap();
        $sitemap->writeToFile(public_path('sitemap.xml'));
    }
}