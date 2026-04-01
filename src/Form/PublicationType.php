<?php

namespace App\Form;

use App\Entity\Publication;
use App\Entity\Salon;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\All;
use Symfony\Component\Validator\Constraints\Count;
use Symfony\Component\Validator\Constraints\File;

class PublicationType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('salon', EntityType::class, [
                'class' => Salon::class,
                'choice_label' => 'nom',
                'label' => 'Choisir un salon 🎮',
            ])
            ->add('titre', TextType::class, [
                'label' => 'Titre de ta publication 🎀',
                'attr' => ['placeholder' => 'Un titre super mignon...']
            ])
            ->add('contenu', TextareaType::class, [
                'label' => 'Ton message ✨',
                'attr' => ['placeholder' => 'Partage tes astuces ou tes screens !', 'rows' => 5]
            ])
            ->add('images', FileType::class, [
                'label' => 'Tes images (max 4) 📸',
                'mapped' => false,     // Ne pas lier directement à l'entité car on gère l'upload à la main
                'required' => false,   // Une publication peut n'avoir aucune image
                'multiple' => true,    // Permet d'en sélectionner plusieurs d'un coup
                'constraints' => [
                    new Count([
                        'max' => 4,
                        'maxMessage' => 'Tu ne peux pas envoyer plus de 4 images 🌸',
                    ]),
                    new All([
                        new File([
                            'maxSize' => '2M',
                            'mimeTypes' => [
                                'image/jpeg',
                                'image/png',
                                'image/webp',
                                'image/gif',
                            ],
                            'mimeTypesMessage' => 'Merci d\'envoyer une image valide (JPG, PNG, WEBP, GIF) 🎀',
                        ])
                    ])
                ],
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Publication::class,
        ]);
    }
}