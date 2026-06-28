<?php

namespace App\Controller;

use App\Entity\Avis;
use App\Repository\AvisRepository;
use App\Repository\MenuRepository;
use App\Repository\SnackRepository;
use App\Repository\UserRepository;
use App\Service\StatsService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/api')]
class ApiController extends AbstractController
{
    #[Route('/snacks/top', name: 'api_snacks_top', methods: ['GET'])]
    public function getTopSnacks(MenuRepository $menuRepo): JsonResponse
    {
        // On réutilise la méthode créée dans l'étape 2 du plan d'ingénierie
        $topMenus = $menuRepo->findTop3OfTheMonth();

        $data = [];
        foreach ($topMenus as $result) {
            $menu = $result['menu'];
            $data[] = [
                'id' => $menu->getSnack()->getId(), // On renvoie l'ID du snack pour le lien /snack/:id
                'nom' => $result['snack_nom'] . ' (Top Menu: ' . $menu->getPlat() . ')',
                'moyenne' => round((float) $result['moyenne'], 2)
            ];
        }

        return $this->json($data);
    }

    #[Route('/snacks', name: 'api_snacks_all', methods: ['GET'])]
    public function getAllSnacks(SnackRepository $snackRepo, StatsService $statsService): JsonResponse
    {
        $snacks = $snackRepo->findAll();

        $data = [];
        foreach ($snacks as $snack) {
            $data[] = [
                'id' => $snack->getId(),
                'nom' => $snack->getNom(),
                // On calcule la moyenne des menus du snack via le service
                'moyenne' => $statsService->getSnackAverage($snack)
            ];
        }

        return $this->json($data);
    }

    #[Route('/snacks/{id}', name: 'api_snack_detail', methods: ['GET'])]
    public function getSnackDetail(int $id, SnackRepository $snackRepo, StatsService $statsService): JsonResponse
    {
        $snack = $snackRepo->find($id);

        if (!$snack) {
            return $this->json(['erreur' => 'Snack introuvable'], 404);
        }

        $menusData = [];
        foreach ($snack->getMenus() as $menu) {
            // On calcule la moyenne individuelle du menu via Doctrine/Stats
            $moyenneMenu = 0.0;
            $totalNotes = 0;
            $avisList = $menu->getAvis();

            if (count($avisList) > 0) {
                foreach ($avisList as $avis) {
                    $totalNotes += $avis->getNote();
                }
                $moyenneMenu = round($totalNotes / count($avisList), 2);
            }

            $menusData[] = [
                'id' => $menu->getId(),
                'plat' => $menu->getPlat(),
                'accompagnement' => $menu->getAccompagnement(),
                'prix' => $menu->getPrix(),
                'moyenne' => $moyenneMenu
            ];
        }

        return $this->json([
            'id' => $snack->getId(),
            'nom' => $snack->getNom(),
            'moyenne' => $statsService->getSnackAverage($snack),
            'menus' => $menusData
        ]);
    }

    #[Route('/menus/{id}', name: 'api_menu_detail', methods: ['GET'])]
    public function getMenuDetail(int $id, MenuRepository $menuRepo, AvisRepository $avisRepo): JsonResponse
    {
        $menu = $menuRepo->find($id);

        if (!$menu) {
            return $this->json(['erreur' => 'Menu introuvable'], 404);
        }

        // On formate proprement la liste des avis pour Vue
        $avisData = [];
        foreach ($menu->getAvis() as $avis) {
            $avisData[] = [
                'id' => $avis->getId(),
                'note' => $avis->getNote(),
                'description' => $avis->getDescription(),
                'date' => $avis->getDate()->format('c'), // Format ISO 8601 pour JS (new Date())
                'user' => [
                    'id' => $avis->getUser()->getId(),
                    'prenom' => $avis->getUser()->getPrenom(),
                    'nom' => $avis->getUser()->getNom()
                ]
            ];
        }

        return $this->json([
            'id' => $menu->getId(),
            'snackId' => $menu->getSnack()->getId(), // Indispensable pour le bouton "← Retour au Snack"
            'nom' => $menu->getNom(),
            'entree' => $menu->getEntree(),
            'plat' => $menu->getPlat(),
            'accompagnement' => $menu->getAccompagnement(),
            'boisson' => $menu->getBoisson(),
            'dessert' => $menu->getDessert(),
            'prix' => $menu->getPrix(),
            'moyenne' => $avisRepo->getAverageForMenu($menu->getId()),
            'avis' => $avisData
        ]);
    }

    #[Route('/avis', name: 'api_avis_create', methods: ['POST'])]
    public function createAvis(
        Request $request,
        AvisRepository $avisRepo,
        UserRepository $userRepo,
        MenuRepository $menuRepo,
        EntityManagerInterface $em
    ): JsonResponse {
        $data = json_decode($request->getContent(), true);

        if (!isset($data['userId'], $data['menuId'], $data['note'], $data['description'])) {
            return $this->json(['erreur' => 'Données incomplètes'], 400);
        }

        $user = $userRepo->find($data['userId']);
        $menu = $menuRepo->find($data['menuId']);

        if (!$user || !$menu) {
            return $this->json(['erreur' => 'Utilisateur ou Menu introuvable'], 404);
        }

        if ($avisRepo->hasAlreadyPostedToday($user)) {
            return $this->json([
                'erreur' => 'Vous avez déjà donné votre avis aujourd\'hui ! Revenez demain.'
            ], 429);
        }

        $avis = new Avis();
        $avis->setNote((int) $data['note']);
        $avis->setDescription($data['description']);
        $avis->setDate(new \DateTime());
        $avis->setUser($user);
        $avis->setMenu($menu);

        $avis->setSnack($menu->getSnack());

        $em->persist($avis);
        $em->flush();

        return $this->json(['statut' => 'Avis enregistré avec succès !'], 201);
    }

    #[Route('/me', name: 'api_me', methods: ['GET'])]
    public function me(): JsonResponse
    {
        /** @var \App\Entity\User $user */
        $user = $this->getUser();

        if (!$user) {
            return $this->json(['erreur' => 'Token invalide ou expiré'], 401);
        }

        return $this->json([
            'id' => $user->getId(),
            'email' => $user->getEmail(),
            'prenom' => $user->getPrenom(),
            'nom' => $user->getNom(),
        ]);
    }

    #[Route('/register', name: 'api_register', methods: ['POST'])]
    public function register(
        Request $request,
        UserRepository $userRepo,
        \Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface $passwordHasher,
        EntityManagerInterface $em
    ): JsonResponse {
        $data = json_decode($request->getContent(), true);

        if (!isset($data['email'], $data['password'], $data['nom'], $data['prenom'])) {
            return $this->json(['erreur' => 'Tous les champs sont obligatoires'], 400);
        }

        if ($userRepo->findOneBy(['email' => $data['email']])) {
            return $this->json(['erreur' => 'Cet email est déjà utilisé'], 409);
        }

        $user = new \App\Entity\User();
        $user->setEmail($data['email'])
            ->setNom($data['nom'])
            ->setPrenom($data['prenom'])
            ->setRoles(['ROLE_USER']);

        $hashedPassword = $passwordHasher->hashPassword($user, $data['password']);
        $user->setPassword($hashedPassword);

        $em->persist($user);
        $em->flush();

        return $this->json(['statut' => 'Inscription réussie ! Vous pouvez vous connecter.'], 201);
    }

    #[Route('/login', name: 'api_login', methods: ['POST'])]
    public function login(): void
    {
        throw new \Exception('La route de login doit être gérée par le firewall.');
    }
}
