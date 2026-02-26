<?php

namespace App\Controller;

use App\Form\FileUploadType;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\HttpFoundation\File\Exception\FileException;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class FileUploadController extends AbstractController
{
    #[Route('/', name: 'app_file_upload')]
    public function index(Request $request, #[Autowire('%upload_directory%')] string $uploadDir): Response
    {
        $form = $this->createForm(FileUploadType::class);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            /** @var UploadedFile $file */
            $file = $form->get('file')->getData();

            if ($file) {
                $fileName = $file->getClientOriginalName();
                $fileExtension = strtolower($file->getClientOriginalExtension());

                // Replicating legacy naming strategy
                $newFilename = md5(time() . $fileName) . '.' . $fileExtension;

                try {
                    $file->move($uploadDir, $newFilename);
                    $this->addFlash('success', 'File is successfully uploaded.');
                } catch (FileException $e) {
                    $this->addFlash('error', 'There was some error moving the file to upload directory. Please make sure the upload directory is writable by web server.');
                }
            }

            return $this->redirectToRoute('app_file_upload');
        }

        // If form is submitted but invalid, errors will be available in the form view.
        // We can also add a flash message if we want to mimic the legacy "Upload failed" generic message,
        // but the specific validation error is better.
        // The legacy code put the specific error in $message as well.
        if ($form->isSubmitted() && !$form->isValid()) {
             // Optional: add a generic flash message if desired
             // $this->addFlash('error', 'There is some error in the file upload.');
        }

        return $this->render('file_upload/index.html.twig', [
            'form' => $form->createView(),
        ]);
    }
}
