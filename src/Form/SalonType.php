<?php
namespace App\Form;

use App\Entity\Salon;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\File;

class SalonType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('nom', TextType::class, [
                'label' => 'Nom du Salon',
            ])
            ->add('description', TextareaType::class, [
                'label' => 'Description',
            ])
            // ✨ NOUVEAU : Champ Avatar
            ->add('avatarUpload', FileType::class, [
                'label' => 'Image de Profil (Avatar)',
                'mapped' => false, // Symfony ne va pas essayer de l'enregistrer direct en BDD
                'required' => false, // Pas obligatoire
                'constraints' => [
                    new File([
                        'maxSize' => '2M',
                        'mimeTypes' => ['image/jpeg', 'image/png', 'image/webp', 'image/gif'],
                        'mimeTypesMessage' => 'SVP, envoyez une image valide (JPG, PNG, GIF)',
                    ])
                ],
            ])
            // ✨ NOUVEAU : Champ Bannière
            ->add('bannerUpload', FileType::class, [
                'label' => 'Image de Bannière',
                'mapped' => false,
                'required' => false,
                'constraints' => [
                    new File([
                        'maxSize' => '5M', // Plus grand pour une bannière
                        'mimeTypes' => ['image/jpeg', 'image/png', 'image/webp'],
                    ])
                ],
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Salon::class,
        ]);
    }
}