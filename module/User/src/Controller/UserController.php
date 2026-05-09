<?php

declare(strict_types=1);

namespace User\Controller;

use Laminas\Mvc\Controller\AbstractActionController;
use Laminas\View\Model\ViewModel;
use Doctrine\ORM\EntityManager;
use User\Entity\User;
use User\Entity\UserStructure;
use Structure\Entity\Structure;

class UserController extends AbstractActionController
{
    private EntityManager $entityManager;

    public function __construct(EntityManager $entityManager)
    {
        $this->entityManager = $entityManager;
    }

    public function indexAction(): ViewModel
    {
        $users = $this->entityManager->getRepository(User::class)->findAll();
        return new ViewModel(['users' => $users]);
    }

    public function viewAction(): ViewModel
    {
        $id = (int) $this->params()->fromRoute('id');
        $user = $this->entityManager->getRepository(User::class)->find($id);

        if (!$user) {
            return $this->notFoundAction();
        }

        return new ViewModel(['user' => $user]);
    }

    public function toggleAdminAction()
    {
        $id = (int) $this->params()->fromRoute('id');
        $user = $this->entityManager->getRepository(User::class)->find($id);

        if ($user) {
            $user->setIsSuperAdmin(!$user->getIsSuperAdmin());
            $this->entityManager->flush();
        }

        return $this->redirect()->toRoute('users', ['action' => 'index']);
    }

    public function deleteAction()
    {
        $id = (int) $this->params()->fromRoute('id');
        $user = $this->entityManager->getRepository(User::class)->find($id);

        if ($user) {
            $this->entityManager->remove($user);
            $this->entityManager->flush();
        }

        return $this->redirect()->toRoute('users', ['action' => 'index']);
    }
}
