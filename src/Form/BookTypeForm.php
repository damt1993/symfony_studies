<?php

namespace App\Form;

use App\Entity\Author;
use App\Entity\Book;
use App\Entity\Editor;
use App\Enum\BookStatus;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\EnumType as TypeEnumType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints as Assert;

class BookTypeForm extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('title', TextType::class, [
                'attr'=>[
                    'autofocus'=>true,
                ]
            ])
            ->add('isbn', TextType::class)
            ->add('cover', TextType::class)
            ->add('edited_at', DateType::class, [
                'widget' => 'single_text',
                'input' => 'datetime_immutable',
            ])
            ->add('plot', TextareaType::class)
            ->add('pageNumber', IntegerType::class, [
                'attr'=>[
                    'min'=>0,
                ]
            ])
            ->add('status', TypeEnumType::class, [
                'class' => BookStatus::class,
                'choice_label'=>'getLabel',
                'placeholder'=>'Veuillez choisir un statut'
                
            ])
            ->add('editor', EntityType::class, [
                'class' => Editor::class,
                'choice_label' => 'name',
                'placeholder'=>'Veuillez choisir un éditeur',
            ])
            ->add('authors', EntityType::class, [
                'class' => Author::class,
                'choice_label' => 'name',
                'multiple' => true,
            ])
            ->add('confirmation', CheckboxType::class, [
                'mapped'=>false,
                'constraints'=>[
                    new Assert\IsTrue(message: 'Vous devez cocher cette case pour confirmer les informations saisi')
                ]
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Book::class,
        ]);
    }
}
