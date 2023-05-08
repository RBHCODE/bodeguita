<?php

namespace Drupal\bdgt_core\Commands;

use Consolidation\AnnotatedCommand\Events\CustomEventAwareInterface;
use Consolidation\AnnotatedCommand\Events\CustomEventAwareTrait;
use Consolidation\SiteAlias\SiteAliasManagerAwareTrait;
use Consolidation\SiteAlias\SiteAliasManagerInterface;
use Drush\Commands\DrushCommands;
use Drush\SiteAlias\SiteAliasManagerAwareInterface;

/**
 * A Drush commandfile.
 *
 * In addition to this file, you need a drush.services.yml
 * in root of your module and a composer.json file that provides the name
 * of the services file to use.
 */
class PendingCommand extends DrushCommands implements SiteAliasManagerAwareInterface, CustomEventAwareInterface {

    use SiteAliasManagerAwareTrait;
    use CustomEventAwareTrait;

    /**
     * Clears cache, imports configuration and clears cache again.
     *
     * @command bdgt:pending
     * @aliases bpd
     * @usage bdgt:pending
     *   Run the custom bdgt:pending command.
     */
    public function pending() {
       $this->runCommand('cache:clear', ['drush']);
       $this->runCommand('cache:clear', ['plugin']);
       $this->runCommand('updatedb', [], ['no-post-updates' => TRUE]);
       $this->runCommand('config:import');
       $this->runCommand('updatedb', [], ['no-cache-clear' => TRUE]);
       $this->runCommand('cache:rebuild');

       return static::EXIT_SUCCESS;
    }

    /**
     * Run the drush command.
     *
     * @param $command
     * @param array $args
     * @param array $options
     * @return void
     */
    public function runCommand($command, array $args = [], array $options = []) {
        $this->io()->write(sprintf('Running command: %s', $command));
        $options = array_merge_recursive([
            'verbose' => $this->io()->isVerbose(),
            'debug' => $this->io()->isDebug(),
        ], $options);

        $self = $this->siteAliasManager()->getSelf();
        $process = $this->processManager()->drush($self, $command, $args, $options);
        $process->setRealtimeOutput($this->io(), $this->io());
        $process->mustRun($process->showRealtime());
    }

}
