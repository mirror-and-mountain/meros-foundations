<?php

namespace MM\Meros\Foundations\Console;

use MM\Meros\Foundations\Application;

/** Registers Meros CLI help and the `wp meros:*` housekeeping commands. */
final class Cli
{
    /**
     * Register core commands before notifying packages that CLI extensions can be added.
     *
     * @param Application $app Booted application.
     * @return void
     */
    public static function register(Application $app): void
    {
        if (!defined('WP_CLI') || !WP_CLI) {
            return;
        }

        \WP_CLI::add_command('meros', new Commands\HelpCommand($app));

        foreach ([
            'meros:cache'    => Commands\CacheCommand::class,
            'meros:views'    => Commands\ViewsCommand::class,
            'meros:config'   => Commands\ConfigCommand::class,
            'meros:optimize' => Commands\OptimizeCommand::class,
            'meros:key'      => Commands\KeyCommand::class,
            'meros:publish'  => Commands\PublishCommand::class,
            'meros:queue'    => Commands\QueueCommand::class,
            'meros:test'     => Commands\TestCommand::class,
        ] as $name => $class) {
            \WP_CLI::add_command($name, new $class($app));
        }

        do_action('meros_cli_registered', $app);
    }
}
