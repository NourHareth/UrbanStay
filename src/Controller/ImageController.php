<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Entity\Image;
use App\Entity\Room;
use App\Entity\Service;
use App\Form\ImageType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\File\Exception\FileException;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\String\Slugger\SluggerInterface;


final class ImageController extends AbstractController
{
    #[Route('/image', name: 'app_image')]
    public function index(): Response
    {
        return $this->render('image/index.html.twig', [
            'controller_name' => 'ImageController',
        ]);
    }

    private $entityManager;
    private $slugger;

    public function __construct(EntityManagerInterface $entityManager, SluggerInterface $slugger)
    {
        $this->entityManager = $entityManager;
        $this->slugger = $slugger;
    }

    /**
     * Handles the upload of a new image for a Room or a Service.
     * 
     * @param string $entityType 'room' or 'service'
     * @param int $entityId The ID of the Room or Service
     */
    
#[Route('/upload/{entityType}/{entityId}', name: 'app_image_upload', methods: ['GET', 'POST'])]
public function upload(Request $request, string $entityType, int $entityId): Response
{
    $parentEntity = $this->getParentEntity($entityType, $entityId);
    if (!$parentEntity) {
        throw $this->createNotFoundException('The requested ' . $entityType . ' does not exist.');
    }

    $image = new Image();
    $form = $this->createForm(ImageType::class, $image);
    $form->handleRequest($request);

    if ($form->isSubmitted() && $form->isValid()) {
        /** @var UploadedFile|null $uploadedFile */
        $uploadedFile = $form->get('imageFile')->getData();

        if ($uploadedFile instanceof UploadedFile) {
            $originalFilename = pathinfo($uploadedFile->getClientOriginalName(), PATHINFO_FILENAME);
            $safeFilename = $this->slugger->slug($originalFilename);
            $extension = $uploadedFile->guessExtension() ?? 'bin';
            $newFilename = $safeFilename . '-' . uniqid() . '.' . $extension;

            // LIRE AVANT MOVE
            $clientMime = $uploadedFile->getClientMimeType();
            $size = $uploadedFile->getSize();

            $targetDir = $this->getParameter('kernel.project_dir') . '/public/uploads/images';
            if (!is_dir($targetDir)) {
                @mkdir($targetDir, 0775, true);
            }

            try {
                $uploadedFile->move($targetDir, $newFilename);
            } catch (FileException $e) {
                $this->addFlash('error', 'Could not upload file: ' . $e->getMessage());
                return $this->redirectToRoute('app_image_upload', ['entityType' => $entityType, 'entityId' => $entityId]);
            }

            // MAJ entité
            $image->setFilename($newFilename);
            $image->setMimeType($clientMime);
            $image->setSize($size);

            // Associer
            if ($parentEntity instanceof Room) {
                $image->setRoom($parentEntity);
            } elseif ($parentEntity instanceof Service) {
                $image->setService($parentEntity);
            }

            try {
                $this->entityManager->persist($image);
                $this->entityManager->flush();
            } catch (\Exception $e) {
                $this->addFlash('error', 'Database Error: ' . $e->getMessage());
                // Nettoyage fichier pour éviter orphan
                @unlink($targetDir . '/' . $newFilename);

                return $this->redirectToRoute('app_image_upload', ['entityType' => $entityType, 'entityId' => $entityId]);
            }

            $this->addFlash('success', 'Image uploaded successfully!');

            return $this->redirectToRoute(
                $parentEntity instanceof Room ? 'app_room_show' : 'app_service_show',
                ['id' => $entityId]
            );
        } else {
            $this->addFlash('error', 'No file uploaded.');
        }
    }

    return $this->render('image/upload.html.twig', [
        'form' => $form->createView(),
        'parentEntity' => $parentEntity,
        'entityType' => $entityType,
    ]);
}


 #[Route('/{id}', name: 'app_image_delete', methods: ['POST'])]
    public function delete(Request $request, Image $image): Response
    {
        // Security check: Ensure the request is a valid POST request (CSRF protection)
        if ($this->isCsrfTokenValid('delete' . $image->getId(), $request->request->get('_token'))) {
            
            // 1. Determine the parent entity for redirection
            $parentEntity = $image->getRoom() ?? $image->getService();
            $entityType = $image->getRoom() ? 'room' : 'service';
            $entityId = $parentEntity->getId();

            // 2. Remove from database
            $this->entityManager->remove($image);
            $this->entityManager->flush();

            // 3. Delete the physical file
            $filePath = $this->getParameter('kernel.project_dir') . '/public/uploads/images/' . $image->getFilename();
            if (file_exists($filePath)) {
                unlink($filePath);
            }

            $this->addFlash('success', 'Image deleted successfully.');
            
            // 4. Redirect back to the parent entity's show page
            if ($entityType === 'room') {
                return $this->redirectToRoute('app_room_show', ['id' => $entityId]);
            } elseif ($entityType === 'service') {
                return $this->redirectToRoute('app_service_show', ['id' => $entityId]);
            }
        }

        $this->addFlash('error', 'Invalid CSRF token.');
        // Fallback redirect (should not happen with correct token)
        return $this->redirectToRoute('app_room_index'); 
    }

    /**
     * Helper function to retrieve the parent entity.
     */
    private function getParentEntity(string $entityType, int $entityId)
    {
        if ($entityType === 'room') {
            return $this->entityManager->getRepository(Room::class)->find($entityId);
        } elseif ($entityType === 'service') {
            return $this->entityManager->getRepository(Service::class)->find($entityId);
        }
        return null;
    }
}
