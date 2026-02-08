<?php

namespace App\Form;

use App\Entity\TimeEntry;
use App\Entity\Project;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\MoneyType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\OptionsResolver\OptionsResolver;

class TimeEntryType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options)
    {
        $builder
            ->add('project', EntityType::class, ['class' => Project::class, 'choice_label' => 'title'])
            ->add('date', DateType::class, ['widget' => 'single_text', 'required' => false])
            ->add('hours', TextType::class, ['required' => true])
            ->add('description', TextareaType::class, ['required' => false])
            ->add('price', MoneyType::class, ['required' => false, 'currency' => 'EUR'])
            ->add('invoiced', CheckboxType::class, ['required' => false])
            ->add('status', TextType::class, ['required' => false])
            ->add('save', SubmitType::class, ['label' => 'Save'])
        ;
    }

    public function configureOptions(OptionsResolver $resolver)
    {
        $resolver->setDefaults(['data_class' => TimeEntry::class]);
    }
}
