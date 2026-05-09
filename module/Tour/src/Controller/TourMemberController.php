<?php

declare(strict_types=1);

namespace Tour\Controller;

use Laminas\Mvc\Controller\AbstractActionController;
use Laminas\View\Model\ViewModel;
use Doctrine\ORM\EntityManager;
use Tour\Entity\Tour;
use Tour\Entity\TourMember;
use User\Entity\User;

class TourMemberController extends AbstractActionController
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

        $users = $this->entityManager->getRepository(User::class)->findAll();

        return new ViewModel([
            'tour' => $tour,
            'users' => $users,
        ]);
    }

    public function addAction()
    {
        $tourId = (int) $this->params()->fromRoute('tourId');
        $tour = $this->entityManager->getRepository(Tour::class)->find($tourId);

        if (!$tour) {
            return $this->notFoundAction();
        }

        $request = $this->getRequest();

        if ($request->isPost()) {
            $data = $request->getPost();
            $userId = (int) $data['user_id'];
            $user = $this->entityManager->getRepository(User::class)->find($userId);

            if ($user) {
                $existing = $this->entityManager->getRepository(TourMember::class)
                    ->findOneBy(['tour' => $tour, 'user' => $user]);

                if (!$existing) {
                    $member = new TourMember();
                    $member->setTour($tour)
                           ->setUser($user)
                           ->setRole($data['role'] ?? null);

                    $this->entityManager->persist($member);
                    $this->entityManager->flush();
                    $this->flashMessenger()->addSuccessMessage('Participant ajouté à la tournée');
                }
            }
        }

        return $this->redirect()->toRoute('tour_members', [
            'tourId' => $tourId,
            'action' => 'index',
        ]);
    }

    public function removeAction()
    {
        $tourId = (int) $this->params()->fromRoute('tourId');
        $memberId = (int) $this->params()->fromRoute('id');

        $member = $this->entityManager->getRepository(TourMember::class)->find($memberId);
        if ($member) {
            $this->entityManager->remove($member);
            $this->entityManager->flush();
        }

        return $this->redirect()->toRoute('tour_members', [
            'tourId' => $tourId,
            'action' => 'index',
        ]);
    }
}
