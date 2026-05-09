<?php

declare(strict_types=1);

namespace Tour\Controller;

use Laminas\Mvc\Controller\AbstractActionController;
use Laminas\View\Model\ViewModel;
use Doctrine\ORM\EntityManager;
use Tour\Entity\Tour;
use Tour\Entity\TourTeam;
use Tour\Entity\TourTeamMember;
use Tour\Entity\TourMember;
use Structure\Entity\Structure;
use User\Entity\User;

class TourController extends AbstractActionController
{
    private EntityManager $entityManager;

    public function __construct(EntityManager $entityManager)
    {
        $this->entityManager = $entityManager;
    }

    public function indexAction(): ViewModel
    {
        $tours = $this->entityManager->getRepository(Tour::class)->findAll();
        return new ViewModel(['tours' => $tours]);
    }

    public function addAction(): ViewModel
    {
        $structures = $this->entityManager->getRepository(Structure::class)->findAll();
        $request = $this->getRequest();

        if ($request->isPost()) {
            $data = $request->getPost();

            $structure = $this->entityManager->getRepository(Structure::class)->find((int) $data['structure_id']);
            if (!$structure) {
                $this->flashMessenger()->addErrorMessage('Structure invalide');
                return new ViewModel(['structures' => $structures]);
            }

            $tour = new Tour();
            $tour->setStructure($structure)
                 ->setName($data['name'])
                 ->setDescription($data['description'] ?? null)
                 ->setStartDate(!empty($data['start_date']) ? new \DateTime($data['start_date']) : null)
                 ->setEndDate(!empty($data['end_date']) ? new \DateTime($data['end_date']) : null);

            $this->entityManager->persist($tour);
            $this->entityManager->flush();

            $this->flashMessenger()->addSuccessMessage('Tournée créée avec succès');
            return $this->redirect()->toRoute('tours', ['action' => 'view', 'id' => $tour->getId()]);
        }

        return new ViewModel(['structures' => $structures]);
    }

    public function viewAction(): ViewModel
    {
        $id = (int) $this->params()->fromRoute('id');
        $tour = $this->entityManager->getRepository(Tour::class)->find($id);

        if (!$tour) {
            return $this->notFoundAction();
        }

        return new ViewModel(['tour' => $tour]);
    }

    public function editAction(): ViewModel
    {
        $id = (int) $this->params()->fromRoute('id');
        $tour = $this->entityManager->getRepository(Tour::class)->find($id);

        if (!$tour) {
            return $this->notFoundAction();
        }

        $structures = $this->entityManager->getRepository(Structure::class)->findAll();
        $request = $this->getRequest();

        if ($request->isPost()) {
            $data = $request->getPost();
            $structure = $this->entityManager->getRepository(Structure::class)->find((int) $data['structure_id']);

            $tour->setStructure($structure ?? $tour->getStructure())
                 ->setName($data['name'])
                 ->setDescription($data['description'] ?? null)
                 ->setStartDate(!empty($data['start_date']) ? new \DateTime($data['start_date']) : null)
                 ->setEndDate(!empty($data['end_date']) ? new \DateTime($data['end_date']) : null)
                 ->setStatus($data['status'] ?? 'planned');

            $this->entityManager->flush();
            $this->flashMessenger()->addSuccessMessage('Tournée modifiée avec succès');
            return $this->redirect()->toRoute('tours', ['action' => 'view', 'id' => $id]);
        }

        return new ViewModel([
            'tour' => $tour,
            'structures' => $structures,
        ]);
    }

    public function deleteAction()
    {
        $id = (int) $this->params()->fromRoute('id');
        $tour = $this->entityManager->getRepository(Tour::class)->find($id);

        if ($tour) {
            $this->entityManager->remove($tour);
            $this->entityManager->flush();
        }

        return $this->redirect()->toRoute('tours', ['action' => 'index']);
    }
}
