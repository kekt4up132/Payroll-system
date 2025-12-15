<?php

namespace App\Controller;

use App\Repository\PaymentPeriodRepository;
use App\Service\TimesheetImportService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\File\Exception\FileException;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/imports')]
class ImportController extends AbstractController
{
    #[Route('/timesheets', name: 'import_timesheets', methods: ['GET', 'POST'])]
    public function timesheets(
        Request $request,
        PaymentPeriodRepository $periodRepository,
        TimesheetImportService $importService
    ): Response {
        if ($request->isMethod('POST')) {
            $file = $request->files->get('timesheet');
            $periodId = $request->request->get('period_id');
            $period = $periodRepository->find($periodId);

            if (!$file || !$period) {
                $this->addFlash('danger', 'Укажите период и загрузите файл');

                return $this->redirectToRoute('import_timesheets');
            }

            $uploadPath = sys_get_temp_dir().'/timesheet_'.$file->getClientOriginalName();
            try {
                $file->move(dirname($uploadPath), basename($uploadPath));
                $imported = $importService->import($uploadPath, $period);
                $this->addFlash('success', sprintf('Импортировано записей: %d', $imported));
            } catch (FileException|\Throwable $exception) {
                $this->addFlash('danger', 'Ошибка импорта: '.$exception->getMessage());
            }

            return $this->redirectToRoute('import_timesheets');
        }

        return $this->render('import/timesheet.html.twig', [
            'periods' => $periodRepository->findBy([], ['startDate' => 'DESC']),
        ]);
    }
}

