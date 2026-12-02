<?php

namespace App\Console\Commands;

use App\Seed\FormSeeder;
use App\Seed\MediaSeeder;
use App\Seed\TeamSeeder;
use Illuminate\Console\Command;

/**
 * Seeds the Figma media library images (the blocks' default images, stored in the
 * `smile_seed_media` option), the team members and the "Request An Appointment" popup form
 * (`smile_seed_forms`). Safe to re-run: only missing items are created.
 *
 *   wp acorn smile:seed
 *
 * smileorthodontics.com's command also seeds pages, menus and the funding contact form. Those are
 * not copied: here they were imported from that site's database instead.
 */
class SeedContentCommand extends Command
{
    protected $signature = 'smile:seed';

    protected $description = 'Create the Figma default media (block images), team members and the appointment popup form';

    public function handle(): int
    {
        require_once ABSPATH.'wp-admin/includes/file.php';
        require_once ABSPATH.'wp-admin/includes/media.php';
        require_once ABSPATH.'wp-admin/includes/image.php';
        require_once ABSPATH.'wp-admin/includes/plugin.php';

        $log = fn (string $message) => $this->line($message);

        // Parenthesised for PHP 8.2 (smileorthodontics.com runs 8.4).
        (new MediaSeeder($log))->run();
        (new TeamSeeder($log))->run();
        (new FormSeeder($log))->run();

        flush_rewrite_rules();
        $this->info('Done.');

        return self::SUCCESS;
    }
}
