<?php

namespace App\Form;

use App\Entity\Chien;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;

use Symfony\Component\Validator\Constraints as Assert;

class ChienType extends AbstractType
{
    public function buildForm(
        FormBuilderInterface $builder,
        array $options
    ): void
    {
        // ==========================
        // Configuration réutilisable
        // ==========================

        // Oui = true
        // Non = false
        // Inconnu = null

        $choixBooleen = [
            'choices' => [
                'Oui' => true,
                'Non' => false,
            ],
            'placeholder' => 'Inconnu',
            'required' => false,
        ];

        $builder

            // ==========================
            // Identité de l'animal
            // ==========================

            ->add('nom', TextType::class, [
                'required' => true,
                'constraints' => [
                    new Assert\NotBlank(
                        message: 'Le nom du chien est obligatoire.'
                    ),
                    new Assert\Length(
                        max: 100,
                        maxMessage: 'Le nom ne doit pas dépasser 100 caractères.'
                    ),
                ],
            ])

            ->add('race', TextType::class, [
                'required' => false,
                'constraints' => [
                    new Assert\Length(max: 100),
                ],
            ])

            ->add('sexe', ChoiceType::class, [
                'choices' => [
                    'Mâle' => 'Mâle',
                    'Femelle' => 'Femelle',
                ],
                'placeholder' => 'Inconnu',
                'required' => false,
            ])

            ->add('dateNaissance', DateType::class, [
                'widget' => 'single_text',
                'input' => 'datetime_immutable',
                'required' => false,
                'constraints' => [
                    new Assert\LessThanOrEqual(
                        value: 'today',
                        message: 'La date de naissance ne peut pas être future.'
                    ),
                ],
            ])

            ->add('poids', NumberType::class, [
                'required' => false,
                'html5' => true,
                'attr' => [
                    'min' => 0.01,
                    'step' => '0.01',
                ],
                'constraints' => [
                    new Assert\Positive(
                        message: 'Le poids doit être supérieur à zéro.'
                    ),
                ],
            ])

            ->add('taille', ChoiceType::class, [
                'choices' => [
                    'Petite' => 'Petite',
                    'Moyenne' => 'Moyenne',
                    'Grande' => 'Grande',
                    'Très grande' => 'Très grande',
                ],
                'placeholder' => 'Sélectionner une taille',
                'required' => false,
            ])

            ->add('couleur', TextType::class, [
                'required' => false,
                'constraints' => [
                    new Assert\Length(max: 100),
                ],
            ])

            ->add('numeroIdentification', TextType::class, [
                'required' => false,
                'constraints' => [
                    new Assert\Length(max: 50),
                ],
            ])

            // ==========================
            // Photographie
            // ==========================

            ->add('image', FileType::class, [
                'label' => 'Photographie du chien',

                // Le fichier sera traité dans le contrôleur
                'mapped' => false,

                'required' => false,

                'help' => 'Formats acceptés : JPG, PNG et WEBP. Maximum 5 Mo.',

                'attr' => [
                    'accept' => 'image/jpeg,image/png,image/webp',
                ],

                'constraints' => [
                    new Assert\Image(
                        maxSize: '5M',
                        extensions: ['jpg', 'jpeg', 'png', 'webp'],
                        maxSizeMessage: 'La photo ne doit pas dépasser 5 Mo.',
                        extensionsMessage: 'Formats autorisés : JPG, PNG et WEBP.'
                    ),
                ],
            ])

            // ==========================
            // Description
            // ==========================

            ->add('description', TextareaType::class, [
                'required' => false,
                'attr' => [
                    'rows' => 5,
                ],
            ])

            // ==========================
            // Santé de l'animal
            // ==========================

            ->add('vaccinsAJour', ChoiceType::class, $choixBooleen)

            ->add('sterilise', ChoiceType::class, $choixBooleen)

            ->add('identifie', ChoiceType::class, $choixBooleen)

            ->add('handicape', ChoiceType::class, $choixBooleen)

            ->add('traitementEnCours', ChoiceType::class, $choixBooleen)

            ->add('informationsMedicales', TextareaType::class, [
                'required' => false,
                'attr' => [
                    'rows' => 5,
                ],
            ])

            // ==========================
            // Caractère et comportement
            // ==========================

            ->add('caractere', TextareaType::class, [
                'required' => false,
                'attr' => [
                    'rows' => 4,
                ],
            ])

            ->add('niveauEnergie', ChoiceType::class, [
                'choices' => [
                    'Faible' => 'Faible',
                    'Modéré' => 'Modéré',
                    'Élevé' => 'Élevé',
                    'Très élevé' => 'Très élevé',
                ],
                'placeholder' => "Sélectionner un niveau d'énergie",
                'required' => false,
            ])

            ->add('propre', ChoiceType::class, $choixBooleen)

            ->add('supporteSolitude', ChoiceType::class, $choixBooleen)

            // ==========================
            // Compatibilités
            // ==========================

            ->add('compatibleChiens', ChoiceType::class, $choixBooleen)

            ->add('compatibleChats', ChoiceType::class, $choixBooleen)

            ->add('compatibleEnfants', ChoiceType::class, $choixBooleen)

            // ==========================
            // Conditions de vie
            // ==========================

            ->add('jardinRequis', ChoiceType::class, $choixBooleen)

            ->add('compatibleAppartement', ChoiceType::class, $choixBooleen)

            // ==========================
            // Conditions d'adoption
            // ==========================

            ->add('fraisAdoption', IntegerType::class, [
                'required' => false,
                'attr' => [
                    'min' => 0,
                ],
                'constraints' => [
                    new Assert\PositiveOrZero(
                        message: 'Les frais ne peuvent pas être négatifs.'
                    ),
                ],
            ])

            ->add('dateArrivee', DateType::class, [
                'widget' => 'single_text',
                'input' => 'datetime_immutable',
                'required' => true,
                'constraints' => [
                    new Assert\NotNull(
                        message: "La date d'arrivée est obligatoire."
                    ),
                    new Assert\LessThanOrEqual(
                        value: 'today',
                        message: "La date d'arrivée ne peut pas être future."
                    ),
                ],
            ])

            ->add('dateAdoption', DateType::class, [
                'widget' => 'single_text',
                'input' => 'datetime_immutable',
                'required' => false,
            ])

            // ==========================
            // Disponibilité et publication
            // ==========================

            ->add('disponible', CheckboxType::class, [
                'required' => false,
            ])

            ->add('adoptionUrgente', CheckboxType::class, [
                'required' => false,
            ])

            ->add('publie', CheckboxType::class, [
                'required' => false,
            ]);
    }

    // ==========================
    // Association avec l'entité
    // ==========================

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Chien::class,
        ]);
    }
}