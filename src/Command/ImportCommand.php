<?php
	namespace App\Command;

	use App\Import\AsImporter;
	use App\Import\BatchManager;
	use App\Import\Filter\Filters;
	use App\Import\Filter\Strategies\ConsensusStrategy;
	use App\Import\Filter\Voters\DenyUntilVoter;
	use App\Import\Filter\Voters\MatchVoter;
	use App\Import\ImportContext;
	use App\Import\ImporterInterface;
	use App\Import\ProgressIndicator;
	use Doctrine\ORM\EntityManagerInterface;
	use Symfony\Component\Console\Attribute\AsCommand;
	use Symfony\Component\Console\Command\Command;
	use Symfony\Component\Console\Input\InputArgument;
	use Symfony\Component\Console\Input\InputInterface;
	use Symfony\Component\Console\Input\InputOption;
	use Symfony\Component\Console\Output\ConsoleOutputInterface;
	use Symfony\Component\Console\Output\OutputInterface;
	use Symfony\Component\DependencyInjection\Attribute\Autowire;
	use Symfony\Component\DependencyInjection\Attribute\AutowireIterator;

	#[AsCommand(
		name: 'app:import',
		description: 'Imports game data by sequentially invoking all services tagged with `' . AsImporter::TAG . '`',
	)]
	class ImportCommand extends Command {
		public function __construct(
			protected EntityManagerInterface $entityManager,
			#[AutowireIterator(AsImporter::TAG)]
			protected iterable $importers,
			#[Autowire(env: 'resolve:IMPORT_TIMESTAMP_FILE')]
			protected string $lastImportFilePath,
		) {
			parent::__construct();
		}

		protected function configure(): void {
			$this
				->addArgument(
					'data-root',
					InputArgument::REQUIRED,
					'Path to the directory containing all the CSVs to import',
				)
				->addOption(
					'batch-size',
					'b',
					InputOption::VALUE_REQUIRED,
					'The number of objects to process before flushing changes to the database; set to zero to disable batching',
					100,
				)
				->addOption(
					'filter',
					'f',
					InputOption::VALUE_REQUIRED | InputOption::VALUE_IS_ARRAY,
					'If provided, only the importers whose class name matches the given value(s) will be run',
				)
				->addOption(
					'skip-until',
					null,
					InputOption::VALUE_REQUIRED,
					'Skip importers until the named importer is encountered; useful for resuming failed imports',
				);
		}

		protected function execute(InputInterface $input, OutputInterface $output): int {
			if (!$output instanceof ConsoleOutputInterface)
				throw new \LogicException('This command requires a ' . ConsoleOutputInterface::class);

			$filters = new Filters(new ConsensusStrategy());

			if ($skipUntil = $input->getOption('skip-until')) {
				$filters->addVoter(new DenyUntilVoter(strtolower($skipUntil)));
			}

			if ($matches = $input->getOption('filter')) {
				$filters->addVoter(new MatchVoter(array_map(strtolower(...), $matches)));
			}

			$batch = new BatchManager($this->entityManager, (int)$input->getOption('batch-size'));

			$context = new ImportContext(
				$batch,
				$input->getArgument('data-root'),
				new ProgressIndicator($output->section()),
				$output,
			);

			foreach ($this->importers as $importer) {
				$displayName = '<fg=cyan>' . $importer::class . '</>';

				if (!$filters->allow($importer::class)) {
					$output->writeln(' <fg=gray>○</> Skipped ' . $displayName);
					continue;
				}

				$context->progressIndicator->start('Running ' . $displayName);

				$fn = $importer instanceof ImporterInterface ? $importer->import(...) : $importer;
				$fn($context);

				// Ensure we've cleaned up an importer's progress bar, if there is one.
				$context->progressFinish();
				$batch->dispatch();

				$context->progressIndicator->finish('Finished ' . $displayName, '<info>✓</>');
			}

			file_put_contents($this->lastImportFilePath, date(\DateTimeInterface::RFC3339));

			return static::SUCCESS;
		}
	}