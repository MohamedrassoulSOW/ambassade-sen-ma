<?php

declare(strict_types=1);

namespace App\Command;

use App\Service\SlotPlanner;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;

#[AsCommand(name: 'app:slots:generate', description: 'Ajoute des créneaux de rendez-vous les jours ouvrés')]
final class GenerateSlotsCommand extends Command
{
    public function __construct(private readonly SlotPlanner $planner)
    {
        parent::__construct();
    }

    protected function configure(): void
    {
        $this->addOption('days', null, InputOption::VALUE_REQUIRED, 'Nombre de jours à couvrir', '28');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $days = max(1, (int) $input->getOption('days'));
        $created = $this->planner->generate(new \DateTimeImmutable('today'), $days);
        $output->writeln(sprintf('%d créneau(x) ajouté(s).', $created));

        return Command::SUCCESS;
    }
}
