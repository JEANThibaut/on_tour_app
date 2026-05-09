<?php

declare(strict_types=1);

namespace User\Form;

use Laminas\Form\Form;
use Laminas\Form\Element;

class RegisterForm extends Form
{
    public function __construct()
    {
        parent::__construct('register');
        $this->setAttribute('method', 'post');

        $this->add([
            'name' => 'firstName',
            'type' => Element\Text::class,
            'options' => [
                'label' => 'Prénom',
            ],
            'attributes' => [
                'required' => true,
                'class' => 'form-control',
                'placeholder' => 'Votre prénom',
            ],
        ]);

        $this->add([
            'name' => 'lastName',
            'type' => Element\Text::class,
            'options' => [
                'label' => 'Nom',
            ],
            'attributes' => [
                'required' => true,
                'class' => 'form-control',
                'placeholder' => 'Votre nom',
            ],
        ]);

        $this->add([
            'name' => 'email',
            'type' => Element\Email::class,
            'options' => [
                'label' => 'Email',
            ],
            'attributes' => [
                'required' => true,
                'class' => 'form-control',
                'placeholder' => 'votre@email.com',
            ],
        ]);

        $this->add([
            'name' => 'password',
            'type' => Element\Password::class,
            'options' => [
                'label' => 'Mot de passe',
            ],
            'attributes' => [
                'required' => true,
                'class' => 'form-control',
                'placeholder' => 'Minimum 8 caractères',
            ],
        ]);

        $this->add([
            'name' => 'confirm_password',
            'type' => Element\Password::class,
            'options' => [
                'label' => 'Confirmer le mot de passe',
            ],
            'attributes' => [
                'required' => true,
                'class' => 'form-control',
                'placeholder' => 'Répétez le mot de passe',
            ],
        ]);

        $this->add([
            'name' => 'submit',
            'type' => Element\Submit::class,
            'attributes' => [
                'value' => 'Créer mon compte',
                'class' => 'btn btn-success w-100',
            ],
        ]);
    }
}
