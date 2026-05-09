<?php

declare(strict_types=1);

namespace Tour\Controller;

use Laminas\Mvc\Controller\AbstractActionController;
use Laminas\View\Model\ViewModel;
use Doctrine\ORM\EntityManager;
use Tour\Entity\Tour;
use Tour\Entity\TourTeam;
use Tour\Entity\TourTeamMember;
use User\Entity\User;

class TourTeamController extends AbstractActionController
{
    private EntityManager $entityManager;

    public function __construct(EntityManager $entityManager)
    {
        $this->entityManager = $entityManager;
    }

    public function indexAction(): ViewModel
    {
        $tourId = (int) $this->params()->fromRoute('tourId');
        $tour = $this->entityManager->getRepository(Tour::class)->find($tourId);

        if (!$tour) {
            return $this->notFoundAction();
        }

        return new ViewModel(['tour' => $tour]);
    }

    public function addAction(): ViewModel
    {
        $tourId = (int) $this->params()->fromRoute('tourId');
        $tour = $this->entityManager->getRepository(Tour::class)->find($tourId);

        if (!$tour) {
            return $this->notFoundAction();
        }

        $request = $this->getRequest();

        if ($request->isPost()) {
            $data = $request->getPost();

            $team = new TourTeam();
            $team->setTour($tour)
                 ->setName($data['name'])
                 ->setColor($data['color'] ?? null);

            $this->entityManager->persist($team);
            $this->entityManager->flush();

            $this->flashMessenger()->addSuccessMessage('Équipe créée avec succès');
            return $this->redirect()->toRoute('tour_teams', [
                'tourId' => $tourId,
                'action' => 'index',
            ]);
        }

        return new ViewModel(['tour' => $tour]);
    }

    public function deleteAction()
    {
        $tourId = (int) $this->params()->fromRoute('tourId');
        $id = (int) $this->params()->fromRoute('id');

        $team = $this->entityManager->getRepository(TourTeam::class)->find($id);
        if ($team) {
            $this->entityManager->remove($team);
            $this->entityManager->flush();
        }

        return $this->redirect()->toRoute('tour_teams', [
            'tourId' => $tourId,
            'action' => 'index',
        ]);
    }

    public function addMemberAction()
    {
        $tourId = (int) $this->params()->fromRoute('tourId');
        $teamId = (int) $this->params()->fromRoute('id');

        $team = $this->entityManager->getRepository(TourTeam::class)->find($teamId);
        if (!$team) {
            return $this->notFoundAction();
        }

        $request = $this->getRequest();

        if ($request->isPost()) {
            $data = $request->getPost();
            $userId = (int) $data['user_id'];
            $user = $this->entityManager->getRepository(User::class)->find($userId);

            if ($user) {
                $member = new TourTeamMember();
                $member->setTourTeam($team)
                       ->setUser($user)
                       ->setRole($data['role'] ?? null);

                $this->entityManager->persist($member);
                $this->entityManager->flush();
                $this->flashMessenger()->addSuccessMessage('Membre ajouté à l\'équipe');
            }
        }

        return $this->redirect()->toRoute('tour_teams', [
            'tourId' => $tourId,
            'action' => 'index',
        ]);
    }

    public function removeMemberAction()
    {
        $tourId = (int) $this->params()->fromRoute('tourId');
        $memberId = (int) $this->params()->fromQuery('member');

        $member = $this->entityManager->getRepository(TourTeamMember::class)->find($memberId);
        if ($member) {
            $this->entityManager->remove($member);
            $this->entityManager->flush();
        }

        return $this->redirect()->toRoute('tour_teams', [
            'tourId' => $tourId,
            'action' => 'index',
        ]);
    }
}
