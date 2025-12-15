<?php

namespace App\Command;

use App\Entity\PaySheet;
use App\Message\GeneratePayslipMessage;
use App\Repository\EmployeeRepository;
use App\Repository\PaymentPeriodRepository;
use App\Repository\PaySheetRepository;
use App\Service\PayrollCalculationService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Messenger\MessageBusInterface;

#[AsCommand(name: 'app:payroll:run')]
class NightReconcileCommand extends Command
{
    public function __construct(
        private readonly PaymentPeriodRepository $periodRepository,
        private readonly EmployeeRepository $employeeRepository,
        private readonly PaySheetRepository $paySheetRepository,
        private readonly PayrollCalculationService $calculationService,
        private readonly EntityManagerInterface $em,
        private readonly MessageBusInterface $bus
    ) {
        parent::__construct();
    }

    protected function configure(): void
    {
        $this->setDescription('Пересчитывает текущий период и ставит генерацию ведомостей в очередь');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $period = $this->periodRepository->findOneBy([], ['startDate' => 'DESC']);
        if (null === $period) {
            $output->writeln('<error>Нет доступных периодов</error>');

            return Command::FAILURE;
        }

        $employees = $this->employeeRepository->findAll();
        $calculations = $this->calculationService->runForPeriod($period, $employees);
        $output->writeln(sprintf('Пересчитано %d сотрудников', count($calculations)));

        foreach ($employees as $employee) {
            $paysheet = $this->paySheetRepository->findOneBy([
                'employee' => $employee,
                'period' => $period,
            ]);

            if (null === $paysheet) {
                $paysheet = (new PaySheet())
                    ->setEmployee($employee)
                    ->setPeriod($period);
                $this->em->persist($paysheet);
            }

            $paysheet->setStatus(PaySheet::STATUS_PENDING);
            $this->em->flush();

            $this->bus->dispatch(new GeneratePayslipMessage($paysheet->getId()));
        }

        $output->writeln('Ведомости поставлены в очередь');

        return Command::SUCCESS;
    }
}
