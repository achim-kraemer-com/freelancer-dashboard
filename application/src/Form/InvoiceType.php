<?php

namespace App\Form;

use App\Entity\Invoice;
use App\Entity\Customer;
use App\Entity\TimeEntry;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\MoneyType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\OptionsResolver\OptionsResolver;

class InvoiceType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options)
    {
        $builder
            ->add('customer', EntityType::class, [
                'class' => Customer::class,
                'choice_label' => function (?Customer $customer) {
                    return $customer ? null : '';
                },
                'expanded' => true,
                'multiple' => false,
                'required' => true, // Assuming a customer must be selected
            ])
            ->add('invoiceDate', DateType::class, ['widget' => 'single_text', 'required' => false])
            ->add('totalAmount', MoneyType::class, ['currency' => 'EUR'])
            ->add('status', TextType::class, ['required' => false])
            ->add('name', TextType::class, ['required' => false])
            ->add('timeEntries', EntityType::class, ['class' => TimeEntry::class, 'choice_label' => 'id', 'multiple' => true, 'required' => false])
            ->add('save', SubmitType::class, ['label' => 'Save'])
        ;
    }

    public function configureOptions(OptionsResolver $resolver)
    {
        $resolver->setDefaults(['data_class' => Invoice::class]);
    }
}
