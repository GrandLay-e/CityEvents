<?php

namespace App\Form;

use App\Entity\Category;
use App\Entity\Event;
use App\Repository\CategoryRepository;
use App\Repository\DepartementRepository;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Form\Extension\Core\Type\DateTimeType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Validator\Constraints as Assert;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\GreaterThan;
use Symfony\Component\Validator\Constraints\Length;
use Symfony\Component\Validator\Constraints\NotBlank;

class EventType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('title', TextType::class,
            [
                'label' => 'Titre',
                'attr' => [
                    'autofocus' => true,
                    'class' => 'form-control mb-2 mt-2',
                    'placeholder' => 'Titre de l\'événement'
                ],
                'required' => true,
                'constraints' => [
                    new NotBlank(['message' => 'Veuillez entrer un titre pour l\'événement']),
                    new Length([
                        'max' => 100,
                        'maxMessage' => 'Le titre ne peut pas dépasser {{ limit }} caractères',
                    ]),
                ],

            ]
            )
            ->add('description', TextareaType::class,
                [
                    'label' => 'Description',
                    'attr' => [
                        'class' => 'form-control mb-2 mt-2',
                        'placeholder' => 'Description de l\'événement'
                    ],
                    'required' => false
                ]
            )
            ->add('startAt', DateTimeType::class,
                [
                    'label' => 'Date et heure de début',
                    'widget' => 'single_text',
                    'attr' => [
                        'class' => 'form-control mb-2 mt-2',
                        'min' => (new \DateTime())->format('Y-m-d\TH:i'),
                    ],
                ]
            )
            ->add('endAt', DateTimeType::class,
                [
                    'label' => 'Date et heure de fin',
                    'attr' => [
                        'class' => 'form-control mb-2 mt-2',
                        'min' => (new \DateTime())->format('Y-m-d\TH:i'),
                    ],
                    'widget' => 'single_text',
                    'required' => false
                ]
            )
            ->add('location', TextType::class,
            [
                'label' => 'Adresse',
                'attr' => [
                    'class' => 'form-control mb-2 mt-2',
                    'placeholder' => 'Lieu de l\'événement'
                ],
                'required' => true
            ]
            )
            ->add('city', TextType::class,
            [
                'label' => 'Ville',
                'attr' => [
                    'class' => 'form-control mb-2 mt-2',
                    'placeholder' => 'Ville de l\'événement'
                ],
                'required' => true,
                'constraints' => [
                    new NotBlank(['message' => 'Veuillez entrer une ville pour l\'événement']),
                    new Length([
                        'min' => 3,
                        'minMessage' => 'La ville doit comporter au moins {{ limit }} caractères',
                        'max' => 50,
                        'maxMessage' => 'La ville ne peut pas dépasser {{ limit }} caractères',
                    ]),
                ],
            ]
            )
            ->add('capacity', IntegerType::class,
            [
                'label' => 'Capacité',
                'attr' => [
                    'class' => 'form-control mb-2 mt-2',
                    'placeholder' => 'Nombre de participants maximum'
                ],
                'required' => true,
                'constraints' => [
                    new NotBlank(['message' => 'Veuillez entrer une capacité pour l\'événement']),
                    new GreaterThan(['value' => 0, 'message' => 'La capacité doit être un nombre positif'])
                ],
            ]
            )
            ->add('price', NumberType::class,
            [
                'label' => 'Prix',
                'attr' => [
                    'class' => 'form-control mb-2 mt-2',
                    'placeholder' => 'Prix de l\'événement (en euros)'
                ],
                'mapped' => true,
                'required' => false,
            ]
            )
            ->add('imageFile', FileType::class,
            [
                'label' => 'Image',
                'attr' => [
                    'class' => 'form-control mb-2 mt-2',
                    'placeholder' => 'Ajouter une image pour l\'événement'
                ],
                'required' => false,
                'mapped' => false,
                'constraints' => [
                    new Assert\File([
                        'maxSize' => '2M',
                        'mimeTypes' => [
                            'image/jpeg',
                            'image/png',
                            'image/gif',
                        ],
                        'mimeTypesMessage' => 'Veuillez télécharger une image valide (JPEG, PNG, GIF)',
                    ]),
                ],
            ]
            )
            ->add('category', EntityType::class,
                [
                    'class' => Category::class,
                    'choice_label' => 'label',
                    'label' => 'Catégorie',
                    'attr' => [
                        'class' => 'form-control mb-2 mt-2',
                    ],
                    'mapped' => true,
                    'required' => true,
                    'query_builder' => function (CategoryRepository $cr) {
                        return $cr->createQueryBuilder('c')
                            ->orderBy('c.label', 'ASC');
                    },
                ]
            )
            ->add('departement', EntityType::class,
                [
                    'class' => 'App\Entity\Departement',
                    'choice_label' => 'nom',
                    'label' => 'Département',
                    'attr' => [
                        'class' => 'form-control mb-2 mt-2',
                    ],
                    'mapped' => true,
                    'required' => true,
                    'query_builder' => function (DepartementRepository $dr) {
                        return $dr->createQueryBuilder('d')
                            ->orderBy('d.nom', 'ASC');
                    },
                ]
            )
            ->add('submit', SubmitType::class,
                [
                    'label' => 'Créer l\'événement',
                    'attr' => [
                        'class' => 'btn btn-primary mt-3'
                    ]
                ]
            );
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Event::class,
        ]);
    }
}
