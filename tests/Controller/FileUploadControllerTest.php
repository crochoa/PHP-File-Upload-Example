<?php

namespace App\Tests\Controller;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Symfony\Component\HttpFoundation\File\UploadedFile;

class FileUploadControllerTest extends WebTestCase
{
    public function testIndex(): void
    {
        $client = static::createClient();
        $crawler = $client->request('GET', '/');

        $this->assertResponseIsSuccessful();
        $this->assertSelectorTextContains('span', 'Upload a File:');
    }

    public function testUploadFile(): void
    {
        $client = static::createClient();
        $client->request('GET', '/');

        // Create a temporary file
        $tempFile = tempnam(sys_get_temp_dir(), 'test_upload');
        file_put_contents($tempFile, 'test content');

        // Rename to .txt
        $txtFile = $tempFile . '.txt';
        rename($tempFile, $txtFile);

        $uploadedFile = new UploadedFile(
            $txtFile,
            'test.txt',
            'text/plain',
            null,
            true
        );

        $client->submitForm('Upload', [
            'file_upload[file]' => $uploadedFile,
        ]);

        $client->followRedirect();

        $this->assertResponseIsSuccessful();
        $this->assertSelectorTextContains('b', 'File is successfully uploaded.');

        // Cleanup
        @unlink($txtFile);

        // Check if file exists in upload directory
        $uploadDir = static::getContainer()->getParameter('upload_directory');
        $files = glob($uploadDir . '/*');
        $this->assertNotEmpty($files, 'Upload directory should not be empty');
    }

    public function testUploadInvalidFile(): void
    {
        $client = static::createClient();
        $client->request('GET', '/');

        // Create a temporary file
        $tempFile = tempnam(sys_get_temp_dir(), 'test_upload_invalid');
        file_put_contents($tempFile, 'test content');

        // Rename to .exe
        $exeFile = $tempFile . '.exe';
        rename($tempFile, $exeFile);

        $uploadedFile = new UploadedFile(
            $exeFile,
            'test.exe',
            'application/x-msdownload',
            null,
            true
        );

        $client->submitForm('Upload', [
            'file_upload[file]' => $uploadedFile,
        ]);

        // Should verify that we are still on the page and see the error
        $this->assertResponseIsSuccessful();
        $this->assertSelectorTextContains('li', 'Upload failed. Allowed file types: jpg, gif, png, zip, txt, xls, doc');

        // Cleanup
        @unlink($exeFile);
    }
}
