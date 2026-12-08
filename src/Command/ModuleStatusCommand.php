<?php

namespace Omeka\Console\Command;

use Omeka\Console\Style\OmekaStyle;
use Omeka\Module\Manager as ModuleManager;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;

class ModuleStatusCommand extends Command
{
    protected static $defaultName = 'module:status';

    const PROBLEM_STATES = [
        'needs_upgrade',
        'not_found',
        'invalid_module',
        'invalid_ini',
        'invalid_omeka_version',
    ];

    protected function configure()
    {
        $this->setDescription('Show the state of one or all modules');

        $this->addArgument('module-name', InputArgument::OPTIONAL, 'Show only this module');

        $this->addOption('state', null, InputOption::VALUE_REQUIRED, 'Show only modules in this state');
        $this->addOption('json', null, InputOption::VALUE_NONE, 'Output as JSON');
        $this->addOption('check', null, InputOption::VALUE_NONE, 'Exit with a non-zero code if a shown module requires an action');

        $this->setHelp(<<<'HELP'
        Without arguments, list all modules known to Omeka S (present in the
        modules directory or registered in the database) with their state, the
        version found in config/module.ini and the version registered in the
        database.

        With a module name, show only this module:

            omekasc module:status Mapping

        In scripts, use --check (see below) or --json:

            omekasc module:status --json Mapping | jq -r .state

        Possible states are: active, not_active, not_installed, not_found,
        invalid_module, invalid_ini, invalid_omeka_version, needs_upgrade.

        With --check, the command exits with code 1 if at least one of the shown
        modules is in one of these states: needs_upgrade, not_found,
        invalid_module, invalid_ini, invalid_omeka_version. States active,
        not_active and not_installed are considered fine.

            omekasc module:status --check          # Is any module broken?
            omekasc module:status --check Mapping  # Is Mapping OK after update?
        HELP);
    }

    protected function execute(InputInterface $input, OutputInterface $output)
    {
        $io = (new OmekaStyle($input, $output))->getErrorStyle();

        $moduleName = $input->getArgument('module-name');
        $state = $input->getOption('state');
        $json = $input->getOption('json');
        $check = $input->getOption('check');

        if ($moduleName !== null && $state !== null) {
            $io->error('Option --state cannot be used with a module name');
            return Command::FAILURE;
        }

        $omekaHelper = $this->getHelper('omeka');
        if ($omekaHelper->getOmekaPath() === null) {
            $io->error('This command should be run from inside an Omeka S directory');
            return Command::FAILURE;
        }

        $application = $omekaHelper->getApplication();
        $moduleManager = $application->getServiceManager()->get('Omeka\ModuleManager');

        if ($moduleName !== null) {
            $module = $moduleManager->getModule($moduleName);
            if (!$module) {
                $io->error(sprintf("Module '%s' does not exist", $moduleName));
                return Command::FAILURE;
            }
            $modules = [$module];
        } elseif ($state !== null) {
            $states = $this->getStates();
            if (!in_array($state, $states, true)) {
                $io->error(sprintf("Invalid state '%s'. Possible states are: %s", $state, implode(', ', $states)));
                return Command::FAILURE;
            }
            $modules = $moduleManager->getModulesByState($state);
        } else {
            $modules = $moduleManager->getModules();
        }

        $rows = [];
        foreach ($modules as $module) {
            $rows[] = [
                'id' => $module->getId(),
                'state' => $module->getState(),
                'ini_version' => $module->getIni('version'),
                'db_version' => $module->getDb('version'),
            ];
        }

        if ($json) {
            $data = $moduleName !== null ? $rows[0] : $rows;
            $json_encode_flags = JSON_THROW_ON_ERROR | JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE;
            $output->writeln(json_encode($data, $json_encode_flags));
        } elseif (!empty($rows)) {
            $this->writeColumns($output, $rows);
        }

        if ($check) {
            $problems = array_filter($rows, fn ($row) => in_array($row['state'], self::PROBLEM_STATES, true));
            if (!empty($problems)) {
                if ($io->isVerbose()) {
                    foreach ($problems as $row) {
                        $io->warning(sprintf("Module '%s' is in state '%s'", $row['id'], $row['state']));
                    }
                }
                return Command::FAILURE;
            }
        }

        return Command::SUCCESS;
    }

    protected function getStates(): array
    {
        return [
            ModuleManager::STATE_ACTIVE,
            ModuleManager::STATE_NOT_ACTIVE,
            ModuleManager::STATE_NOT_INSTALLED,
            ModuleManager::STATE_NOT_FOUND,
            ModuleManager::STATE_INVALID_MODULE,
            ModuleManager::STATE_INVALID_INI,
            ModuleManager::STATE_INVALID_OMEKA_VERSION,
            ModuleManager::STATE_NEEDS_UPGRADE,
        ];
    }

    /**
     * Symfony\Component\Console\Helper\Table is not used on purpose: once Omeka
     * is loaded, its own autoloader takes precedence and classes not yet loaded
     * (like Table) come from Omeka's vendor directory, whose symfony/console
     * version is incompatible with ours.
     */
    protected function writeColumns(OutputInterface $output, array $rows): void
    {
        $headers = ['id' => 'MODULE', 'state' => 'STATE', 'ini_version' => 'VERSION (module.ini)', 'db_version' => 'DB VERSION'];

        $widths = array_map('strlen', $headers);
        foreach ($rows as $row) {
            foreach (array_keys($headers) as $key) {
                $widths[$key] = max($widths[$key], strlen($row[$key] ?? ''));
            }
        }

        $lines = [$headers];
        foreach ($rows as $row) {
            $lines[] = $row;
        }

        foreach ($lines as $i => $line) {
            $values = [];
            foreach (array_keys($headers) as $key) {
                $values[$key] = $line[$key] ?? '';
            }

            while (end($values) === '') {
                array_pop($values);
            }
            $lastKey = array_key_last($values);

            $cells = [];
            foreach ($values as $key => $value) {
                $cell = $key === $lastKey ? $value : str_pad($value, $widths[$key]);
                if ($i === 0) {
                    $cell = "<comment>$cell</>";
                } elseif ($key === 'state') {
                    $cell = $this->formatState($line['state'], $cell);
                }
                $cells[] = $cell;
            }
            $output->writeln(implode('  ', $cells));
        }
    }

    protected function formatState(string $state, string $text): string
    {
        if ($state === ModuleManager::STATE_ACTIVE) {
            return "<fg=green>$text</>";
        }
        if (in_array($state, self::PROBLEM_STATES, true)) {
            return "<fg=red>$text</>";
        }

        return $text;
    }
}
