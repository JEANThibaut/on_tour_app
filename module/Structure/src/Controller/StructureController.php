<?php

declare(strict_types=1);

namespace Structure\Controller;

use Laminas\Mvc\Controller\AbstractActionController;
use Laminas\View\Model\ViewModel;
use Doctrine\ORM\EntityManager;
use Structure\Entity\Structure;
use User\Entity\User;
use User\Entity\UserStructure;

class StructureController extends AbstractActionController
{
    private EntityManager $entityManager;

    public function __construct(EntityManager $entityManager)
    {
        $this->entityManager = $entityManager;
    }

    public function indexAction(): ViewModel
    {
        $structures = $this->entityManager->getRepository(Structure::class)->findAll();
        return new ViewModel(['structures' => $structures]);
    }

    public function addAction(): ViewModel
    {
        $request = $this->getRequest();

        if ($request->isPost()) {
            $data = $request->getPost();

            $structure = new Structure();
            $structure->setName($data['name'])
                      ->setSlug($this->slugify($data['name']))
                      ->setDescription($data['description'] ?? null);

            $this->entityManager->persist($structure);
            $this->entityManager->flush();

            $this->flashMessenger()->addSuccessMessage('Structure créée avec succès');
            return $this->redirect()->toRoute('structures', ['action' => 'index']);
        }

        return new ViewModel();
    }

    public function editAction(): ViewModel
    {
        $id = (int) $this->params()->fromRoute('id');
        $structure = $this->entityManager->getRepository(Structure::class)->find($id);

        if (!$structure) {
            return $this->notFoundAction();
        }

        $request = $this->getRequest();

        if ($request->isPost()) {
            $data = $request->getPost();
            $structure->setName($data['name'])
                      ->setDescription($data['description'] ?? null);

            $this->entityManager->flush();
            $this->flashMessenger()->addSuccessMessage('Structure modifiée avec succès');
            return $this->redirect()->toRoute('structures', ['action' => 'index']);
        }

        return new ViewModel(['structure' => $structure]);
    }

    public function deleteAction()
    {
        $id = (int) $this->params()->fromRoute('id');
        $structure = $this->entityManager->getRepository(Structure::class)->find($id);

        if ($structure) {
            $this->entityManager->remove($structure);
            $this->entityManager->flush();
        }

        return $this->redirect()->toRoute('structures', ['action' => 'index']);
    }

    public function membersAction(): ViewModel
    {
        $id = (int) $this->params()->fromRoute('id');
        $structure = $this->entityManager->getRepository(Structure::class)->find($id);

        if (!$structure) {
            return $this->notFoundAction();
        }

        $users = $this->entityManager->getRepository(User::class)->findAll();

        $request = $this->getRequest();

        if ($request->isPost()) {
            $data = $request->getPost();
            $userId = (int) $data['user_id'];
            $role = $data['role'] ?? 'member';

            $user = $this->entityManager->getRepository(User::class)->find($userId);
            if ($user) {
                $existing = $this->entityManager->getRepository(UserStructure::class)
                    ->findOneBy(['user' => $user, 'structure' => $structure]);

                if (!$existing) {
                    $userStructure = new UserStructure();
                    $userStructure->setUser($user)
                                  ->setStructure($structure)
                                  ->setRole($role);
                    $this->entityManager->persist($userStructure);
                    $this->entityManager->flush();
                    $this->flashMessenger()->addSuccessMessage('Membre ajouté à la structure');
                }
            }

            return $this->redirect()->toRoute('structures', ['action' => 'members', 'id' => $id]);
        }

        return new ViewModel([
            'structure' => $structure,
            'users' => $users,
        ]);
    }

    public function removeMemberAction()
    {
        $id = (int) $this->params()->fromRoute('id');
        $memberId = (int) $this->params()->fromQuery('member');

        $userStructure = $this->entityManager->getRepository(UserStructure::class)->find($memberId);
        if ($userStructure) {
            $this->entityManager->remove($userStructure);
            $this->entityManager->flush();
        }

        return $this->redirect()->toRoute('structures', ['action' => 'members', 'id' => $id]);
    }

    private function slugify(string $text): string
    {
        $text = preg_replace('~[^\pL\d]+~u', '-', $text);
        $text = iconv('utf-8', 'us-ascii//TRANSLIT', $text);
        $text = preg_replace('~[^-\w]+~', '', $text);
        $text = trim($text, '-');
        $text = preg_replace('~-+~', '-', $text);
        $text = strtolower($text);
        return $text ?: 'structure-' . uniqid();
    }
}
