<?php

declare(strict_types=1);

namespace User\Controller;

use Laminas\Mvc\Controller\AbstractActionController;
use Laminas\View\Model\ViewModel;
use Doctrine\ORM\EntityManager;
use User\Entity\User;
use User\Form\LoginForm;
use User\Form\RegisterForm;
use Laminas\Authentication\AuthenticationService;
use Laminas\Authentication\Adapter\DbTable\CallbackCheck;

class AuthController extends AbstractActionController
{
    private EntityManager $entityManager;
    private AuthenticationService $authService;

    public function __construct(EntityManager $entityManager)
    {
        $this->entityManager = $entityManager;
        $this->authService = new AuthenticationService();
    }

    public function loginAction()
    {
        if ($this->authService->hasIdentity()) {
            return $this->redirect()->toRoute('home');
        }

        $form = new LoginForm();
        $request = $this->getRequest();

        if ($request->isPost()) {
            $form->setData($request->getPost());
            if ($form->isValid()) {
                $data = $form->getData();
                
                $user = $this->entityManager->getRepository(User::class)
                    ->findOneBy(['email' => $data['email']]);

                if ($user && password_verify($data['password'], $user->getPassword())) {
                    $this->authService->getStorage()->write($user->getId());
                    return $this->redirect()->toRoute('home');
                }

                $this->flashMessenger()->addErrorMessage('Email ou mot de passe incorrect');
            }
        }

        return new ViewModel([
            'form' => $form,
        ]);
    }

    public function logoutAction()
    {
        $this->authService->clearIdentity();
        return $this->redirect()->toRoute('auth/login');
    }

    public function registerAction()
    {
        if ($this->authService->hasIdentity()) {
            return $this->redirect()->toRoute('home');
        }

        $form = new RegisterForm();
        $request = $this->getRequest();

        if ($request->isPost()) {
            $form->setData($request->getPost());
            if ($form->isValid()) {
                $data = $form->getData();

                $existing = $this->entityManager->getRepository(User::class)
                    ->findOneBy(['email' => $data['email']]);

                if ($existing) {
                    $this->flashMessenger()->addErrorMessage('Cet email est déjà utilisé');
                    return new ViewModel(['form' => $form]);
                }

                $user = new User();
                $user->setEmail($data['email'])
                     ->setPassword(password_hash($data['password'], PASSWORD_BCRYPT))
                     ->setFirstName($data['firstName'])
                     ->setLastName($data['lastName']);

                $this->entityManager->persist($user);
                $this->entityManager->flush();

                $this->flashMessenger()->addSuccessMessage('Compte créé avec succès ! Vous pouvez vous connecter.');
                return $this->redirect()->toRoute('auth/login');
            }
        }

        return new ViewModel([
            'form' => $form,
        ]);
    }
}
