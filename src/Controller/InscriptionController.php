<?php

namespace App\Form;

use App\Entity\Inscription;
use App\Entity\Participant;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\NotNull;

class InscriptionType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder->add('participant', EntityType::class, [
            'class' => Participant::class,
            'choice_label' => fn (Participant $p) => $p->getNom().' '.$p->getPrenom().' ('.$p->getEmail().')',
            'placeholder' => 'Choisir un participant',
            'constraints' => [new NotNull()],
        ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults(['data_class' => Inscription::class]);
    }
}