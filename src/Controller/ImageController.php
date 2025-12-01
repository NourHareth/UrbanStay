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
        // 1. Get the parent entity (Room or Service)
        $parentEntity = $this->getParentEntity($entityType, $entityId);

        if (!$parentEntity) {
            throw $this->createNotFoundException('The requested ' . $entityType . ' does not exist.');
        }

        // 2. Create the form
        $image = new Image();
        $form = $this->createForm(ImageType::class, $image);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            /** @var UploadedFile $uploadedFile */
            $uploadedFile = $form->get('imageFile')->getData();

            if ($uploadedFile) {
                $originalFilename = pathinfo($uploadedFile->getClientOriginalName(), PATHINFO_FILENAME);
                $safeFilename = $this->slugger->slug($originalFilename);
                $newFilename = $safeFilename . '-' . uniqid() . '.' . $uploadedFile->guessExtension();

                // Move the file to the directory where images are stored
                try {
                    $uploadedFile->move(
                        $this->getParameter('kernel.project_dir') . '/public/uploads/images',
                        $newFilename
                    );
                } catch (FileException $e) {
                    // ... handle exception if something happens during file upload
                    $this->addFlash('error', 'Could not upload file: ' . $e->getMessage());
                    return $this->redirectToRoute('app_image_upload', ['entityType' => $entityType, 'entityId' => $entityId]);
                }

                // 3. Update the Image entity with file data
                $image->setFilename($newFilename);
                $image->setMimeType($uploadedFile->getMimeType());
                $image->setSize($uploadedFile->getSize());
                
                // 4. Associate the image with the parent entity
                if ($parentEntity instanceof Room) {
                    $image->setRoom($parentEntity);
                } elseif ($parentEntity instanceof Service) {
                    $image->setService($parentEntity);
                }

                // 5. Save to database
                $this->entityManager->persist($image);
                $this->entityManager->flush();

                $this->addFlash('success', 'Image uploaded successfully!');

                // Redirect back to the parent entity's show/edit page
                if ($parentEntity instanceof Room) {
                    return $this->redirectToRoute('app_room_show', ['id' => $entityId]);
                } elseif ($parentEntity instanceof Service) {
                    return $this->redirectToRoute('app_service_show', ['id' => $entityId]);
                }
            }
        }

        return $this->render('image/upload.html.twig', [
            'form' => $form->createView(),
            'parentEntity' => $parentEntity,
            'entityType' => $entityType,
        ]);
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
