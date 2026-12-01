<?php

namespace Omeka\Console\Command;

use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputOption;

class SettingsSetCommand extends Command
{
    protected static $defaultName = 'settings:set';

    protected function configure()
    {
        $this->setDescription('Set value of a global setting');
        $this->addArgument('id', InputArgument::REQUIRED);
        $this->addArgument('value', InputArgument::REQUIRED);
        $this->addOption('json', null, InputOption::VALUE_NONE, 'Parse <value> as JSON');
    }

    protected function execute(InputInterface $input, OutputInterface $output)
    {
        $id = $input->getArgument('id');
        $value = $input->getArgument('value');

        $omekaHelper = $this->getHelper('omeka');
        $application = $omekaHelper->getApplication();
        $services = $application->getServiceManager();
        $settings = $services->get('Omeka\Settings');

        if ($input->getOption('json')) {
            try {
                $value = json_decode($value, true, flags: JSON_THROW_ON_ERROR);
            } catch (\Throwable $e) {
                $output->writeln(sprintf('Error: Failed to parse value as JSON: %s', $e->getMessage()));
                return Command::FAILURE;
            }
        }

        if ($value === null) {
            $output->writeln('Error: null is not a valid setting value');
            return Command::FAILURE;
        }

        $settings->set($id, $value);

        return Command::SUCCESS;
    }
}
