<?php

namespace App\Form;

use App\Entity\DemandeAdoption;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Form\FormEvent;
use Symfony\Component\Form\FormEvents;
use Symfony\Component\Form\FormError;
use Symfony\Component\OptionsResolver\OptionsResolver;

use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\TelType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;

use Symfony\Component\Validator\Constraints as Assert;

class DemandeAdoptionType extends AbstractType
{
    public function buildForm(
        FormBuilderInterface $builder,
        array $options
    ): void
    {
        // ==========================
        // Configuration des choix Oui / Non
        // ==========================

        $choixBooleen = [
            'choices' => [
                'Oui' => true,
                'Non' => false,
            ],
            'choice_value' => static function (?bool $value): string {
                return match ($value) {
                    true => '1',
                    false => '0',
                    null => '',
                };
            },
            'placeholder' => 'Sélectionner une réponse',
            'required' => true,
            'constraints' => [
                new Assert\NotNull(
                    message: 'Veuillez sélectionner une réponse.'
                ),
            ],
        ];

        $builder

            // ==========================
            // Informations personnelles
            // ==========================

            ->add('nom', TextType::class, [
                'label' => 'Nom',
                'required' => true,
                'attr' => [
                    'placeholder' => 'Ex : Dupont',
                    'autocomplete' => 'family-name',
                    'maxlength' => 100,
                ],
                'constraints' => [
                    new Assert\NotBlank(
                        message: 'Veuillez renseigner votre nom.'
                    ),
                    new Assert\Length(
                        max: 100,
                        maxMessage: 'Le nom ne peut pas dépasser 100 caractères.'
                    ),
                ],
            ])

            ->add('prenom', TextType::class, [
                'label' => 'Prénom',
                'required' => true,
                'attr' => [
                    'placeholder' => 'Ex : Marie',
                    'autocomplete' => 'given-name',
                    'maxlength' => 100,
                ],
                'constraints' => [
                    new Assert\NotBlank(
                        message: 'Veuillez renseigner votre prénom.'
                    ),
                    new Assert\Length(
                        max: 100,
                        maxMessage: 'Le prénom ne peut pas dépasser 100 caractères.'
                    ),
                ],
            ])

            ->add('email', EmailType::class, [
                'label' => 'Adresse e-mail',
                'required' => true,
                'attr' => [
                    'placeholder' => 'Ex : marie@example.com',
                    'autocomplete' => 'email',
                    'maxlength' => 180,
                ],
                'constraints' => [
                    new Assert\NotBlank(
                        message: 'Veuillez renseigner votre adresse e-mail.'
                    ),
                    new Assert\Email(
                        message: 'Veuillez saisir une adresse e-mail valide.'
                    ),
                    new Assert\Length(max: 180),
                ],
            ])

            ->add('telephone', TelType::class, [
                'label' => 'Numéro de téléphone',
                'required' => true,
                'attr' => [
                    'placeholder' => 'Ex : 06 12 34 56 78',
                    'autocomplete' => 'tel',
                    'maxlength' => 20,
                ],
                'constraints' => [
                    new Assert\NotBlank(
                        message: 'Veuillez renseigner votre téléphone.'
                    ),
                    new Assert\Length(max: 20),
                    new Assert\Regex(
                        pattern: '/^\+?(?:[ .()-]*[0-9]){7,15}$/D',
                        message: 'Veuillez saisir un numéro de téléphone valide.'
                    ),
                ],
            ])

            ->add('ville', TextType::class, [
                'label' => 'Ville',
                'required' => true,
                'attr' => [
                    'placeholder' => 'Ex : Commercy',
                    'autocomplete' => 'address-level2',
                    'maxlength' => 100,
                ],
                'constraints' => [
                    new Assert\NotBlank(
                        message: 'Veuillez renseigner votre ville.'
                    ),
                    new Assert\Length(max: 100),
                ],
            ])

            ->add('codePostal', TextType::class, [
                'label' => 'Code postal',
                'required' => true,
                'attr' => [
                    'placeholder' => 'Ex : 55200',
                    'autocomplete' => 'postal-code',
                    'inputmode' => 'numeric',
                    'maxlength' => 5,
                ],
                'constraints' => [
                    new Assert\NotBlank(
                        message: 'Veuillez renseigner votre code postal.'
                    ),
                    new Assert\Regex(
                        pattern: '/^[0-9]{5}$/D',
                        message: 'Le code postal doit contenir 5 chiffres.'
                    ),
                ],
            ])

            // ==========================
            // Logement et environnement
            // ==========================

            ->add('logement', ChoiceType::class, [
                'label' => 'Dans quel type de logement vivez-vous ?',
                'choices' => [
                    'Maison' => 'Maison',
                    'Appartement' => 'Appartement',
                    'Ferme' => 'Ferme',
                    'Autre' => 'Autre',
                ],
                'placeholder' => 'Sélectionner votre logement',
                'required' => true,
                'constraints' => [
                    new Assert\NotBlank(
                        message: 'Veuillez sélectionner votre type de logement.'
                    ),
                ],
            ])

            ->add('jardin', ChoiceType::class, [
                ...$choixBooleen,
                'label' => 'Disposez-vous d’un jardin ?',
            ])

            ->add('jardinCloture', ChoiceType::class, [
                ...$choixBooleen,
                'label' => 'Votre jardin est-il clôturé ?',
                'placeholder' => 'Non concerné',
                'required' => false,
                'constraints' => [],
            ])

            // ==========================
            // Composition du foyer
            // ==========================

            ->add('enfants', ChoiceType::class, [
                ...$choixBooleen,
                'label' => 'Des enfants vivent-ils dans votre foyer ?',
            ])

            ->add('autresAnimaux', ChoiceType::class, [
                ...$choixBooleen,
                'label' => 'Possédez-vous déjà d’autres animaux ?',
            ])

            ->add('precisionAnimaux', TextareaType::class, [
                'label' => 'Précisez les animaux présents dans votre foyer',
                'required' => false,
                'attr' => [
                    'placeholder' => 'Ex : Un chat de 4 ans et un chien de 6 ans...',
                    'rows' => 4,
                    'maxlength' => 1000,
                ],
                'constraints' => [
                    new Assert\Length(
                        max: 1000,
                        maxMessage: 'Votre réponse ne peut pas dépasser 1 000 caractères.'
                    ),
                ],
            ])

            // ==========================
            // Disponibilité et expérience
            // ==========================

            ->add('tempsAbsence', ChoiceType::class, [
                'label' => 'Combien de temps le chien restera-t-il seul par jour ?',
                'choices' => [
                    'Jamais' => 'Jamais',
                    'Moins de 2 heures' => 'Moins de 2 heures',
                    'Entre 2 et 4 heures' => 'Entre 2 et 4 heures',
                    'Entre 4 et 6 heures' => 'Entre 4 et 6 heures',
                    'Entre 6 et 8 heures' => 'Entre 6 et 8 heures',
                    'Plus de 8 heures' => 'Plus de 8 heures',
                    'Variable selon les jours' => 'Variable',
                ],
                'placeholder' => 'Sélectionner une durée',
                'required' => true,
                'constraints' => [
                    new Assert\NotBlank(
                        message: 'Veuillez préciser votre durée d’absence.'
                    ),
                ],
            ])

            ->add('experienceChien', ChoiceType::class, [
                ...$choixBooleen,
                'label' => 'Avez-vous déjà eu un chien ?',
            ])

            // ==========================
            // Projet d'adoption
            // ==========================

            ->add('motivation', TextareaType::class, [
                'label' => 'Pourquoi souhaitez-vous adopter ce chien ?',
                'required' => true,
                'attr' => [
                    'placeholder' => 'Présentez votre projet d’adoption, votre quotidien, les promenades prévues et vos motivations...',
                    'rows' => 7,
                    'minlength' => 30,
                    'maxlength' => 2000,
                ],
                'constraints' => [
                    new Assert\NotBlank(
                        message: 'Veuillez expliquer vos motivations.'
                    ),
                    new Assert\Length(
                        min: 30,
                        max: 2000,
                        minMessage: 'Votre motivation doit contenir au moins 30 caractères.',
                        maxMessage: 'Votre motivation ne peut pas dépasser 2 000 caractères.'
                    ),
                ],
            ]);

        // ==========================
        // Gestion des champs conditionnels
        // ==========================

        $builder->addEventListener(
            FormEvents::PRE_SUBMIT,
            function (FormEvent $event): void {

                $data = $event->getData();

                if (!is_array($data)) {
                    return;
                }

                // Si le demandeur ne possède pas de jardin,
                // la clôture ne le concerne pas.

                if (($data['jardin'] ?? null) === '0') {
                    $data['jardinCloture'] = null;
                }

                // Si le demandeur ne possède aucun autre animal,
                // les précisions sont inutiles.

                if (($data['autresAnimaux'] ?? null) === '0') {
                    $data['precisionAnimaux'] = null;
                }

                $event->setData($data);
            }
        );

        // ==========================
        // Validation conditionnelle
        // ==========================

        $builder->addEventListener(
            FormEvents::POST_SUBMIT,
            function (FormEvent $event): void {

                $form = $event->getForm();

                // Jardin clôturé obligatoire si jardin présent

                if (
                    $form->get('jardin')->getData() === true
                    && $form->get('jardinCloture')->getData() === null
                ) {
                    $form->get('jardinCloture')->addError(
                        new FormError(
                            'Veuillez préciser si votre jardin est clôturé.'
                        )
                    );
                }

                // Précisions obligatoires si autres animaux présents

                if (
                    $form->get('autresAnimaux')->getData() === true
                    && trim((string) $form->get('precisionAnimaux')->getData()) === ''
                ) {
                    $form->get('precisionAnimaux')->addError(
                        new FormError(
                            'Veuillez préciser les animaux présents dans votre foyer.'
                        )
                    );
                }
            }
        );
    }

    // ==========================
    // Configuration du formulaire
    // ==========================

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => DemandeAdoption::class,
            'csrf_protection' => true,
            'csrf_field_name' => '_token',
            'csrf_token_id' => 'demande_adoption',
        ]);
    }
}