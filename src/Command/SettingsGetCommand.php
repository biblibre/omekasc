<?php

namespace Omeka\Console\Command;

use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;

class SettingsGetCommand extends Command
{
    protected static $defaultName = 'settings:get';

    protected function configure()
    {
        $this->setDescription('Get value of a global setting');
        $this->addArgument('id', InputArgument::REQUIRED);
        $this->addOption('json', null, InputOption::VALUE_NONE, 'Force JSON output for string values');
        $this->setHelp(<<<'HELP'
        By default, if the value is a string it is printed as text and not as a
        JSON string. All other types of values (boolean, number, array, object)
        are always printed as JSON.

        Use --json to force strings to be printed as JSON strings.
        HELP);
    }

    protected function execute(InputInterface $input, OutputInterface $output)
    {
        $omekaHelper = $this->getHelper('omeka');
        $application = $omekaHelper->getApplication();
        $services = $application->getServiceManager();
        $settings = $services->get('Omeka\Settings');

        $id = $input->getArgument('id');
        $value = $settings->get($id);
        if (!isset($value)) {
            $output->writeln(sprintf("Error: setting '%s' does not exist", $id));
            return Command::FAILURE;
        }

        if (is_string($value) && !$input->getOption('json')) {
            $output->writeln($value);
        } else {
            try {
                $json_encode_flags = JSON_THROW_ON_ERROR;
                $json_encode_flags |= JSON_PRETTY_PRINT;
                $json_encode_flags |= JSON_UNESCAPED_SLASHES;
                $json_encode_flags |= JSON_UNESCAPED_UNICODE;
                $json = json_encode($value, $json_encode_flags);
                $output->writeln($json);
            } catch (\Throwable $e) {
                $output->writeln(sprintf("Error: Failed to encode setting value as JSON: %s", $e->getMessage()));
                return Command::FAILURE;
            }
        }

        return Command::SUCCESS;
    }
}
