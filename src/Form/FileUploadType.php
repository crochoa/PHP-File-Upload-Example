<?php

namespace App\Form;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\File;

class FileUploadType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('file', FileType::class, [
                'label' => 'Upload a File',
                'mapped' => false, // Not mapped to an entity property
                'constraints' => [
                    new File(
                        maxSize: '10M', // Adjust as needed, legacy didn't specify
                        extensions: [
                            'jpg', 'gif', 'png', 'zip', 'txt', 'xls', 'doc'
                        ],
                        extensionsMessage: 'Upload failed. Allowed file types: jpg, gif, png, zip, txt, xls, doc',
                    )
                ],
            ])
            ->add('upload', SubmitType::class, [
                'label' => 'Upload',
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            // Configure your form options here
        ]);
    }
}
